@extends('layouts.app')

@section('title', $title . ' — AUSHVERA')
@section('description', $description)
@section('body-class', 'editorial-store')

@section('content')
<section class="editorial-page-hero">
    <div class="editorial-narrow">
        <h1>{{ $title }}</h1>
        <p>{{ $description }}</p>
        @isset($tagline)<p class="editorial-lead">{{ $tagline }}</p>@endisset
        @if(in_array($page, ['terms', 'privacy', 'shipping', 'returns'], true) && (!app()->isProduction() || config('app.storefront_noindex')))
            <p>Staging policy draft for review.</p>
        @endif
    </div>
</section>
@if($page === 'faq')
<section class="editorial-section">
    <div class="editorial-narrow">
        @foreach($sections as $section)
        <details class="editorial-faq">
            <summary>{{ $section['title'] }}</summary>
            @foreach($section['paragraphs'] as $paragraph)<p>{{ $paragraph }}</p>@endforeach
        </details>
        @endforeach
        <p><a href="{{ route('contact') }}">Contact AUSHVERA</a></p>
    </div>
</section>
@else
@foreach($sections as $section)
<section class="editorial-section {{ ($section['signature'] ?? false) ? 'editorial-signature' : '' }}">
    <div class="editorial-narrow">
        <h2>{{ $section['title'] }}</h2>
        @foreach($section['paragraphs'] as $paragraph)
        <p>{{ $paragraph }}</p>
        @endforeach
    </div>
</section>
@endforeach
@endif
@if(isset($extra))
    @include($extra)
@endif
@endsection
