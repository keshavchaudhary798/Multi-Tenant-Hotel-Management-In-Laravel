<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Manage Staff') }} — {{ tenant('hotel_name') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded-2xl text-sm font-bold">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400 rounded-2xl text-sm font-bold">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- Staff List -->
                <div class="lg:col-span-2 bg-white dark:bg-gray-800 overflow-hidden shadow-sm border border-gray-100 dark:border-gray-700 sm:rounded-3xl p-8">
                    <h3 class="text-xl font-black text-gray-900 dark:text-white mb-6">Staff Accounts</h3>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-700">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Role</th>
                                    <th class="px-6 py-3 text-right text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50 dark:divide-gray-700/50">
                                @forelse($staff as $member)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 dark:text-white">{{ $member->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $member->email }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @php
                                                $roleColors = [
                                                    'Admin'        => 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-400',
                                                    'Receptionist' => 'bg-blue-100 text-blue-700 dark:bg-blue-900/50 dark:text-blue-400',
                                                    'Housekeeping' => 'bg-green-100 text-green-700 dark:bg-green-900/50 dark:text-green-400',
                                                    'Staff'        => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-900/50 dark:text-yellow-400',
                                                ];
                                            @endphp
                                            <span class="px-3 py-1 text-xs font-bold rounded-full {{ $roleColors[$member->role] ?? 'bg-gray-100 text-gray-700' }}">
                                                {{ $member->role }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm space-x-2">
                                            <!-- Reset Password Button -->
                                            <button onclick="document.getElementById('reset-{{ $member->id }}').classList.toggle('hidden')" class="text-indigo-600 dark:text-indigo-400 hover:underline font-bold text-xs">Reset Password</button>

                                            @if($member->id !== auth()->id())
                                                <!-- Delete -->
                                                <form action="{{ route('tenant.staff.destroy', $member->id) }}" method="POST" class="inline" onsubmit="return confirm('Remove {{ $member->name }} from this hotel?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="text-red-600 dark:text-red-400 hover:underline font-bold text-xs">Remove</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>

                                    <!-- Inline Reset Password Form (hidden by default) -->
                                    <tr id="reset-{{ $member->id }}" class="hidden">
                                        <td colspan="4" class="px-6 py-4 bg-gray-50 dark:bg-gray-700/30">
                                            <form action="{{ route('tenant.staff.reset-password', $member->id) }}" method="POST" class="flex items-end gap-4 flex-wrap">
                                                @csrf
                                                <div class="flex-1 min-w-[180px]">
                                                    <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 mb-1">New Password for {{ $member->name }}</label>
                                                    <input type="password" name="password" required minlength="8" placeholder="Min 8 characters" class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm focus:ring-indigo-500">
                                                </div>
                                                <div class="flex-1 min-w-[180px]">
                                                    <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 mb-1">Confirm</label>
                                                    <input type="password" name="password_confirmation" required minlength="8" class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white text-sm focus:ring-indigo-500">
                                                </div>
                                                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-xs font-bold rounded-xl hover:bg-indigo-700 whitespace-nowrap">Save Password</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-400 dark:text-gray-500 italic">
                                            No staff accounts yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Add Staff Form -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm border border-gray-100 dark:border-gray-700 sm:rounded-3xl p-8 h-fit">
                    <h3 class="text-xl font-black text-gray-900 dark:text-white mb-6">Add New Staff</h3>

                    <form method="POST" action="{{ route('tenant.staff.store') }}" class="space-y-5">
                        @csrf

                        <div>
                            <label class="block font-bold text-sm text-gray-700 dark:text-gray-300">Full Name</label>
                            <input type="text" name="name" required class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-xl shadow-sm focus:ring-indigo-500" value="{{ old('name') }}">
                            @error('name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block font-bold text-sm text-gray-700 dark:text-gray-300">Email</label>
                            <input type="email" name="email" required class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-xl shadow-sm focus:ring-indigo-500" value="{{ old('email') }}">
                            @error('email')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block font-bold text-sm text-gray-700 dark:text-gray-300">Password</label>
                            <input type="password" name="password" required minlength="8" class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-xl shadow-sm focus:ring-indigo-500" placeholder="Min 8 characters">
                            @error('password')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label class="block font-bold text-sm text-gray-700 dark:text-gray-300">Confirm Password</label>
                            <input type="password" name="password_confirmation" required minlength="8" class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-xl shadow-sm focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block font-bold text-sm text-gray-700 dark:text-gray-300">Role</label>
                            <select name="role" class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-xl shadow-sm focus:ring-indigo-500">
                                <option value="Receptionist">Receptionist</option>
                                <option value="Housekeeping">Housekeeping</option>
                                <option value="Staff">General Staff</option>
                                <option value="Admin">Admin</option>
                            </select>
                            @error('role')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                        </div>

                        <button type="submit" class="w-full px-4 py-3 bg-indigo-600 border border-transparent rounded-xl font-bold text-sm text-white hover:bg-indigo-700 transition shadow-sm">
                            Add Staff Member
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
