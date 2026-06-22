<x-guest-layout>
    <div class="mb-6 space-y-2">
        <h3 class="text-2xl font-extrabold tracking-tight text-slate-900">{{ __('Confirm password') }}</h3>
        <p class="text-sm leading-6 text-slate-500">
            {{ __('Please confirm your password before continuing to the secure area.') }}
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf

        <div class="space-y-2">
            <x-input-label for="password" :value="__('Password')" class="text-slate-700" />

            <x-text-input id="password"
                class="block w-full rounded-xl border-slate-300 bg-slate-50/40 px-4 py-3 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500"
                type="password" name="password" required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex justify-end pt-1">
            <x-primary-button
                class="inline-flex items-center rounded-xl bg-blue-600 px-5 py-2.5 text-xs font-semibold uppercase tracking-widest text-white hover:bg-blue-700 focus:ring-blue-500">
                {{ __('Confirm') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
