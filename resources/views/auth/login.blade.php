<x-guest-layout>
    <div class="mb-6 space-y-2">
        <h3 class="text-2xl font-extrabold tracking-tight text-slate-900">{{ __('Welcome back') }}</h3>
        <p class="text-sm leading-6 text-slate-500">
            {{ __('Sign in to manage company profile content from the admin dashboard.') }}</p>
    </div>

    <x-auth-session-status class="mb-4 rounded-xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-emerald-700"
        :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div class="space-y-2">
            <x-input-label for="email" :value="__('Email')" class="text-slate-700" />
            <x-text-input id="email"
                class="block w-full rounded-xl border-slate-300 bg-slate-50/40 px-4 py-3 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="space-y-2">
            <x-input-label for="password" :value="__('Password')" class="text-slate-700" />

            <x-text-input id="password"
                class="block w-full rounded-xl border-slate-300 bg-slate-50/40 px-4 py-3 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                type="password" name="password" required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between gap-4">
            <label for="remember_me" class="inline-flex items-center gap-2">
                <input id="remember_me" type="checkbox"
                    class="rounded border-slate-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
                <span class="text-sm text-slate-600">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-medium text-blue-600 hover:text-blue-700" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <div class="flex items-center justify-end pt-1">
            <x-primary-button
                class="inline-flex items-center rounded-xl bg-blue-600 px-5 py-2.5 text-xs font-semibold uppercase tracking-widest text-white hover:bg-blue-700 focus:ring-blue-500">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
