<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ravindra Jayasinghe — Contact Us</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 109px;
            overflow-x: clip;
        }

        body {
            font-family: 'Poppins', 'Inter', sans-serif;
            background-color: #ffffff;
            color: #111827;
            overflow-x: clip;
            width: 100%;
        }

        main {
            width: 100%;
            overflow-x: clip;
        }

        /* Shared Navbar */
        .site-navbar {
            width: 100%;
            height: 109px;
            background-color: #aa192a;
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.12);
        }

        .navbar-inner {
            max-width: 1440px;
            height: 109px;
            margin: 0 auto;
            position: relative;
        }

        .navbar-brand {
            display: block;
        }

        .navbar-logo {
            position: absolute;
            width: 79px;
            height: 92px;
            top: 11px;
            left: 56px;
            object-fit: contain;
        }

        .navbar-name-logo {
            position: absolute;
            width: 186px;
            height: 93px;
            top: 16px;
            left: 122px;
            object-fit: contain;
        }

        .navbar-links {
            position: absolute;
            top: 44px;
            left: 539px;
            height: 20px;
            display: flex;
            align-items: center;
            gap: 36px;
            list-style: none;
        }

        .nav-link {
            font-family: 'Inter', sans-serif;
            font-weight: 700;
            font-size: 14px;
            line-height: 20px;
            color: #ffffff;
            text-decoration: none;
            white-space: nowrap;
            transition: opacity 0.2s ease;
        }

        .nav-link:hover {
            opacity: 0.85;
        }

        .navbar-toggle {
            display: none;
            position: absolute;
            right: 24px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            cursor: pointer;
            padding: 8px;
            flex-direction: column;
            gap: 5px;
        }

        .navbar-toggle span {
            display: block;
            width: 24px;
            height: 2px;
            background-color: #ffffff;
            border-radius: 2px;
        }

        /* Contact Hero Section (Exact same layout as About Hero: 100% x 800px) */
        .contact-hero {
            width: 100%;
            height: 800px;
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(circle at 22% 30%, rgba(251, 146, 60, 0.28) 0%, transparent 40%),
                radial-gradient(circle at 75% 22%, rgba(245, 158, 11, 0.22) 0%, transparent 38%),
                radial-gradient(circle at 60% 78%, rgba(220, 38, 38, 0.35) 0%, transparent 45%),
                linear-gradient(120deg, #991322 0%, #b91c2e 48%, #730d19 100%);
        }

        .contact-container {
            max-width: 1440px;
            height: 100%;
            margin: 0 auto;
            position: relative;
        }

        .contact-left {
            position: absolute;
            top: 165px;
            left: 96px;
            width: 670px;
            z-index: 2;
        }

        .contact-title {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 52px;
            line-height: 1.15;
            letter-spacing: -0.01em;
            color: #ffffff;
            margin-bottom: 24px;
        }

        .contact-desc {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 16px;
            line-height: 1.65;
            color: rgba(255, 255, 255, 0.92);
            max-width: 610px;
        }

        .contact-hero-name-logo {
            display: block;
            width: 420px;
            max-width: 100%;
            height: auto;
            margin-top: 20px;
            object-fit: contain;
        }

        .contact-portrait {
            position: absolute;
            right: -65px;
            bottom: 0;
            width: 720px;
            height: 790px;
            object-fit: contain;
            object-position: bottom center;
            z-index: 2;
            pointer-events: none;
            margin-bottom: -10px;
        }

        .contact-hero-scroll-indicator {
            position: absolute;
            bottom: 26px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 3;
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            animation: heroScrollBounce 2s infinite;
        }

        @keyframes heroScrollBounce {
            0%, 100% {
                transform: translate(-50%, 0);
            }
            50% {
                transform: translate(-50%, 6px);
            }
        }

        /* CTA Banner */
        .about-cta-section {
            padding: 80px 24px 64px;
            background-color: #ffffff;
        }

        .about-cta-banner {
            max-width: 1200px;
            min-height: 245px;
            margin: 0 auto;
            background-color: #aa192a;
            border-radius: 10px;
            padding: 48px 56px;
            position: relative;
        }

        .about-cta-group {
            display: flex;
            gap: 72px;
            max-width: 660px;
        }

        .about-cta-col-1,
        .about-cta-col-2 {
            flex: 1;
        }

        .about-cta-title {
            font-size: 22px;
            font-weight: 700;
            line-height: 1.3;
            color: #ffffff;
            margin-bottom: 20px;
        }

        .about-cta-subtitle {
            font-size: 14px;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.92);
            margin-bottom: 14px;
        }

        .about-cta-arrow-link {
            display: inline-flex;
            color: #facc15;
            transition: transform 0.2s ease;
        }

        .about-cta-arrow-link:hover {
            transform: translateX(4px);
        }

        .about-cta-portrait {
            position: absolute;
            right: 48px;
            bottom: 0;
            height: 295px;
            width: auto;
            object-fit: contain;
            pointer-events: none;
        }

         /* Reach Out Section */
        .reach-out-section {
            width: 100%;
            background-color: #ffffff;
            padding: 72px 24px 0;
        }

        .reach-out-inner {
            max-width: 1200px;
            min-height: 654px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 520px minmax(0, 620px);
            align-items: center;
            justify-content: center;
            gap: 48px;
        }

        .reach-out-image {
            width: 100%;
            max-width: 520px;
            height: 654px;
            object-fit: contain;
            object-position: bottom center;
            align-self: end;
            margin-bottom: 50px;
        }

        .reach-out-content {
            display: flex;
            flex-direction: column;
        }

        .reach-out-heading {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 52px;
            line-height: 1.3;
            letter-spacing: 0px;
            color: #000000;
            margin-bottom: 12px;
        }

        .reach-out-accent {
            color: #aa192a;
        }

        .reach-out-label {
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            font-size: 18px;
            line-height: 32px;
            letter-spacing: 0px;
            color: rgba(0, 0, 0, 0.5);
            margin-bottom: 28px;
        }

        .reach-out-item {
            display: flex;
            align-items: flex-start;
            gap: 24px;
            padding-left: 24px;
        }

        .reach-out-address {
            margin-bottom: 28px;
        }

        .reach-out-email {
            margin-bottom: 28px;
        }

        .reach-out-phone {
            margin-bottom: 0;
        }

        .reach-out-icon {
            width: 51px;
            height: 51px;
            flex-shrink: 0;
            color: #aa192a;
            margin-top: 12px;
        }

        .reach-out-item-title {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 15px;
            line-height: 22px;
            color: #111827;
            margin-bottom: 4px;
        }

        .reach-out-item-text {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 13px;
            line-height: 20px;
            color: #374151;
        }

        .reach-out-item-text strong {
            font-weight: 600;
            color: #111827;
        }

        .reach-out-item-text a {
            color: inherit;
            text-decoration: none;
        }

        .reach-out-item-text a:hover {
            text-decoration: underline;
        }


        /* Shared Footer */
        .site-footer {
            width: 100%;
            height: 318px;
            background-color: #aa192a;
        }

        .footer-inner {
            max-width: 1440px;
            height: 318px;
            margin: 0 auto;
            position: relative;
        }

        .footer-logo-link {
            position: absolute;
            top: 44px;
            left: 96px;
            display: block;
            width: 231px;
            height: 231px;
        }

        .footer-logo {
            width: 231px;
            height: 231px;
            object-fit: contain;
        }

        .footer-page-nav {
            position: absolute;
            top: 112px;
            right: 120px;
            width: 477px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 28px;
            padding-bottom: 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.22);
        }

        .footer-page-link {
            font-family: 'Inter', 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.92);
            text-decoration: none;
            white-space: nowrap;
            transition: color 0.2s ease;
        }

        .footer-page-link:hover {
            color: #fbbf24;
        }

        .footer-meta {
            position: absolute;
            width: 540px;
            top: 194px;
            right: 88px;
            color: #ffffff;
            text-align: center;
        }

        .footer-links {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-weight: 700;
            font-size: 16px;
            line-height: 34px;
            white-space: nowrap;
        }

        .footer-link {
            color: #ffffff;
            text-decoration: none;
        }

        .footer-link:hover {
            opacity: 0.8;
        }

        .footer-sep {
            color: rgba(255, 255, 255, 0.75);
        }

        .footer-copyright {
            font-weight: 500;
            font-size: 14px;
            line-height: 34px;
            white-space: nowrap;
            color: rgba(255, 255, 255, 0.9);
        }

        /* Responsive */
        @media (max-width: 1280px) {
            .navbar-links {
                left: auto;
                right: 32px;
            }

            .contact-hero {
                height: auto;
                min-height: 620px;
            }

            .contact-container {
                padding: 64px 32px 0;
                display: grid;
                grid-template-columns: 1.15fr 0.85fr;
                align-items: end;
                gap: 24px;
            }

            .contact-left,
            .contact-portrait {
                position: static;
                width: 100%;
                height: auto;
            }

            .contact-left {
                padding-bottom: 64px;
            }

            .contact-title {
                font-size: 42px;
            }

            .contact-portrait {
                max-width: 500px;
                margin-left: auto;
                margin-bottom: 0;
            }

            .reach-out-section {
                padding: 56px 24px 40px;
            }

            .reach-out-inner {
                min-height: auto;
                grid-template-columns: 1fr 1.15fr;
                gap: 40px;
            }

            .reach-out-image {
                max-width: 440px;
                height: auto;
                margin-bottom: 0;
            }

            .reach-out-heading {
                font-size: 44px;
            }

            .site-footer,
            .footer-inner {
                height: auto;
            }

            .footer-inner {
                padding: 40px 24px;
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 24px;
            }

            .footer-logo-link,
            .footer-page-nav,
            .footer-meta {
                position: static;
                width: auto;
                height: auto;
            }

            .footer-page-nav {
                flex-wrap: wrap;
                gap: 18px;
                padding-bottom: 12px;
            }

            .footer-logo-link,
            .footer-logo {
                width: 180px;
                height: 180px;
            }
        }

        @media (max-width: 900px) {
            .about-cta-section {
                padding: 48px 16px;
            }

            .about-cta-banner {
                padding: 36px 24px 0;
                text-align: center;
            }

            .about-cta-group {
                flex-direction: column;
                gap: 32px;
                max-width: 100%;
            }

            .about-cta-portrait {
                position: static;
                display: block;
                margin: 24px auto 0;
                height: auto;
                max-width: 260px;
                width: 100%;
            }
        }

        @media (max-width: 768px) {
            .navbar-logo {
                left: 16px;
                width: 60px;
                height: 70px;
                top: 20px;
            }

            .navbar-name-logo {
                left: 84px;
                width: 145px;
                height: 72px;
                top: 20px;
            }

            .navbar-toggle {
                display: flex;
            }

            .navbar-links {
                display: none;
                position: absolute;
                top: 109px;
                left: 0;
                right: 0;
                height: auto;
                background-color: rgba(170, 25, 42, 0.98);
                flex-direction: column;
                align-items: center;
                text-align: center;
                padding: 16px 24px;
                gap: 16px;
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            }

            .navbar-links.is-open {
                display: flex;
            }

            .contact-container {
                grid-template-columns: 1fr;
                text-align: center;
                padding: 48px 20px 0;
            }

            .contact-left {
                padding-bottom: 16px;
            }

            .contact-title {
                font-size: 32px;
            }

            .contact-desc {
                font-size: 14px;
                margin-left: auto;
                margin-right: auto;
            }

            .contact-portrait {
                max-width: 360px;
                margin: 0 auto;
            }

            .contact-hero-scroll-indicator {
                display: none;
            }

            .reach-out-section {
                padding: 40px 20px 32px;
            }

            .reach-out-inner {
                grid-template-columns: 1fr;
                justify-items: center;
                text-align: center;
                gap: 28px;
            }

            .reach-out-image {
                max-width: 320px;
                margin: 0 auto;
            }

            .reach-out-content {
                align-items: center;
            }

            .reach-out-heading {
                font-size: 32px;
                line-height: 1.3;
            }

            .reach-out-item {
                padding-left: 0;
                flex-direction: column;
                align-items: center;
                text-align: center;
                gap: 10px;
            }

            .reach-out-icon {
                margin-top: 0;
            }

            .footer-inner {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }

            .footer-page-nav,
            .footer-links {
                flex-wrap: wrap;
                justify-content: center;
                white-space: normal;
            }

            .footer-copyright {
                font-size: 13px;
                line-height: 1.6;
                margin-top: 8px;
                white-space: normal;
            }
        }
    </style>
