@extends('layouts.app')
@section('title', 'Philosophy — AUSHVERA')

@section('content')
<section class="section">
    <div class="narrow center">
        <p class="eyebrow">Rooted in wisdom. Guided by discipline.</p>
        <h1>The Aushvera Philosophy</h1>
        <div class="rule"></div>
        <p>At Aushvera, philosophy is not decoration — it is direction.</p>
    </div>
    <div class="wrap two" style="margin-top:44px">
        @foreach([
            ['Nature is Intelligent', ['For centuries, botanical knowledge has guided human well-being. Plants were not trends; they were foundations.', 'We believe that nature carries its own balance. Every formulation begins with honoring that balance rather than overpowering it.']],
            ['Discipline is Luxury', ['Luxury is not excess. It is precision.', 'From ingredient sourcing to final packaging, we operate with restraint and intention. Every decision reflects careful thought.']],
            ['Modern Living. Timeless Principles', ['Today\'s lifestyle demands efficiency. But efficiency should not erase heritage.', 'Aushvera bridges this space — where ancient plant wisdom meets contemporary standards of quality, hygiene, and presentation.']],
            ['Wellness as a Ritual', ['We believe wellness is not a product. It is a practice, shaped by small moments repeated with care.']],
        ] as [$title, $paragraphs])
            <div class="panel">
                <p class="eyebrow">Principle {{ $loop->iteration }}</p>
                <h3>{{ $title }}</h3>
                @foreach($paragraphs as $paragraph)<p>{{ $paragraph }}</p>@endforeach
            </div>
        @endforeach
    </div>
</section>
<section class="section sand">
    <div class="narrow center">
        <h2>A Philosophy That Endures</h2>
        <div class="rule"></div>
        <p>Aushvera stands for thoughtful creation, botanical respect and disciplined refinement. We are building more than formulations. We are building a legacy rooted in patience and guided by principle.</p>
    </div>
</section>
@endsection
