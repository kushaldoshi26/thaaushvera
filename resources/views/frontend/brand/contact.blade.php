@extends('layouts.app')

@section('title', 'Contact AUSHVERA')
@section('description', 'Contact AUSHVERA GLOBALBIZ LLP in Gandhidham for customer support, distribution and export enquiries.')
@section('body-class', 'editorial-store')

@section('content')
<section class="editorial-page-hero">
    <div class="editorial-narrow">
        <h1>Contact AUSHVERA</h1>
        <p>AUSHVERA GLOBALBIZ LLP · Gandhidham, Kutch, Gujarat, India.</p>
        <a href="mailto:aushveraglobalbiz1718@gmail.com">aushveraglobalbiz1718@gmail.com</a>
    </div>
</section>
<section class="editorial-section">
    <div class="editorial-rail editorial-grid">
        <div>
            <h2>How Can We Help?</h2>
            <h3>Customer Support</h3><p>Ask about a product, an order or a delivery.</p>
            <h3>Business and Distribution Enquiries</h3><p>Tell us about your business and the region you serve.</p>
            <h3>International Trade and Export Enquiries</h3><p>Include the destination market and your enquiry.</p>
        </div>
        <form class="editorial-form" method="POST" action="{{ route('contact.post') }}">
            @csrf
            <h2>Send an Enquiry</h2>
            @if(session('contact_success'))<p role="status">{{ session('contact_success') }}</p>@endif
            @if($errors->any())
                <ul role="alert">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            @endif
            <label for="contact-name">Name</label>
            <input id="contact-name" name="name" autocomplete="name" value="{{ old('name') }}" required maxlength="100">
            <label for="contact-email">Email</label>
            <input id="contact-email" name="email" type="email" autocomplete="email" value="{{ old('email') }}" required maxlength="150">
            <label for="contact-subject">Subject</label>
            <input id="contact-subject" name="subject" value="{{ old('subject') }}" required maxlength="150">
            <label for="contact-message">Message</label>
            <textarea id="contact-message" name="message" rows="5" required maxlength="2000">{{ old('message') }}</textarea>
            <button class="editorial-button" type="submit">Send Message</button>
        </form>
    </div>
</section>
@endsection