</head>
<body>
    @include('navbar')

    <main>
        <section class="contact-hero" aria-label="Contact Us">
            <div class="contact-container">
                <div class="contact-left">
                    <h1 class="contact-title">
                        Connect With Us Let’s<br>
                        Build A Better Sri<br>
                        Lanka Together
                    </h1>
                    <p class="contact-desc">
                        We’d love to hear from you! Your thoughts and feedback are crucial as we work to create positive change and strengthen our community. Let’s join forces and make a meaningful difference together.
                    </p>
                    <img
                        src="{{ asset('images/raviname/new.png') }}"
                        alt="රවීන්ද්‍ර ජයසිංහ"
                        class="contact-hero-name-logo"
                    >
                </div>

                <img
                    src="{{ asset('images/home/intro 3 2.png') }}"
                    alt="Ravindra Jayasinghe"
                    class="contact-portrait"
                >

                <a href="#contact-us" class="contact-hero-scroll-indicator" aria-label="Scroll to Contact Details">
                    <svg width="24" height="36" viewBox="0 0 24 36" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="2" y="2" width="20" height="32" rx="10"></rect>
                        <line x1="12" y1="8" x2="12" y2="14" stroke-linecap="round"></line>
                    </svg>
                </a>
            </div>
        </section>

        <!-- Bottom CTA Banner -->
        <section class="about-cta-section" aria-label="Movement and Vision">
            <div class="about-cta-banner">
                <div class="about-cta-group">
                    <div class="about-cta-col-1">
                        <h3 class="about-cta-title">Join The Movement:<br>Make A Difference</h3>
                        <p class="about-cta-subtitle">Join Team Ravindra Jayasinghe</p>
                        <a href="#join-team" class="about-cta-arrow-link" aria-label="Join Team Ravindra Jayasinghe">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="3" y1="12" x2="21" y2="12"></line>
                                <polyline points="15 6 21 12 15 18"></polyline>
                            </svg>
                        </a>
                    </div>

                    <div class="about-cta-col-2">
                        <h3 class="about-cta-title">Submit Your Vision<br>For Sri Lanka</h3>
                        <p class="about-cta-subtitle">Share Your Ideas</p>
                        <a href="#share-ideas" class="about-cta-arrow-link" aria-label="Share Your Ideas">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="3" y1="12" x2="21" y2="12"></line>
                                <polyline points="15 6 21 12 15 18"></polyline>
                            </svg>
                        </a>
                    </div>
                </div>

                <img
                    src="{{ asset('images/home/intro 3 2.png') }}"
                    alt="Ravindra Jayasinghe"
                    class="about-cta-portrait"
                >
            </div>
        </section>
        
               <!-- Reach Out Section -->
        <section id="contact-us" class="reach-out-section" aria-label="Reach Out">
            <div class="reach-out-inner">
                <img
                    src="{{ asset('images/home/Group 6.jpeg') }}"
                    alt="Ravindra Jayasinghe"
                    class="reach-out-image"
                >

                <div class="reach-out-content">
                    <h2 class="reach-out-heading">
                        Reach Out to <span class="reach-out-accent">Ravindra Jayasinghe,'s</span> Team
                    </h2>

                    <p class="reach-out-label">Contact details</p>

                    <div class="reach-out-item reach-out-address">
                        <svg class="reach-out-icon" viewBox="0 0 51 51" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M8 22L25.5 8L43 22"></path>
                            <path d="M13 19V41H28"></path>
                            <path d="M36 27C39.3137 27 42 29.6863 42 33C42 37.5 36 43 36 43C36 43 30 37.5 30 33C30 29.6863 32.6863 27 36 27Z"></path>
                            <circle cx="36" cy="33" r="2"></circle>
                        </svg>
                        <div>
                            <h3 class="reach-out-item-title">ADDRESS</h3>
                            <div class="reach-out-item-text">
                                <p><strong>Seethawaka Office Address: .</strong></p>
                                <p>First Floor, 44B,</p>
                                <p>High-Level Road,</p>
                                <p>Kaluaggala, Sri Lanka.</p>
                            </div>
                        </div>
                    </div>

                    <div class="reach-out-item reach-out-email">
                        <svg class="reach-out-icon" viewBox="0 0 51 51" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="7" y="12" width="37" height="27" rx="3"></rect>
                            <path d="M8 14L25.5 28L43 14"></path>
                        </svg>
                        <div>
                            <h3 class="reach-out-item-title">EMAIL</h3>
                            <div class="reach-out-item-text">
                                <p><strong>General Inquiries:</strong> <a href="mailto:connect@namalconnect.com">connect@namalconnect.com</a></p>
                                <p><strong>SLPP Office:</strong> <a href="mailto:info@ravindrajayasinghe.com">info@ravindrajayasinghe.com</a></p>
                            </div>
                        </div>
                    </div>

                    <div class="reach-out-item reach-out-phone">
                        <svg class="reach-out-icon" viewBox="0 0 51 51" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M13 10H20L23 18L18.5 21C20.5 25.2 23.8 28.5 28 30.5L31 26L39 29V36C39 38.2 37.2 40 35 40C21.2 39.2 11.8 29.8 11 16C11 13.8 12.8 12 13 10Z"></path>
                        </svg>
                        <div>
                            <h3 class="reach-out-item-title">PHONE NUMBERS</h3>
                            <div class="reach-out-item-text">
                                <p><strong>Seethawaka Office:</strong> <a href="tel:+94777711229">+94 77 7711229</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('footer')
</body>
</html>

