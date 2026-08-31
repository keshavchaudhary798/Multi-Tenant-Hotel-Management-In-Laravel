<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;

/**
 * Rolling-origin backtest of the occupancy forecast algorithm.
 *
 * For each of the last `testDays` days (the most recent days for which we
 * already have actual occupancy), we predict that day's occupancy two ways
 * using ONLY data that was available before the test day:
 *
 *   1. Naive baseline   — predict occupancy equals the same day-of-week one
 *                         week earlier (the simplest reasonable guess).
 *   2. Weighted decay   — the algorithm's own day-of-week pattern: the
 *                         recency-weighted (exponential, λ=0.15) average of
 *                         the same day-of-week over the trailing history
 *                         window.
 *
 * Each prediction is compared against the recorded actual, and MAE / MAPE
 * are summarised to show whether the weighted model beats the baseline.
 */
class ForecastValidationService
{
    public function __construct(
        private int $testDays = 14,
        private int $historyWindow = 60,
        private float $decayLambda = 0.15,
    ) {
    }

    public function run(): array
    {
        $totalRooms = Room::count();

        // Pull every booking overlapping the whole period ONCE and index it by
        // calendar date in PHP (same bulk technique as the live forecast).
        $windowStart = Carbon::today()->subDays($this->historyWindow + $this->testDays);
        $windowEnd   = Carbon::today();

        $bookings = Booking::where('check_in', '<=', $windowEnd)
            ->where('check_out', '>=', $windowStart)
            ->get(['check_in', 'check_out']);

        $roomsPerDate = $this->indexByDate($bookings, $windowStart, $windowEnd);

        // Test on the last `testDays` days ending yesterday (so every test day
        // has a full history window strictly BEFORE it, and a recorded actual).
        $rows = [];
        for ($i = $this->testDays; $i >= 1; $i--) {
            $testDay = Carbon::today()->subDays($i);

            $actualRooms = $roomsPerDate[$testDay->toDateString()] ?? 0;
            $actualPct   = $totalRooms > 0 ? round(($actualRooms / $totalRooms) * 100, 1) : 0;

            // 1. Naive: same day-of-week, exactly one week earlier
            $naiveDate  = $testDay->copy()->subDays(7);
            $naivePred  = $roomsPerDate[$naiveDate->toDateString()] ?? 0;

            // 2. Weighted-decay model (the algorithm under test)
            $weightedPred = $this->weightedDayOfWeekPrediction($testDay, $roomsPerDate);

            $rows[] = [
                'date'            => $testDay->format('Y-m-d'),
                'day_name'        => $testDay->format('D'),
                'actual_rooms'    => $actualRooms,
                'actual_pct'      => $actualPct,
                'naive_pred'      => round($naivePred, 1),
                'naive_error'     => round(abs($actualRooms - $naivePred), 1),
                'weighted_pred'   => round($weightedPred, 1),
                'weighted_error'  => round(abs($actualRooms - $weightedPred), 1),
            ];
        }

        return [
            'test_days'   => $this->testDays,
            'total_rooms' => $totalRooms,
            'rows'        => $rows,
            'summary'     => $this->summarize($rows),
        ];
    }

    /**
     * Recency-weighted average occupancy for the same day-of-week as $testDay,
     * over the trailing window, using only dates strictly before $testDay.
     */
    private function weightedDayOfWeekPrediction(Carbon $testDay, array $roomsPerDate): float
    {
        $matched  = [];
        $cursor   = $testDay->copy()->subDays($this->historyWindow);
        $cutoff   = $testDay->copy()->subDay();

        while ($cursor->lte($cutoff)) {
            if ($cursor->dayOfWeek === $testDay->dayOfWeek) {
                $dateKey = $cursor->toDateString();
                if (array_key_exists($dateKey, $roomsPerDate)) {
                    $daysAgo  = $testDay->diffInDays($cursor);
                    $weight   = exp(-$this->decayLambda * $daysAgo);
                    $matched[] = [$roomsPerDate[$dateKey], $weight];
                }
            }
            $cursor->addDay();
        }

        if (empty($matched)) {
            return 0;
        }

        $weightedSum = array_sum(array_map(fn ($m) => $m[0] * $m[1], $matched));
        $weightTotal = array_sum(array_map(fn ($m) => $m[1], $matched));

        return $weightTotal > 0 ? $weightedSum / $weightTotal : 0;
    }

    /** bookingsPerDate[Y-m-d] = how many stays cover that calendar day. */
    private function indexByDate($bookings, Carbon $start, Carbon $end): array
    {
        $index = [];
        for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
            $index[$d->toDateString()] = 0;
        }

        foreach ($bookings as $booking) {
            $stayStart = Carbon::parse($booking->check_in);
            $stayEnd   = Carbon::parse($booking->check_out);

            if ($stayStart->lt($start)) $stayStart = $start->copy();
            if ($stayEnd->gt($end))     $stayEnd   = $end->copy();

            for ($d = $stayStart->copy(); $d->lte($stayEnd); $d->addDay()) {
                $index[$d->toDateString()]++;
            }
        }

        return $index;
    }

    private function summarize(array $rows): array
    {
        $naiveErrs    = array_column($rows, 'naive_error');
        $weightedErrs = array_column($rows, 'weighted_error');

        $naiveMae    = array_sum($naiveErrs) / max(count($naiveErrs), 1);
        $weightedMae = array_sum($weightedErrs) / max(count($weightedErrs), 1);

        // MAPE excludes days with zero actuals (division by zero).
        $naiveMapeSum = 0;
        $weightedMapeSum = 0;
        $valid = 0;
        foreach ($rows as $row) {
            if ($row['actual_rooms'] <= 0) {
                continue;
            }
            $valid++;
            $naiveMapeSum    += ($row['naive_error']    / $row['actual_rooms']) * 100;
            $weightedMapeSum += ($row['weighted_error'] / $row['actual_rooms']) * 100;
        }

        $improvementPct = $naiveMae > 0
            ? (($naiveMae - $weightedMae) / $naiveMae) * 100
            : 0;

        return [
            'naive_mae'       => round($naiveMae, 2),
            'weighted_mae'    => round($weightedMae, 2),
            'naive_mape'      => round($valid > 0 ? $naiveMapeSum / $valid : 0, 1),
            'weighted_mape'   => round($valid > 0 ? $weightedMapeSum / $valid : 0, 1),
            'improvement_pct' => round($improvementPct, 1),
        ];
    }
}
