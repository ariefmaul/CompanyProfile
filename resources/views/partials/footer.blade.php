@php
    $company = $site['companyProfile'] ?? null;
    $contact = $site['contact'] ?? null;
    $settings = $site['settings'] ?? [];
    $brandLogo = data_get($company, 'logo_image') ?: data_get($settings, 'company_logo');
    $mediaUrl = fn(?string $path) => app(\App\Services\CmsService::class)->url($path);
@endphp

<footer class="border-t border-[#29B6F6]/15 bg-white/75 backdrop-blur-xl">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10">
        <div class="grid gap-8 md:grid-cols-3">
            <div>
                <div class="flex items-center gap-3">
                    @if ($brandLogo)
                        <img src="{{ $mediaUrl($brandLogo) }}" class="h-11 w-11 rounded-2xl object-cover"
                            alt="{{ data_get($company, 'company_name', config('app.name')) }} logo">
                    @endif
                    <div class="text-lg font-semibold text-[#0A1F44]">
                        {{ data_get($company, 'company_name', data_get($company, 'name', config('app.name'))) }}</div>
                </div>
                <p class="mt-2 text-sm text-[#0A1F44]/70">
                    {{ data_get($company, 'about_company', data_get($company, 'description', '')) }}</p>
                <div class="mt-4 flex flex-wrap gap-2 text-xs">
                    <span class="badge">{{ $settings['primary_color'] ?? 'Brand Color' }}</span>
                    <span class="badge">Tailwind CSS</span>
                    <span class="badge">Alpine.js</span>
                    <span class="badge">Flowbite</span>
                </div>
            </div>
            <div>
                <div class="mb-3 font-semibold text-[#0A1F44]">Contact</div>
                <ul class="text-sm text-[#0A1F44]/80 space-y-2">
                    <li><a class="hover:text-[#0F4CFF]"
                            href="mailto:{{ data_get($company, 'email', data_get($contact, 'email')) }}">{{ data_get($company, 'email', data_get($contact, 'email')) }}</a>
                    </li>
                    <li><a class="hover:text-[#0F4CFF]"
                            href="tel:{{ data_get($company, 'phone', data_get($contact, 'phone')) }}">{{ data_get($company, 'phone', data_get($contact, 'phone')) }}</a>
                    </li>
                    <li><a class="hover:text-[#0F4CFF]"
                            href="{{ data_get($company, 'tiktok', data_get($contact, 'tiktok')) }}" target="_blank"
                            rel="noreferrer">TikTok</a></li>
                    <li>{{ data_get($company, 'address', data_get($contact, 'address')) }}</li>
                </ul>
            </div>
            <div>
                <div class="mb-3 font-semibold text-[#0A1F44]">Navigation</div>
                <div class="grid grid-cols-2 gap-2 text-sm">
                    @php $links = [['label' => 'About', 'href' => '/about'], ['label' => 'History', 'href' => '/company-history'], ['label' => 'Vision', 'href' => '/vision-mission'], ['label' => 'Products', 'href' => '/products'], ['label' => 'Services', 'href' => '/services'], ['label' => 'Portfolio', 'href' => '/portfolio'], ['label' => 'Contact', 'href' => '/contact']]; @endphp
                    @foreach ($links as $l)
                        <a class="rounded-xl border border-[#29B6F6]/15 px-3 py-2 transition hover:border-[#29B6F6]/40 hover:text-[#0F4CFF]"
                            href="{{ $l['href'] }}">
                            {{ $l['label'] }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="mt-10 flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between text-xs text-[#0A1F44]/60">
            <div>© {{ date('Y') }}
                {{ data_get($company, 'company_name', data_get($company, 'name', config('app.name'))) }}. All rights
                reserved.</div>
            <div class="flex items-center gap-3">
                <a href="#" class="hover:text-[#0F4CFF]">Kebijakan Privasi</a>
                <span class="opacity-60">•</span>
                <a href="#" class="hover:text-[#0F4CFF]">Syarat & Ketentuan</a>
            </div>
        </div>
    </div>
</footer>
