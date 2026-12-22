<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ravindra Jayasinghe — Gallery</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Noto+Sans+Sinhala:wght@500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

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

        /* Gallery Hero Section (Same layout & dimensions as About Hero) */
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

        /* Gallery 3x3 Album Grid */
        .gallery-albums-section {
            width: 100%;
            background-color: #ffffff;
            padding: 72px 24px 88px;
        }

        .gallery-albums-grid {
            max-width: 1248px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
        }

        .gallery-album-card {
            position: relative;
            display: block;
            width: 100%;
            height: 460px;
            border-radius: 18px;
            overflow: hidden;
            text-decoration: none;
            background-color: #730d19;
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.12);
        }

        .gallery-album-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
            display: block;
            transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .gallery-album-card:hover .gallery-album-img {
            transform: scale(1.06);
        }

        .gallery-album-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                180deg,
                rgba(170, 25, 42, 0.16) 0%,
                rgba(128, 16, 36, 0.42) 52%,
                rgba(78, 10, 24, 0.88) 100%
            );
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 28px;
        }

        .gallery-album-badge {
            align-self: flex-start;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 9999px;
            border: 1px solid rgba(255, 255, 255, 0.78);
            background-color: rgba(0, 0, 0, 0.25);
            color: #ffffff;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 13px;
            line-height: 18px;
            backdrop-filter: blur(4px);
        }

        .gallery-album-badge svg {
            color: #facc15;
            flex-shrink: 0;
        }

        .gallery-album-bottom {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .gallery-album-caption {
            font-family: 'Noto Sans Sinhala', 'Poppins', sans-serif;
            font-weight: 500;
            font-size: 15px;
            line-height: 1.65;
            color: #ffffff;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.35);
        }

        .gallery-album-arrow {
            display: inline-flex;
            align-items: center;
            color: #facc15;
            transition: transform 0.25s ease;
        }

        .gallery-album-card:hover .gallery-album-arrow {
            transform: translateX(6px);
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
            .gallery-albums-grid {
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

            .gallery-albums-section {
                padding: 48px 16px 56px;
            }

            .gallery-albums-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .gallery-album-card {
                height: 400px;
                max-width: 420px;
                margin: 0 auto;
            }

            .gallery-album-overlay {
                align-items: center;
                text-align: center;
            }

            .gallery-album-badge {
                align-self: center;
            }

            .gallery-album-bottom {
                align-items: center;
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
        <!-- Gallery Hero Section (Same layout as About Hero) -->
        <section class="about-hero-section" aria-label="Ravindra Jayasinghe Gallery">
            <div class="about-hero-inner">
                <div class="about-hero-content">
                    <h1 class="about-hero-title">
                        Moments Of Impact<br>
                        Explore Ravindra<br>
                        Jayasinghe’s Gallery
                    </h1>
                    <p class="about-hero-desc">
                        Take a look through Ravindra Jayasinghe’s gallery and experience the journey of transformation and progress. These images capture the heart of his work and the moments that inspire change.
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

                <a href="#gallery-albums" class="about-hero-scroll-indicator" aria-label="Scroll to Gallery Albums">
                    <svg width="24" height="36" viewBox="0 0 24 36" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="2" y="2" width="20" height="32" rx="10"></rect>
                        <line x1="12" y1="8" x2="12" y2="14" stroke-linecap="round"></line>
                    </svg>
                </a>
            </div>
        </section>

        <!-- Gallery 3x3 Album Grid -->
        <section id="gallery-albums" class="gallery-albums-section" aria-label="Gallery Albums">
            @php
                $albums = [
                    [
                        'image' => 'images/home/intro.jpg',
                        'count' => 7,
                        'caption' => 'බාධා බිඳලමින් ගමන් කරන ශක්තිමත් මාවතක් අප සතු බව මම විශ්වාස කරමි.',
                    ],
                    [
                        'image' => 'images/home/Group 6.png',
                        'count' => 9,
                        'caption' => 'මතවාදී දේශපාලනයේ නියතු අප කිසි දිනක පාක්ෂිකයා හා අප අතර ඇති සබැඳියාව පළුදු නොකරන බව මම සහතික වෙමි.',
                    ],
                    [
                        'image' => 'images/home/Group 1.png',
                        'count' => 12,
                        'caption' => 'සංවිධානාත්මකව ජයග්‍රහණය කරා යන ගමන සාර්ථක වන්නේ ජනතාව නිසාය.',
                    ],
                    [
                        'image' => 'images/home/AboutRavi.png',
                        'count' => 8,
                        'caption' => 'සීතාවක ප්‍රදේශයේ අධ්‍යාපන හා සමාජ සංවර්ධන වැඩසටහන් සමඟ ජනතාව අතරට.',
                    ],
                    [
                        'image' => 'images/home/intro 3 2.png',
                        'count' => 10,
                        'caption' => 'නීතිය, විනය සහ ප්‍රතිපත්තිගරුක නායකත්වය තුළින් හෙට දවස ගොඩනැගීම.',
                    ],
                    [
                        'image' => 'images/about/child.jpg',
                        'count' => 6,
                        'caption' => 'පාසල් අවධියේ සිටම නායකත්වය සහ කථිකත්වය තුළින් ගොඩනැගුණු ගමන් මඟ.',
                    ],
                    [
                        'image' => 'images/home/slogan/sloganRavi.png',
                        'count' => 11,
                        'caption' => 'කොළඹට උගත්, බුද්ධිමත්, ප්‍රතිපත්තිගරුක නායකත්වයක් උදෙසා එක්වූ ජන හමු.',
                    ],
                    [
                        'image' => 'images/home/intro.jpg',
                        'count' => 14,
                        'caption' => 'ග්‍රාමීය යටිතල පහසුකම් හා ප්‍රජා සේවා සංවර්ධනය උදෙසා ගත් පියවර.',
                    ],
                    [
                        'image' => 'images/home/Group 6.png',
                        'count' => 9,
                        'caption' => 'තරුණ පරපුරේ අනාගතය සහ රටේ ආර්ථික ප්‍රගතිය වෙනුවෙන් කැපවූ සේවාව.',
                    ],
                ];
            @endphp

            <div class="gallery-albums-grid">
                @foreach ($albums as $album)
                    <a href="#gallery-albums" class="gallery-album-card">
                        <img
                            src="{{ asset($album['image']) }}"
                            alt="Gallery Album {{ $loop->iteration }}"
                            class="gallery-album-img"
                        >
                        <div class="gallery-album-overlay">
                            <span class="gallery-album-badge">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                                    <circle cx="8.5" cy="10.5" r="1.5"></circle>
                                    <polyline points="21 15 16 10 5 19"></polyline>
                                </svg>
                                {{ $album['count'] }}
                            </span>

                            <div class="gallery-album-bottom">
                                <p class="gallery-album-caption">{{ $album['caption'] }}</p>
                                <span class="gallery-album-arrow" aria-hidden="true">
                                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <line x1="3" y1="12" x2="21" y2="12"></line>
                                        <polyline points="15 6 21 12 15 18"></polyline>
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    </main>

    @include('footer')
</body>
</html>

