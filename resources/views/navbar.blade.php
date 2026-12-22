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
            <li><a href="{{ url('/services') }}" class="nav-link">Services</a></li>
            <li><a href="{{ url('/media') }}" class="nav-link">Media</a></li>
            <li><a href="{{ url('/gallery') }}" class="nav-link">Gallery</a></li>
            <li><a href="{{ url('/contact') }}" class="nav-link">Contact Us</a></li>
        </ul>

        <div class="navbar-constituency">
            <span class="navbar-constituency-sub">කොළඹ දිස්ත්‍රි<span class="tight-join">ක්කය</span></span>
            <span class="navbar-constituency-main">අවිස්සාවෙල්ල ආසනය</span>
        </div>
    </div>
</nav>

<link href="https://fonts.googleapis.com/css2?family=Gemunu+Libre:wght@700;800&display=swap" rel="stylesheet">
<style>
    .navbar-constituency {
        position: absolute;
        right: 40px;
        top: 50%;
        transform: translateY(-50%);
        display: inline-flex;
        flex-direction: column;
        justify-content: center;
        line-height: 1.1;
        padding-left: 12px;
        border-left: 3px solid #fbbf24;
        white-space: nowrap;
        font-family: 'Gemunu Libre', sans-serif;
    }

    .navbar-constituency-sub {
        font-family: 'Gemunu Libre', sans-serif;
        font-size: 14px;
        font-weight: 800;
        font-style: italic;
        color: #fde68a;
        letter-spacing: 0;
    }

    .tight-join {
        margin-left: -0.24em;
    }

    .navbar-constituency-main {
        font-family: 'Gemunu Libre', sans-serif;
        font-size: 21px;
        font-weight: 800;
        font-style: italic;
        color: #ffffff;
        letter-spacing: 0;
        text-shadow: 0 2px 6px rgba(0, 0, 0, 0.28);
        margin-top: 2px;
    }

    @media (max-width: 1280px) and (min-width: 1025px) {
        .navbar-constituency {
            right: 24px;
        }

        .navbar-links {
            right: 215px;
        }
    }

    @media (max-width: 1024px) {
        .navbar-constituency {
            right: 68px;
        }
    }

    @media (max-width: 520px) {
        .navbar-constituency {
            display: none;
        }
    }
</style>

