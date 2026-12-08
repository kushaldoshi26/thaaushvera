@extends('layouts.app')
@section('title', 'The Ritual — AUSHVERA')

@section('content')
<section class="section">
    <div class="narrow center">
        <p class="eyebrow">Not a routine. A return.</p>
        <h1 class="caps">The Ritual</h1>
        <div class="rule"></div>
        <p>In a world that moves quickly, ritual brings us back to stillness. The Aushvera ritual is not about complexity. It is about presence. A simple moment, done consistently and consciously.</p>
    </div>
</section>
@foreach([
    ['box-open', 'center', 'Why Ritual Matters', ['Wellness is not built in dramatic shifts. It is shaped through daily discipline. A ritual transforms an action into intention. It creates pause in a busy day.', 'It anchors the mind before the world begins — or after it settles. Aushvera is designed to become part of that rhythm.']],
    ['step-1', 'center', 'Step 1 — Prepare', ['Pour warm water or milk into a clean cup. Choose a quiet moment — morning clarity or evening stillness.']],
    ['step-2', '78% center', 'Step 2 — Add', ['Add one measured dropper of Ashvattha™. Watch the infusion blend gently.']],
    ['hero', '70% center', 'Step 3 — Pause', ['Take one slow breath. Allow the aroma and warmth to ground you.']],
    ['step-3', '55% center', 'Step 4 — Sip', ['Drink slowly. No rush. No distraction. Let the moment belong to you.']],
] as [$image, $position, $title, $paragraphs])
    <section class="ritual-row">
        <div class="wrap split">
            <div>
                <span class="num">{{ $loop->iteration }}</span>
                <h2>{{ $title }}</h2>
                @foreach($paragraphs as $text)<p>{{ $text }}</p>@endforeach
            </div>
            <img src="{{ asset("img/$image.webp") }}" alt="{{ $title }}" style="object-position:{{ $position }}" loading="lazy">
        </div>
    </section>
@endforeach
<section class="section sand">
    <div class="narrow center">
        <h2 class="caps">When to Practice</h2>
        <div class="rule"></div>
        <p>Early morning before starting your day · Evening wind-down · Before meditation or journaling · Moments that need clarity and calm</p>
        <p><em>Consistency is more powerful than intensity.</em></p>
        <p style="margin-top:24px"><a class="btn btn-gold" href="{{ route('products') }}">Shop Ashvattha™</a></p>
    </div>
</section>
@endsection
