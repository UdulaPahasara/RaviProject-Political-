<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ravindra Jayasinghe — Media</title>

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

        /* Media Hero Section (Same layout as About Hero: 100% x 800px) */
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

        .about-hero-name-logo {
            display: block;
            width: 420px;
            max-width: 100%;
            height: auto;
            margin-top: 20px;
            object-fit: contain;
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

        /* Media Hub Section */
        .media-hub-section {
            width: 100%;
            background-color: #ffffff;
            padding: 72px 24px 88px;
        }

        .media-hub-inner {
            max-width: 1248px;
            margin: 0 auto;
        }

        .media-section-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }

        .media-section-title {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 42px;
            line-height: 1.2;
            color: #111827;
        }

        .media-section-title span {
            color: #aa192a;
        }

        .media-section-subtitle {
            font-size: 15px;
            color: #4b5563;
            margin-top: 8px;
        }

        .media-filter-tabs {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .media-filter-btn {
            padding: 9px 20px;
            border-radius: 9999px;
            border: 1px solid #e5e7eb;
            background-color: #f9fafb;
            color: #374151;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .media-filter-btn:hover {
            border-color: #aa192a;
            color: #aa192a;
        }

        .media-filter-btn.is-active {
            background-color: #aa192a;
            border-color: #aa192a;
            color: #ffffff;
        }

        /* Featured Media Spotlight */
        .media-featured-card {
            display: grid;
            grid-template-columns: 1.15fr 1fr;
            background-color: #f9fafb;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.08);
            margin-bottom: 48px;
        }

        .media-featured-card.is-hidden {
            display: none;
        }

        .media-featured-thumb {
            position: relative;
            min-height: 360px;
            background-color: #111827;
            overflow: hidden;
        }

        .media-featured-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
            display: block;
            transition: transform 0.4s ease;
        }

        .media-featured-card:hover .media-featured-thumb img {
            transform: scale(1.04);
        }

        .media-featured-badge {
            position: absolute;
            top: 20px;
            left: 20px;
            padding: 6px 14px;
            border-radius: 9999px;
            background-color: #aa192a;
            color: #ffffff;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.03em;
            text-transform: uppercase;
        }

        .media-featured-body {
            padding: 44px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .media-meta-row {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
            font-weight: 500;
            color: #6b7280;
            margin-bottom: 14px;
        }

        .media-tag {
            color: #aa192a;
            font-weight: 600;
        }

        .media-featured-title {
            font-size: 26px;
            font-weight: 700;
            line-height: 1.35;
            color: #111827;
            margin-bottom: 14px;
        }

        .media-featured-excerpt {
            font-size: 15px;
            line-height: 1.7;
            color: #4b5563;
            margin-bottom: 26px;
        }

        .media-action-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            align-self: flex-start;
            padding: 10px 22px;
            border-radius: 6px;
            background-color: #aa192a;
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: background-color 0.2s ease, transform 0.2s ease;
        }

        .media-action-link:hover {
            background-color: #8c1422;
            transform: translateY(-1px);
        }

        /* 3-Column Media Grid */
        .media-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
        }

        .media-card {
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .media-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 30px rgba(0, 0, 0, 0.1);
        }

        .media-card.is-hidden {
            display: none;
        }

        .media-card-thumb {
            position: relative;
            height: 220px;
            background-color: #f3f4f6;
            overflow: hidden;
        }

        .media-card-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
            display: block;
            transition: transform 0.4s ease;
        }

        .media-card:hover .media-card-thumb img {
            transform: scale(1.05);
        }

        .media-card-category {
            position: absolute;
            top: 14px;
            left: 14px;
            padding: 5px 12px;
            border-radius: 9999px;
            background-color: rgba(170, 25, 42, 0.92);
            color: #ffffff;
            font-size: 12px;
            font-weight: 600;
        }

        .media-card-body {
            padding: 24px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .media-card-date {
            font-size: 12px;
            font-weight: 500;
            color: #6b7280;
            margin-bottom: 8px;
        }

        .media-card-title {
            font-size: 18px;
            font-weight: 700;
            line-height: 1.4;
            color: #111827;
            margin-bottom: 10px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 2.8em;
        }

        .media-card-excerpt {
            font-size: 14px;
            line-height: 1.65;
            color: #4b5563;
            margin-bottom: 20px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .media-card-readmore {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: auto;
            padding-top: 4px;
            font-size: 14px;
            font-weight: 600;
            color: #aa192a;
            text-decoration: none;
            transition: gap 0.2s ease;
        }

        .media-card-readmore:hover {
            gap: 12px;
        }

        /* Press Kit / Media Inquiries Banner */
        .media-press-banner {
            max-width: 1248px;
            margin: 64px auto 0;
            padding: 40px 48px;
            border-radius: 16px;
            background: linear-gradient(120deg, #aa192a 0%, #881220 100%);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 32px;
            flex-wrap: wrap;
        }

        .media-press-title {
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .media-press-desc {
            font-size: 15px;
            color: rgba(255, 255, 255, 0.9);
            max-width: 640px;
        }

        .media-press-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 26px;
            border-radius: 8px;
            background-color: #f59e0b;
            color: #111827;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
            white-space: nowrap;
            transition: background-color 0.2s ease, transform 0.2s ease;
        }

        .media-press-btn:hover {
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
            .media-featured-card {
                grid-template-columns: 1fr;
            }

            .media-featured-thumb {
                min-height: 260px;
            }

            .media-grid {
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

            .media-hub-section {
                padding: 48px 16px 64px;
            }

            .media-section-header {
                justify-content: center;
                text-align: center;
            }

            .media-filter-tabs {
                justify-content: center;
            }

            .media-section-title {
                font-size: 30px;
            }

            .media-featured-body {
                padding: 28px 24px;
                align-items: center;
                text-align: center;
            }

            .media-meta-row {
                justify-content: center;
            }

            .media-action-link {
                align-self: center;
            }

            .media-featured-title {
                font-size: 22px;
            }

            .media-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .media-card-body {
                align-items: center;
                text-align: center;
            }

            .media-press-banner {
                padding: 28px 24px;
                justify-content: center;
                text-align: center;
            }

            .footer-inner {
                flex-direction: column;
                align-items: center;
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
        <!-- Media Hero Section (Same layout as About Hero) -->
        <section class="about-hero-section" aria-label="Ravindra Jayasinghe Media">
            <div class="about-hero-inner">
                <div class="about-hero-content">
                    <h1 class="about-hero-title">
                        Voices &amp; Vision<br>
                        Explore Ravindra<br>
                        Jayasinghe In Media
                    </h1>
                    <p class="about-hero-desc">
                        Stay connected with Ravindra Jayasinghe’s latest speeches, interviews, press releases, and community highlights. Explore verified news coverage and media resources documenting his work for Seethawaka and Sri Lanka.
                    </p>
                    <img
                        src="{{ asset('images/raviname/new.png') }}"
                        alt="රවීන්ද්‍ර ජයසිංහ"
                        class="about-hero-name-logo"
                    >
                </div>

                <img
                    src="{{ asset('images/home/intro 3 2.png') }}"
                    alt="Ravindra Jayasinghe"
                    class="about-hero-image"
                >

                <a href="#media-hub" class="about-hero-scroll-indicator" aria-label="Scroll to Media Hub">
                    <svg width="24" height="36" viewBox="0 0 24 36" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="2" y="2" width="20" height="32" rx="10"></rect>
                        <line x1="12" y1="8" x2="12" y2="14" stroke-linecap="round"></line>
                    </svg>
                </a>
            </div>
        </section>

        <!-- Media Hub Section (Replace array data below with real images & articles) -->
        <section id="media-hub" class="media-hub-section" aria-label="Media Coverage and Press">
            <div class="media-hub-inner">
                <div class="media-section-header">
                    <div>
                        <h2 class="media-section-title">Latest <span>Media &amp; Press</span></h2>
                        <p class="media-section-subtitle">Speeches, televised interviews, and official statements.</p>
                    </div>

                    <div class="media-filter-tabs" role="tablist" aria-label="Filter media by category">
                        <button type="button" role="tab" aria-selected="true" class="media-filter-btn is-active" data-filter="all">All</button>
                        <button type="button" role="tab" aria-selected="false" class="media-filter-btn" data-filter="speeches">Speeches</button>
                        <button type="button" role="tab" aria-selected="false" class="media-filter-btn" data-filter="interviews">Interviews</button>
                        <button type="button" role="tab" aria-selected="false" class="media-filter-btn" data-filter="press">Press Releases</button>
                    </div>
                </div>

                <!-- Featured Story -->
                <article class="media-featured-card" data-category="speeches">
                    <div class="media-featured-thumb">
                        <img src="{{ asset('images/media/featured.jpg') }}" alt="Featured Keynote Address">
                        <span class="media-featured-badge">Featured</span>
                    </div>
                    <div class="media-featured-body">
                        <div class="media-meta-row">
                            <span class="media-tag">Keynote Speech</span>
                            <span>&bull;</span>
                            <span>Colombo District</span>
                        </div>
                        <h3 class="media-featured-title">
                            A Vision for Educated, Principled Leadership in Colombo &amp; Seethawaka
                        </h3>
                        <p class="media-featured-excerpt">
                            Addressing community leaders and youth representatives, Attorney-at-Law Ravindra Jayasinghe outlined practical development priorities across education, infrastructure, public health, and sustainable local governance.
                        </p>
                        <a href="{{ url('/contact') }}" class="media-action-link">
                            Request Press Kit
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                    </div>
                </article>

                @php
                    $mediaItems = [
                        [
                            'category' => 'speeches',
                            'label' => 'Speech',
                            'date' => 'Recent Highlight',
                            'image' => 'images/media/speech.jpg',
                            'title' => 'Strengthening Local Governance & Public Infrastructure in Seethawaka',
                            'excerpt' => 'ශ්‍රී ලංකා පොදුජන පෙරමුණේ පළාත් පාලන කොට්ඨාස රැස්වීම් මාලාවේ කොළඹ  දිස්ත්‍රික්කයේ අවිස්සාවේල්ල ආසනයේ ජනහමු පැවැත්විණි.
                                          අවිස්සාවේල්ල ආසනයේ ජනහමු එහි ආසන සංවිධායක නීතිඥ රවීන්ද්‍ර ජයසිංහ මහතාගේ අධීක්ෂණයෙන් සීතාවක ප්‍රාදේශීය සභා මන්ත්‍රී උපුල් ප්‍රසන්න මහතාගේ සංවිධානයෙන් පින්නවල කොට්ඨාශයේදීත්, සීතාවක ප්‍රාදේශීය සභා මන්ත්‍රීණී ගීතාමනී ස්වර්ණලතා මහත්මියගේ සංවිධානයෙන් දිද්දෙණියේ කොට්ඨාශයේදීත්, සීතාවක ප්‍රාදේශීය සභා මන්ත්‍රී අයෝම මදුප්‍රසාද් මහතාගේ සංවිධානයෙන් පාදුක්ක කොට්ඨාසයේදීත් මෙම ජන හමු පැවැත්විණි. 
                                          මෙම අවස්ථාවන් සඳහා ශ්‍රී ලංකා පොදුජන පෙරමුණේ  මෙහෙයුම් ප්‍රධානී හිටපු අමාත්‍ය ජොන්ස්ටන් ප්‍රනාන්දු හිටපු පාර්ලිමේන්තු මන්ත්‍රීවරුන් වන ලලිත් වර්ණකුමාර, ඩබ්ලිව්. ඩී වීරසිංහ, චින්තක අමල් මායාදුන්න යන මහත්වරුන් ඇතුළු පක්ෂ ක්‍රියාකාරීන් සහභාගී විය..',
                            'url' => 'https://web.facebook.com/ravindrajayasingheorg?rdid=rt2oZA0oeKiYw22K&share_url=https%3A%2F%2Fweb.facebook.com%2Fshare%2F1FrEaGtZUR%2F%3F_rdc%3D1%26_rdr#',
                        ],
                        [
                            'category' => 'interviews',
                            'label' => 'Interview',
                            'date' => 'Television Feature',
                            'image' => 'images/home/intro.jpg',
                            'title' => 'නීතිඥ රවින්ද්‍ර ජයසිංහ මහතා සහභාගී වූ සටන වැඩසටහන..',
                            'excerpt' => 'ශ්‍රී ලංකාවේ ආර්ථික ගමනේ සුවිශේෂී හැරවුම් ලක්ෂයක් සනිටුහන් කරමින්, දශක 5කට අධික කාලයකට පසුව මෙරට ඉතිහාසයේ පෙරළිකාර ආර්ථික ජයග්‍රහණයක් අත්කර ගැනීමට සමත්ව තිබේ. ඒ අනුව 1970 වසරෙන් පසු පළමු වතාවට රජයක් අය වැය අතිරික්තයක් වාර්තා කර ඇත',
                            'url' => 'https://web.facebook.com/share/v/1dZV37FN1p/',
                        ],
                        [
                            'category' => 'press',
                            'label' => 'Press Release',
                            'date' => 'Official Statement',
                            'image' => 'images/media/Screenshot (326).png',
                            'title' => 'නීතිඥ රවීන්ද්‍ර ජයසිංහ වැඩිම මනාපයෙන් කොළඹ දිස්ත්‍රීක්කයෙන් පාර්ලිමේන්තුවට.',
                            'excerpt' => '',
                            'url' => 'https://web.facebook.com/share/v/1GEPdFhLa7/',
                        ],
                        [
                            'category' => 'speeches',
                            'label' => 'Speech',
                            'date' => 'Public Rally',
                            'image' => 'images/media/speech2.jpg',
                            'title' => 'නීතීඥ රවීන්ද්‍ර ජයසිංහ මැතිතුමාගෙ ජයග්‍රහනය තහවුරු කිරීම ',
                            'excerpt' => 'නීතීඥ රවීන්ද්‍ර ජයසිංහ මැතිතුමාගෙ ජයග්‍රහනය තහවුරු කිරීම සඳහා සාලාව හා කොස්ගම ප්‍රදේශ වල පැවති ජනහමු අතරතුර,
නීතිඥ රවීන්ද්‍ර ජයසිංහ වැඩිම මනාපයෙන් කොළඹ දිස්ත්‍රීක්කයෙන් පාර්ලිමේන්තුවට.',
                            'url' => '#media-hub',
                        ],

                        [
                            'category' => 'interviews',
                            'label' => 'Interview',
                            'date' => 'Radio & Print',
                            'image' => 'images/media/poorguy.jpg',
                            'title' => 'නීතීඥ රවීන්ද්‍ර ජයසිංහ මැතිතුමාගෙ ජයග්‍රහනය',
                            'excerpt' => 'නීතීඥ රවීන්ද්‍ර ජයසිංහ මැතිතුමාගෙ ජයග්‍රහනය තහවුරු කිරීම සඳහා පින්නවල ප්‍රදේශයේ පැවති ජනහමු අතරතුර,
                                         නීතිඥ රවීන්ද්‍ර ජයසිංහ වැඩිම මනාපයෙන් කොළඹ දිස්ත්‍රීක්කයෙන් පාර්ලිමේන්තුවට.
                                         මනාප අංකය: අංක 02 ',
                            'url' => '#media-hub',
                        ],
                        [
                            'category' => 'press',
                            'label' => 'Press Release',
                            'date' => 'Media Advisory',
                            'image' => 'images/about/child.jpg',
                            'title' => 'Youth Debate & Oratory Mentorship Program Launch',
                            'excerpt' => 'Encouraging students in Colombo and Seethawaka to build confidence in public speaking, civic engagement, and leadership.',
                            'url' => '#media-hub',
                        ],

                         [
                            'category' => 'speeches',
                            'label' => 'Speech',
                            'date' => 'Public Rally',
                            'image' => 'images/media/speech3.jpg',
                            'title' => 'නීතීඥ රවීන්ද්‍ර ජයසිංහ මැතිතුමාගෙ ජයග්‍රහනය',
                            'excerpt' =>'නීතීඥ රවීන්ද්‍ර ජයසිංහ මැතිතුමාගෙ ජයග්‍රහනය තහවුරු කිරීම සඳහා අලුත්අම්බලම ප්‍රදේශයේ පැවති ජනහමුව අතරතුර',
                            'url' => '#media-hub',
                        ],

                         [
                            'category' => 'interviews',
                            'label' => 'Interview',
                            'date' => 'Radio & Print',
                            'image' => 'images/media/interview1.jpg',
                            'title' => 'පරිනත දේශපාලන සැලැස්මක් සමග ජනතාවාදී දේශපාලන ගමනක් යන්න එකතුවෙන්න!',
                            'excerpt' => 'නීතිඥ රවීන්ද්‍ර ජයසිංහ වැඩිම මනාපයෙන් කොළඹ දිස්ත්‍රීක්කයෙන් පාර්ලිමේන්තුවට.මනාප අංකය: අංක 02',
                            'url' => 'https://www.facebook.com/share/v/1JK5XR5t3T/',
                        ],
                    ];
                @endphp

                <div class="media-grid">
                    @foreach ($mediaItems as $item)
                        <article class="media-card" data-category="{{ $item['category'] }}">
                            <div class="media-card-thumb">
                                <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}">
                                <span class="media-card-category">{{ $item['label'] }}</span>
                            </div>
                            <div class="media-card-body">
                                <span class="media-card-date">{{ $item['date'] }}</span>
                                <h3 class="media-card-title">{{ $item['title'] }}</h3>
                                @if (!empty($item['excerpt']))
                                    <p class="media-card-excerpt">{{ \Illuminate\Support\Str::limit($item['excerpt'], 140) }}</p>
                                @endif
                                <a
                                    href="{{ $item['url'] }}"
                                    class="media-card-readmore"
                                    @if (str_starts_with($item['url'], 'http')) target="_blank" rel="noopener noreferrer" @endif
                                >
                                    View Details
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                        <polyline points="12 5 19 12 12 19"></polyline>
                                    </svg>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    </main>

    @include('footer')

    <script>
        (function () {
            const buttons = document.querySelectorAll('.media-filter-btn');
            const filterables = document.querySelectorAll('.media-featured-card, .media-card');

            function applyFilter(filter) {
                buttons.forEach(function (b) {
                    const isActive = b.getAttribute('data-filter') === filter;
                    b.classList.toggle('is-active', isActive);
                    b.setAttribute('aria-selected', isActive ? 'true' : 'false');
                });

                filterables.forEach(function (item) {
                    const category = item.getAttribute('data-category');
                    if (filter === 'all' || category === filter) {
                        item.classList.remove('is-hidden');
                    } else {
                        item.classList.add('is-hidden');
                    }
                });
            }

            buttons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    applyFilter(btn.getAttribute('data-filter'));
                });
            });
        })();
    </script>
</body>
</html>

