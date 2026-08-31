<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Maintenance Tickets') }}
            </h2>
            <a href="{{ route('tenant.maintenance.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition duration-150">
                + New Ticket
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded-2xl text-sm font-bold">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 gap-6">
                @forelse($tickets as $ticket)
                    <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-700 p-8 hover:shadow-lg transition-all">
                        <div class="flex flex-col lg:flex-row gap-8">
                            <!-- Room & Priority -->
                            <div class="lg:w-1/4">
                                <div class="flex items-center mb-4">
                                    <div class="w-12 h-12 bg-indigo-50 dark:bg-indigo-900/30 rounded-2xl flex items-center justify-center font-bold text-indigo-600 dark:text-indigo-400 mr-4">
                                        {{ $ticket->room->room_number }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-black text-gray-900 dark:text-white leading-tight">Room {{ $ticket->room->room_number }}</p>
                                        @php
                                            $pc = [
                                                'Emergency' => 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400',
                                                'High'      => 'bg-orange-100 text-orange-700 dark:bg-orange-900/30 dark:text-orange-400',
                                                'Medium'    => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400',
                                                'Low'       => 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400',
                                            ];
                                        @endphp
                                        <span class="px-2 py-0.5 text-[10px] font-black rounded-full uppercase {{ $pc[$ticket->priority] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ $ticket->priority }} Priority
                                        </span>
                                    </div>
                                </div>
                                <p class="text-xs text-gray-400 dark:text-gray-500">Reported by: {{ $ticket->requester->name ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-400 dark:text-gray-500">Assigned to: <span class="font-bold text-gray-600 dark:text-gray-300">{{ $ticket->staff->name ?? 'Unassigned' }}</span></p>
                                <p class="text-xs text-gray-400 dark:text-gray-500">Date: {{ $ticket->created_at->format('M d, Y') }}</p>
                            </div>

                            <!-- Description -->
                            <div class="flex-1">
                                <h4 class="text-sm font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-2">Issue Description</h4>
                                <p class="text-gray-700 dark:text-gray-300">{{ $ticket->description }}</p>
                                @if($ticket->image_path)
                                    <div class="mt-4">
                                        <img src="{{ asset('storage/'.$ticket->image_path) }}" class="w-24 h-24 object-cover rounded-xl border border-gray-100 dark:border-gray-700">
                                    </div>
                                @endif
                            </div>

                            <!-- Status & Actions -->
                            <div class="lg:w-1/4 flex flex-col justify-between items-end border-t lg:border-t-0 lg:border-l border-gray-100 dark:border-gray-700 pt-6 lg:pt-0 lg:pl-8">
                                <div class="text-right">
                                    @php
                                        $sc = [
                                            'Open'        => 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400',
                                            'In Progress' => 'bg-purple-100 text-purple-700 dark:bg-purple-900/30 dark:text-purple-400',
                                            'Resolved'    => 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400',
                                        ];
                                    @endphp
                                    <span class="px-3 py-1 text-xs font-black rounded-full uppercase {{ $sc[$ticket->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ $ticket->status }}
                                    </span>
                                </div>

                                <form action="{{ route('tenant.maintenance.update-status', $ticket->id) }}" method="POST" class="w-full mt-4">
                                    @csrf
                                    <div class="flex gap-2">
                                        <select name="status" class="flex-1 bg-gray-50 dark:bg-gray-700 dark:text-white border border-gray-200 dark:border-gray-600 rounded-xl text-xs font-bold focus:ring-2 focus:ring-indigo-500">
                                            <option value="Open"        {{ $ticket->status === 'Open'        ? 'selected' : '' }}>Open</option>
                                            <option value="In Progress" {{ $ticket->status === 'In Progress' ? 'selected' : '' }}>In Progress</option>
                                            <option value="Resolved"    {{ $ticket->status === 'Resolved'    ? 'selected' : '' }}>Resolved</option>
                                        </select>
                                        <button type="submit" class="p-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-20 text-center bg-white dark:bg-gray-800 rounded-3xl border border-gray-100 dark:border-gray-700">
                        <p class="text-gray-400 dark:text-gray-500 italic">No maintenance tickets. All good!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
