<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Edit Room Category: ') }} {{ $roomType->name }}
            </h2>
            <a href="{{ route('tenant.room-types.index') }}" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 font-bold">← Back to Categories</a>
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

                <form method="POST" action="{{ route('tenant.room-types.update', $roomType->id) }}" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label for="name" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Category Name</label>
                        <input id="name" class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" type="text" name="name" value="{{ old('name', $roomType->name) }}" required />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="base_price" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Base Price ($)</label>
                            <input id="base_price" class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" type="number" step="0.01" name="base_price" value="{{ old('base_price', $roomType->base_price) }}" required />
                        </div>

                        <div>
                            <label for="capacity" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Max Capacity (Guests)</label>
                            <input id="capacity" class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" type="number" name="capacity" value="{{ old('capacity', $roomType->capacity) }}" required />
                        </div>
                    </div>

                    <div>
                        <label for="description" class="block font-bold text-sm text-gray-700 dark:text-gray-300">Description</label>
                        <textarea id="description" name="description" rows="4" class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm">{{ old('description', $roomType->description) }}</textarea>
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
