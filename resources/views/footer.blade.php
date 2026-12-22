
<footer class="site-footer">
    <div class="footer-inner">
        <a href="{{ url('/') }}" class="footer-logo-link" aria-label="Sri Lanka Podujana Peramuna">
            <img
                src="{{ asset('images/footer/footerlogo.png') }}"
                alt="Sri Lanka Podujana Peramuna Logo"
                class="footer-logo"
            >
        </a>

        <a href="{{ url('/') }}" class="footer-name-logo-link" aria-label="රවීන්ද්‍ර ජයසිංහ">
            <img
                src="{{ asset('images/raviname/new.png') }}"
                alt="රවීන්ද්‍ර ජයසිංහ"
                class="footer-name-logo"
            >
        </a>

        <nav class="footer-page-nav" aria-label="Footer site navigation">
            
            <a href="{{ url('/about-ravi') }}" class="footer-page-link">About Ravi</a>
            <a href="{{ url('/services') }}" class="footer-page-link">Services</a>
            <a href="{{ url('/media') }}" class="footer-page-link">Media</a>
            <a href="{{ url('/gallery') }}" class="footer-page-link">Gallery</a>
            <a href="{{ url('/contact') }}" class="footer-page-link">Contact Us</a>
        </nav>

        <div class="footer-meta">
            <nav class="footer-links" aria-label="Footer navigation">
                <a href="#privacy-policy" class="footer-link">Privacy Policy</a>
                <span class="footer-sep">|</span>
                <a href="#terms-of-service" class="footer-link">Terms of Service</a>
                <span class="footer-sep">|</span>
                <a href="#copyright-information" class="footer-link">Copyright Information</a>
            </nav>
            <p class="footer-copyright">
                Copyright &copy; 2027 Ravindra Shiran Jayasinghe | Web Design By SATASME
            </p>
        </div>
    </div>
</footer>

<style>
    .footer-name-logo-link {
        position: absolute;
        top: 84px;
        left: 340px;
        display: block;
        width: 390px;
        height: 200px;
    }

    .footer-name-logo {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    @media (max-width: 1280px) {
        .footer-name-logo-link {
            position: static;
            width: 230px;
            height: 120px;
        }
    }
</style>

