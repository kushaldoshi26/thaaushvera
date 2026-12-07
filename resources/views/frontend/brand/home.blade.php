@extends('layouts.app')

@section('title', 'AUSHVERA — Where Purity Wears a Crown')
@section('description', 'An Indian botanical wellness house rooted in heritage and refined for modern living. Discover Ashvattha Classic.')
@section('body-class', 'storefront-home editorial-store')

@section('structured_data')
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => 'AUSHVERA',
    'legalName' => 'AUSHVERA GLOBALBIZ LLP',
    'url' => route('home'),
    'logo' => asset('assets/img/logo.png'),
    'email' => 'aushveraglobalbiz1718@gmail.com',
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/home.css') }}">
@endpush

@section('content')
<section class="home-hero">
    <div class="home-hero-inner">
        <div class="home-banner" aria-hidden="true">
            <div class="home-banner-slide active">
                <picture>
                    <source type="image/webp" srcset="{{ asset('assets/img/ashvattha-hero-768.webp') }} 768w, {{ asset('assets/img/ashvattha-hero-1536.webp') }} 1536w" sizes="100vw">
                    <img src="{{ asset('assets/img/banner1.png') }}" alt="" width="1536" height="1024" fetchpriority="high">
                </picture>
            </div>
        </div>
        <div class="hero-content">
            <p class="brand-wordmark">AUSHVERA</p>
            <h1>Where Purity Wears a Crown.</h1>
            <p>A heritage of botanical wisdom. Refined for modern living.</p>
            <div class="editorial-actions">
                <a class="editorial-button" href="{{ route('ashvattha') }}">Discover Ashvattha</a>
                <a class="editorial-button editorial-button--outline" href="{{ route('philosophy') }}">Our Philosophy</a>
            </div>
        </div>
    </div>
</section>
<section class="editorial-section">
    <div class="editorial-narrow">
        <h2>Wellness, Refined by Nature.</h2>
        <p>AUSHVERA brings together the enduring wisdom of Indian botanicals and a contemporary approach to wellness. Rooted in heritage, guided by thoughtful formulation and presented through timeless design, every creation reflects our belief that true refinement begins with purity.</p>
    </div>
</section>
<section class="editorial-section editorial-muted">
    <div class="editorial-rail">
        <h2>What Guides Us</h2>
        <div class="editorial-grid editorial-grid--three">
            <article><h3>Botanical Integrity</h3><p>A thoughtful approach to botanical ingredients and formulation.</p></article>
            <article><h3>Transparency by Principle</h3><p>Clear product information, honest communication and responsible presentation.</p></article>
            <article><h3>The Art of Refinement</h3><p>A considered experience where quality, design and detail come together.</p></article>
        </div>
    </div>
</section>
<section class="editorial-section" id="ashvattha">
    <div class="editorial-rail editorial-grid">
        <img class="editorial-product-image" src="{{ asset('assets/img/Ashvattha Classic.jpeg') }}" alt="AUSHVERA Ashvattha Classic" loading="lazy">
        <div>
            <h2>Discover Ashvattha Classic.</h2>
            <p class="editorial-lead">The Essence of a Sacred Leaf.</p>
            <p>A concentrated botanical wellness formulation inspired by the traditional use of <i>Ficus religiosa</i>, thoughtfully presented in a convenient liquid-drop format.</p>
            <p>30 ml bottle · MRP ₹1,099</p>
            <p>One full dropper in warm water.</p>
            <a class="editorial-button" href="{{ route('ashvattha') }}">Explore Ashvattha</a>
        </div>
    </div>
</section>
<section class="editorial-section editorial-muted">
    <div class="editorial-narrow">
        <h2>Rooted in Heritage. Refined for Modern Living.</h2>
        <p>Traditional Indian botanical knowledge informs the questions we ask. Thoughtful formulation and attention to everyday use guide how we bring those ideas into the present.</p>
        <a href="{{ route('philosophy') }}">Read our philosophy</a>
    </div>
</section>
<section class="editorial-section">
    <div class="editorial-rail">
        <h2>One Drop. A Moment of Refinement.</h2>
        @include('frontend.brand.ritual-steps')
        <a href="{{ route('ritual') }}">Explore the ritual</a>
    </div>
</section>
@include('frontend.brand.signature')
@endsection
