@extends('layouts.app')

@section('title', 'Ashvattha Classic — AUSHVERA')
@section('description', 'Discover Ashvattha Classic, AUSHVERA’s 30 ml botanical liquid-drop formulation inspired by Ficus religiosa.')
@section('body-class', 'editorial-store')
@section('og_image', asset('assets/img/Ashvattha Classic.jpeg'))

@section('content')
<section class="editorial-section editorial-product">
    <div class="editorial-rail editorial-grid">
        <img class="editorial-product-image" src="{{ asset('assets/img/Ashvattha Classic.jpeg') }}" alt="AUSHVERA Ashvattha Classic bottle">
        <div>
            <p class="brand-wordmark">AUSHVERA</p>
            <h1>Ashvattha Classic</h1>
            <p class="editorial-lead">The Essence of a Sacred Leaf.</p>
            <p>Where Purity Wears a Crown.</p>
            <p>A concentrated botanical wellness formulation inspired by the traditional use of <i>Ficus religiosa</i>.</p>
            <dl class="editorial-specs">
                <dt>Net quantity</dt><dd>30 ml</dd>
                <dt>MRP</dt><dd>₹1,099</dd>
                <dt>Serving</dt><dd>One full dropper</dd>
                <dt>Preparation</dt><dd>Add to warm water, stir and sip.</dd>
            </dl>
            <a class="editorial-button" href="{{ route('contact') }}">Ask About Availability</a>
        </div>
    </div>
</section>
<section class="editorial-section editorial-muted">
    <div class="editorial-narrow">
        <h2>Quality, Considered at Every Step.</h2>
        <p>For the complete ingredient list, storage instructions, batch details and applicable label information, please contact AUSHVERA for the approved product label.</p>
        <a href="{{ route('safety') }}">Product safety and storage information</a>
    </div>
</section>
@endsection
