<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center text-gray-800 dark:text-gray-200">
            <h2 class="font-semibold text-2xl leading-tight">
                {{ __('Hotel Management - Central Admin') }}
            </h2>
            <a href="{{ route('central.tenants.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition duration-150">
                + Create New Hotel
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-3xl border border-gray-100 dark:border-gray-700 p-8">
                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-50 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded-2xl font-bold text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-700 uppercase text-xs font-bold">
                        <thead>
                            <tr>
                                <th class="px-6 py-4 text-left text-gray-400 dark:text-gray-500 tracking-wider">Hotel Name</th>
                                <th class="px-6 py-4 text-left text-gray-400 dark:text-gray-500 tracking-wider">ID</th>
                                <th class="px-6 py-4 text-left text-gray-400 dark:text-gray-500 tracking-wider">Email</th>
                                <th class="px-6 py-4 text-left text-gray-400 dark:text-gray-500 tracking-wider">Domain</th>
                                <th class="px-6 py-4 text-left text-gray-400 dark:text-gray-500 tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 dark:divide-gray-700/50">
                            @forelse($tenants as $tenant)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                    <td class="px-6 py-5 whitespace-nowrap">
                                        <div class="text-sm font-black text-gray-900 dark:text-white">{{ $tenant->hotel_name }}</div>
                                    </td>
                                    <td class="px-6 py-5 whitespace-nowrap">
                                        <div class="text-sm text-gray-500 dark:text-gray-400 tracking-normal">{{ $tenant->id }}</div>
                                    </td>
                                    <td class="px-6 py-5 whitespace-nowrap">
                                        <div class="text-sm text-gray-500 dark:text-gray-400 tracking-normal">{{ $tenant->email }}</div>
                                    </td>
                                    <td class="px-6 py-5 whitespace-nowrap">
                                        @foreach($tenant->domains as $domain)
                                            <a href="http://{{ $domain->domain }}:8000" target="_blank" class="text-sm text-indigo-600 dark:text-indigo-400 hover:underline font-bold tracking-normal">
                                                {{ $domain->domain }}
                                            </a>
                                        @endforeach
                                    </td>
                                    <td class="px-6 py-5 whitespace-nowrap text-sm font-bold flex space-x-4 items-center">
                                        <a href="{{ route('central.tenants.impersonate', $tenant->id) }}" class="inline-flex items-center px-3 py-1 bg-green-500 hover:bg-green-600 text-white rounded-lg text-[10px] transition-all transform hover:scale-105">
                                            Enter Dashboard
                                        </a>
                                        <a href="{{ route('central.tenants.edit', $tenant->id) }}" class="text-indigo-600 dark:text-indigo-400 hover:underline transition-colors">Edit</a>
                                        
                                        <form method="POST" action="{{ route('central.tenants.destroy', $tenant->id) }}" onsubmit="return confirm('Delete this hotel?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 dark:text-red-400 hover:underline bg-transparent border-none p-0 cursor-pointer transition-colors font-bold uppercase text-xs">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-gray-400 dark:text-gray-500 italic">No hotels found. Create your first tenant!</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
