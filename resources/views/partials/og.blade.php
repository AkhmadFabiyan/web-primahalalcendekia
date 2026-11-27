@php
    $ogTitle = 'Prima Halal Cendekia – Jasa Sertifikasi Halal, HACCP & ISO';
    $ogDescription = 'Jasa pendampingan sertifikasi Halal, HACCP, dan ISO. Proses jelas dan terpantau, mulai dari persiapan dokumen, audit, hingga sertifikat terbit.';
@endphp
<meta name="description" content="{{ $ogDescription }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Prima Halal Cendekia">
<meta property="og:locale" content="id_ID">
<meta property="og:title" content="{{ $ogTitle }}">
<meta property="og:description" content="{{ $ogDescription }}">
<meta property="og:url" content="{{ url()->current() }}">
{{-- og:image wajib URL absolut: pastikan APP_URL di .env production benar (https://domain). --}}
<meta property="og:image" content="{{ asset('og-image.png') }}">
<meta property="og:image:type" content="image/png">
<meta property="og:image:width" content="800">
<meta property="og:image:height" content="800">
<meta property="og:image:alt" content="Logo Prima Halal Cendekia">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="{{ $ogTitle }}">
<meta name="twitter:description" content="{{ $ogDescription }}">
<meta name="twitter:image" content="{{ asset('og-image.png') }}">
