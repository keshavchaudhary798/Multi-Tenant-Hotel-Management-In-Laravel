<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Booking;
use App\Services\ForecastValidationService;

class AnalyticsController extends Controller
{
    public function index()
    {
        // ── Baseline stats ──
        $totalRooms   = Room::count();
        $todayBookings = Booking::where('check_in', '<=', now())
            ->where('check_out', '>=', now())
            ->count();
        $occupancyRate = $totalRooms > 0
            ? round(($todayBookings / $totalRooms) * 100, 1)
            : 0;

        // ── ALGORITHM 1: Dynamic Pricing (reuses the $occupancyRate already computed) ──
        $dynamicPricing = $this->calculateDynamicPricing($totalRooms, $occupancyRate);

        // ── ALGORITHM 2: Occupancy Forecast (next 30 days) — cached, not recomputed per request ──
        // Stancl's CacheManager auto-tags every Cache::* call with the tenant id, which requires a
        // tag-capable store (redis/memcached); the configured `database` store has no tags. So go
        // through the raw store via Cache::store() — the key already embeds tenant('id'), so tenant
        // isolation is preserved without tags.
        $forecastKey = 'analytics_occupancy_forecast_' . tenant('id');
        $forecast = Cache::store()->get($forecastKey);
        if (!is_array($forecast)) {   // guard against a stale/foreign value being cached
            $forecast = $this->calculateOccupancyForecast($totalRooms);
            Cache::store()->put($forecastKey, $forecast, now()->addMinutes(30));
        }

        return view('tenant.analytics.index', compact(
            'totalRooms',
            'todayBookings',
            'occupancyRate',
            'dynamicPricing',
            'forecast',
        ));
    }

    /**
     * Backtest the occupancy forecast against a naive baseline over the last
     * 14 days, to evaluate model accuracy for the testing & evaluation chapter.
     */
    public function validateForecast()
    {
        $service = new ForecastValidationService(testDays: 14, historyWindow: 60);
        $report  = $service->run();

        return view('tenant.analytics.validation', compact('report'));
    }

    // ───────────────────────────────────────────────────────────────────
    //  ALGORITHM 1 — Dynamic Room Pricing
    //  Suggested price = base_price × occupancy_factor × day_factor × season_factor
    //
    //  occupancy_factor : low occupancy → discount (0.85)
    //                     medium → base rate (1.0)
    //                     high → premium (1.25)
    //  day_factor       : weekday = 1.0, weekend (Fri/Sat) = 1.15
    //  season_factor    : peak months (Oct, Nov, Dec, Mar) = 1.30
    //                     shoulder months (Feb, Apr, May, Sep) = 1.05
    //                     off-peak months (Jan, Jun, Jul, Aug) = 0.85
    // ───────────────────────────────────────────────────────────────────
    private function calculateDynamicPricing(int $totalRooms, float $occupancyRate): array
    {
        $today = now();

        // Current occupancy factor (uses the already-computed $occupancyRate)
        $occupancyFactor = match (true) {
            $occupancyRate < 40 => 0.85,   // low demand  → discount
            $occupancyRate < 75 => 1.0,    // normal      → base
            default             => 1.25,   // high demand → premium
        };

        // Weekend factor (Fri=5, Sat=6)
        $dayOfWeek = $today->dayOfWeek;
        $dayFactor = in_array($dayOfWeek, [5, 6]) ? 1.15 : 1.0;

        // Seasonal factor
        $month = $today->month;
        $seasonFactor = match ($month) {
            1, 6, 7, 8  => 0.85,    // off-peak
            2, 4, 5, 9  => 1.05,    // shoulder
            default      => 1.30,    // peak
        };

        $roomTypes = RoomType::all();

        $results = $roomTypes->map(function ($rt) use ($occupancyFactor, $dayFactor, $seasonFactor, $today) {
            $base    = (float) $rt->base_price;
            $suggested = round($base * $occupancyFactor * $dayFactor * $seasonFactor, 2);
            $change  = $base > 0
                ? round((($suggested - $base) / $base) * 100, 1)
                : 0;

            return [
                'name'              => $rt->name,
                'capacity'          => $rt->capacity,
                'base_price'        => $base,
                'suggested_price'   => $suggested,
                'change_pct'        => $change,
                'occupancy_factor'  => $occupancyFactor,
                'day_factor'        => $dayFactor,
                'season_factor'     => $seasonFactor,
                'factors_summary'   => $this->describeFactors($occupancyFactor, $dayFactor, $seasonFactor),
            ];
        });

        return [
            'occupancy_pct' => $occupancyRate,
            'today'         => $today,
            'day_label'     => $today->format('l'),
            'month_label'   => $today->format('F'),
            'room_types'    => $results,
        ];
    }

