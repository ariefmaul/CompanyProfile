<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="h-full font-sans antialiased text-slate-900">
    @php
        $siteData = $site ?? [];
        $company = $siteData['companyProfile'] ?? null;
        $settings = $siteData['settings'] ?? [];
        $brandLogo = data_get($company, 'logo_image') ?: data_get($settings, 'company_logo');
        $brandName = data_get($company, 'company_name', config('app.name'));
        $mediaUrl = fn(?string $path) => app(\App\Services\CmsService::class)->url($path);
    @endphp

    <div class="min-h-screen lg:grid lg:grid-cols-[1.05fr_0.95fr]">
        <aside
            class="hidden lg:flex flex-col justify-between border-r border-slate-800 bg-slate-900 px-10 py-10 text-slate-100">
            <div class="flex items-center gap-3 overflow-hidden">
                @if ($brandLogo)
                    <img src="{{ $mediaUrl($brandLogo) }}"
                        class="h-11 w-11 rounded-xl object-cover ring-2 ring-white/10" alt="{{ $brandName }} logo">
                @else
                    <div
                        class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-600 text-sm font-bold text-white">
                        {{ substr($brandName, 0, 2) }}
                    </div>
                @endif
                <div class="truncate">
                    <div class="text-base font-bold tracking-wide text-white truncate">{{ $brandName }}</div>
                    <div class="text-[11px] font-semibold uppercase tracking-[0.28em] text-slate-400">Admin Access</div>
                </div>
            </div>

            <div class="max-w-md space-y-5">
                <span
                    class="inline-flex items-center rounded-full border border-blue-500/20 bg-blue-500/10 px-3 py-1 text-xs font-semibold uppercase tracking-[0.28em] text-blue-200">
                    Secure Sign In
                </span>
                <h1 class="text-4xl font-extrabold leading-tight tracking-tight text-white">
                    Manage your company profile from one polished dashboard.
                </h1>
                <p class="text-sm leading-6 text-slate-300">
                    Update company information, media, SEO, services, products, and more with the same visual language
                    used in the admin panel.
                </p>

                <div class="grid gap-3 pt-2 text-sm text-slate-300">
                    <div class="flex items-start gap-3 rounded-2xl border border-slate-800 bg-slate-950/40 p-4">
                        <span class="mt-0.5 h-2.5 w-2.5 rounded-full bg-blue-500"></span>
                        <p>Role-based access for super admin and content admin.</p>
                    </div>
                    <div class="flex items-start gap-3 rounded-2xl border border-slate-800 bg-slate-950/40 p-4">
                        <span class="mt-0.5 h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                        <p>CMS resources, media uploads, and SEO settings in one place.</p>
                    </div>
                </div>
            </div>

            <div class="text-xs font-medium tracking-wide text-slate-500">
                Built with Laravel 13, Tailwind CSS, Alpine.js, and Vite.
            </div>
        </aside>

        <main class="flex min-h-screen items-center justify-center px-4 py-10 sm:px-6 lg:px-10">
            <div class="w-full max-w-lg">
                <div class="mb-6 flex items-center justify-center lg:hidden">
                    <div class="flex items-center gap-3">
                        @if ($brandLogo)
                            <img src="{{ $mediaUrl($brandLogo) }}"
                                class="h-10 w-10 rounded-xl object-cover ring-2 ring-slate-200"
                                alt="{{ $brandName }} logo">
                        @else
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-sm font-bold text-white">
                                {{ substr($brandName, 0, 2) }}
                            </div>
                        @endif
                        <div>
                            <div class="text-sm font-bold tracking-wide text-slate-900">{{ $brandName }}</div>
                            <div class="text-[11px] font-semibold uppercase tracking-[0.28em] text-slate-500">Admin
                                Access</div>
                        </div>
                    </div>
                </div>

                <div
                    class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-[0_4px_20px_-4px_rgba(148,163,184,0.08)]">
                    <div class="border-b border-slate-200 bg-slate-50/70 px-6 py-5 sm:px-8">
                        <div class="flex items-center gap-3">
                            <div
                                class="flex h-11 w-11 items-center justify-center rounded-2xl bg-blue-600 text-white shadow-sm shadow-blue-600/20">
                                @if ($brandLogo)
                                    <img src="{{ $mediaUrl($brandLogo) }}"
                                        class="h-10 w-10 rounded-xl object-cover ring-2 ring-slate-200"
                                        alt="{{ $brandName }} logo">
                                @else
                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-sm font-bold text-white">
                                        {{ substr($brandName, 0, 2) }}
                                    </div>
                                @endif
                            </div>
                            <div>
                                <div class="text-[11px] font-bold uppercase tracking-[0.32em] text-slate-400">
                                    Authentication</div>
                                <h2 class="text-xl font-extrabold tracking-tight text-slate-900">
                                    {{ config('app.name', 'Laravel') }}</h2>
                            </div>
                        </div>
                    </div>

                    <div class="px-6 py-6 sm:px-8 sm:py-8">
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>

</html>
