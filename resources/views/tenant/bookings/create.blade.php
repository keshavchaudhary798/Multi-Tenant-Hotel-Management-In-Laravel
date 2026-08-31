<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('New Reservation') }}
            </h2>
            <a href="{{ route('tenant.bookings.index') }}" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 font-bold">← Back</a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-3xl border border-gray-100 dark:border-gray-700 p-8">

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400 rounded-2xl text-sm font-bold">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('tenant.bookings.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="guest_id" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Select Guest</label>
                            <select id="guest_id" name="guest_id" required
                                class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm">
                                <option value="">Choose Guest</option>
                                @foreach($guests as $guest)
                                    <option value="{{ $guest->id }}" {{ old('guest_id') == $guest->id ? 'selected' : '' }}>
                                        {{ $guest->full_name }} ({{ $guest->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="room_id" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Available Room</label>
                            <select id="room_id" name="room_id" required
                                class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm">
                                <option value="">Choose Room</option>
                                @foreach($rooms as $room)
                                    <option value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                        Room {{ $room->room_number }} — {{ $room->type->name ?? 'Unknown' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="check_in" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Check-In Date</label>
                            <input id="check_in" name="check_in" type="date" value="{{ old('check_in') }}" required min="{{ date('Y-m-d') }}"
                                class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" />
                        </div>

                        <div>
                            <label for="check_out" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Check-Out Date</label>
                            <input id="check_out" name="check_out" type="date" value="{{ old('check_out') }}" required min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" />
                        </div>
                    </div>

                    <div>
                        <label for="total_price" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Total Price ($)</label>
                        <input id="total_price" name="total_price" type="number" step="0.01" value="{{ old('total_price') }}" required placeholder="0.00"
                            class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" />
                    </div>

                    <div class="pt-4 flex items-center justify-end gap-4">
                        <a href="{{ route('tenant.bookings.index') }}" class="text-sm text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 font-medium">Cancel</a>
                        <button type="submit" class="inline-flex items-center justify-center px-6 py-3 bg-indigo-600 border border-transparent rounded-xl font-bold text-sm text-white hover:bg-indigo-700 transition duration-150 shadow-sm shadow-indigo-200 dark:shadow-none">
                            Confirm Reservation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
