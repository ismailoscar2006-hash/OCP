<x-guest-layout>
    <div class="mb-8">
        <h1 class="auth-heading font-display">{{ __('Log in') }}</h1>
        <p class="auth-sub">AirSafi — accès sécurisé à la console de monitoring.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="flex items-center gap-2">
            <input id="remember_me" type="checkbox" class="rounded border-slate-600 bg-slate-900 text-teal-500 shadow-sm focus:ring-teal-500/40" name="remember">
            <label for="remember_me" class="text-sm text-slate-400">{{ __('Remember me') }}</label>
        </div>

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            @if (Route::has('password.request'))
                <a class="link-subtle order-2 sm:order-1" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="order-1 w-full sm:order-2 sm:w-auto">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
