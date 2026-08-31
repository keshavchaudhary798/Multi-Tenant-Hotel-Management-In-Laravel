<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Add New Guest') }}
            </h2>
            <a href="{{ route('tenant.guests.index') }}" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 font-bold">← Back to Guests</a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-3xl border border-gray-100 dark:border-gray-700 p-8">

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400 rounded-2xl text-sm font-bold">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('tenant.guests.store') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="first_name" class="block font-bold text-sm text-gray-700 dark:text-gray-300">First Name</label>
                            <input id="first_name" class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" type="text" name="first_name" value="{{ old('first_name') }}" required />
                        </div>
                        <div>
                            <label for="last_name" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Last Name</label>
                            <input id="last_name" class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" type="text" name="last_name" value="{{ old('last_name') }}" required />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="email" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Email Address</label>
                            <input id="email" class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" type="email" name="email" value="{{ old('email') }}" required />
                        </div>
                        <div>
                            <label for="phone" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Phone Number</label>
                            <input id="phone" class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" type="text" name="phone" value="{{ old('phone') }}" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="id_card_type" class="block font-bold text-sm text-gray-700 dark:text-gray-300">ID Card Type</label>
                            <select name="id_card_type" id="id_card_type" class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm">
                                <option value="">Select Type</option>
                                <option value="Passport" {{ old('id_card_type') === 'Passport' ? 'selected' : '' }}>Passport</option>
                                <option value="National ID" {{ old('id_card_type') === 'National ID' ? 'selected' : '' }}>National ID</option>
                                <option value="Driver License" {{ old('id_card_type') === 'Driver License' ? 'selected' : '' }}>Driver License</option>
                            </select>
                        </div>
                        <div>
                            <label for="id_card_number" class="block font-bold text-sm text-gray-700 dark:text-gray-300">ID Card Number</label>
                            <input id="id_card_number" class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" type="text" name="id_card_number" value="{{ old('id_card_number') }}" />
                        </div>
                    </div>

                    <div>
                        <label for="id_proof" class="block font-bold text-sm text-gray-700 dark:text-gray-300">ID Proof Image <span class="text-gray-400 font-normal">(optional)</span></label>
                        <input id="id_proof" class="block mt-1 w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" type="file" name="id_proof" accept="image/*" />
                    </div>

                    <div>
                        <label for="preferences" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Guest Preferences <span class="text-gray-400 font-normal">(optional)</span></label>
                        <textarea id="preferences" name="preferences" rows="3" class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm">{{ old('preferences') }}</textarea>
                    </div>

                    <div class="flex items-center space-x-6">
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="checkbox" name="is_vip" value="1" {{ old('is_vip') ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" />
                            <span class="font-bold text-sm text-gray-700 dark:text-gray-300">VIP Guest</span>
                        </label>
                    </div>

                    <div class="pt-4 flex justify-end">
                        <button type="submit" class="inline-flex items-center justify-center px-6 py-3 bg-indigo-600 border border-transparent rounded-xl font-bold text-sm text-white hover:bg-indigo-700 transition duration-150 shadow-sm shadow-indigo-200 dark:shadow-none">
                            Add Guest
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
