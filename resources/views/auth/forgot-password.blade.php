<x-guest-layout>
    <div class="mb-6 space-y-2">
        <h3 class="text-2xl font-extrabold tracking-tight text-slate-900">{{ __('Forgot password') }}</h3>
        <p class="text-sm leading-6 text-slate-500">
            {{ __('Enter your email and we will send a password reset link.') }}
        </p>
    </div>

    <x-auth-session-status class="mb-4 rounded-xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-emerald-700"
        :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div class="space-y-2">
            <x-input-label for="email" :value="__('Email')" class="text-slate-700" />
            <x-text-input id="email"
                class="block w-full rounded-xl border-slate-300 bg-slate-50/40 px-4 py-3 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end pt-1">
            <x-primary-button
                class="inline-flex items-center rounded-xl bg-blue-600 px-5 py-2.5 text-xs font-semibold uppercase tracking-widest text-white hover:bg-blue-700 focus:ring-blue-500">
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
