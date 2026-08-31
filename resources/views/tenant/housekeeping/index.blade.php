<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Housekeeping Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded-2xl text-sm font-bold">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($rooms as $room)
                    <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden hover:shadow-lg transition-all">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-6">
                                <div>
                                    <h3 class="text-2xl font-black text-gray-900 dark:text-white">Room {{ $room->room_number }}</h3>
                                    <p class="text-sm text-gray-400 dark:text-gray-500 font-bold uppercase">{{ $room->type->name ?? 'Unknown Type' }}</p>
                                </div>
                                @php
                                    $statusColors = [
                                        'Available'   => 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400',
                                        'Dirty'       => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400',
                                        'Cleaning'    => 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400',
                                        'Occupied'    => 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-400',
                                        'Maintenance' => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400',
                                    ];
                                    $sc = $statusColors[$room->status] ?? 'bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300';
                                @endphp
                                <span class="px-3 py-1 text-xs font-black rounded-full {{ $sc }}">
                                    {{ $room->status }}
                                </span>
                            </div>

                            <!-- Current Task -->
                            @if($room->status === 'Cleaning')
                                <div class="mb-6 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-2xl border border-blue-100 dark:border-blue-800">
                                    <p class="text-xs font-bold text-blue-400 dark:text-blue-500 uppercase mb-1">Assigned To</p>
                                    <p class="text-sm font-black text-blue-700 dark:text-blue-300">
                                        {{ $room->housekeepingTasks->where('status', 'Pending')->first()->staff->name ?? 'Unassigned' }}
                                    </p>
                                </div>
                            @endif

                            <div class="flex flex-col gap-3">
                                <!-- Status Update Form -->
                                <form action="{{ route('tenant.housekeeping.update-status', $room->id) }}" method="POST">
                                    @csrf
                                    <div class="flex gap-2">
                                        <select name="status" class="flex-1 bg-gray-50 dark:bg-gray-700 dark:text-white border border-gray-200 dark:border-gray-600 rounded-xl text-sm font-bold focus:ring-2 focus:ring-indigo-500">
                                            <option value="Available"   {{ $room->status === 'Available'   ? 'selected' : '' }}>Available</option>
                                            <option value="Dirty"       {{ $room->status === 'Dirty'       ? 'selected' : '' }}>Dirty</option>
                                            <option value="Cleaning"    {{ $room->status === 'Cleaning'    ? 'selected' : '' }}>Cleaning</option>
                                            <option value="Maintenance" {{ $room->status === 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                                        </select>
                                        <button type="submit" class="p-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 py-20 text-center text-gray-400 dark:text-gray-500 italic">No rooms found. Add rooms first.</div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
