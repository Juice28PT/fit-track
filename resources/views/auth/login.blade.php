<x-guest-layout>
    <!-- Cabeçalho do Login -->
    <div class="mb-6 text-center">
        <p class="text-xs font-bold uppercase tracking-widest ft-guest-accent mb-1">
            Performance &amp; Nutrition
        </p>
        <h1 class="text-2xl font-extrabold uppercase tracking-wider ft-guest-title">
            FitTrack Login
        </h1>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="ft-login-form">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="ft-guest-title" />
            <x-text-input id="email" class="block mt-1 w-full rounded-xl" type="email" name="email"
                :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" class="ft-guest-title" />

            <x-text-input id="password" class="block mt-1 w-full rounded-xl" type="password" name="password" required
                autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded ft-login-checkbox" name="remember">
                <span class="ms-2 text-sm ft-guest-muted">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-6">
            @if (Route::has('password.request'))
                <a class="underline text-sm ft-guest-muted hover:opacity-80 rounded-md focus:outline-none"
                    href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3 ft-login-btn">
                {{ __('Log in') }}
            </x-primary-button>


        </div>
    </form>

    <p class="mt-5 pt-4 border-[var(--ft-border)] text-center text-xs ft-guest-muted">
        {{ __("Don't have an account?") }}
        <a href="{{ route('register') }}" class="ms-1 font-bold underline whitespace-nowrap ft-guest-accent">
            {{ __('Register') }}
        </a>
    </p>

    <style>
        .ft-login-form input[type="email"],
        .ft-login-form input[type="password"] {
            background-color: var(--ft-bg-soft) !important;
            border: 1px solid var(--ft-border) !important;
            color: var(--ft-text-main) !important;
            transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }

        .ft-login-form input[type="email"]:focus,
        .ft-login-form input[type="password"]:focus {
            border-color: var(--ft-accent-meals) !important;
            box-shadow: 0 0 0 1px var(--ft-accent-meals) !important;
            outline: none !important;
        }

        .ft-login-checkbox {
            background-color: var(--ft-bg-soft) !important;
            border-color: var(--ft-border) !important;
            color: var(--ft-accent-meals) !important;
        }

        .ft-login-btn {
            background-color: var(--ft-accent-meals) !important;
            color: var(--ft-btn-text) !important;
            font-weight: 800 !important;
            letter-spacing: 0.05em;
        }
    </style>
</x-guest-layout>