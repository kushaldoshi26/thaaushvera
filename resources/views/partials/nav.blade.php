@php($links = ['home' => 'Home', 'products' => 'Shop', 'about' => 'About', 'philosophy' => 'Philosophy', 'ritual' => 'Ritual', 'contact' => 'Contact'])
<header class="header">
    <div class="wrap">
        <a class="brand" href="{{ route('home') }}"><img src="{{ asset('img/logo.webp') }}" alt="">AUSHVERA</a>
        <nav class="nav" id="nav" aria-label="Main">
            @foreach($links as $route => $label)
                <a href="{{ route($route) }}" @class(['on' => request()->routeIs($route)])>{{ $label }}</a>
            @endforeach
        </nav>
        <div class="tools">
            <a class="icon" href="{{ route('cart') }}" aria-label="Cart">
                <svg viewBox="0 0 24 24"><path d="M6 7h12l1 14H5L6 7z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg>
                <span class="badge" id="cartCount" hidden>0</span>
            </a>
            <a class="icon" href="{{ auth()->check() ? (in_array(auth()->user()->role, ['admin', 'super_admin']) ? route('admin.dashboard') : route('account')) : route('login') }}" aria-label="{{ auth()->check() ? 'My account' : 'Sign in' }}">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
            </a>
            <button class="icon burger" id="burger" type="button" aria-label="Menu" aria-expanded="false">
                <svg viewBox="0 0 24 24"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
            </button>
        </div>
    </div>
</header>
