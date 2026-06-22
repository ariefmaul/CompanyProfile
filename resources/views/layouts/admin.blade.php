<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Admin CMS' }} - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-900 antialiased">
    @php
        $company = $site['companyProfile'] ?? null;
        $settings = $site['settings'] ?? [];
        $brandLogo = data_get($company, 'logo_image') ?: data_get($settings, 'company_logo');
        $brandName = data_get($company, 'company_name', config('app.name'));
    @endphp
    <div x-data="{ sidebar: false }" class="min-h-screen lg:flex">
        <aside
            class="fixed inset-y-0 left-0 z-40 w-72 -translate-x-full border-r border-slate-200 bg-slate-950 text-white transition lg:translate-x-0 lg:static lg:flex lg:flex-col"
            :class="sidebar ? 'translate-x-0' : '-translate-x-full'">
            <div class="flex h-16 items-center justify-between border-b border-white/10 px-6">
                <div class="flex items-center gap-3">
                    @if ($brandLogo)
                        <img src="{{ asset('storage/' . ltrim($brandLogo, '/')) }}"
                            class="h-9 w-9 rounded-xl object-cover" alt="{{ $brandName }} logo">
                    @endif
                    <div>
                        <div class="text-lg font-semibold">{{ $brandName }}</div>
                        <div class="text-xs text-white/60">Admin Panel</div>
                    </div>
                </div>
                <button class="lg:hidden" @click="sidebar=false">✕</button>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto p-4 text-sm">
                <a href="{{ route('admin.dashboard') }}"
                    class="block rounded-xl px-4 py-3 hover:bg-white/10 {{ request()->routeIs('admin.dashboard') ? 'bg-white/10' : '' }}">Dashboard</a>
                @foreach (config('cms.resources') as $key => $item)
                    <a href="{{ route('admin.resources.index', $key) }}"
                        class="block rounded-xl px-4 py-3 hover:bg-white/10 {{ request()->routeIs('admin.resources.*') && request()->route('resource') === $key ? 'bg-white/10' : '' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="border-t border-white/10 p-4 text-sm">
                <div class="mb-2 text-white/70">{{ auth()->user()->name }}</div>
                <a href="{{ route('profile.edit') }}" class="block rounded-xl px-4 py-2 hover:bg-white/10">Profile
                    Settings</a>
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit"
                        class="w-full rounded-xl bg-rose-500 px-4 py-2 text-left font-medium text-white hover:bg-rose-600">Logout</button>
                </form>
            </div>
        </aside>

        <div class="flex-1 lg:ml-0">
            <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur">
                <div class="flex items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                    <button class="rounded-xl border border-slate-200 bg-white px-3 py-2 lg:hidden"
                        @click="sidebar=true">Menu</button>
                    <div>
                        <div class="text-sm text-slate-500">{{ $subtitle ?? 'Company Profile Admin' }}</div>
                        <h1 class="text-xl font-semibold text-slate-900">{{ $title ?? 'Admin CMS' }}</h1>
                    </div>
                </div>
            </header>

            <main class="px-4 py-6 sm:px-6 lg:px-8">
                @if (session('success'))
                    <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">
                        {{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-rose-800">
                        <ul class="list-disc pl-5 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot ?? '' }}
                @yield('content')
            </main>
        </div>
    </div>
</body>

</html>
