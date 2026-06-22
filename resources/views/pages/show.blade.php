@php
    use Illuminate\Support\Str;

    $company = $site['companyProfile'] ?? null;
    $contact = $site['contact'] ?? null;
    $settings = $site['settings'] ?? [];
    $brandLogo = data_get($company, 'logo_image') ?: data_get($settings, 'company_logo');
    $mediaUrl = fn(?string $path) => app(\App\Services\CmsService::class)->url($path);
    $visions = $site['visions'] ?? collect();
    $missions = $site['missions'] ?? collect();
    $histories = $site['histories'] ?? collect();
    $logoPhilosophies = $site['logoPhilosophies'] ?? collect();
    $products = $site['products'] ?? collect();
    $services = $site['services'] ?? collect();
    $portfolios = $site['portfolios'] ?? collect();
    $teamMembers = $site['teamMembers'] ?? collect();
    $testimonials = $site['testimonials'] ?? collect();

    $pageTitle = match ($pageKey) {
        'about' => 'About',
        'company-history' => 'History',
        'vision-mission' => 'Vision & Mission',
        'logo-philosophy' => 'Logo Philosophy',
        'products' => 'Products',
        'services' => 'Services',
        'portfolio' => 'Portfolio',
        'contact' => 'Contact',
        default => data_get($company, 'company_name', data_get($company, 'name', config('app.name'))),
    };
@endphp

@extends('layouts.site')

