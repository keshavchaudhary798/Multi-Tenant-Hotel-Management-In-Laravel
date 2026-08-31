<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Create New Hotel Tenant') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-3xl border border-gray-100 dark:border-gray-700 p-8">
                <form action="{{ route('central.tenants.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <div>
                        <label for="id" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Tenant ID (Subdomain)</label>
                        <div class="flex items-center mt-1">
                            <input id="id" name="id" type="text" value="{{ old('id') }}" required placeholder="e.g. hotel-royale" 
                                class="block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" />
                        </div>
                        <x-input-error class="mt-2" :messages="$errors->get('id')" />
                        <p class="mt-1 text-xs text-gray-400 dark:text-gray-500 italic">This will be used for the database name and subdomain.</p>
                    </div>

                    <div>
                        <label for="hotel_name" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Hotel Name</label>
                        <input id="hotel_name" name="hotel_name" type="text" value="{{ old('hotel_name') }}" required placeholder="e.g. Hotel Royale & Spa" 
                            class="block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" />
                        <x-input-error class="mt-2" :messages="$errors->get('hotel_name')" />
                    </div>

                    <div>
                        <label for="email" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Admin Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required placeholder="admin@hotelroyale.com" 
                            class="block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" />
                        <x-input-error class="mt-2" :messages="$errors->get('email')" />
                    </div>

                    <div>
                        <label for="password" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Admin Password</label>
                        <input id="password" name="password" type="password" required placeholder="Minimum 8 characters" 
                            class="block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" />
                        <x-input-error class="mt-2" :messages="$errors->get('password')" />
                        <p class="mt-1 text-xs text-gray-400 dark:text-gray-500 italic">This will be the password for the initial Hotel Admin account.</p>
                    </div>

                    <div>
                        <label for="domain" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Desired Subdomain</label>
                        <div class="mt-1 flex rounded-xl shadow-sm overflow-hidden">
                            <input id="domain" name="domain" type="text" value="{{ old('domain') }}" required placeholder="hotelroyale" 
                                class="flex-1 border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-l-xl border-r-0" />
                            <span class="inline-flex items-center px-4 bg-gray-50 dark:bg-gray-750 border border-gray-300 dark:border-gray-600 text-gray-500 dark:text-gray-400 text-sm font-bold">
                                .localhost
                            </span>
                        </div>
                        <x-input-error class="mt-2" :messages="$errors->get('domain')" />
                    </div>

                    <div class="flex items-center justify-end mt-10 gap-4">
                        <a href="{{ route('central.tenants.index') }}" class="text-sm font-bold text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200">Cancel</a>
                        <button type="submit" class="inline-flex items-center justify-center px-8 py-3 bg-indigo-600 border border-transparent rounded-xl font-bold text-sm text-white hover:bg-indigo-700 transition duration-150 shadow-xl shadow-indigo-100 dark:shadow-none">
                            Register Hotel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
