<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Analytics & Insights') }} — {{ tenant('hotel_name') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm p-6 border border-gray-100 dark:border-gray-700">
                    <p class="text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest">Total Rooms</p>
                    <p class="text-3xl font-black text-gray-900 dark:text-white mt-1">{{ $totalRooms }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm p-6 border border-gray-100 dark:border-gray-700">
                    <p class="text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest">Currently Occupied</p>
                    <p class="text-3xl font-black text-indigo-600 dark:text-indigo-400 mt-1">{{ $todayBookings }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm p-6 border border-gray-100 dark:border-gray-700">
                    <p class="text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-widest">Occupancy Rate</p>
                    <div class="flex items-end gap-3 mt-1">
                        <p class="text-3xl font-black {{ $occupancyRate > 80 ? 'text-red-600 dark:text-red-400' : ($occupancyRate > 50 ? 'text-yellow-600 dark:text-yellow-400' : 'text-green-600 dark:text-green-400') }}">
                            {{ $occupancyRate }}%
                        </p>
                        <div class="flex-1 h-3 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                            <div class="h-full rounded-full transition-all {{ $occupancyRate > 80 ? 'bg-red-500' : ($occupancyRate > 50 ? 'bg-yellow-500' : 'bg-green-500') }}"
                                 style="width: {{ min($occupancyRate, 100) }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ═══════════════════════════════════════════════════════════ -->
            <!-- ALGORITHM 1: Dynamic Pricing                              -->
            <!-- ═══════════════════════════════════════════════════════════ -->
            <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 p-8">
                <div class="flex items-start justify-between mb-6">
                    <div>
                        <h3 class="text-xl font-black text-gray-900 dark:text-white">Dynamic Pricing</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                            AI-suggested rates for
                            <span class="font-bold">{{ $dynamicPricing['day_label'] }}</span>,
                            {{ $dynamicPricing['month_label'] }}
                        </p>
                    </div>
                    <span class="px-3 py-1 text-[10px] font-bold rounded-full bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-400 uppercase tracking-widest">
                        Algorithm Active
                    </span>
                </div>

                @php $firstRt = $dynamicPricing['room_types']->first(); @endphp
                <!-- Factor Legend -->
                <div class="flex flex-wrap gap-4 mb-6 p-4 bg-gray-50 dark:bg-gray-700/40 rounded-2xl">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full {{ $firstRt['occupancy_factor'] < 1 ? 'bg-green-500' : ($firstRt['occupancy_factor'] > 1 ? 'bg-red-500' : 'bg-gray-400') }}"></span>
                        <span class="text-xs font-bold text-gray-500 dark:text-gray-400">
                            Occupancy: {{ $dynamicPricing['occupancy_pct'] }}%
                            ({{ $firstRt['occupancy_factor'] < 1 ? 'Discount' : ($firstRt['occupancy_factor'] > 1 ? 'Premium' : 'Base') }})
                        </span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full {{ $firstRt['day_factor'] > 1 ? 'bg-blue-500' : 'bg-gray-400' }}"></span>
                        <span class="text-xs font-bold text-gray-500 dark:text-gray-400">
                            Day: {{ $dynamicPricing['day_label'] }}
                            ({{ $firstRt['day_factor'] > 1 ? 'Weekend +15%' : 'Weekday' }})
                        </span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full {{ $firstRt['season_factor'] > 1.1 ? 'bg-orange-500' : ($firstRt['season_factor'] < 1 ? 'bg-cyan-500' : 'bg-gray-400') }}"></span>
                        <span class="text-xs font-bold text-gray-500 dark:text-gray-400">
                            Season: {{ $dynamicPricing['month_label'] }}
                            ({{ $firstRt['season_factor'] > 1.1 ? 'Peak +30%' : ($firstRt['season_factor'] < 1 ? 'Off-peak -15%' : 'Shoulder +5%') }})
                        </span>
                    </div>
                </div>

                <!-- Pricing Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($dynamicPricing['room_types'] as $rt)
                        @php
                            $change = $rt['change_pct'];
                            $changeColor = $change > 0
                                ? 'text-green-600 dark:text-green-400'
                                : ($change < 0 ? 'text-red-600 dark:text-red-400' : 'text-gray-500 dark:text-gray-400');
                        @endphp
                        <div class="p-6 bg-gray-50 dark:bg-gray-700/30 rounded-2xl border border-gray-100 dark:border-gray-600">
                            <div class="flex items-start justify-between mb-4">
                                <div>
                                    <h4 class="text-base font-black text-gray-900 dark:text-white">{{ $rt['name'] }}</h4>
                                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">Up to {{ $rt['capacity'] }} guests</p>
                                </div>
                                <span class="px-2 py-0.5 text-[10px] font-bold rounded-full
                                    {{ $change > 0 ? 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-400' :
                                       ($change < 0 ? 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-400' :
                                       'bg-gray-100 text-gray-600 dark:bg-gray-600 dark:text-gray-400') }}">
                                    {{ $change > 0 ? '+' : '' }}{{ number_format($change, 1) }}%
                                </span>
                            </div>

                            <div class="flex items-end gap-2">
                                <span class="text-2xl font-black text-indigo-600 dark:text-indigo-400">
                                    ${{ number_format($rt['suggested_price'], 2) }}
                                </span>
                                <span class="text-sm text-gray-400 dark:text-gray-500 line-through mb-0.5">
                                    ${{ number_format($rt['base_price'], 2) }}
                                </span>
                            </div>

                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">{{ $rt['factors_summary'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- ═══════════════════════════════════════════════════════════ -->
            <!-- ALGORITHM 2: Occupancy Forecast                            -->
            <!-- ═══════════════════════════════════════════════════════════ -->
            <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 p-8">
                <div class="flex items-start justify-between mb-6">
                    <div>
                        <h3 class="text-xl font-black text-gray-900 dark:text-white">30-Day Occupancy Forecast</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                            Predicted occupancy using 7-day rolling average with exponential weighting
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="px-3 py-1 text-[10px] font-bold rounded-full bg-purple-100 dark:bg-purple-900/40 text-purple-700 dark:text-purple-400 uppercase tracking-widest">
                            Predictive Model
                        </span>
                        <a href="{{ route('tenant.analytics.validation') }}"
                           class="px-3 py-1 text-[10px] font-bold rounded-full bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-400 uppercase tracking-widest hover:bg-indigo-200 dark:hover:bg-indigo-800/40">
                            Model Validation →
                        </a>
                    </div>
                </div>

                <!-- Mini Bar Chart -->
                <div class="mb-6 overflow-x-auto">
                    <div class="flex items-end gap-1 min-w-[600px] h-40">
                        @php
                            $maxPct = max(collect($forecast)->pluck('occupancy_pct')->max() ?? 0, 1);
                        @endphp
                        @foreach($forecast as $day)
                            @php
                                $h = max(4, ($day['occupancy_pct'] / $maxPct) * 100);
                                $color = $day['occupancy_pct'] > 80
                                    ? 'bg-red-400 dark:bg-red-500'
                                    : ($day['occupancy_pct'] > 50
                                        ? 'bg-yellow-400 dark:bg-yellow-500'
                                        : 'bg-indigo-400 dark:bg-indigo-500');
                                $weekend = $day['is_weekend'] ? 'border-b-2 border-indigo-400 dark:border-indigo-300' : '';
                            @endphp
                            <div class="flex-1 flex flex-col items-center gap-1 group relative">
                                <div class="w-full {{ $color }} rounded-t {{ $weekend }} transition-all hover:opacity-80 cursor-default"
                                     style="height: {{ $h }}%"
                                     title="{{ $day['day_name'] }} {{ $day['day_label'] }}: {{ $day['occupancy_pct'] }}%">
                                </div>
                                <span class="text-[8px] font-bold text-gray-400 dark:text-gray-500 leading-none">
                                    {{ $day['day_name'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Detail Table (scrollable) -->
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-100 dark:border-gray-700">
                                <th class="py-3 text-left text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="py-3 text-left text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Day</th>
                                <th class="py-3 text-left text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Predicted Bookings</th>
                                <th class="py-3 text-left text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Occupancy</th>
                                <th class="py-3 text-left text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 dark:divide-gray-700/50">
                            @foreach($forecast as $day)
                                @php
                                    $statusLabel = $day['occupancy_pct'] > 80 ? 'High' : ($day['occupancy_pct'] > 50 ? 'Medium' : 'Low');
                                    $statusColor = $day['occupancy_pct'] > 80
                                        ? 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-400'
                                        : ($day['occupancy_pct'] > 50
                                            ? 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-400'
                                            : 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-400');
                                @endphp
                                <tr class="{{ $day['is_weekend'] ? 'bg-gray-50 dark:bg-gray-700/20' : '' }}">
                                    <td class="py-3 font-bold text-gray-900 dark:text-white">{{ $day['day_label'] }}</td>
                                    <td class="py-3 text-gray-500 dark:text-gray-400">
                                        {{ $day['day_name'] }}
                                        @if($day['is_weekend'])<span class="text-indigo-500 dark:text-indigo-400"> ★</span>@endif
                                    </td>
                                    <td class="py-3 text-gray-900 dark:text-white" style="font-variant-numeric: tabular-nums;">
                                        {{ $day['predicted'] }}
                                    </td>
                                    <td class="py-3">
                                        <div class="flex items-center gap-2">
                                            <div class="w-16 h-1.5 bg-gray-100 dark:bg-gray-700 rounded-full overflow-hidden">
                                                <div class="h-full rounded-full {{ $statusColor }}" style="width: {{ min($day['occupancy_pct'], 100) }}%"></div>
                                            </div>
                                            <span class="text-xs font-bold text-gray-500 dark:text-gray-400" style="font-variant-numeric: tabular-nums;">
                                                {{ $day['occupancy_pct'] }}%
                                            </span>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <span class="px-2 py-0.5 text-[10px] font-bold rounded-full uppercase {{ $statusColor }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Methodology Note -->
                <div class="mt-6 p-4 bg-gray-50 dark:bg-gray-700/30 rounded-2xl">
                    <p class="text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Methodology</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        This forecast uses a <strong>weighted 7-day rolling average</strong> over the past 60 days.
                        Recent weeks are weighted exponentially higher (λ=0.15) to capture trends.
                        A seasonal correction factor is applied: peak months (Oct–Dec, Mar) +20%,
                        off-peak (Jan, Jun–Aug) −10%.
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
