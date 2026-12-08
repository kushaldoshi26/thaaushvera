@extends('layouts.app')
@section('title', 'Forgot password — AUSHVERA')
@section('content')
<div class="auth panel">
    <h1 class="center">Forgot password</h1>
    <div class="center"><div class="rule"></div></div>
    @include('partials.errors')
    <p class="small muted center">We will email you a 6-digit code.</p>
    <form method="post" action="{{ route('password.email') }}">
        @csrf
        <div class="field"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required></div>
        <button class="btn btn-block" type="submit">Send code</button>
    </form>
</div>
@endsection
