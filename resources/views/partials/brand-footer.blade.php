<footer>
    <div class="footer-top">
        <a href="{{ route('home') }}" class="footer-logo" aria-label="AUSHVERA home">
            <img src="{{ asset('assets/img/logo.png') }}" alt="AUSHVERA">
        </a>
        <p class="footer-tagline">Where Purity Wears a Crown.</p>
        <p>An Indian Botanical Wellness House.</p>
    </div>
    <div class="footer-columns">
        <div class="footer-column">
            <h3>Explore</h3>
            <ul class="footer-links">
                @foreach(['home' => 'Home', 'about' => 'Our Story', 'philosophy' => 'Philosophy', 'products' => 'Collection', 'ritual' => 'Ritual', 'contact' => 'Contact'] as $name => $label)
                    <li><a href="{{ route($name) }}">{{ $label }}</a></li>
                @endforeach
            </ul>
        </div>
        <div class="footer-column">
            <h3>Customer Information</h3>
            <ul class="footer-links">
                @foreach(['faq' => 'FAQs', 'privacy' => 'Privacy Policy', 'terms' => 'Terms and Conditions', 'shipping' => 'Shipping and Delivery', 'returns' => 'Returns and Refunds', 'safety' => 'Product Safety and Storage'] as $name => $label)
                    <li><a href="{{ route($name) }}">{{ $label }}</a></li>
                @endforeach
            </ul>
        </div>
        <div class="footer-column">
            <h3>AUSHVERA GLOBALBIZ LLP</h3>
            <p>Gandhidham, Kutch, Gujarat, India.</p>
            <ul class="footer-contact"><li><a href="mailto:aushveraglobalbiz1718@gmail.com">aushveraglobalbiz1718@gmail.com</a></li></ul>
        </div>
    </div>
    <div class="footer-bottom"><p>© {{ date('Y') }} AUSHVERA GLOBALBIZ LLP</p></div>
</footer>
