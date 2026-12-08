@extends('layouts.app')
@section('title', 'Reset password — AUSHVERA')
@section('content')
<div class="auth panel">
    <h1 class="center">Reset password</h1>
    <div class="center"><div class="rule"></div></div>
    @include('partials.errors')
    <form method="post" action="{{ route('password.update') }}">
        @csrf
        <div class="field"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email', $email) }}" required></div>
        <div class="field"><label for="code">6-digit code</label><input id="code" name="code" inputmode="numeric" maxlength="6" required></div>
        <div class="field"><label for="password">New password</label><input id="password" type="password" name="password" minlength="8" required></div>
        <div class="field"><label for="password_confirmation">Repeat new password</label><input id="password_confirmation" type="password" name="password_confirmation" required></div>
        <button class="btn btn-block" type="submit">Change password</button>
    </form>
</div>
@endsection
