@php
    use Illuminate\Support\Str;

    $company = $site['companyProfile'] ?? null;
    $brandLogo = data_get($company, 'logo_image') ?: data_get($site['settings'] ?? [], 'company_logo');
    $mediaUrl = fn(?string $path) => app(\App\Services\CmsService::class)->url($path);
    $links = [
        ['label' => 'Home', 'href' => '/'],
        ['label' => 'About', 'href' => '/about'],
        ['label' => 'History', 'href' => '/company-history'],
        ['label' => 'Vision & Mission', 'href' => '/vision-mission'],
        ['label' => 'Logo Philosophy', 'href' => '/logo-philosophy'],
        ['label' => 'Products', 'href' => '/products'],
        ['label' => 'Services', 'href' => '/services'],
        ['label' => 'Portfolio', 'href' => '/portfolio'],
        ['label' => 'Contact', 'href' => '/contact'],
    ];
@endphp

<nav x-data="nav()" x-cloak
    class="fixed top-0 left-0 right-0 z-[70] border-b border-white/70 bg-white/75 backdrop-blur-xl shadow-[0_1px_0_rgba(10,31,68,0.04)]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3">
        <div class="flex items-center justify-between">
            <a href="/" class="flex items-center gap-3 group"
                aria-label="{{ data_get($company, 'company_name', data_get($company, 'name', config('app.name'))) }}">
                @if ($brandLogo)
                    <img src="{{ $mediaUrl($brandLogo) }}"
                        class="h-11 w-11 rounded-2xl object-cover shadow-[0_12px_25px_rgba(15,76,255,0.24)] transition group-hover:scale-105"
                        alt="{{ data_get($company, 'company_name', config('app.name')) }} logo">
                @else
                    <div
                        class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-[#0A1F44] via-[#0F4CFF] to-[#29B6F6] text-sm font-bold text-white shadow-[0_12px_25px_rgba(15,76,255,0.24)] transition group-hover:scale-105">
                        {{ Str::of(data_get($company, 'company_name', config('app.name')))->substr(0, 2)->upper() }}
                    </div>
                @endif
                <div class="leading-tight">
                    <div class="font-semibold tracking-tight text-[#0A1F44]">
                        {{ data_get($company, 'company_name', data_get($company, 'name', config('app.name'))) }}</div>
                    <div class="text-xs text-[#0A1F44]/65">{{ data_get($company, 'tagline') }}</div>
                </div>
            </a>

            <button
                class="inline-flex items-center justify-center rounded-xl border border-[#29B6F6]/25 bg-white/90 p-2 text-[#0A1F44] lg:hidden"
                @click="open = !open" :aria-expanded="open" aria-label="Toggle navigation">
                <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="open" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <div class="hidden items-center gap-1 text-sm lg:flex">
                @foreach ($links as $l)
                    <a class="rounded-xl px-3 py-2 text-[#0A1F44]/80 transition hover:bg-[#29B6F6]/10 hover:text-[#0F4CFF] {{ request()->is(trim($l['href'], '/')) || request()->path() === trim($l['href'], '/') ? 'bg-[#29B6F6]/10 text-[#0F4CFF]' : '' }}"
                        href="{{ $l['href'] }}">
                        {{ $l['label'] }}
                    </a>
                @endforeach
                <a href="/contact"
                    class="ml-2 inline-flex items-center rounded-xl bg-[#0F4CFF] px-4 py-2 font-semibold text-white shadow-[0_12px_24px_rgba(15,76,255,0.22)] transition hover:bg-[#0A1F44]">
                    Start a Project
                </a>
            </div>
        </div>

        <div x-show="open" x-transition class="pt-3 pb-4 lg:hidden">
            <div class="grid gap-2">
                @foreach ($links as $l)
                    <a class="rounded-2xl border border-[#29B6F6]/20 bg-white px-4 py-3 text-[#0A1F44] transition hover:border-[#29B6F6]/60"
                        href="{{ $l['href'] }}" @click="open=false">
                        {{ $l['label'] }}
                    </a>
                @endforeach
                <a href="/contact" @click="open=false"
                    class="rounded-2xl bg-gradient-to-r from-[#0F4CFF] to-[#29B6F6] px-4 py-3 font-semibold text-white shadow-[0_12px_24px_rgba(15,76,255,0.2)]">
                    Start a Project
                </a>
            </div>
        </div>
    </div>
</nav>
