@extends('layouts.app')
@section('title', 'The Ritual — AUSHVERA')

@section('content')
<section class="section">
    <div class="narrow center">
        <p class="eyebrow">Not a routine. A return.</p>
        <h1>The Ritual</h1>
        <div class="rule"></div>
        <p>In a world that moves quickly, ritual brings us back to stillness. The Aushvera ritual is not about complexity. It is about presence. A simple moment, done consistently and consciously.</p>
    </div>
</section>
@foreach([
    ['step-1', 'Step 1 — Prepare', 'Pour warm water or milk into a clean cup. Choose a quiet moment — morning clarity or evening stillness.'],
    ['step-2', 'Step 2 — Add', 'Add one measured dropper of Ashvattha™. Watch the infusion blend gently.'],
    ['step-3', 'Step 3 — Pause & Sip', 'Stir, then take one slow breath. Drink slowly. No rush, no distraction. Let the moment belong to you.'],
] as [$image, $title, $text])
    <section class="section {{ $loop->odd ? 'sand' : '' }}">
        <div class="wrap split {{ $loop->even ? 'flip' : '' }}">
            <img src="{{ asset("img/$image.webp") }}" alt="{{ $title }}" loading="lazy">
            <div><h2>{{ $title }}</h2><div class="rule"></div><p>{{ $text }}</p></div>
        </div>
    </section>
@endforeach
<section class="section">
    <div class="narrow center">
        <h2>When to Practice</h2>
        <div class="rule"></div>
        <p>Early morning before starting your day · Evening wind-down · Before meditation or journaling · Moments that need clarity and calm</p>
        <p><em>Consistency is more powerful than intensity.</em></p>
        <p style="margin-top:24px"><a class="btn btn-gold" href="{{ route('products') }}">Shop Ashvattha™</a></p>
    </div>
</section>
@endsection
