<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ravindra Jayasinghe — Services</title>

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

        /* Navbar */
        .site-navbar {
            width: 100%;
            height: 109px;
            background-color: rgba(170, 25, 42, 1);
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
            letter-spacing: 0px;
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

        /* Services Hero Section (Exact same layout as About Hero: 100% x 800px) */
        .about-hero-section {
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

        .about-hero-inner {
            max-width: 1440px;
            height: 100%;
            margin: 0 auto;
            position: relative;
        }

        .about-hero-content {
            position: absolute;
            top: 165px;
            left: 96px;
            width: 670px;
            z-index: 2;
        }

        .about-hero-title {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 52px;
            line-height: 1.15;
            letter-spacing: -0.01em;
            color: #ffffff;
            margin-bottom: 24px;
        }

        .about-hero-desc {
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 16px;
            line-height: 1.65;
            color: rgba(255, 255, 255, 0.92);
            max-width: 610px;
        }

        .about-hero-image {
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

        .about-hero-scroll-indicator {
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

        /* Services Section */
        .services-section {
            width: 100%;
            background-color: #ffffff;
            padding: 72px 24px 80px;
        }

        .services-inner {
            max-width: 1248px;
            margin: 0 auto;
        }

        .services-header {
            text-align: center;
            max-width: 720px;
            margin: 0 auto 52px;
        }

        .services-heading {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 46px;
            line-height: 1.2;
            color: #111827;
            margin-bottom: 12px;
        }

        .services-heading span {
            color: #aa192a;
        }

        .services-subheading {
            font-size: 15px;
            line-height: 1.7;
            color: #4b5563;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
        }

        .service-card {
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 36px 30px;
            display: flex;
            flex-direction: column;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }

        .service-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 34px rgba(170, 25, 42, 0.12);
            border-color: rgba(170, 25, 42, 0.35);
        }

        .service-icon-wrap {
            width: 58px;
            height: 58px;
            border-radius: 14px;
            background-color: rgba(170, 25, 42, 0.08);
            color: #aa192a;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 22px;
        }

        .service-title {
            font-size: 20px;
            font-weight: 700;
            line-height: 1.35;
            color: #111827;
            margin-bottom: 12px;
        }

        .service-desc {
            font-size: 14px;
            line-height: 1.7;
            color: #4b5563;
            margin-bottom: 24px;
            flex: 1;
        }

        .service-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #aa192a;
            text-decoration: none;
            transition: gap 0.2s ease;
        }

        .service-link:hover {
            gap: 12px;
        }

        /* Process / How We Help Band */
        .process-band {
            width: 100%;
            background-color: #f8f9fa;
            padding: 72px 24px;
        }

        .process-inner {
            max-width: 1248px;
            margin: 0 auto;
        }

        .process-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
            margin-top: 40px;
        }

        .process-step {
            background-color: #ffffff;
            border-radius: 16px;
            padding: 32px 28px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05);
            position: relative;
        }

        .process-number {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 9999px;
            background-color: #aa192a;
            color: #ffffff;
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 18px;
        }

        .process-step-title {
            font-size: 18px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 8px;
        }

        .process-step-desc {
            font-size: 14px;
            line-height: 1.65;
            color: #4b5563;
        }

        /* Citizen Assistance CTA Banner */
        .services-cta-wrap {
            width: 100%;
            background-color: #ffffff;
            padding: 72px 24px 80px;
        }

        .services-cta-banner {
            max-width: 1248px;
            margin: 0 auto;
            padding: 44px 48px;
            border-radius: 16px;
            background: linear-gradient(120deg, #aa192a 0%, #881220 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 32px;
            flex-wrap: wrap;
        }

        .services-cta-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .services-cta-desc {
            font-size: 15px;
            color: rgba(255, 255, 255, 0.9);
            max-width: 660px;
        }

        .services-cta-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 13px 28px;
            border-radius: 8px;
            background-color: #f59e0b;
            color: #111827;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
            white-space: nowrap;
            transition: background-color 0.2s ease, transform 0.2s ease;
        }

        .services-cta-btn:hover {
            background-color: #fbbf24;
            transform: translateY(-1px);
        }

        /* Footer */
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
            line-height: 20px;
            color: rgba(255, 255, 255, 0.92);
            text-decoration: none;
            white-space: nowrap;
            transition: color 0.2s ease, opacity 0.2s ease;
        }

        .footer-page-link:hover {
            color: #fbbf24;
            opacity: 1;
        }

        .footer-meta {
            position: absolute;
            width: 540px;
            height: 69px;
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
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 16px;
            line-height: 34px;
            letter-spacing: 0px;
            white-space: nowrap;
        }

        .footer-link {
            color: #ffffff;
            text-decoration: none;
            transition: opacity 0.2s ease;
        }

        .footer-link:hover {
            opacity: 0.8;
        }

        .footer-sep {
            color: rgba(255, 255, 255, 0.75);
            font-weight: 500;
        }

        .footer-copyright {
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            font-size: 14px;
            line-height: 34px;
            letter-spacing: 0px;
            white-space: nowrap;
            color: rgba(255, 255, 255, 0.9);
        }

        /* Responsive adjustments */
        @media (max-width: 1280px) {
            .navbar-links {
                left: auto;
                right: 32px;
            }

            .about-hero-section {
                height: auto;
                min-height: 620px;
            }

            .about-hero-inner {
                padding: 64px 32px 0;
                display: grid;
                grid-template-columns: 1.15fr 0.85fr;
                align-items: end;
                gap: 24px;
            }

            .about-hero-content,
            .about-hero-image {
                position: static;
                width: 100%;
                height: auto;
            }

            .about-hero-content {
                padding-bottom: 64px;
            }

            .about-hero-title {
                font-size: 42px;
            }

            .about-hero-image {
                max-width: 500px;
                margin-left: auto;
            }

            .site-footer {
                height: auto;
            }

            .footer-inner {
                height: auto;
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

        @media (max-width: 1024px) {
            .services-grid,
            .process-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 24px;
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
                background-color: #d90000;
                flex-direction: column;
                align-items: flex-start;
                padding: 16px 24px;
                gap: 16px;
            }

            .navbar-links.is-open {
                display: flex;
            }

            .about-hero-inner {
                grid-template-columns: 1fr;
                text-align: center;
                padding: 48px 20px 0;
            }

            .about-hero-content {
                padding-bottom: 16px;
            }

            .about-hero-title {
                font-size: 32px;
            }

            .about-hero-desc {
                font-size: 14px;
                margin-left: auto;
                margin-right: auto;
            }

            .about-hero-image {
                max-width: 360px;
                margin: 0 auto;
            }

            .about-hero-scroll-indicator {
                display: none;
            }

            .services-section,
            .process-band,
            .services-cta-wrap {
                padding: 48px 16px;
            }

            .services-heading {
                font-size: 32px;
            }

            .services-grid,
            .process-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .services-cta-banner {
                padding: 32px 24px;
            }

            .services-cta-title {
                font-size: 22px;
            }

            .footer-inner {
                flex-direction: column;
                text-align: center;
            }

            .footer-page-nav {
                justify-content: center;
                gap: 14px 20px;
            }

            .footer-links {
                flex-wrap: wrap;
                justify-content: center;
                font-size: 14px;
                line-height: 1.6;
            }

            .footer-copyright {
                font-size: 13px;
                line-height: 1.6;
                margin-top: 8px;
            }
        }
    </style>
</head>
<body>
    @include('navbar')

    <main>
        <!-- Services Hero Section (Same layout as About Hero) -->
        <section class="about-hero-section" aria-label="Ravindra Jayasinghe Services">
            <div class="about-hero-inner">
                <div class="about-hero-content">
                    <h1 class="about-hero-title">
                        Dedicated To Progress<br>
                        Services &amp; Community<br>
                        Initiatives
                    </h1>
                    <p class="about-hero-desc">
                        Explore how Attorney-at-Law Ravindra Jayasinghe serves the people of Seethawaka and the Colombo District through legal guidance, public infrastructure development, education, and community welfare programs.
                    </p>
                </div>

                <img
                    src="{{ asset('images/home/intro 3 2.png') }}"
                    alt="Ravindra Jayasinghe"
                    class="about-hero-image"
                >

                <a href="#services-list" class="about-hero-scroll-indicator" aria-label="Scroll to Services">
                    <svg width="24" height="36" viewBox="0 0 24 36" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="2" y="2" width="20" height="32" rx="10"></rect>
                        <line x1="12" y1="8" x2="12" y2="14" stroke-linecap="round"></line>
                    </svg>
                </a>
            </div>
        </section>

        <!-- Core Services & Initiatives -->
        <section id="services-list" class="services-section" aria-label="Core Services">
            <div class="services-inner">
                <div class="services-header">
                    <h2 class="services-heading">Public <span>Services &amp; Focus Areas</span></h2>
                    <p class="services-subheading">
                        Committed to principled leadership, transparent administration, and practical solutions for everyday needs across the region.
                    </p>
                </div>

                <div class="services-grid">
                    <article class="service-card">
                        <div class="service-icon-wrap" aria-hidden="true">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            </svg>
                        </div>
                        <h3 class="service-title">Legal Guidance &amp; Advocacy</h3>
                        <p class="service-desc">
                            Drawing from experience as an Attorney-at-Law of the Supreme Court, providing citizens with fair, accessible legal direction and civic rights awareness.
                        </p>
                        <a href="{{ url('/contact') }}" class="service-link">
                            Request Support
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                    </article>

                    <article class="service-card">
                        <div class="service-icon-wrap" aria-hidden="true">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 21h18"></path>
                                <path d="M5 21V7l8-4v18"></path>
                                <path d="M19 21V11l-6-4"></path>
                            </svg>
                        </div>
                        <h3 class="service-title">Infrastructure &amp; Road Development</h3>
                        <p class="service-desc">
                            Advancing rural and urban road networks, clean water supply coordination, and modern public facilities across Seethawaka and Avissawella.
                        </p>
                        <a href="{{ url('/contact') }}" class="service-link">
                            Submit Proposal
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                    </article>

                    <article class="service-card">
                        <div class="service-icon-wrap" aria-hidden="true">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                                <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                            </svg>
                        </div>
                        <h3 class="service-title">Education &amp; Youth Development</h3>
                        <p class="service-desc">
                            Supporting school libraries, student leadership, debate and oratory programs, and vocational pathways to empower the next generation.
                        </p>
                        <a href="{{ url('/contact') }}" class="service-link">
                            Get Involved
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                    </article>

                    <article class="service-card">
                        <div class="service-icon-wrap" aria-hidden="true">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                            </svg>
                        </div>
                        <h3 class="service-title">Public Health &amp; Community Welfare</h3>
                        <p class="service-desc">
                            Coordinating medical outreach, senior citizen support, and poverty-alleviation initiatives to ensure no family is left behind.
                        </p>
                        <a href="{{ url('/contact') }}" class="service-link">
                            Learn More
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                    </article>

                    <article class="service-card">
                        <div class="service-icon-wrap" aria-hidden="true">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="2" y1="12" x2="22" y2="12"></line>
                                <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                            </svg>
                        </div>
                        <h3 class="service-title">Local Economy &amp; Tourism</h3>
                        <p class="service-desc">
                            Promoting regional markets, small-scale entrepreneurs, and eco-tourism opportunities to create sustainable jobs within the Colombo District.
                        </p>
                        <a href="{{ url('/contact') }}" class="service-link">
                            Partner With Us
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                    </article>

                    <article class="service-card">
                        <div class="service-icon-wrap" aria-hidden="true">
                            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                            </svg>
                        </div>
                        <h3 class="service-title">Citizen Grievance &amp; Office Desk</h3>
                        <p class="service-desc">
                            A direct channel for residents to voice local concerns, request administrative assistance, and follow up on public service matters.
                        </p>
                        <a href="{{ url('/contact') }}" class="service-link">
                            Contact Desk
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                    </article>
                </div>
            </div>
        </section>

        <!-- How We Serve -->
        <section class="process-band" aria-label="How We Serve">
            <div class="process-inner">
                <div class="services-header">
                    <h2 class="services-heading">How We <span>Serve You</span></h2>
                    <p class="services-subheading">
                        A clear, responsive process for connecting with our team and addressing community needs.
                    </p>
                </div>

                <div class="process-grid">
                    <div class="process-step">
                        <span class="process-number">01</span>
                        <h3 class="process-step-title">Share Your Request</h3>
                        <p class="process-step-desc">
                            Reach out via our Contact page, phone, or constituency office with details of your community concern or inquiry.
                        </p>
                    </div>

                    <div class="process-step">
                        <span class="process-number">02</span>
                        <h3 class="process-step-title">Review &amp; Assessment</h3>
                        <p class="process-step-desc">
                            Our team reviews each submission carefully and coordinates with relevant legal, municipal, or regional bodies.
                        </p>
                    </div>

                    <div class="process-step">
                        <span class="process-number">03</span>
                        <h3 class="process-step-title">Action &amp; Follow-Up</h3>
                        <p class="process-step-desc">
                            We work toward practical resolution and keep you informed with transparent, timely updates.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Banner -->
        <section class="services-cta-wrap" aria-label="Need Assistance">
            <div class="services-cta-banner">
                <div>
                    <h2 class="services-cta-title">Need Assistance or Want to Share a Community Proposal?</h2>
                    <p class="services-cta-desc">
                        Connect directly with Ravindra Jayasinghe’s office team for appointments, community initiatives, or public service inquiries.
                    </p>
                </div>
                <a href="{{ url('/contact') }}" class="services-cta-btn">
                    Reach Out Today
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </a>
            </div>
        </section>
    </main>

    @include('footer')
</body>
</html>

