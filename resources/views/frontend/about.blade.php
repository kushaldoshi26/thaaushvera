@extends('layouts.app')
@section('title', 'About — AUSHVERA')

@section('content')
<section class="page-hero" style="--hero-img:url('{{ asset('img/box-botanicals.webp') }}')">
    <div class="wrap">
        <h1>About AUSHVERA</h1>
        <p class="tagline">Rooted in Wisdom. Refined for the Modern World.</p>
        <div class="rule" style="margin-left:0"></div>
        <p class="lead">Aushvera is a luxury botanical wellness house dedicated to creating plant-based formulations grounded in tradition and elevated by precision.</p>
    </div>
</section>
<section class="section sand">
    <div class="wrap split">
        <div>
            <h2>A Quiet Beginning</h2>
            <div class="rule"></div>
            <p>Aushvera was founded on a simple yet powerful belief — true wellness does not need reinvention; it needs respect.</p>
            <p>In an age of synthetic shortcuts and loud marketing, we chose a quieter path. A path rooted in ancient botanical knowledge, disciplined formulation, and intentional design.</p>
            <p>Our journey began with a deep appreciation for plant wisdom that has been trusted for centuries. Instead of modernizing nature beyond recognition, we focused on refining it — preserving its integrity while presenting it in a way that fits today's conscious lifestyle.</p>
            <p>Aushvera is not built on trends. It is built on timeless principles.</p>
        </div>
        <img src="{{ asset('img/heritage.webp') }}" alt="Mortar, pestle and manuscripts">
    </div>
</section>
<section class="section">
    <div class="wrap">
        <div class="center"><h2>Our Approach to Formulation</h2><div class="rule"></div></div>
        <div class="three">
            <div class="panel"><h3>A Slow Philosophy</h3><p>Every formulation begins with study, not speed. We prioritize traditional wisdom, evaluate modern standards, and refine through small-batch development.</p></div>
            <div class="panel"><h3>Transparency in Craftsmanship</h3><p>Our botanical extracts are carefully processed using controlled methods designed to maintain plant integrity while ensuring consistency and quality.</p></div>
            <div class="panel"><h3>Sustainability &amp; Responsibility</h3><p>Wellness must extend beyond the consumer. Luxury should never compromise ecological respect.</p></div>
        </div>
    </div>
</section>
<section class="section sand">
    <div class="wrap split">
        <img src="{{ asset('img/box-botanicals.webp') }}" alt="Ashvattha box with dried botanicals" loading="lazy">
        <div>
            <h2>Our Vision</h2>
            <div class="rule"></div>
            <p>To build Aushvera into a globally respected botanical wellness house — where heritage meets innovation, and where Indian plant wisdom is presented with international refinement.</p>
            <h2 style="margin-top:32px">A Message from the Founder</h2>
            <p>Aushvera represents patience, discipline, and belief in doing things correctly — even when the slower path is harder.</p>
            <p>Our commitment is simple: Refine nature with integrity. Present it with dignity. Deliver it with responsibility.</p>
            <p class="muted">— Founder, Aushvera</p>
        </div>
    </div>
</section>
@endsection
