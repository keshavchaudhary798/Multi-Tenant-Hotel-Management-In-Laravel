<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Manage Hotel Staff') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-3xl border border-gray-100 dark:border-gray-700 p-8">
                <p class="text-gray-500 dark:text-gray-400 mb-8">Select a hotel to manage its staff members and administrators.</p>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($tenants as $hotel)
                        <div class="bg-white dark:bg-gray-800 border border-gray-100 dark:border-gray-700 rounded-3xl p-6 hover:shadow-lg hover:border-indigo-100 dark:hover:border-indigo-900 transition-all flex flex-col justify-between group">
                            <div>
                                <div class="w-12 h-12 bg-indigo-50 dark:bg-indigo-900/30 rounded-2xl flex items-center justify-center font-bold text-indigo-600 dark:text-indigo-400 mb-4 text-xl group-hover:scale-110 transition-transform">
                                    {{ substr($hotel->hotel_name, 0, 1) }}
                                </div>
                                <h3 class="text-xl font-black text-gray-900 dark:text-white mb-1">{{ $hotel->hotel_name }}</h3>
                                <p class="text-sm text-gray-400 dark:text-gray-500 mb-6 italic">{{ $hotel->domains->first()->domain ?? 'No domain' }}</p>
                            </div>
                            
                            <a href="{{ route('central.staff.show', $hotel->id) }}" class="w-full inline-flex items-center justify-center px-4 py-3 bg-indigo-600 border border-transparent rounded-xl font-bold text-sm text-white hover:bg-indigo-700 transition duration-150">
                                Manage Staff
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
