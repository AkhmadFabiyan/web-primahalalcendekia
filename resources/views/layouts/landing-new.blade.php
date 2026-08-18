<!DOCTYPE html>
<html lang="id" class="h-full antialiased scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Prima Halal Cendekia | Jasa Konsultan Pendampingan Sertifikasi Halal')</title>
    <meta name="description" content="@yield('description', 'Jasa konsultan pendampingan sertifikasi halal, ISO 22000, ISO 45001, dan HACCP. Dari persiapan dokumen hingga sertifikat terbit. Konsultasi gratis di Prima Halal Cendekia!')">
    <meta name="keywords" content="@yield('keywords', 'sertifikasi halal, jasa sertifikasi halal, konsultan halal, BPJPH, MUI, ISO 22000, ISO 45001, HACCP, SJH, prima halal cendekia, konsultan iso')">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'Prima Halal Cendekia | Jasa Konsultan Pendampingan Sertifikasi Halal')">
    <meta property="og:description" content="@yield('description', 'Jasa konsultan pendampingan sertifikasi halal, ISO 22000, ISO 45001, dan HACCP. Dari persiapan dokumen hingga sertifikat terbit. Konsultasi gratis di Prima Halal Cendekia!')">
    <meta property="og:image" content="@yield('og_image', asset('landing/logo.png'))">
    <meta property="og:site_name" content="Prima Halal Cendekia">
    <meta property="og:locale" content="id_ID">

    <!-- Twitter -->
    <meta name="twitter:card" content="@yield('twitter_card', 'summary_large_image')">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="@yield('title', 'Prima Halal Cendekia | Jasa Konsultan Pendampingan Sertifikasi Halal')">
    <meta name="twitter:description" content="@yield('description', 'Jasa konsultan pendampingan sertifikasi halal, ISO 22000, ISO 45001, dan HACCP. Dari persiapan dokumen hingga sertifikat terbit. Konsultasi gratis di Prima Halal Cendekia!')">
    <meta name="twitter:image" content="@yield('og_image', asset('landing/logo.png'))">
    <link rel="icon" href="{{ asset('landing/favicon.ico') }}" sizes="any">

    @vite(['resources/css/landing-new.css', 'resources/js/landing-new.js'])

    @livewireStyles

    @hasSection('jsonld')
        @yield('jsonld')
    @else
        <script type="application/ld+json">
        {
          "@@context": "https://schema.org",
          "@@type": "LocalBusiness",
          "name": "Prima Halal Cendekia",
          "url": "{{ config('app.url', 'https://primahalalcendekia.com') }}",
          "telephone": "087877951615",
          "email": "primahalalcendekia@gmail.com",
          "address": {
            "@type": "PostalAddress",
            "streetAddress": "Jl. Menganti Babatan 2C No. 6",
            "addressLocality": "Surabaya",
            "addressRegion": "Jawa Timur",
            "addressCountry": "ID"
          },
          "sameAs": [
            "https://www.instagram.com/primahalalcendekia",
            "https://www.facebook.com/primahalalcendekia",
            "https://www.tiktok.com/@primahalalcendekia"
          ]
        }
        </script>
    @endif
</head>
<body class="min-h-full flex flex-col">

    @include('landing-new.partials.navbar')

    <main class="flex-1">
        @yield('content')
    </main>

    @include('landing-new.partials.footer')
    @include('landing-new.partials.floating-whatsapp')
    @livewireScripts
</body>
</html>
