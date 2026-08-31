<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center text-gray-800 dark:text-gray-200">
            <h2 class="font-semibold text-2xl leading-tight">
                {{ __('Manage Staff') }}: {{ $tenant->hotel_name }}
            </h2>
            <a href="{{ route('central.staff.index') }}" class="text-indigo-600 dark:text-indigo-400 hover:underline font-bold text-sm">← Back to List</a>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Staff List -->
                <div class="lg:col-span-2 bg-white dark:bg-gray-800 overflow-hidden shadow-sm border border-gray-100 dark:border-gray-700 sm:rounded-3xl p-8">
                    <h3 class="text-xl font-black text-gray-900 dark:text-white mb-6">Current Staff</h3>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-100 dark:divide-gray-700">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider">Role</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50 dark:divide-gray-700/50">
                                @foreach($users as $user)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900 dark:text-white">{{ $user->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">{{ $user->email }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-3 py-1 text-xs font-bold rounded-full {{ $user->role === 'Admin' ? 'bg-indigo-100 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-400' : 'bg-green-100 text-green-700 dark:bg-green-900/50 dark:text-green-400' }}">
                                                {{ $user->role }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Add Staff Form -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm border border-gray-100 dark:border-gray-700 sm:rounded-3xl p-8 h-fit">
                    <h3 class="text-xl font-black text-gray-900 dark:text-white mb-6">Add New Staff</h3>
                    
                    @if(session('success'))
                        <div class="mb-6 p-4 bg-green-50 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded-2xl text-sm font-bold">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('central.staff.store', $tenant->id) }}" class="space-y-5">
                        @csrf
                        <div>
                            <label for="name" class="block font-bold text-sm text-gray-700 dark:text-gray-300">{{ __('Full Name') }}</label>
                            <input id="name" class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" type="text" name="name" required />
                        </div>

                        <div>
                            <label for="email" class="block font-bold text-sm text-gray-700 dark:text-gray-300">{{ __('Email Address') }}</label>
                            <input id="email" class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" type="email" name="email" required />
                        </div>

                        <div>
                            <label for="password" class="block font-bold text-sm text-gray-700 dark:text-gray-300">{{ __('Temporary Password') }}</label>
                            <input id="password" class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm" type="password" name="password" required />
                        </div>

                        <div>
                            <label for="role" class="block font-bold text-sm text-gray-700 dark:text-gray-300">{{ __('Role') }}</label>
                            <select name="role" id="role" class="block mt-1 w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500 rounded-xl shadow-sm">
                                <option value="Receptionist">Receptionist</option>
                                <option value="Housekeeping">Housekeeping</option>
                                <option value="Admin">Admin</option>
                            </select>
                        </div>

                        <div class="pt-2">
                            <button class="w-full inline-flex items-center justify-center px-4 py-3 bg-indigo-600 border border-transparent rounded-xl font-bold text-sm text-white hover:bg-indigo-700 transition duration-150">
                                {{ __('Add Staff Member') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
