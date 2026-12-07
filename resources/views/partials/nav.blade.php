<nav class="nav-home" id="siteNav">
    <div class="nav-container">
        <!-- Left Links (desktop only) -->
        <div class="nav-left">
            <ul class="nav-links">
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">HOME</a></li>
                <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">OUR STORY</a></li>
                <li><a href="{{ route('philosophy') }}" class="{{ request()->routeIs('philosophy') ? 'active' : '' }}">PHILOSOPHY</a></li>
            </ul>
        </div>

        <!-- Logo Center -->
        <a class="nav-center" href="{{ route('home') }}">
            <img src="{{ asset('assets/img/logo.png') }}" alt="AUSHVERA Logo" class="nav-logo" onerror="this.style.display='none'">
            <span>AUSHVERA</span>
        </a>

        <!-- Right Links + Icons -->
        <div class="nav-right">
            <ul class="nav-links">
                <li><a href="{{ route('products') }}" class="{{ request()->routeIs('products', 'ashvattha') ? 'active' : '' }}">COLLECTION</a></li>
                <li><a href="{{ route('ritual') }}" class="{{ request()->routeIs('ritual') ? 'active' : '' }}">RITUAL</a></li>
                <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">CONTACT</a></li>
            </ul>
            <!-- Cart Icon -->
            <a href="{{ route('cart') }}" class="cart-icon" aria-label="Cart">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="9" cy="21" r="1"/>
                    <circle cx="20" cy="21" r="1"/>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                </svg>
                <span class="cart-count" id="cartBadge" style="display:none;">0</span>
            </a>
            <!-- Profile Icon -->
            <a href="{{ route(auth()->user()?->is_active !== false && in_array(auth()->user()?->role, ['admin', 'super_admin'], true) ? 'admin.dashboard' : 'profile') }}" class="nav-icon" id="profileIcon" aria-label="Account">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M6 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/>
                </svg>
            </a>
            <!-- Mobile burger (inside nav-right so it stays on the right) -->
            <button class="nav-burger" id="navBurger" type="button" aria-label="Open Menu" aria-expanded="false" aria-controls="navDrawer">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>

    <!-- Mobile Drawer -->
    <div class="nav-drawer" id="navDrawer" inert>
        <div class="nav-drawer-header">
            <span>AUSHVERA</span>
            <button class="nav-drawer-close" id="navClose" type="button" aria-label="Close Menu">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <ul class="nav-drawer-links">
            <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
            <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">Our Story</a></li>
            <li><a href="{{ route('philosophy') }}" class="{{ request()->routeIs('philosophy') ? 'active' : '' }}">Philosophy</a></li>
            <li><a href="{{ route('products') }}" class="{{ request()->routeIs('products', 'ashvattha') ? 'active' : '' }}">Collection</a></li>
            <li><a href="{{ route('ritual') }}" class="{{ request()->routeIs('ritual') ? 'active' : '' }}">Ritual</a></li>
            <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a></li>
            <li><a href="{{ route('cart') }}" class="{{ request()->routeIs('cart') ? 'active' : '' }}">Cart</a></li>
            <li><a href="{{ route('profile') }}" class="{{ request()->routeIs('profile') ? 'active' : '' }}">Login / Profile</a></li>
        </ul>
    </div>
    <div class="nav-overlay" id="navOverlay"></div>
</nav>

<script>
(function() {
    const burger = document.getElementById('navBurger');
    const close = document.getElementById('navClose');
    const drawer = document.getElementById('navDrawer');
    const overlay = document.getElementById('navOverlay');
    const nav = document.getElementById('siteNav');

    const mobile = window.matchMedia('(max-width: 900px)');

    function openDrawer() {
        drawer.inert = false;
        drawer.classList.add('open');
        overlay.classList.add('show');
        burger.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';
        close.focus();
    }

    function closeDrawer() {
        if (!drawer.classList.contains('open')) return;

        burger.setAttribute('aria-expanded', 'false');
        (mobile.matches ? burger : nav.querySelector('.nav-center')).focus();
        drawer.inert = true;
        drawer.classList.remove('open');
        overlay.classList.remove('show');
        document.body.style.overflow = '';
    }

    burger.addEventListener('click', openDrawer);
    close.addEventListener('click', closeDrawer);
    overlay.addEventListener('click', closeDrawer);
    mobile.addEventListener('change', event => {
        if (!event.matches) closeDrawer();
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') closeDrawer();
    });

    // Scroll effect
    window.addEventListener('scroll', function() {
        nav.classList.toggle('scrolled', window.scrollY > 50);
    }, { passive: true });

    function updateCartBadge() {
        const cart = JSON.parse(localStorage.getItem('cart') || '[]');
        const count = cart.reduce((s, i) => s + (i.quantity || 1), 0);
        const el = document.getElementById('cartBadge');
        if (el) { el.textContent = count; el.style.display = count > 0 ? 'inline-flex' : 'none'; }
    }
    updateCartBadge();
    window.addEventListener('cart-updated', updateCartBadge);

})();
</script>
