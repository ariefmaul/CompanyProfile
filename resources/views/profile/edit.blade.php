@php
    $title = __('Profile Settings');
    $subtitle = __('Manage your account information, password, and account deletion settings.');
@endphp

@extends('layouts.admin')

@section('content')
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between animate-fade-in">
        <div>
            <h2 class="text-2xl font-extrabold tracking-tight text-slate-900">{{ __('Profile Settings') }}</h2>
            <p class="text-sm text-slate-500 mt-1">
                {{ __('Kelola data akun Anda langsung dari panel admin dengan tampilan yang konsisten.') }}
            </p>
        </div>

        <a href="{{ route('admin.dashboard') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:border-blue-500 hover:text-blue-600 hover:bg-blue-50/20 transition-all duration-150">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            {{ __('Back to Dashboard') }}
        </a>
    </div>

    <div class="grid gap-6">
        <div
            class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[0_4px_20px_-4px_rgba(148,163,184,0.06)]">
            <div class="border-b border-slate-200 bg-slate-50/70 px-6 py-4">
                <h3 class="text-base font-bold text-slate-900">{{ __('Profile Information') }}</h3>
                <p class="mt-1 text-sm text-slate-500">{{ __('Update your account name and email address.') }}</p>
            </div>
            <div class="p-6">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div
            class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[0_4px_20px_-4px_rgba(148,163,184,0.06)]">
            <div class="border-b border-slate-200 bg-slate-50/70 px-6 py-4">
                <h3 class="text-base font-bold text-slate-900">{{ __('Update Password') }}</h3>
                <p class="mt-1 text-sm text-slate-500">{{ __('Gunakan password yang kuat untuk menjaga keamanan akun.') }}
                </p>
            </div>
            <div class="p-6">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div
            class="overflow-hidden rounded-2xl border border-rose-100 bg-white shadow-[0_4px_20px_-4px_rgba(148,163,184,0.06)]">
            <div class="border-b border-rose-100 bg-rose-50/70 px-6 py-4">
                <h3 class="text-base font-bold text-rose-700">{{ __('Delete Account') }}</h3>
                <p class="mt-1 text-sm text-rose-500">
                    {{ __('Tindakan ini akan menghapus akun dan seluruh datanya secara permanen.') }}</p>
            </div>
            <div class="p-6">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
@endsection
