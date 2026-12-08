@extends('layouts.app')

@section('content')
<section class="hero">
    <div class="wrap">
        <p class="eyebrow">Ashvattha™ Classic</p>
        <h1>Wellness, Refined by Nature.</h1>
        <p>Rooted in ancient botanical wisdom, crafted for the modern world.</p>
        <a class="btn btn-gold" href="{{ route('products') }}">Shop now</a>
        <a class="btn btn-line" href="{{ route('ritual') }}">Explore the ritual</a>
    </div>
</section>
<div class="perks"><ul class="wrap"><li>Free shipping across India</li><li>Cash on delivery</li><li>Plant-first formulation</li></ul></div>

<section class="section">
    <div class="wrap">
        <div class="center">
            <p class="eyebrow">Collection</p>
            <h2>Our Wellness Collection</h2>
            <div class="rule"></div>
        </div>
        @if($products->isEmpty())
            <p class="center muted">New products are coming soon.</p>
        @else
            <div class="grid">@foreach($products as $product) @include('partials.card') @endforeach</div>
            <p class="center" style="margin-top:36px"><a class="btn btn-line" href="{{ route('products') }}">View all products</a></p>
        @endif
    </div>
</section>

<section class="section sand">
    <div class="wrap split">
        <img src="{{ asset('img/gift-set.webp') }}" alt="Ashvattha Classic box, bottle and cup" loading="lazy">
        <div>
            <p class="eyebrow">A sacred leaf. A modern ritual.</p>
            <h2>Ashvattha Classic</h2>
            <ul class="ticks"><li>Naturally calming</li><li>Traditionally respected</li><li>Designed for daily rituals</li></ul>
            <a class="btn" href="{{ route('products') }}">Discover more</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap center">
        <h2>The Aushvera Philosophy</h2>
        <div class="rule"></div>
        <div class="three">
            @foreach([['purity', 'Plant-First Formulation', 'Botanicals chosen for their time-tested efficacy, not trends.'], ['legacy', 'Clean-Label Integrity', 'Every ingredient listed. No proprietary blends. Total transparency.'], ['precision', 'Timeless Presentation', 'Designed to endure beyond seasons, campaigns, and hype.']] as [$icon, $title, $text])
                <div class="pillar"><img src="{{ asset("img/$icon.webp") }}" alt="" loading="lazy"><h3>{{ $title }}</h3><p class="muted">{{ $text }}</p></div>
            @endforeach
        </div>
    </div>
</section>

<section class="section sand">
    <div class="wrap split flip">
        <img src="{{ asset('img/heritage.webp') }}" alt="Mortar, pestle and manuscripts" loading="lazy">
        <div>
            <h2>Honoring Heritage, Refining Wellness.</h2>
            <div class="rule"></div>
            <p>For centuries, botanical rituals have sustained vitality across cultures. AUSHVERA honors this wisdom—not by replicating the past, but by refining it for the present.</p>
            <p>Each formulation is a study in restraint: only what serves, nothing more. Clean ingredients. Timeless presentation. Quiet confidence.</p>
            <p style="margin-top:24px"><a class="btn btn-line" href="{{ route('about') }}">Our story</a></p>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap center">
        <h2>Your Daily Ritual</h2>
        <div class="rule"></div>
        <div class="three">
            <div><img class="step-img" src="{{ asset('img/step-1.webp') }}" alt="Pouring warm water into a cup" loading="lazy"><h3>1. Prepare</h3><p class="muted">Pour warm water into a cup.</p></div>
            <div><img class="step-img" src="{{ asset('img/step-2.webp') }}" alt="Adding a dropper of Ashvattha" loading="lazy"><h3>2. Add</h3><p class="muted">Add one dropper of Ashvattha™.</p></div>
            <div><img class="step-img" src="{{ asset('img/step-3.webp') }}" alt="Stirring the cup" loading="lazy"><h3>3. Sip slowly</h3><p class="muted">Stir, breathe, and let the moment belong to you.</p></div>
        </div>
    </div>
</section>
@endsection
