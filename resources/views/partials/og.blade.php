@php
    $ogTitle = 'PHC System – Prima Halal Cendekia';
    $ogDescription = 'Sistem operasional layanan sertifikasi halal Prima Halal Cendekia: lead, dokumen, pembayaran, audit, hingga sertifikat dalam satu platform.';
@endphp
<meta name="description" content="{{ $ogDescription }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="PHC System">
<meta property="og:locale" content="id_ID">
<meta property="og:title" content="{{ $ogTitle }}">
<meta property="og:description" content="{{ $ogDescription }}">
<meta property="og:url" content="{{ url()->current() }}">
{{-- og:image wajib URL absolut: pastikan APP_URL di .env production benar (https://domain). --}}
<meta property="og:image" content="{{ asset('og-image.png') }}">
<meta property="og:image:type" content="image/png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Logo PHC System – Prima Halal Cendekia">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $ogTitle }}">
<meta name="twitter:description" content="{{ $ogDescription }}">
<meta name="twitter:image" content="{{ asset('og-image.png') }}">
