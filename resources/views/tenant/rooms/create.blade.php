<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Add New Room') }}
            </h2>
            <a href="{{ route('tenant.rooms.index') }}" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 font-bold">← Back</a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-3xl border border-gray-100 dark:border-gray-700 p-8">

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400 rounded-2xl text-sm font-bold">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('tenant.rooms.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <label for="room_number" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Room Number</label>
                        <input id="room_number" name="room_number" type="text" value="{{ old('room_number') }}" required placeholder="e.g. 101, 204"
                            class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" />
                    </div>

                    <div>
                        <label for="room_type_id" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Room Category</label>
                        <select id="room_type_id" name="room_type_id" required
                            class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm">
                            <option value="">Select Category</option>
                            @foreach($roomTypes as $type)
                                <option value="{{ $type->id }}" {{ old('room_type_id') == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }} (${{ $type->base_price }}/night)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="status" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Initial Status</label>
                        <select id="status" name="status" required
                            class="mt-1 block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm">
                            <option value="Available">Available</option>
                            <option value="Occupied">Occupied</option>
                            <option value="Maintenance">Maintenance</option>
                        </select>
                    </div>

                    <div class="pt-4 flex items-center justify-end gap-4">
                        <a href="{{ route('tenant.rooms.index') }}" class="text-sm text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 font-medium">Cancel</a>
                        <button type="submit" class="inline-flex items-center justify-center px-6 py-3 bg-indigo-600 border border-transparent rounded-xl font-bold text-sm text-white hover:bg-indigo-700 transition duration-150 shadow-sm shadow-indigo-200 dark:shadow-none">
                            Add Room
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