    // ───────────────────────────────────────────────────────────────────
    //  ALGORITHM 2 — Occupancy Forecasting
    //  Uses a 7-day rolling average of historical bookings (last 60 days)
    //  to project occupancy for the next 30 days.
    //
    //  For each future day:
    //    1. Find the same-day-of-week pattern in the rolling window.
    //    2. Weight recent weeks more heavily (exponential decay λ=0.15).
    //    3. Apply a seasonal correction factor based on the future month.
    // ───────────────────────────────────────────────────────────────────
    private function calculateOccupancyForecast(int $totalRooms): array
    {
        if ($totalRooms === 0) return [];

        $windowStart = now()->subDays(60)->toDateString();
        $windowEnd   = now()->subDay()->toDateString();

        // ONE query: pull every booking overlapping the 60-day window, then index
        // them by calendar date in PHP so the day-of-week weighting below never
        // touches the database again.
        $bookings = Booking::where('check_in', '<=', $windowEnd)
            ->where('check_out', '>=', $windowStart)
            ->get(['check_in', 'check_out']);

        // bookingsPerDate[date] = how many stays cover that calendar day
        $bookingsPerDate = [];
        $dayCursor = \Carbon\Carbon::parse($windowStart);
        while ($dayCursor->lte(\Carbon\Carbon::parse($windowEnd))) {
            $bookingsPerDate[$dayCursor->toDateString()] = 0;
            $dayCursor->addDay();
        }
        foreach ($bookings as $booking) {
            $start = \Carbon\Carbon::parse($booking->check_in);
            $end   = \Carbon\Carbon::parse($booking->check_out);
            // Clamp to the window
            if ($start->lt(\Carbon\Carbon::parse($windowStart))) $start = \Carbon\Carbon::parse($windowStart);
            if ($end->gt(\Carbon\Carbon::parse($windowEnd)))     $end   = \Carbon\Carbon::parse($windowEnd);
            while ($start->lte($end)) {
                $bookingsPerDate[$start->toDateString()]++;
                $start->addDay();
            }
        }

        $results = [];
        $baseDate = now()->addDay();

        for ($i = 0; $i < 30; $i++) {
            $date = $baseDate->copy()->addDays($i);
            $dow  = $date->dayOfWeek;  // 0=Sun..6=Sat

            // Gather historical bookings for this day-of-week — in memory
            $matchingDays = [];
            $sampleDate   = now()->subDays(60);

            while ($sampleDate->lte(now()->subDay())) {
                if ($sampleDate->dayOfWeek === $dow) {
                    $key = $sampleDate->toDateString();
                    $bookingsOnDay = $bookingsPerDate[$key] ?? 0;

                    $daysAgo = $sampleDate->diffInDays(now());
                    $weight  = exp(-0.15 * $daysAgo);  // exponential decay

                    $matchingDays[] = [
                        'count' => $bookingsOnDay,
                        'days_ago' => $daysAgo,
                        'weight' => $weight,
                    ];
                }
                $sampleDate->addDay();
            }

            if (empty($matchingDays)) {
                // Fallback: use overall average across the window
                $values       = array_values($bookingsPerDate);
                $predicted    = array_sum($values) / max(count($values), 1);
            } else {
                // Weighted average
                $weightedSum   = array_sum(array_map(fn($d) => $d['count'] * $d['weight'], $matchingDays));
                $weightTotal   = array_sum(array_map(fn($d) => $d['weight'], $matchingDays));
                $predicted     = $weightTotal > 0 ? $weightedSum / $weightTotal : 0;
            }

            // Seasonal correction for the predicted date
            $seasonCorrection = match ($date->month) {
                1, 6, 7, 8  => 0.90,
                2, 4, 5, 9  => 1.0,
                default      => 1.20,
            };

            $predicted   = $predicted * $seasonCorrection;
            $pctOccupied = min(100, round(($predicted / $totalRooms) * 100, 1));

            $results[] = [
                'date'          => $date->format('Y-m-d'),
                'day_name'      => $date->format('D'),
                'day_label'     => $date->format('M j'),
                'predicted'     => round($predicted, 1),
                'occupancy_pct' => $pctOccupied,
                'is_weekend'    => in_array($dow, [5, 6]),
            ];
        }

        return $results;
    }

    // ── Helpers ──

    private function describeFactors(float $occ, float $day, float $season): string
    {
        $parts = [];
        if ($occ < 1)  $parts[] = 'Occupancy discount';
        elseif ($occ > 1) $parts[] = 'High demand premium';

        if ($day > 1) $parts[] = 'Weekend rate';

        if ($season < 1)   $parts[] = 'Off-peak';
        elseif ($season > 1.1) $parts[] = 'Peak season';
        elseif ($season > 1)   $parts[] = 'Shoulder season';

        return $parts ? implode(', ', $parts) : 'Base rate';
    }
}
