<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center text-gray-800 dark:text-gray-200">
            <h2 class="font-semibold text-2xl leading-tight">
                {{ __('Guest Profile') }}: {{ $guest->first_name }} {{ $guest->last_name }}
            </h2>
            <div class="flex gap-4">
                <a href="{{ route('tenant.guests.edit', $guest->id) }}" class="px-4 py-2 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-xl font-bold text-sm">Update Info</a>
                <a href="{{ route('tenant.guests.index') }}" class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-xl font-bold text-sm">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Profile Sidebar -->
                <div class="space-y-8">
                    <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm p-8 flex flex-col items-center text-center border border-gray-100 dark:border-gray-700">
                        <div class="w-24 h-24 rounded-3xl bg-indigo-600 dark:bg-indigo-500 flex items-center justify-center text-white text-3xl font-black mb-4">
                            {{ substr($guest->first_name, 0, 1) }}{{ substr($guest->last_name, 0, 1) }}
                        </div>
                        <h3 class="text-xl font-black text-gray-900 dark:text-white">{{ $guest->first_name }} {{ $guest->last_name }}</h3>
                        <p class="text-gray-400 dark:text-gray-500 font-bold text-sm uppercase mb-4">{{ $guest->email }}</p>
                        
                        @if($guest->is_vip)
                            <div class="px-6 py-2 bg-yellow-400 dark:bg-yellow-500 text-yellow-900 dark:text-yellow-950 font-black rounded-2xl text-xs uppercase tracking-widest shadow-lg shadow-yellow-100 dark:shadow-none italic">
                                VIP Member
                            </div>
                        @endif
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm p-8 border border-gray-100 dark:border-gray-700">
                        <h4 class="text-xs font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-4">Preferences</h4>
                        <p class="text-gray-600 dark:text-gray-400 text-sm italic">
                            {{ $guest->preferences ?? 'No special preferences noted.' }}
                        </p>
                    </div>

                    @if($guest->id_proof_path)
                        <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm p-8 border border-gray-100 dark:border-gray-700">
                            <h4 class="text-xs font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-4">ID Document</h4>
                            <img src="{{ asset('storage/'.$guest->id_proof_path) }}" class="w-full rounded-2xl cursor-pointer hover:opacity-90 transition shadow-sm border border-gray-50 dark:border-gray-600">
                        </div>
                    @endif
                </div>

                <!-- Stay History -->
                <div class="lg:col-span-2 space-y-8">
                    <div class="bg-white dark:bg-gray-800 rounded-3xl shadow-sm p-8 border border-gray-100 dark:border-gray-700">
                        <h3 class="text-xl font-black text-gray-900 dark:text-white mb-6">Stay History</h3>
                        
                        <div class="space-y-4">
                            @forelse($guest->bookings as $booking)
                                <div class="p-6 border border-gray-50 dark:border-gray-700 rounded-2xl bg-gray-50/50 dark:bg-gray-750/50 flex items-center justify-between">
                                    <div class="flex items-center gap-6">
                                        <div class="p-3 bg-white dark:bg-gray-800 rounded-xl shadow-sm text-indigo-600 dark:text-indigo-400">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 00-2 2z"></path></svg>
                                        </div>
                                        <div>
                                            <p class="font-black text-gray-900 dark:text-white">Room {{ $booking->room->room_number }}</p>
                                            <p class="text-xs text-gray-400 dark:text-gray-500 font-bold uppercase tracking-wider">
                                                {{ $booking->check_in->format('M d') }} - {{ $booking->check_out->format('M d, Y') }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-black text-gray-900 dark:text-white">${{ $booking->total_price }}</p>
                                        <span class="text-[10px] font-black uppercase text-green-600 dark:text-green-400">Completed</span>
                                    </div>
                                </div>
                            @empty
                                <p class="text-center text-gray-400 dark:text-gray-500 italic py-10">No past stays found.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
