<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Hotel') }}: {{ $tenant->hotel_name }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-3xl border border-gray-100 dark:border-gray-700 p-8">
                <form method="POST" action="{{ route('central.tenants.update', $tenant->id) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="id" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Tenant ID (Cannot be changed)</label>
                        <input id="id" type="text" name="id" value="{{ $tenant->id }}" readonly 
                            class="block mt-1 w-full bg-gray-100 dark:bg-gray-700/50 border-gray-300 dark:border-gray-600 text-gray-500 dark:text-gray-400 rounded-xl shadow-sm cursor-not-allowed" />
                    </div>

                    <div>
                        <label for="hotel_name" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Hotel Name</label>
                        <input id="hotel_name" type="text" name="hotel_name" value="{{ old('hotel_name', $tenant->hotel_name) }}" required 
                            class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" />
                    </div>

                    <div>
                        <label for="email" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Admin Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $tenant->email) }}" required 
                            class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" />
                    </div>

                    <div>
                        <label for="domain" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Subdomain</label>
                        <div class="mt-1 flex rounded-xl shadow-sm overflow-hidden">
                            <input id="domain" type="text" name="domain" value="{{ old('domain', explode('.', $tenant->domains->first()->domain ?? '')[0]) }}" required 
                                class="flex-1 border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-l-xl border-r-0" />
                            <span class="inline-flex items-center px-4 bg-gray-50 dark:bg-gray-750 border border-gray-300 dark:border-gray-600 text-gray-500 dark:text-gray-400 text-sm font-bold">
                                .localhost
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center justify-end mt-10 gap-4">
                        <a href="{{ route('central.tenants.index') }}" class="text-sm font-bold text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200">Cancel</a>
                        <button type="submit" class="inline-flex items-center justify-center px-8 py-3 bg-indigo-600 border border-transparent rounded-xl font-bold text-sm text-white hover:bg-indigo-700 transition duration-150 shadow-xl shadow-indigo-100 dark:shadow-none">
                            Update Hotel
                        </button>
                    </div>
                </form>

                <div class="mt-16 pt-10 border-t border-gray-100 dark:border-gray-700">
                    <h3 class="text-xl font-black text-red-600 dark:text-red-400 uppercase tracking-tighter mb-2">{{ __('Danger Zone') }}</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 font-bold mb-6">
                        {{ __('Once a hotel is deleted, all of its resources and data will be permanently deleted.') }}
                    </p>

                    <form method="POST" action="{{ route('central.tenants.destroy', $tenant->id) }}" onsubmit="return confirm('Are you sure you want to delete this hotel and ALL its data? This action cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center justify-center px-6 py-3 bg-red-600 border border-transparent rounded-xl font-bold text-sm text-white hover:bg-red-700 transition duration-150 shadow-sm">
                            {{ __('Delete Hotel Permanently') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
