@extends('layouts.app')

@section('title', 'The Collection — AUSHVERA')
@section('description', 'Explore Ashvattha Classic in the AUSHVERA botanical wellness collection.')
@section('body-class', 'editorial-store')

@section('content')
<section class="editorial-page-hero">
    <div class="editorial-narrow"><h1>The Collection</h1><p>Indian botanical heritage, thoughtfully presented.</p></div>
</section>
<section class="editorial-section">
    <div class="editorial-rail editorial-grid">
        <img class="editorial-product-image" src="{{ asset('assets/img/Ashvattha Classic.jpeg') }}" alt="AUSHVERA Ashvattha Classic bottle">
        <div><h2>Ashvattha Classic</h2><p>The Essence of a Sacred Leaf.</p><a class="editorial-button" href="{{ route('ashvattha') }}">Explore Ashvattha</a></div>
    </div>
</section>
@endsection