@section('content')
    @if ($pageKey === 'home')
        <!-- HERO SECTION -->
        <section class="bg-gradient-to-b from-sky-50/70 via-sky-50/20 to-white py-20 lg:py-28">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <div class="grid gap-12 lg:grid-cols-12 lg:items-center">
                    <div class="lg:col-span-7 text-center lg:text-left">
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-blue-600">
                            {{ data_get($company, 'tagline', '') }}
                        </p>
                        <h1
                            class="mt-4 text-4xl font-extrabold tracking-tight text-slate-950 sm:text-5xl lg:text-6xl leading-tight">
                            {{ data_get($company, 'company_name', data_get($company, 'name', config('app.name'))) }}
                        </h1>
                        <p class="mt-6 max-w-2xl mx-auto lg:mx-0 text-base sm:text-lg leading-relaxed text-slate-600">
                            {{ data_get($company, 'about_company', data_get($company, 'description', '')) }}
                        </p>
                        <div class="mt-10 flex flex-wrap justify-center lg:justify-start gap-4">
                            <a href="{{ route('contact') }}"
                                class="rounded-xl bg-blue-600 px-6 py-3.5 font-semibold text-white shadow-md shadow-blue-500/10 transition-all hover:bg-blue-700 hover:shadow-lg hover:shadow-blue-500/20">Contact
                                Us</a>
                            <a href="{{ route('products') }}"
                                class="rounded-xl border border-slate-200 bg-white px-6 py-3.5 font-semibold text-slate-700 shadow-sm transition-all hover:border-blue-500 hover:text-blue-600">View
                                Products</a>
                        </div>
                    </div>

                    <div class="lg:col-span-5">
                        <div
                            class="rounded-[2.5rem] border border-slate-100 bg-white p-8 shadow-[0_8px_30px_rgb(0,0,0,0.04)] md:p-10">
                            @if ($brandLogo)
                                <div class="flex justify-center lg:justify-start">
                                    <img src="{{ $mediaUrl($brandLogo) }}"
                                        class="mb-8 h-20 w-auto object-contain rounded-2xl"
                                        alt="{{ data_get($company, 'company_name', config('app.name')) }} logo">
                                </div>
                            @endif
                            <div class="grid grid-cols-2 gap-4 text-xs font-bold uppercase tracking-wider text-slate-500">
                                <div class="rounded-2xl bg-slate-50/80 p-5 border border-slate-100/50 flex flex-col gap-1">
                                    <span class="text-2xl font-extrabold text-slate-900">{{ $products->count() }}</span>
                                    Products
                                </div>
                                <div class="rounded-2xl bg-slate-50/80 p-5 border border-slate-100/50 flex flex-col gap-1">
                                    <span class="text-2xl font-extrabold text-slate-900">{{ $services->count() }}</span>
                                    Services
                                </div>
                                <div class="rounded-2xl bg-slate-50/80 p-5 border border-slate-100/50 flex flex-col gap-1">
                                    <span class="text-2xl font-extrabold text-slate-900">{{ $portfolios->count() }}</span>
                                    Portfolios
                                </div>
                                <div class="rounded-2xl bg-slate-50/80 p-5 border border-slate-100/50 flex flex-col gap-1">
                                    <span class="text-2xl font-extrabold text-slate-900">{{ $teamMembers->count() }}</span>
                                    Experts
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- TEAM MEMBERS SECTION -->
        @if ($teamMembers->count())
            <section class="py-20 bg-slate-50/50 border-y border-slate-100">
                <div class="mx-auto max-w-6xl px-4 sm:px-6">
                    <div class="max-w-2xl mb-12">
                        <h2 class="text-xs font-bold tracking-widest text-blue-600 uppercase mb-2">Our Brains</h2>
                        <h3 class="text-3xl font-extrabold tracking-tight text-slate-900">Creative Team Members</h3>
                    </div>
                    <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-4">
                        @foreach ($teamMembers as $member)
                            <article
                                class="group rounded-2xl border border-slate-100 bg-white p-5 shadow-sm transition-all duration-300 hover:shadow-md hover:-translate-y-1">
                                @if ($member->photo_path)
                                    <div class="overflow-hidden rounded-xl bg-slate-100 aspect-[4/5]">
                                        <img src="{{ $mediaUrl($member->photo_path) }}"
                                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                            alt="{{ $member->name }}">
                                    </div>
                                @endif
                                <h4 class="mt-4 text-base font-bold text-slate-900">{{ $member->name }}</h4>
                                <p class="text-xs font-semibold text-blue-600 tracking-wide mt-0.5">{{ $member->position }}
                                </p>
                                <p class="mt-3 text-sm leading-relaxed text-slate-500 font-normal line-clamp-3">
                                    {{ $member->bio }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!-- TESTIMONIALS SECTION -->
        @if ($testimonials->count())
            <section class="py-20">
                <div class="mx-auto max-w-6xl px-4 sm:px-6">
                    <div class="max-w-2xl mb-12">
                        <h2 class="text-xs font-bold tracking-widest text-blue-600 uppercase mb-2">Reviews</h2>
                        <h3 class="text-3xl font-extrabold tracking-tight text-slate-900">What Our Clients Say</h3>
                    </div>
                    <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($testimonials as $testimonial)
                            <article
                                class="flex flex-col justify-between rounded-2xl border border-slate-200/60 bg-white p-6 shadow-sm transition-all duration-300 hover:shadow-md">
                                <div>
                                    <div class="flex items-center gap-3.5">
                                        @if ($testimonial->photo_path)
                                            <img src="{{ $mediaUrl($testimonial->photo_path) }}"
                                                class="h-11 w-11 rounded-full object-cover ring-2 ring-slate-100"
                                                alt="{{ $testimonial->client_name }}">
                                        @endif
                                        <div>
                                            <h4 class="font-bold text-slate-900 text-sm">{{ $testimonial->client_name }}
                                            </h4>
                                            <p class="text-xs text-slate-400 font-medium">{{ $testimonial->company }}</p>
                                        </div>
                                    </div>
                                    <p class="mt-5 text-sm leading-relaxed text-slate-600 italic">
                                        "{{ $testimonial->review }}"</p>
                                </div>
                                <div
                                    class="mt-6 flex items-center justify-between border-t border-slate-50 pt-4 text-xs font-semibold text-amber-500">
                                    <div class="flex items-center gap-1">
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                            <path
                                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                        <span>{{ $testimonial->rating }}.0 / 5.0</span>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!-- PRODUCTS SECTION -->
        @if ($products->count())
            <section class="py-20 bg-slate-50/50 border-t border-slate-100">
                <div class="mx-auto max-w-6xl px-4 sm:px-6">
                    <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
                        <div class="max-w-2xl">
                            <h2 class="text-xs font-bold tracking-widest text-blue-600 uppercase mb-2">Our Innovation</h2>
                            <h3 class="text-3xl font-extrabold tracking-tight text-slate-900">Featured Products</h3>
                        </div>
                        <a href="{{ route('products') }}"
                            class="text-sm font-bold text-blue-600 hover:text-blue-700 flex items-center gap-1 group">
                            Browse All Products
                            <svg class="w-4 h-4 transition-transform group-hover:translate-x-0.5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                    <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($products as $product)
                            <article
                                class="group rounded-2xl border border-slate-200/60 bg-white p-5 shadow-sm transition-all duration-300 hover:shadow-md hover:-translate-y-1">
                                @php
                                    $productImage =
                                        $product->thumbnail_path ??
                                        ($product->image_path ?? ($product->photo_path ?? null));
                                @endphp
                                @if ($productImage)
                                    <div
                                        class="overflow-hidden rounded-xl bg-slate-50 aspect-video mb-5 border border-slate-100">
                                        <img src="{{ $mediaUrl($productImage) }}"
                                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-102"
                                            alt="{{ $product->name }}">
                                    </div>
                                @endif
                                <h4
                                    class="text-lg font-bold text-slate-950 group-hover:text-blue-600 transition-colors duration-200">
                                    {{ $product->name }}</h4>
                                <p class="mt-2 text-sm leading-relaxed text-slate-500 line-clamp-3">
                                    {{ $product->short_description ?? ($product->full_description ?? $product->description) }}
                                </p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    @elseif ($pageKey === 'about')
        <!-- ABOUT PAGE -->
        <section class="py-20 lg:py-28">
            <div class="mx-auto max-w-3xl px-4 sm:px-6">
                <h2 class="text-xs font-bold tracking-widest text-blue-600 uppercase mb-2">Company Overview</h2>
                <h1 class="text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">
                    About {{ data_get($company, 'company_name', data_get($company, 'name', config('app.name'))) }}
                </h1>
                <div class="mt-8 text-base leading-relaxed text-slate-600 font-normal prose prose-slate max-w-none">
                    {{ data_get($company, 'about_company', data_get($company, 'description', '')) }}
                </div>
            </div>
        </section>
    @elseif ($pageKey === 'company-history')
        <!-- HISTORY PAGE -->
        <section class="py-20 bg-slate-50/40">
            <div class="mx-auto max-w-4xl px-4 sm:px-6">
                <div class="text-center max-w-2xl mx-auto mb-16">
                    <h2 class="text-xs font-bold tracking-widest text-blue-600 uppercase mb-2">Our Journey</h2>
                    <h1 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Company History</h1>
                </div>
                <div class="relative border-l border-slate-200 ml-4 md:ml-32 space-y-12">
                    @foreach ($histories as $history)
                        <article class="relative pl-8 group">
                            <!-- Timeline Indicator dot -->
                            <div
                                class="absolute -left-[9px] top-1.5 h-4 w-4 rounded-full border-4 border-white bg-blue-600 shadow-sm transition-transform duration-300 group-hover:scale-125">
                            </div>

                            <!-- Year Placement -->
                            <div
                                class="md:absolute md:-left-36 md:top-0 text-lg font-black text-blue-600 tracking-tight mb-2 md:mb-0 w-24 text-left md:text-right">
                                {{ $history->year }}
                            </div>

                            <div
                                class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm transition-all duration-300 hover:shadow-md">
                                <h3 class="text-lg font-bold text-slate-900">{{ $history->title }}</h3>
                                <p class="mt-2 text-sm leading-relaxed text-slate-500 font-normal whitespace-pre-line">
                                    {{ $history->description ?? $history->content }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @elseif ($pageKey === 'vision-mission')
        <!-- VISION MISSION PAGE -->
        <section class="py-20">
            <div class="mx-auto max-w-5xl px-4 sm:px-6">
                <div class="text-center max-w-2xl mx-auto mb-16">
                    <h2 class="text-xs font-bold tracking-widest text-blue-600 uppercase mb-2">Our Core</h2>
                    <h1 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Vision & Mission</h1>
                </div>
                <div class="grid gap-8 lg:grid-cols-2 items-start">
                    <div class="rounded-2xl border border-slate-200/70 bg-white p-8 shadow-sm">
                        <div class="flex items-center gap-3 text-blue-600 mb-5">
                            <span
                                class="p-2 bg-blue-50 rounded-xl font-bold text-sm tracking-wider uppercase">Vision</span>
                        </div>
                        <p class="text-base leading-relaxed text-slate-600 font-medium">
                            {{ optional($visions->first())->vision ?? optional($visions->first())->content }}
                        </p>
                    </div>

                    <div class="rounded-2xl border border-slate-200/70 bg-white p-8 shadow-sm">
                        <div class="flex items-center gap-3 text-blue-600 mb-5">
                            <span
                                class="p-2 bg-blue-50 rounded-xl font-bold text-sm tracking-wider uppercase">Missions</span>
                        </div>
                        <ul class="list-none space-y-4 text-sm sm:text-base text-slate-600 font-normal">
                            @foreach ($missions as $index => $mission)
                                <li class="flex gap-3 items-start">
                                    <span
                                        class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-50 text-xs font-bold text-blue-600 mt-0.5">
                                        {{ $index + 1 }}
                                    </span>
                                    <span class="leading-relaxed">{{ $mission->mission ?? $mission->content }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </section>
    @elseif ($pageKey === 'logo-philosophy')
        <!-- LOGO PHILOSOPHY PAGE (PERFECTED AS IMAGE_546548.PNG) -->
        <section class="py-20 bg-slate-50/60">
            <div class="mx-auto max-w-5xl px-4 sm:px-6">

                <div class="max-w-3xl mb-16 text-center md:text-left">
                    <h2 class="text-xs font-bold tracking-widest text-blue-600 uppercase mb-2">Brand Identity</h2>
                    <h1 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Logo Philosophy</h1>
                    <div class="mt-2 h-1 w-12 bg-blue-600 rounded-full hidden md:block"></div>
                    <p class="mt-4 text-base leading-relaxed text-slate-500">Nilai, makna, dan cerita di balik setiap
                        elemen visual yang membentuk identitas kami.</p>
                </div>

                <div class="space-y-12">
                    @foreach ($logoPhilosophies as $item)
                        <article
                            class="group grid gap-8 md:grid-cols-12 overflow-hidden rounded-3xl border border-slate-100 bg-white p-6 md:p-8 shadow-[0_4px_20px_-4px_rgba(148,163,184,0.12)] transition-all duration-300 hover:shadow-[0_10px_30px_-5px_rgba(148,163,184,0.2)] hover:-translate-y-1">

                            <div
                                class="relative flex aspect-square md:col-span-5 items-center justify-center rounded-2xl bg-white p-6 border border-slate-100 shadow-sm overflow-hidden min-h-[280px]">
                                <div
                                    class="absolute inset-0 bg-gradient-to-tr from-blue-50/30 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                                </div>
                                @if ($item->logo_image)
                                    <img src="{{ $mediaUrl($item->logo_image) }}"
                                        class="relative z-10 max-h-[85%] max-w-[85%] object-contain transition-transform duration-500 group-hover:scale-105"
                                        alt="{{ $item->philosophy_title }}">
                                @else
                                    <div class="relative z-10 flex flex-col items-center gap-2 text-sm text-slate-400">
                                        <svg class="w-10 h-10 stroke-1 text-slate-300" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                        </svg>
                                        <span>Logo tidak tersedia</span>
                                    </div>
                                @endif
                            </div>

                            <div class="flex flex-col justify-center md:col-span-7 md:pl-2">
                                <h3
                                    class="text-xl md:text-2xl font-bold tracking-tight text-slate-800 group-hover:text-blue-600 transition-colors duration-300 leading-tight">
                                    {{ $item->philosophy_title }}
                                </h3>
                                <div
                                    class="w-8 h-[2px] bg-slate-200 mt-3 group-hover:w-16 group-hover:bg-blue-500 transition-all duration-300 rounded">
                                </div>
                                <div
                                    class="mt-5 text-sm md:text-base leading-relaxed text-slate-600 font-normal prose prose-slate max-w-none">
                                    {!! nl2br(e($item->description ?? ($item->content ?? ''))) !!}
                                </div>
                            </div>

                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @elseif ($pageKey === 'products')
        <section class="py-20 bg-slate-50/30" x-data="{ openModal: false, modalImg: '', modalTitle: '', modalDesc: '' }">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <div class="max-w-2xl mb-12">
                    <h2 class="text-xs font-bold tracking-widest text-blue-600 uppercase mb-2">Catalog</h2>
                    <h1 class="text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">Our Products</h1>
                    <div class="mt-2 h-1 w-12 bg-blue-600 rounded-full"></div>
                </div>

                <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3 items-start">
                    @foreach ($products as $product)
                        @php
                            $imageUrl = $product->thumbnail_path ? $mediaUrl($product->thumbnail_path) : '';
                            // Bersihkan deskripsi agar aman dikirim ke attribute JavaScript Alpine
                            $rawDesc =
                                $product->short_description ?? ($product->full_description ?? $product->description);
                        @endphp
                        <article
                            class="group flex flex-col justify-between h-full rounded-3xl border border-slate-200/80 bg-white p-6 shadow-[0_4px_20px_-4px_rgba(148,163,184,0.08)] transition-all duration-300 hover:shadow-[0_10px_30px_-5px_rgba(148,163,184,0.18)] hover:-translate-y-1">

                            <div>
                                @if ($product->thumbnail_path)
                                    <div @click="modalImg = '{{ $imageUrl }}'; modalTitle = '{{ e($product->name) }}'; modalDesc = `{{ $rawDesc }}`; openModal = true"
                                        class="overflow-hidden rounded-2xl bg-slate-50 aspect-video mb-6 border border-slate-100/80 shadow-inner cursor-pointer relative group/img">

                                        <img src="{{ $imageUrl }}"
                                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-103"
                                            alt="{{ $product->name }}">

                                        <div
                                            class="absolute inset-0 bg-slate-950/20 opacity-0 group-hover/img:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                            <span
                                                class="bg-white/90 backdrop-blur-sm text-slate-800 text-xs font-bold px-3 py-1.5 rounded-xl shadow-sm flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor" stroke-width="2.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7" />
                                                </svg>
                                                Lihat Detail
                                            </span>
                                        </div>
                                    </div>
                                @endif

                                <h2
                                    class="text-xl font-extrabold tracking-tight text-slate-900 group-hover:text-blue-600 transition-colors duration-200">
                                    {{ $product->name }}
                                </h2>
                                <div
                                    class="w-6 h-[2px] bg-slate-100 mt-2 group-hover:w-12 group-hover:bg-blue-500 transition-all duration-300 rounded">
                                </div>

                                <div class="mt-4 text-sm leading-relaxed text-slate-600 font-normal whitespace-pre-line">
                                    {{ $rawDesc }}
                                </div>
                            </div>

                            <div class="mt-8 pt-4 border-t border-slate-50 flex items-center justify-between">
                                <a href="{{ route('contact') }}"
                                    class="text-xs font-bold uppercase tracking-wider text-blue-600 hover:text-blue-700 flex items-center gap-1 group/btn">
                                    Interested
                                    <svg class="w-3.5 h-3.5 transition-transform group-hover/btn:translate-x-0.5"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                                <span
                                    class="text-[10px] font-bold uppercase tracking-widest text-slate-400 bg-slate-50 px-2.5 py-1 rounded-md border border-slate-100">Software</span>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            <div x-show="openModal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-sm"
                style="display: none;" @keydown.escape.window="openModal = false">

                <div @click.away="openModal = false" x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="relative max-w-4xl w-full bg-white rounded-3xl overflow-hidden shadow-2xl border border-slate-100 flex flex-col md:flex-row max-h-[90vh]">

                    <div
                        class="md:w-1/2 bg-slate-950/5 flex items-center justify-center p-6 border-b md:border-b-0 md:border-r border-slate-100">
                        <img :src="modalImg"
                            class="w-full h-auto max-h-[40vh] md:max-h-[60vh] object-contain rounded-2xl shadow-sm"
                            :alt="modalTitle">
                    </div>

                    <div class="md:w-1/2 p-6 md:p-8 flex flex-col justify-between overflow-y-auto">
                        <div>
                            <div class="flex items-start justify-between mb-4">
                                <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight" x-text="modalTitle">
                                </h3>
                                <button @click="openModal = false"
                                    class="text-slate-400 hover:text-slate-600 transition-colors p-1.5 rounded-xl hover:bg-slate-100 flex-shrink-0 ml-2">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                            <div class="h-0.5 w-10 bg-blue-600 rounded mb-6"></div>

                            <div class="text-sm leading-relaxed text-slate-600 font-normal whitespace-pre-line"
                                x-text="modalDesc"></div>
                        </div>

                        <div class="mt-8 pt-4 border-t border-slate-100 flex items-center justify-between">
                            <a href="{{ route('contact') }}"
                                class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-sm transition-colors duration-150">
                                Hubungi Kami
                            </a>
                            <span
                                class="text-[10px] font-bold uppercase tracking-widest text-slate-400 bg-slate-50 px-2.5 py-1 rounded-md border border-slate-100">Detail
                                Produk</span>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    @elseif ($pageKey === 'services')
        <!-- SERVICES PAGE -->
        <section class="py-20 bg-slate-50/40">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <div class="max-w-2xl mb-12">
                    <h2 class="text-xs font-bold tracking-widest text-blue-600 uppercase mb-2">Expertise</h2>
                    <h1 class="text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">Professional Services
                    </h1>
                </div>
                <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($services as $service)
                        <article
                            class="group rounded-2xl border border-slate-100 bg-white p-6 shadow-sm transition-all duration-300 hover:shadow-md hover:-translate-y-0.5">
                            <div
                                class="h-10 w-10 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 font-bold mb-4 transition-colors group-hover:bg-blue-600 group-hover:text-white">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <h2 class="text-lg font-bold text-slate-900 mb-2">
                                {{ $service->service_name ?? $service->name }}</h2>
                            <p class="text-sm leading-relaxed text-slate-500 font-normal">{{ $service->description }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @elseif ($pageKey === 'portfolio')
        <!-- PORTFOLIO PAGE -->
        <section class="py-20">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <div class="max-w-2xl mb-12">
                    <h2 class="text-xs font-bold tracking-widest text-blue-600 uppercase mb-2">Case Studies</h2>
                    <h1 class="text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">Our Creative Portfolio
                    </h1>
                </div>
                <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($portfolios as $portfolio)
                        <article
                            class="flex flex-col justify-between rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm transition-all duration-300 hover:shadow-md">
                            <div>
                                <span
                                    class="inline-block text-xs font-bold text-blue-600 bg-blue-50 px-2.5 py-1 rounded-md uppercase tracking-wider mb-3">
                                    {{ $portfolio->year }}
                                </span>
                                <h2 class="text-lg font-bold text-slate-900 mb-1">
                                    {{ $portfolio->project_name ?? $portfolio->name }}</h2>
                                <p class="text-xs font-semibold text-slate-400 mb-4">Client: {{ $portfolio->client }}</p>
                                <p class="text-sm leading-relaxed text-slate-500 font-normal">
                                    {{ $portfolio->description }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @elseif ($pageKey === 'contact')
        <!-- CONTACT PAGE -->
        <section class="py-20 bg-slate-50/30">
            <div class="mx-auto max-w-5xl px-4 sm:px-6">
                <div class="max-w-2xl mb-12">
                    <h2 class="text-xs font-bold tracking-widest text-blue-600 uppercase mb-2">Get In Touch</h2>
                    <h1 class="text-3xl font-extrabold tracking-tight text-slate-950 sm:text-4xl">Contact Information</h1>
                </div>
                <div class="grid gap-8 lg:grid-cols-12 items-start">

                    <div
                        class="rounded-2xl border border-slate-200/60 bg-white p-6 md:p-8 shadow-sm lg:col-span-5 space-y-5 text-sm">
                        <div class="flex gap-4 items-center p-3 rounded-xl bg-slate-50/50">
                            <div class="p-2.5 bg-blue-50 rounded-lg text-blue-600">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L22 8m-2 11H4a2 2 0 01-2-2V7a2 2 0 012-2h16a2 2 0 012 2v10a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Email Us</p>
                                <p class="font-bold text-slate-800 mt-0.5">
                                    {{ data_get($company, 'email', data_get($contact, 'email')) }}</p>
                            </div>
                        </div>

                        <div class="flex gap-4 items-center p-3 rounded-xl bg-slate-50/50">
                            <div class="p-2.5 bg-green-50 rounded-lg text-green-600">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">WhatsApp</p>
                                <p class="font-bold text-slate-800 mt-0.5">
                                    {{ data_get($company, 'whatsapp', data_get($contact, 'whatsapp')) }}</p>
                            </div>
                        </div>

                        <div class="flex gap-4 items-start p-3 rounded-xl bg-slate-50/50">
                            <div class="p-2.5 bg-purple-50 rounded-lg text-purple-600 shrink-0">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Our Address</p>
                                <p class="font-bold text-slate-800 mt-0.5 leading-relaxed">
                                    {{ data_get($company, 'address', data_get($contact, 'address')) }}</p>
                            </div>
                        </div>

                        @if (data_get($company, 'google_maps_embed', data_get($contact, 'google_maps')))
                            <div class="mt-6 overflow-hidden rounded-xl border border-slate-100 shadow-inner">
                                {!! data_get($company, 'google_maps_embed', data_get($contact, 'google_maps')) !!}
                            </div>
                        @endif
                    </div>

                    <form class="rounded-2xl border border-slate-200/60 bg-white p-6 md:p-8 shadow-sm lg:col-span-7"
                        method="POST" action="{{ route('contact.submit') }}">
                        @csrf
                        <div class="grid gap-5">
                            <div class="grid gap-2">
                                <label class="text-xs font-bold text-slate-700 uppercase tracking-wide">Full Name</label>
                                <input name="name" type="text" placeholder="John Doe"
                                    class="rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all">
                            </div>
                            <div class="grid gap-2">
                                <label class="text-xs font-bold text-slate-700 uppercase tracking-wide">Email
                                    Address</label>
                                <input name="email" type="email" placeholder="john@example.com"
                                    class="rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all">
                            </div>
                            <div class="grid gap-2">
                                <label class="text-xs font-bold text-slate-700 uppercase tracking-wide">Message</label>
                                <textarea name="message" rows="5" placeholder="Tell us about your project..."
                                    class="rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 outline-none transition-all"></textarea>
                            </div>
                            <button
                                class="rounded-xl bg-blue-600 px-5 py-3.5 font-bold text-sm text-white shadow-md shadow-blue-500/10 transition-all hover:bg-blue-700 hover:shadow-lg hover:shadow-blue-500/20 mt-2">
                                Send Message
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </section>
    @endif
@endsection
