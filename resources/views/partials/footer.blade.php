<footer class="footer">
    <div class="wrap">
        <div class="cols3">
            <div>
                <a class="brand" href="{{ route('home') }}"><img src="{{ asset('img/logo.webp') }}" alt="">AUSHVERA</a>
                <p>Rooted in heritage. Refined for modern ritual.</p>
            </div>
            <div>
                <h4>Explore</h4>
                <ul>
                    <li><a href="{{ route('products') }}">Shop</a></li>
                    <li><a href="{{ route('ritual') }}">The Ritual</a></li>
                    <li><a href="{{ route('about') }}">Our Story</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>
            <div>
                <h4>Connect</h4>
                <ul>
                    <li>Gurukul Rd, Gandhidham, India 370201</li>
                    <li><a href="mailto:aushveraglobalbiz1718@gmail.com">aushveraglobalbiz1718@gmail.com</a></li>
                    <li><a href="https://www.instagram.com/theaushvera" rel="noopener" target="_blank">Instagram</a> · <a href="https://www.linkedin.com/in/aushvera-globalbiz-llp-322470380" rel="noopener" target="_blank">LinkedIn</a></li>
                </ul>
            </div>
        </div>
        <div class="copy">
            <span>© {{ date('Y') }} AUSHVERA. All rights reserved.</span>
            <span><a href="{{ route('terms') }}">Terms &amp; Conditions</a> · <a href="{{ route('privacy') }}">Privacy Policy</a></span>
        </div>
    </div>
</footer>
