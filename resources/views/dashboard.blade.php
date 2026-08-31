<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Super Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
                <div class="bg-white dark:bg-gray-800 p-8 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 flex items-center">
                    <div class="p-4 bg-indigo-50 dark:bg-indigo-900/30 rounded-2xl mr-6">
                        <svg class="w-10 h-10 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Total Hotels</p>
                        <p class="text-3xl font-black text-gray-900 dark:text-white">{{ $hotelsCount }}</p>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 p-8 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 flex items-center">
                    <div class="p-4 bg-green-50 dark:bg-green-900/30 rounded-2xl mr-6">
                        <svg class="w-10 h-10 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Active Domains</p>
                        <p class="text-3xl font-black text-gray-900 dark:text-white">{{ $domainsCount }}</p>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 p-8 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 flex items-center">
                    <div class="p-4 bg-purple-50 dark:bg-purple-900/30 rounded-2xl mr-6">
                        <svg class="w-10 h-10 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Global Users</p>
                        <p class="text-3xl font-black text-gray-900 dark:text-white">Manage Below</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
                <!-- Recent Hotels -->
                <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                    <div class="p-8 border-b border-gray-50 dark:border-gray-700 flex justify-between items-center">
                        <h3 class="text-xl font-black text-gray-900 dark:text-white">Recent Hotels</h3>
                        <a href="{{ route('central.tenants.index') }}" class="text-indigo-600 dark:text-indigo-400 font-bold text-sm">View All</a>
                    </div>
                    <div class="p-0">
                        @forelse($recentHotels as $hotel)
                            <div class="p-6 border-b border-gray-50 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-all flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="w-12 h-12 bg-gray-100 dark:bg-gray-700 rounded-xl flex items-center justify-center font-bold text-gray-400 dark:text-gray-300 mr-4">
                                        {{ substr($hotel->hotel_name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-900 dark:text-white">{{ $hotel->hotel_name }}</p>
                                        <p class="text-xs text-gray-400 dark:text-gray-500">ID: {{ $hotel->id }}</p>
                                    </div>
                                </div>
                                <div class="flex gap-2">
                                     <a href="{{ route('central.tenants.edit', $hotel->id) }}" class="p-2 text-gray-400 hover:text-indigo-600 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </a>
                                    @php $domain = $hotel->domains->first()->domain ?? ''; @endphp
                                    <a href="http://{{ $domain }}:8000" target="_blank" class="p-2 text-gray-400 hover:text-green-600 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="p-10 text-center text-gray-400 dark:text-gray-500 italic">No hotels registered yet.</div>
                        @endforelse
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="space-y-8">
                    <div class="bg-indigo-600 dark:bg-indigo-700 rounded-3xl p-8 text-white shadow-xl shadow-indigo-100 dark:shadow-none">
                        <h3 class="text-2xl font-black mb-4">Super Admin Tools</h3>
                        <p class="text-indigo-100 mb-8">Directly manage hotel infrastructure, domains, and staff databases across your entire network.</p>
                        <div class="grid grid-cols-2 gap-4">
                            <a href="{{ route('central.tenants.create') }}" class="bg-white/10 hover:bg-white/20 p-4 rounded-2xl flex flex-col items-center transition-all">
                                <svg class="w-6 h-6 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                <span class="text-sm font-bold">New Hotel</span>
                            </a>
                            <a href="{{ route('central.tenants.index') }}" class="bg-white/10 hover:bg-white/20 p-4 rounded-2xl flex flex-col items-center transition-all">
                                <svg class="w-6 h-6 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                <span class="text-sm font-bold">Manage Hotels</span>
                            </a>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 p-8 rounded-3xl border border-gray-100 dark:border-gray-700 shadow-sm flex items-center justify-between">
                        <div>
                            <h4 class="font-black text-gray-900 dark:text-white">System Health</h4>
                            <p class="text-sm text-gray-400 dark:text-gray-500">All systems operational</p>
                        </div>
                        <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>