<x-guest-layout>
    <div class="mb-6 space-y-2">
        <h3 class="text-2xl font-extrabold tracking-tight text-slate-900">{{ __('Reset password') }}</h3>
        <p class="text-sm leading-6 text-slate-500">{{ __('Choose a new password for your account.') }}</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="space-y-2">
            <x-input-label for="email" :value="__('Email')" class="text-slate-700" />
            <x-text-input id="email"
                class="block w-full rounded-xl border-slate-300 bg-slate-50/40 px-4 py-3 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="space-y-2">
            <x-input-label for="password" :value="__('Password')" class="text-slate-700" />
            <x-text-input id="password"
                class="block w-full rounded-xl border-slate-300 bg-slate-50/40 px-4 py-3 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="space-y-2">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-slate-700" />

            <x-text-input id="password_confirmation"
                class="block w-full rounded-xl border-slate-300 bg-slate-50/40 px-4 py-3 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                type="password" name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end pt-1">
            <x-primary-button
                class="inline-flex items-center rounded-xl bg-blue-600 px-5 py-2.5 text-xs font-semibold uppercase tracking-widest text-white hover:bg-blue-700 focus:ring-blue-500">
                {{ __('Reset Password') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
