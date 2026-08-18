@extends('layouts.landing')

@section('title', 'Prima Halal Cendekia | Konsultan Pendampingan Sertifikasi Halal & ISO')
@section('description', 'Prima Halal Cendekia adalah mitra tepercaya untuk pendampingan Sertifikasi Halal, ISO 22000, ISO 45001, dan HACCP di Indonesia. Bebas ribet, didampingi hingga lulus!')
@section('keywords', 'sertifikasi halal, jasa sertifikasi halal, konsultan halal, BPJPH, MUI, ISO 22000, ISO 45001, HACCP, SJH, prima halal cendekia, konsultan iso, sertifikat halal cepat')
@section('og_image', $landingContent['hero_image_url'])

@section('content')
    <div class="w-full bg-background">
        @include('landing.sections.hero')
        @include('landing.sections.trust-marquee')
        @include('landing.sections.problem')
        @include('landing.sections.service')
        @include('landing.sections.value')
        @include('landing.sections.process')
        @include('landing.sections.gallery')
        @include('landing.sections.faq')
        @include('landing.sections.cta')
    </div>
@endsection
