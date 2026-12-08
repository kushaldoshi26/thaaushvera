@extends('layouts.app')
@section('title', 'Create account — AUSHVERA')
@section('content')
<div class="auth panel">
    <h1 class="center">Create account</h1>
    <div class="center"><div class="rule"></div></div>
    @include('partials.errors')
    <form method="post" action="{{ route('register') }}">
        @csrf
        <div class="field"><label for="name">Full name</label><input id="name" name="name" value="{{ old('name') }}" autocomplete="name" required></div>
        <div class="field"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required></div>
        <div class="field"><label for="phone">Mobile number (optional)</label><input id="phone" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel"></div>
        <div class="field"><label for="password">Password (8+ characters)</label><input id="password" type="password" name="password" autocomplete="new-password" minlength="8" required></div>
        <div class="field"><label for="password_confirmation">Repeat password</label><input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required></div>
        <button class="btn btn-block" type="submit">Create account</button>
    </form>
    @include('partials.social-login')
    <p class="center small" style="margin-top:18px">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
</div>
@endsection
