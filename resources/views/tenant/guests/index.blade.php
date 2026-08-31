<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center text-gray-800 dark:text-gray-200">
            <h2 class="font-semibold text-2xl leading-tight">
                {{ __('Guest Database') }}
            </h2>
            <a href="{{ route('tenant.guests.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition duration-150">
                + Add Guest
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-3xl p-8 border border-gray-100 dark:border-gray-700">
                <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-700 uppercase text-xs font-bold">
                    <thead>
                        <tr>
                            <th class="px-6 py-3 text-left text-gray-400 dark:text-gray-500">Guest Name</th>
                            <th class="px-6 py-3 text-left text-gray-400 dark:text-gray-500">Contact</th>
                            <th class="px-6 py-3 text-left text-gray-400 dark:text-gray-500">Stay History</th>
                            <th class="px-6 py-3 text-left text-gray-400 dark:text-gray-500">Status</th>
                            <th class="px-6 py-3 text-right text-gray-400 dark:text-gray-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 dark:divide-gray-700/50">
                        @forelse($guests as $guest)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-all">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center text-indigo-600 dark:text-indigo-400 mr-3">
                                            {{ substr($guest->first_name, 0, 1) }}{{ substr($guest->last_name, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-black text-gray-900 dark:text-white">{{ $guest->first_name }} {{ $guest->last_name }}</p>
                                            @if($guest->is_vip)
                                                <span class="px-2 py-0.5 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-400 rounded text-[9px]">VIP GUEST</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-gray-900 dark:text-gray-200 font-bold normal-case">{{ $guest->email }}</p>
                                    <p class="text-gray-400 dark:text-gray-500">{{ $guest->phone }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 bg-indigo-50 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-400 rounded-full">
                                        {{ $guest->bookings_count }} Stays
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($guest->is_blacklisted)
                                        <span class="text-red-600 dark:text-red-400">BLACKLISTED</span>
                                    @else
                                        <span class="text-green-600 dark:text-green-400">ACTIVE</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('tenant.guests.show', $guest->id) }}" class="text-indigo-600 dark:text-indigo-400 hover:underline">Profile</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-400 dark:text-gray-500 italic">No guests found in the database.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
