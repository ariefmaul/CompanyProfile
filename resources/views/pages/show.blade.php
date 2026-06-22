@php
    use Illuminate\Support\Str;

    $company = $site['companyProfile'] ?? null;
    $contact = $site['contact'] ?? null;
    $settings = $site['settings'] ?? [];
    $brandLogo = data_get($company, 'logo_image') ?: data_get($settings, 'company_logo');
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
        <section class="bg-gradient-to-b from-sky-50 to-white py-16">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <div class="grid gap-10 lg:grid-cols-12 lg:items-center">
                    <div class="lg:col-span-7">
                        <p class="text-sm font-semibold uppercase tracking-[0.25em] text-sky-600">
                            {{ data_get($company, 'tagline', '') }}</p>
                        <h1 class="mt-4 text-4xl font-semibold tracking-tight text-slate-900 sm:text-5xl">
                            {{ data_get($company, 'company_name', data_get($company, 'name', config('app.name'))) }}
                        </h1>
                        <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-600">
                            {{ data_get($company, 'about_company', data_get($company, 'description', '')) }}</p>
                        <div class="mt-8 flex flex-wrap gap-3">
                            <a href="{{ route('contact') }}"
                                class="rounded-xl bg-sky-600 px-5 py-3 font-medium text-white hover:bg-sky-700">Contact</a>
                            <a href="{{ route('products') }}"
                                class="rounded-xl border border-slate-300 px-5 py-3 font-medium text-slate-700 hover:border-sky-500 hover:text-sky-700">Products</a>
                        </div>
                    </div>
                    <div class="lg:col-span-5">
                        <div class="rounded-[2rem] border border-slate-200 bg-white p-8 shadow-sm">
                            @if ($brandLogo)
                                <img src="{{ \Storage::disk('public')->url($brandLogo) }}"
                                    class="mb-6 h-24 w-24 rounded-3xl object-cover"
                                    alt="{{ data_get($company, 'company_name', config('app.name')) }} logo">
                            @endif
                            <div class="grid grid-cols-2 gap-4 text-sm">
                                <div class="rounded-2xl bg-slate-50 p-4">{{ $products->count() }} Products</div>
                                <div class="rounded-2xl bg-slate-50 p-4">{{ $services->count() }} Services</div>
                                <div class="rounded-2xl bg-slate-50 p-4">{{ $portfolios->count() }} Portfolio</div>
                                <div class="rounded-2xl bg-slate-50 p-4">{{ $teamMembers->count() }} Team</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @if ($teamMembers->count())
            <section class="py-16 bg-slate-50">
                <div class="mx-auto max-w-6xl px-4 sm:px-6">
                    <h2 class="text-2xl font-semibold">Team Members</h2>
                    <div class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                        @foreach ($teamMembers as $member)
                            <article class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                                @if ($member->photo_path)
                                    <img src="{{ Storage::disk('public')->url($member->photo_path) }}"
                                        class="h-44 w-full rounded-2xl object-cover" alt="{{ $member->name }}">
                                @endif
                                <h3 class="mt-4 text-lg font-semibold">{{ $member->name }}</h3>
                                <p class="text-sm text-sky-600">{{ $member->position }}</p>
                                <p class="mt-2 text-sm text-slate-600">{{ $member->bio }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        @if ($testimonials->count())
            <section class="py-16">
                <div class="mx-auto max-w-6xl px-4 sm:px-6">
                    <h2 class="text-2xl font-semibold">Testimonials</h2>
                    <div class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                        @foreach ($testimonials as $testimonial)
                            <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                                <div class="flex items-center gap-3">
                                    @if ($testimonial->photo_path)
                                        <img src="{{ Storage::disk('public')->url($testimonial->photo_path) }}"
                                            class="h-12 w-12 rounded-full object-cover"
                                            alt="{{ $testimonial->client_name }}">
                                    @endif
                                    <div>
                                        <h3 class="font-semibold">{{ $testimonial->client_name }}</h3>
                                        <p class="text-sm text-slate-500">{{ $testimonial->company }}</p>
                                    </div>
                                </div>
                                <p class="mt-4 text-sm text-slate-600">{{ $testimonial->review }}</p>
                                <p class="mt-3 text-sm text-amber-500">Rating: {{ $testimonial->rating }}/5</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        @if ($products->count())
            <section class="py-16">
                <div class="mx-auto max-w-6xl px-4 sm:px-6">
                    <h2 class="text-2xl font-semibold">Products</h2>
                    <div class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                        @foreach ($products as $product)
                            <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                                @if ($product->thumbnail_path)
                                    <img src="{{ Storage::disk('public')->url($product->thumbnail_path) }}"
                                        class="h-48 w-full rounded-2xl object-cover" alt="{{ $product->name }}">
                                @endif
                                <h3 class="mt-4 text-xl font-semibold">{{ $product->name }}</h3>
                                <p class="mt-2 text-sm text-slate-600">
                                    {{ $product->short_description ?? ($product->full_description ?? $product->description) }}
                                </p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    @elseif ($pageKey === 'about')
        <section class="py-16">
            <div class="mx-auto max-w-4xl px-4 sm:px-6">
                <h1 class="text-4xl font-semibold">
                    {{ data_get($company, 'company_name', data_get($company, 'name', config('app.name'))) }}</h1>
                <p class="mt-6 text-lg leading-8 text-slate-600">
                    {{ data_get($company, 'about_company', data_get($company, 'description', '')) }}</p>
            </div>
        </section>
    @elseif ($pageKey === 'company-history')
        <section class="py-16">
            <div class="mx-auto max-w-5xl px-4 sm:px-6">
                <h1 class="text-3xl font-semibold">History</h1>
                <div class="mt-8 space-y-6">
                    @foreach ($histories as $history)
                        <article class="rounded-3xl border border-slate-200 bg-white p-6">
                            <div class="text-sm font-semibold text-sky-600">{{ $history->year }}</div>
                            <h2 class="mt-2 text-xl font-semibold">{{ $history->title }}</h2>
                            <p class="mt-2 text-slate-600">{{ $history->description ?? $history->content }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @elseif ($pageKey === 'vision-mission')
        <section class="py-16">
            <div class="mx-auto max-w-5xl px-4 sm:px-6">
                <h1 class="text-3xl font-semibold">Vision & Mission</h1>
                <div class="mt-8 grid gap-6 lg:grid-cols-2">
                    <div class="rounded-3xl border border-slate-200 bg-white p-6">
                        <h2 class="text-xl font-semibold">Vision</h2>
                        <p class="mt-3 text-slate-600">
                            {{ optional($visions->first())->vision ?? optional($visions->first())->content }}</p>
                    </div>
                    <div class="rounded-3xl border border-slate-200 bg-white p-6">
                        <h2 class="text-xl font-semibold">Missions</h2>
                        <ul class="mt-3 list-disc space-y-2 pl-5 text-slate-600">
                            @foreach ($missions as $mission)
                                <li>{{ $mission->mission ?? $mission->content }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </section>
    @elseif ($pageKey === 'logo-philosophy')
        <section class="py-16">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <h1 class="text-3xl font-semibold">Logo Philosophy</h1>
                <div class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($logoPhilosophies as $item)
                        <article class="rounded-3xl border border-slate-200 bg-white p-6">
                            @if ($item->logo_image)
                                <img src="{{ Storage::disk('public')->url($item->logo_image) }}"
                                    class="h-40 w-full rounded-2xl object-cover" alt="{{ $item->philosophy_title }}">
                            @endif
                            <h2 class="mt-4 text-xl font-semibold">{{ $item->philosophy_title }}</h2>
                            <p class="mt-2 text-slate-600">{{ $item->description ?? $item->content }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @elseif ($pageKey === 'products')
        <section class="py-16">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <h1 class="text-3xl font-semibold">Products</h1>
                <div class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($products as $product)
                        <article class="rounded-3xl border border-slate-200 bg-white p-6">
                            <h2 class="text-xl font-semibold">{{ $product->name }}</h2>
                            <p class="mt-3 text-slate-600">
                                {{ $product->short_description ?? ($product->full_description ?? $product->description) }}
                            </p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @elseif ($pageKey === 'services')
        <section class="py-16">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <h1 class="text-3xl font-semibold">Services</h1>
                <div class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($services as $service)
                        <article class="rounded-3xl border border-slate-200 bg-white p-6">
                            <h2 class="text-xl font-semibold">{{ $service->service_name ?? $service->name }}</h2>
                            <p class="mt-3 text-slate-600">{{ $service->description }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @elseif ($pageKey === 'portfolio')
        <section class="py-16">
            <div class="mx-auto max-w-6xl px-4 sm:px-6">
                <h1 class="text-3xl font-semibold">Portfolio</h1>
                <div class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($portfolios as $portfolio)
                        <article class="rounded-3xl border border-slate-200 bg-white p-6">
                            <h2 class="text-xl font-semibold">{{ $portfolio->project_name ?? $portfolio->name }}</h2>
                            <p class="mt-2 text-sm text-slate-500">{{ $portfolio->client }} • {{ $portfolio->year }}</p>
                            <p class="mt-3 text-slate-600">{{ $portfolio->description }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @elseif ($pageKey === 'contact')
        <section class="py-16">
            <div class="mx-auto max-w-5xl px-4 sm:px-6">
                <h1 class="text-3xl font-semibold">Contact</h1>
                <div class="mt-8 grid gap-6 lg:grid-cols-2">
                    <div class="rounded-3xl border border-slate-200 bg-white p-6">
                        <p>Email: {{ data_get($company, 'email', data_get($contact, 'email')) }}</p>
                        <p class="mt-2">Phone: {{ data_get($company, 'phone', data_get($contact, 'phone')) }}</p>
                        <p class="mt-2">WhatsApp: {{ data_get($company, 'whatsapp', data_get($contact, 'whatsapp')) }}
                        </p>
                        <p class="mt-2">Address: {{ data_get($company, 'address', data_get($contact, 'address')) }}</p>
                        @if (data_get($company, 'google_maps_embed', data_get($contact, 'google_maps')))
                            <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200">
                                {!! data_get($company, 'google_maps_embed', data_get($contact, 'google_maps')) !!}
                            </div>
                        @endif
                    </div>
                    <form class="rounded-3xl border border-slate-200 bg-white p-6" method="POST"
                        action="{{ route('contact.submit') }}">
                        @csrf
                        <div class="grid gap-4">
                            <input name="name" type="text" placeholder="Name"
                                class="rounded-xl border-slate-300 px-4 py-3">
                            <input name="email" type="email" placeholder="Email"
                                class="rounded-xl border-slate-300 px-4 py-3">
                            <textarea name="message" rows="5" placeholder="Message" class="rounded-xl border-slate-300 px-4 py-3"></textarea>
                            <button
                                class="rounded-xl bg-sky-600 px-5 py-3 font-medium text-white hover:bg-sky-700">Send</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    @endif
@endsection
