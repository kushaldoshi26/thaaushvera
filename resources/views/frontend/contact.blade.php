@extends('layouts.app')
@section('title', 'Contact Us — AUSHVERA')

@section('content')
<section class="section">
    <div class="wrap split top">
        <div>
            <p class="eyebrow">Contact</p>
            <h1>Get in Touch</h1>
            <div class="rule"></div>
            <p>Questions about our products, your order, or a business enquiry? We would love to hear from you.</p>
            <p><strong>Email</strong><br><a href="mailto:aushveraglobalbiz1718@gmail.com">aushveraglobalbiz1718@gmail.com</a></p>
            <p><strong>Address</strong><br>Gurukul Rd, Gandhidham, India 370201</p>
            <img src="{{ asset('img/box-open.webp') }}" alt="Ashvattha Classic gift box" style="margin-top:24px" loading="lazy">
        </div>
        <form class="panel" method="post" action="{{ route('contact.post') }}">
            @csrf
            @if(session('contact_success'))<div class="alert">{{ session('contact_success') }}</div>@endif
            @include('partials.errors')
            <div class="field"><label for="name">Your name</label><input id="name" name="name" value="{{ old('name') }}" required maxlength="100"></div>
            <div class="field"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required></div>
            <div class="field"><label for="message">Message</label><textarea id="message" name="message" rows="6" required minlength="10" maxlength="2000">{{ old('message') }}</textarea></div>
            <button class="btn btn-block" type="submit">Send message</button>
        </form>
    </div>
</section>
@endsection
