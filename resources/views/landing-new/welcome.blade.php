@extends('layouts.landing-new')

@section('title', 'Prima Halal Cendekia | Konsultan Pendampingan Sertifikasi Halal & ISO')
@section('description', 'Prima Halal Cendekia adalah mitra tepercaya untuk pendampingan Sertifikasi Halal, ISO 22000, ISO 45001, dan HACCP di Indonesia. Bebas ribet, didampingi hingga lulus!')
@section('keywords', 'sertifikasi halal, jasa sertifikasi halal, konsultan halal, BPJPH, MUI, ISO 22000, ISO 45001, HACCP, SJH, prima halal cendekia, konsultan iso, sertifikat halal cepat')
@section('og_image', $landingContent['hero_image_url'])

@section('content')
    <div class="w-full bg-background">
        @include('landing-new.sections.hero')
        @include('landing-new.sections.trust-marquee')
        @include('landing-new.sections.problem')
        @include('landing-new.sections.service')
        @include('landing-new.sections.value')
        @include('landing-new.sections.process')
        @include('landing-new.sections.gallery')
        @include('landing-new.sections.faq')
        @include('landing-new.sections.cta')
    </div>
@endsection
