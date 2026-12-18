<nav class="site-navbar">
    <div class="navbar-inner">
        <a href="{{ url('/') }}" class="navbar-brand" aria-label="Ravindra Jayasinghe Home">
            <img
                src="{{ asset('images/logo/logo-n.png') }}"
                alt="Lotus Logo"
                class="navbar-logo"
            >
            <img
                src="{{ asset('images/raviname/new.png') }}"
                alt="රවීන්ද්‍ර ජයසිංහ"
                class="navbar-name-logo"
            >
        </a>

        <button
            type="button"
            class="navbar-toggle"
            aria-label="Toggle navigation"
            aria-expanded="false"
            onclick="document.getElementById('navbar-links').classList.toggle('is-open')"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>

        <ul id="navbar-links" class="navbar-links">
            <li><a href="{{ url('/about-ravi') }}" class="nav-link">About Ravi</a></li>
            <li><a href="{{ url('/#services') }}" class="nav-link">Services</a></li>
            <li><a href="{{ url('/#media') }}" class="nav-link">Media</a></li>
            <li><a href="{{ url('/#gallery') }}" class="nav-link">Gallery</a></li>
            <li><a href="{{ url('/#contact-us') }}" class="nav-link">Contact Us</a></li>
        </ul>
    </div>
</nav>

