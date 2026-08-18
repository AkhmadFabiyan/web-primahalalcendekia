@extends('layouts.landing-new')

@section('title', 'Klien Kami | Prima Halal Cendekia')
@section('description', 'Daftar klien yang telah mempercayakan pengurusan sertifikasi Halal, ISO, dan HACCP mereka kepada Prima Halal Cendekia. Bergabunglah bersama mereka sekarang!')
@section('keywords', 'klien prima halal cendekia, daftar klien sertifikasi halal, portofolio sertifikasi iso, contoh sertifikat halal')
@section('og_image', $landingContent['hero_image_url'])

@section('content')
    <div class="w-full bg-background pt-24">
        @include('landing-new.sections.client-table')
        @include('landing-new.sections.cta')
    </div>
@endsection
