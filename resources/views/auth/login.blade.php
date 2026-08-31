<x-guest-layout>
    <div class="mb-8 text-center">
        @if(tenancy()->initialized)
            <h2 class="text-3xl font-black text-gray-900 dark:text-white uppercase tracking-tighter">
                {{ tenant('hotel_name') }}
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 font-bold uppercase tracking-widest mt-1">Staff Portal Login</p>
        @else
            <h2 class="text-3xl font-black text-indigo-600 dark:text-indigo-400 uppercase tracking-tighter">
                Multi-Tenant HMS
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 font-bold uppercase tracking-widest mt-1">Super Admin Central</p>
        @endif
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    @if(session('error'))
        <div class="mb-4 p-4 bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400 rounded-2xl text-xs font-bold uppercase">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ url('/login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block font-bold text-xs text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-1">{{ __('Email Address') }}</label>
            <input id="email" class="block w-full bg-gray-50 dark:bg-gray-700 border-gray-200 dark:border-gray-600 rounded-xl py-3 px-4 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 transition-all" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex justify-between items-center mb-1">
                <label for="password" class="block font-bold text-xs text-gray-400 dark:text-gray-500 uppercase tracking-widest">{{ __('Password') }}</label>
                @if (Route::has('password.request'))
                    <a class="text-xs font-bold text-indigo-600 dark:text-indigo-400 hover:underline" href="{{ url('/forgot-password') }}">
                        {{ __('Forgot?') }}
                    </a>
                @endif
            </div>

            <input id="password" class="block w-full bg-gray-50 dark:bg-gray-700 border-gray-200 dark:border-gray-600 rounded-xl py-3 px-4 text-gray-900 dark:text-white focus:ring-2 focus:ring-indigo-500 transition-all"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input id="remember_me" type="checkbox" class="rounded-md border-gray-300 dark:border-gray-600 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:bg-gray-700" name="remember">
            <span class="ms-2 text-sm font-bold text-gray-500 dark:text-gray-400">{{ __('Stay logged in') }}</span>
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full flex justify-center py-4 px-4 border border-transparent rounded-2xl shadow-xl text-sm font-black text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all transform hover:scale-[1.02] active:scale-95 uppercase tracking-widest">
                {{ __('Access Account') }}
            </button>
        </div>
    </form>

    @if(tenancy()->initialized)
        <div class="mt-8 text-center border-t border-gray-100 dark:border-gray-700 pt-6">
            <a href="{{ route('hotel.welcome') }}" class="text-sm font-bold text-gray-400 dark:text-gray-500 hover:text-gray-600 dark:hover:text-gray-300">
                ← Back to {{ tenant('hotel_name') }} Website
            </a>
        </div>
    @else
        <div class="mt-8 text-center border-t border-gray-100 dark:border-gray-700 pt-6">
            <a href="/" class="text-sm font-bold text-gray-400 dark:text-gray-500 hover:text-gray-600 dark:hover:text-gray-300">
                ← Back to Homepage
            </a>
        </div>
    @endif
</x-guest-layout>
