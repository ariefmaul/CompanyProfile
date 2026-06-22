<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $company = $site['companyProfile'] ?? null;
        $seo = $site['seo'] ?? null;
        $settings = $site['settings'] ?? [];
        $primaryColor = $settings['primary_color'] ?? '#0F4CFF';
        $secondaryColor = $settings['secondary_color'] ?? '#29B6F6';
        $favicon = $settings['favicon'] ?? null;
        $mediaUrl = fn(?string $path) => app(\App\Services\CmsService::class)->url($path);
    @endphp

    <title>
        {{ trim((string) ($pageTitle ?? data_get($company, 'company_name', data_get($company, 'name', config('app.name'))))) }}
    </title>
    <meta name="description" content="{{ data_get($seo, 'meta_description', data_get($company, 'about_company', '')) }}">
    <meta name="keywords" content="{{ data_get($seo, 'meta_keywords', '') }}">
    <meta property="og:title"
        content="{{ data_get($seo, 'meta_title', data_get($company, 'company_name', config('app.name'))) }}">
    <meta property="og:description"
        content="{{ data_get($seo, 'meta_description', data_get($company, 'about_company', '')) }}">
    <meta property="og:image" content="{{ data_get($seo, 'og_image') ? $mediaUrl($seo->og_image) : '' }}">
    <meta name="theme-color" content="{{ $primaryColor }}">
    @if ($favicon)
        <link rel="icon" href="{{ $mediaUrl($favicon) }}">
    @endif
    <style>
        :root {
            --brand-primary: {{ $primaryColor }};
            --brand-secondary: {{ $secondaryColor }};
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white text-slate-900 antialiased">
    @include('partials.navbar')

    <main class="pt-20">
        @yield('content')
    </main>

    @include('partials.footer')
</body>

</html>
