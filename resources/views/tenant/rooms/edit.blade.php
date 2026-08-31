<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Edit Room: ') }} {{ $room->room_number }}
            </h2>
            <a href="{{ route('tenant.rooms.index') }}" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 font-bold">← Back to Rooms</a>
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

                <form method="POST" action="{{ route('tenant.rooms.update', $room->id) }}" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label for="room_number" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Room Number</label>
                        <input id="room_number" class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" type="text" name="room_number" value="{{ old('room_number', $room->room_number) }}" required />
                    </div>

                    <div>
                        <label for="room_type_id" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Room Category</label>
                        <select name="room_type_id" id="room_type_id" class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" required>
                            <option value="">Select Category</option>
                            @foreach($roomTypes as $type)
                                <option value="{{ $type->id }}" {{ old('room_type_id', $room->room_type_id) == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }} ({{ number_format($type->base_price, 2) }}/night)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="status" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Status</label>
                        <select name="status" id="status" class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" required>
                            <option value="Available" {{ old('status', $room->status) === 'Available' ? 'selected' : '' }}>Available</option>
                            <option value="Occupied" {{ old('status', $room->status) === 'Occupied' ? 'selected' : '' }}>Occupied</option>
                            <option value="Maintenance" {{ old('status', $room->status) === 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                        </select>
                    </div>

                    <div class="pt-4 flex items-center justify-end">
                        <button type="submit" class="inline-flex items-center justify-center px-6 py-3 bg-indigo-600 border border-transparent rounded-xl font-bold text-sm text-white hover:bg-indigo-700 transition duration-150 shadow-sm shadow-indigo-200 dark:shadow-none">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
