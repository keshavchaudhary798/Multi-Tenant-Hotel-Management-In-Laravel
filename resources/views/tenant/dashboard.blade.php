<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Hotel Dashboard') }} — <span class="text-indigo-600 dark:text-indigo-400">{{ tenant('hotel_name') }}</span>
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Rooms -->
                <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm p-6 border border-gray-100 dark:border-gray-700 flex items-center space-x-4">
                    <div class="p-3 bg-blue-50 dark:bg-blue-900/30 rounded-xl">
                        <svg class="w-8 h-8 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest">Total Rooms</p>
                        <p class="text-2xl font-black text-gray-900 dark:text-white">{{ $stats['rooms_count'] }}</p>
                    </div>
                </div>

                <!-- Available Rooms -->
                <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm p-6 border border-gray-100 dark:border-gray-700 flex items-center space-x-4">
                    <div class="p-3 bg-green-50 dark:bg-green-900/30 rounded-xl">
                        <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest">Available</p>
                        <p class="text-2xl font-black text-green-600 dark:text-green-400">{{ $stats['available_rooms'] }}</p>
                    </div>
                </div>

                <!-- Total Bookings -->
                <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm p-6 border border-gray-100 dark:border-gray-700 flex items-center space-x-4">
                    <div class="p-3 bg-purple-50 dark:bg-purple-900/30 rounded-xl">
                        <svg class="w-8 h-8 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest">Bookings</p>
                        <p class="text-2xl font-black text-gray-900 dark:text-white">{{ $stats['bookings_count'] }}</p>
                    </div>
                </div>

                <!-- Pending -->
                <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm p-6 border border-gray-100 dark:border-gray-700 flex items-center space-x-4">
                    <div class="p-3 bg-yellow-50 dark:bg-yellow-900/30 rounded-xl">
                        <svg class="w-8 h-8 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-xs font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest">Pending</p>
                        <p class="text-2xl font-black text-yellow-600 dark:text-yellow-400">{{ $stats['pending_bookings'] }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Quick Actions -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-3xl border border-gray-100 dark:border-gray-700">
                    <div class="p-8">
                        <h3 class="text-lg font-black text-gray-900 dark:text-white mb-6 uppercase tracking-tighter">Quick Actions</h3>
                        <div class="space-y-4">
                            <a href="{{ route('tenant.bookings.create') }}" class="flex items-center p-4 rounded-2xl hover:bg-gray-50 dark:hover:bg-gray-700/50 border border-gray-100 dark:border-gray-700 transition-all">
                                <span class="p-2 bg-indigo-50 dark:bg-indigo-900/30 rounded-xl mr-4">
                                    <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                </span>
                                <span class="font-bold text-gray-700 dark:text-gray-300">New Booking</span>
                            </a>
                            <a href="{{ route('tenant.rooms.index') }}" class="flex items-center p-4 rounded-2xl hover:bg-gray-50 dark:hover:bg-gray-700/50 border border-gray-100 dark:border-gray-700 transition-all">
                                <span class="p-2 bg-indigo-50 dark:bg-indigo-900/30 rounded-xl mr-4">
                                    <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                                </span>
                                <span class="font-bold text-gray-700 dark:text-gray-300">Manage Rooms</span>
                            </a>
                            <a href="{{ route('tenant.guests.index') }}" class="flex items-center p-4 rounded-2xl hover:bg-gray-50 dark:hover:bg-gray-700/50 border border-gray-100 dark:border-gray-700 transition-all">
                                <span class="p-2 bg-indigo-50 dark:bg-indigo-900/30 rounded-xl mr-4">
                                    <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                </span>
                                <span class="font-bold text-gray-700 dark:text-gray-300">Guest Database</span>
                            </a>
                            <a href="{{ url('/') }}" target="_blank" rel="noopener" class="flex items-center p-4 rounded-2xl hover:bg-gray-50 dark:hover:bg-gray-700/50 border border-gray-100 dark:border-gray-700 transition-all">
                                <span class="p-2 bg-emerald-50 dark:bg-emerald-900/30 rounded-xl mr-4">
                                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </span>
                                <span class="font-bold text-gray-700 dark:text-gray-300">View Landing Page</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="lg:col-span-2 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-3xl border border-gray-100 dark:border-gray-700">
                    <div class="p-8">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-black text-gray-900 dark:text-white uppercase tracking-tighter">Recent Activity</h3>
                            <a href="{{ route('tenant.bookings.index') }}" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline font-bold">View All</a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-700 uppercase text-xs font-bold">
                                <thead>
                                    <tr>
                                        <th class="text-left text-gray-400 dark:text-gray-500 pb-4">Guest</th>
                                        <th class="text-left text-gray-400 dark:text-gray-500 pb-4">Room</th>
                                        <th class="text-left text-gray-400 dark:text-gray-500 pb-4">Check In</th>
                                        <th class="text-left text-gray-400 dark:text-gray-500 pb-4">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50 dark:divide-gray-700/50">
                                    @forelse([] as $activity) <!-- Dynamic rows placeholder -->
                                        <tr>
                                            <td class="py-4">...</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="py-12 text-center text-gray-400 dark:text-gray-500 italic">No recent activity found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
