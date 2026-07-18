<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Admin CMS' }} - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="h-full bg-slate-50 text-slate-900 antialiased font-sans">
    @php
        $company = $site['companyProfile'] ?? null;
        $settings = $site['settings'] ?? [];
        $brandLogo = data_get($company, 'logo_image') ?: data_get($settings, 'company_logo');
        $brandName = data_get($company, 'company_name', config('app.name'));
        $mediaUrl = fn(?string $path) => app(\App\Services\CmsService::class)->url($path);
    @endphp

    <div x-data="{ sidebar: false }" x-cloak @keydown.escape.window="sidebar = false"
        class="min-h-screen flex flex-col lg:flex-row">

        <div x-show="sidebar" x-transition:enter="transition-opacity ease-linear duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" class="fixed inset-0 z-40 bg-slate-950/40 backdrop-blur-sm lg:hidden"
            @click="sidebar = false" style="display: none;">
        </div>

        <aside @click.away="sidebar = false"
            class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full transform flex-col border-r border-slate-800 bg-slate-900 text-slate-200 transition-transform duration-300 ease-in-out lg:static lg:z-auto lg:flex lg:translate-x-0"
            :class="sidebar ? 'translate-x-0' : 'lg:translate-x-0'">

            <div class="flex h-16 shrink-0 items-center justify-between border-b border-slate-800 px-6 bg-slate-950/40">
                <div class="flex items-center gap-3 overflow-hidden w-full">
                    @php
                        $cleanLogoPath = $brandLogo;
                    @endphp
                    @if ($cleanLogoPath && is_string($cleanLogoPath))
                        <img src="{{ $mediaUrl($cleanLogoPath) }}"
                            class="h-9 w-9 rounded-xl object-cover ring-2 ring-white/10 bg-white p-0.5"
                            alt="{{ $brandName }} logo">
                    @else
                        <div
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-blue-600 text-white font-black text-sm tracking-wide shadow-sm shadow-blue-500/20">
                            {{ substr($brandName, 0, 2) }}
                        </div>
                    @endif
                    <div class="truncate">
                        <div class="text-sm font-bold tracking-wide text-white truncate">{{ $brandName }}</div>
                        <div class="text-[10px] font-bold text-slate-400 tracking-widest uppercase">Admin Panel</div>
                    </div>
                </div>

                <button type="button"
                    class="rounded-lg p-1.5 text-slate-400 transition-colors hover:bg-slate-800 hover:text-white focus:outline-none focus:ring-2 focus:ring-slate-700 lg:hidden"
                    @click="sidebar = false">
                    <span class="sr-only">Close sidebar</span>
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto p-4 text-sm scrollbar-thin">

                @php $isDashActive = request()->routeIs('admin.dashboard'); @endphp
                <a href="{{ route('admin.dashboard') }}"
                    class="group flex items-center gap-3 rounded-xl px-4 py-3 font-medium transition-all duration-200
                    {{ $isDashActive ? 'bg-blue-600 text-white shadow-md shadow-blue-600/10' : 'text-slate-400 hover:bg-slate-800/60 hover:text-white' }}">
                    <svg class="h-5 w-5 shrink-0 transition-colors {{ $isDashActive ? 'text-white' : 'text-slate-400 group-hover:text-white' }}"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z" />
                    </svg>
                    Dashboard
                </a>

                <div class="pt-5 pb-1.5 px-4 text-[10px] font-bold uppercase tracking-widest text-slate-500">CMS
                    Resources</div>

                @foreach (config('cms.resources') as $key => $item)
                    @php
                        $isResourceActive =
                            request()->routeIs('admin.resources.*') && request()->route('resource') === $key;
                    @endphp
                    <a href="{{ route('admin.resources.index', $key) }}"
                        class="group flex items-center gap-3 rounded-xl px-4 py-3 font-medium transition-all duration-200
                        {{ $isResourceActive ? 'bg-blue-600 text-white shadow-md shadow-blue-600/10' : 'text-slate-400 hover:bg-slate-800/60 hover:text-white' }}">

                        <svg class="h-5 w-5 shrink-0 transition-colors {{ $isResourceActive ? 'text-white' : 'text-slate-400 group-hover:text-white' }}"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>

                        <span class="truncate">{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="border-t border-slate-800 p-4 bg-slate-950/30">
                <div class="flex items-center gap-3 px-2 mb-3">
                    <div
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-800 border border-slate-700 text-white font-semibold text-sm">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="truncate">
                        <div class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-slate-400 truncate">{{ auth()->user()->email ?? 'Administrator' }}
                        </div>
                    </div>
                </div>

                <div class="space-y-1">
                    <a href="{{ route('profile.edit') }}"
                        class="flex items-center gap-2 rounded-xl px-4 py-2.5 text-xs font-medium text-slate-400 hover:bg-slate-800 hover:text-white transition-colors">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Profile Settings
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="group flex w-full items-center gap-2 rounded-xl px-4 py-2.5 text-xs font-semibold text-rose-400 hover:bg-rose-500/10 hover:text-rose-300 transition-all duration-150 text-left">
                            <svg class="h-4 w-4 text-rose-400 transition-transform group-hover:translate-x-0.5"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            Log Out
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">

            <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/80 backdrop-blur-md">
                <div class="flex h-16 items-center justify-between px-4 sm:px-6 lg:px-8">

                    <button type="button"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 shadow-sm transition-colors hover:bg-slate-50 lg:hidden"
                        @click="sidebar = true">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <div class="text-right lg:text-left ml-4 lg:ml-0">
                        <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                            {{ $subtitle ?? 'Company Profile Admin' }}</div>
                        <h1 class="text-lg font-bold tracking-tight text-slate-900">{{ $title ?? 'Admin CMS' }}</h1>
                    </div>
                </div>
            </header>

            <main class="flex-1 px-4 py-8 sm:px-6 lg:px-8 max-w-7xl w-full mx-auto">

                @if (session('success'))
                    <div
                        class="mb-6 flex items-center gap-3 rounded-2xl border border-emerald-100 bg-emerald-50/60 p-4 text-emerald-800 shadow-sm backdrop-blur-sm animate-fade-in">
                        <svg class="h-5 w-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-sm font-medium">{{ session('success') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div
                        class="mb-6 rounded-2xl border border-rose-100 bg-rose-50/60 p-4 text-rose-800 shadow-sm backdrop-blur-sm">
                        <div class="flex items-center gap-3 mb-2 text-rose-900 font-semibold">
                            <svg class="h-5 w-5 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <span class="text-sm">Periksa kembali data inputan Anda:</span>
                        </div>
                        <ul class="list-disc pl-8 text-xs font-medium space-y-1 text-rose-700/90">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div
                    class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_4px_20px_-4px_rgba(148,163,184,0.05)] p-6 min-h-[500px]">
                    {{ $slot ?? '' }}
                    @yield('content')
                </div>
            </main>
        </div>
    </div>
</body>

</html>
