@extends('layouts.app')
@section('title', 'Sign in — AUSHVERA')
@section('content')
<div class="auth panel">
    <h1 class="center">Sign in</h1>
    <div class="center"><div class="rule"></div></div>
    @include('partials.errors')
    <form method="post" action="{{ route('login') }}">
        @csrf
        <div class="field"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required></div>
        <div class="field"><label for="password">Password</label><input id="password" type="password" name="password" autocomplete="current-password" required></div>
        <div class="field"><label class="check"><input type="checkbox" name="remember" value="1"> Keep me signed in</label></div>
        <button class="btn btn-block" type="submit">Sign in</button>
    </form>
    @include('partials.social-login')
    <p class="center small" style="margin-top:18px"><a href="{{ route('password.request') }}">Forgot password?</a><br>New here? <a href="{{ route('register') }}">Create an account</a></p>
</div>
@endsection
