<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- EMAIL -->
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input
                id="email"
                class="block mt-1 w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- PASSWORD -->
        <div>
            <x-input-label for="password" value="Password" />
            <x-text-input
                id="password"
                class="block mt-1 w-full"
                type="password"
                name="password"
                required
                autocomplete="current-password"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- REMEMBER -->
        <div class="flex items-center">
            <input
                id="remember_me"
                type="checkbox"
                class="rounded border-gray-300 text-green-700 focus:ring-green-600"
                name="remember"
            >
            <label for="remember_me" class="ms-2 text-sm text-gray-600">
                Remember me
            </label>
        </div>

        <!-- BUTTON -->
        <div class="flex items-center justify-between">
            @if (Route::has('password.request'))
                <a class="text-sm text-gray-500 hover:text-green-700 underline"
                   href="{{ route('password.request') }}">
                    Forgot password?
                </a>
            @endif

            <x-primary-button class="bg-green-700 hover:bg-green-800">
                Log in
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>