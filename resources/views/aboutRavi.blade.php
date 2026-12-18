<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ravindra Jayasinghe — About Ravi</title>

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
        }

        body {
            font-family: 'Poppins', 'Inter', sans-serif;
            background-color: #ffffff;
            color: #111827;
            overflow-x: hidden;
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
            font-weight: 500;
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

        /* About Hero Section (Same width & height as Home Hero: 100% x 800px) */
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
            margin-bottom: 36px;
        }

        .about-hero-play {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 56px;
            height: 56px;
            border-radius: 9999px;
            border: 2px solid rgba(255, 255, 255, 0.9);
            color: #ffffff;
            text-decoration: none;
            transition: transform 0.2s ease, background-color 0.2s ease;
        }

        .about-hero-play:hover {
            transform: scale(1.06);
            background-color: rgba(255, 255, 255, 0.14);
        }

        .about-hero-image {
            position: absolute;
            right: 70px;
            bottom: 0;
            width: 560px;
            height: 760px;
            object-fit: contain;
            object-position: bottom center;
            z-index: 2;
            pointer-events: none;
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

        /* About Us Section */
        .about-section {
            width: 100%;
            padding-top: 80px;
            background-color: #ffffff;
        }

        .about-heading-wrap {
            max-width: 1440px;
            margin: 0 auto 47px;
            text-align: center;
        }

        .about-heading {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 56px;
            line-height: 1.1;
            letter-spacing: 0px;
            color: rgba(0, 0, 0, 1);
            display: inline-block;
        }

        .about-heading-accent {
            color: rgba(170, 25, 42, 1);
        }

        .about-band {
            width: 100%;
            background-color: #f5f5f5;
        }

        .about-inner {
            max-width: 1440px;
            min-height: 620px;
            margin: 0 auto;
            position: relative;
        }

        .about-image-frame {
            position: absolute;
            width: 526px;
            height: 577px;
            top: 24px;
            left: 130px;
            background-color: #ffffff;
            box-shadow: 0px 4px 4px 0px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            display: flex;
            align-items: flex-end;
            justify-content: center;
        }

        .about-portrait-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
        }

        .about-text-box {
            position: absolute;
            width: 636px;
            height: 577px;
            top: 24px;
            left: 690px;
            display: flex;
            flex-direction: column;
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 15px;
            line-height: 1.7;
            letter-spacing: 0px;
            color: rgba(0, 0, 0, 1);
        }

        .about-text-scroll {
            flex: 1;
            min-height: 0;
            overflow: hidden;
            position: relative;
            text-align: justify;
            padding-right: 8px;
        }

        .about-text-scroll::after {
            content: '';
            position: absolute;
            left: 0;
            right: 8px;
            bottom: 0;
            height: 56px;
            background: linear-gradient(to bottom, rgba(245, 245, 245, 0), #f5f5f5);
            pointer-events: none;
            transition: opacity 0.2s ease;
        }

        .about-text-box.is-expanded .about-text-scroll {
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: #aa192a #e5e7eb;
        }

        .about-text-box.is-expanded .about-text-scroll::after {
            opacity: 0;
        }

        .about-text-box.is-expanded .about-text-scroll::-webkit-scrollbar {
            width: 6px;
        }

        .about-text-box.is-expanded .about-text-scroll::-webkit-scrollbar-track {
            background: #e5e7eb;
            border-radius: 9999px;
        }

        .about-text-box.is-expanded .about-text-scroll::-webkit-scrollbar-thumb {
            background: #aa192a;
            border-radius: 9999px;
        }

        .about-text-scroll p + p {
            margin-top: 12px;
        }

        .about-lead-name {
            font-weight: 600;
        }

        .about-read-more-wrap {
            padding-top: 14px;
            flex-shrink: 0;
        }

        .about-read-more-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 22px;
            background-color: #aa192a;
            color: #ffffff;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 14px;
            line-height: 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.2s ease;
        }

        .about-read-more-btn:hover {
            background-color: #8c1422;
        }

        .about-read-more-btn:active {
            transform: translateY(1px);
        }

        /* Bottom of About Banner */
        .about-cta-section {
            width: 100%;
            padding-top: 106px;
            margin-top: 72px;
            background-color: #ffffff;
        }

        .about-cta-banner {
            width: 100%;
            background-color: #aa192a;
            position: relative;
        }

        .about-cta-inner {
            max-width: 1440px;
            height: 500px;
            margin: 0 auto;
            position: relative;
        }

        .about-cta-portrait {
            position: absolute;
            width: 594px;
            height: 606px;
            top: -106px;
            left: 771px;
            object-fit: contain;
            object-position: bottom center;
            pointer-events: none;
        }

        .about-cta-group {
            position: absolute;
            width: 624px;
            height: 130px;
            top: 249px;
            left: 81px;
        }

        .about-cta-col-1 {
            position: absolute;
            top: 0;
            left: 7px;
        }

        .about-cta-col-2 {
            position: absolute;
            top: 0;
            left: 411px;
        }

        .about-cta-title {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 18px;
            line-height: 24px;
            letter-spacing: 0px;
            color: #ffffff;
            margin-bottom: 21px;
        }

        .about-cta-col-1 .about-cta-title {
            width: 189px;
        }

        .about-cta-col-2 .about-cta-title {
            width: 213px;
        }

        .about-cta-subtitle {
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            font-size: 14px;
            line-height: 24px;
            letter-spacing: 0px;
            color: rgba(255, 255, 255, 0.89);
            margin-bottom: 6px;
        }

        .about-cta-arrow-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 31px;
            height: 31px;
            color: #f59e0b;
            text-decoration: none;
            transition: transform 0.2s ease, color 0.2s ease;
        }

        .about-cta-arrow-link:hover {
            transform: translateX(4px);
            color: #fbbf24;
        }

        /* Footer */
        .site-footer {
            width: 100%;
            height: 318px;
            background-color: #aa192a;
            margin-top: 80px;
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
            display: flex;
            align-items: center;
            gap: 28px;
            padding-bottom: 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.22);
        }

        .footer-page-link {
            font-family: 'Inter', 'Poppins', sans-serif;
            font-weight: 500;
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
            width: auto;
            height: 69px;
            top: 194px;
            right: 120px;
            color: #ffffff;
        }

        .footer-links {
            display: flex;
            align-items: center;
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
                max-width: 440px;
                margin-left: auto;
            }

            .about-inner {
                min-height: auto;
                padding: 40px 24px;
                display: grid;
                grid-template-columns: 1fr 1.2fr;
                gap: 32px;
                align-items: start;
            }

            .about-image-frame,
            .about-text-box {
                position: static;
                width: 100%;
                height: auto;
            }

            .about-image-frame {
                max-width: 440px;
                margin: 0 auto;
                aspect-ratio: 526 / 577;
            }

            .about-text-box {
                height: 440px;
            }

            .about-cta-section {
                padding-top: 40px;
            }

            .about-cta-inner {
                height: auto;
                padding: 48px 24px 0;
                display: flex;
                align-items: flex-end;
                justify-content: space-between;
                gap: 32px;
            }

            .about-cta-group,
            .about-cta-col-1,
            .about-cta-col-2,
            .about-cta-portrait {
                position: static;
                width: auto;
                height: auto;
            }

            .about-cta-group {
                display: flex;
                gap: 48px;
                padding-bottom: 48px;
            }

            .about-cta-portrait {
                width: 380px;
                max-width: 45%;
                height: auto;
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
                max-width: 300px;
                margin: 0 auto;
            }

            .about-hero-scroll-indicator {
                display: none;
            }

            .about-heading {
                font-size: 38px;
            }

            .about-inner {
                grid-template-columns: 1fr;
            }

            .about-cta-inner {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }

            .about-cta-group {
                flex-direction: column;
                align-items: center;
                gap: 32px;
                padding-bottom: 0;
            }

            .about-cta-col-1 .about-cta-title,
            .about-cta-col-2 .about-cta-title {
                width: auto;
            }

            .about-cta-portrait {
                max-width: 300px;
                width: 100%;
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
        <!-- About Hero Section (Same width & height as Home Hero) -->
        <section class="about-hero-section" aria-label="About Ravindra Jayasinghe">
            <div class="about-hero-inner">
                <div class="about-hero-content">
                    <h1 class="about-hero-title">
                        Ravindra Jayasinghe:<br>
                        Visionary Leader And<br>
                        Champion Of Progress
                    </h1>
                    <p class="about-hero-desc">
                        Ravindra Jayasinghe’s journey from an accomplished Attorney-at-Law and student leader to a dedicated public representative is a testament to his unwavering commitment to Sri Lanka’s future. Drawing from his rich legal, administrative, and political experience, he is dedicated to building a more prosperous and inclusive Sri Lanka, where everyone has a chance to thrive.
                    </p>
                    <a href="#about-ravi" class="about-hero-play" aria-label="Read Biography">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <polygon points="8 5 19 12 8 19 8 5"></polygon>
                        </svg>
                    </a>
                </div>

                <img
                    src="{{ asset('images/home/intro 3 2.png') }}"
                    alt="Ravindra Jayasinghe"
                    class="about-hero-image"
                >

                <a href="#about-ravi" class="about-hero-scroll-indicator" aria-label="Scroll to biography">
                    <svg width="24" height="36" viewBox="0 0 24 36" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="2" y="2" width="20" height="32" rx="10"></rect>
                        <line x1="12" y1="8" x2="12" y2="14" stroke-linecap="round"></line>
                    </svg>
                </a>
            </div>
        </section>

        <!-- About Us Section -->
        <section id="about-ravi" class="about-section" aria-label="About Ravi">
            <div class="about-heading-wrap">
                <h2 class="about-heading">
                    About <span class="about-heading-accent">Ravi</span>
                </h2>
            </div>

            <div class="about-band">
                <div class="about-inner">
                    <div class="about-image-frame">
                        <img
                            src="{{ asset('images/home/Group 1.png') }}"
                            alt="Ravindra Shiran Jayasinghe"
                            class="about-portrait-img"
                        >
                    </div>

                    <div id="about-text-box" class="about-text-box">
                        <div id="about-text-scroll" class="about-text-scroll">
                            <p>
                                <span class="about-lead-name">Hapuarachchige Don Ravindra Shiran Jayasinghe</span> was born on 26th February 1969. He completed his primary education at St. John Bosco College, Kaluaggala and with the talents he had and the keenness he paid towards his studies he got lucky enough to go to a reputed school like D.S. Senanayake College, Colombo 7 for secondary education. During his school time he was a very confident, skillful and bright student and those characteristics of him led to many of his achivements. He has placed first in the Bandaranayake Memorial Oratory contest and he was also a member of the Senior Debating Team (1987/1988) which says that he was an extremely talented speaker and debater even at very young age. During school time he was never an introvert character. He always participated in every possible event and his dedication, commitment and well-being he often showed helped him being a Senior Prefect at D. S. Senanayake College, Colombo 7.
                            </p>
                            <p>
                                He was the President of the SLFP Students Union, Avissawella. After pursuing G.C.E. Advanced Level Examination with the ambition of becoming a lawyer he chose the field of law for his higher studies and entered Sri Lanka Law College in 1991 and became an Attorney at Law of the Supreme Court. At Sri Lanka Law College he was a very active personality as he played the roles of the Editor of the Law Students Union in 1993 and also the President of the Law Students Union in 1994. He was also the President of the Students Union of the Law College, allied to the Sri Lanka Freedom Party. Apart from the field of Law he also held the posts like Secretary of the SLFP Youth Organization, Avissawella in 1993, Secretary of the Bar Association of Avissawella, Former Secretary of Avissawella SLFP Central Organization and Organizer of SLPP Avissawella Electorate.
                            </p>
                            <p>
                                After becoming an Attorney at Law he did not stop educating himself there. He pursued his master degree that is Master of Business Administration from University of Bangalore in India. He served as the Chairman of the Rent Board of Avissawella, Director National Water Supply &amp; Drainage Board from 1997 to 2000, Director of thje Nationalo UNESCO Board in 2001, Vice President of Seethawaka Pradeshiya Sabha in 2006 and President of Seethawaka Pradeshiya Sabha from 2007 to 2011. During his tenure at Seethawaka Pradeshiya Sabha he has made a lot of changes in the region. Construction of a new building for Seethawaka Pradeshiya Sabha and opening up a supermarket at Kahahena and Kaluaggala, building Kosgama D. A. Rajapaka library are some of those major work. He is also planning to make many more changes in the years to come which will bring more importance and recognition to Seethawaka region. He thoroughly thinks that the region has much more potentiality to go for newer plans than we have ever seen. He has made plans to develop the whole region covering all the places equally in the areas like Health, Education, Transportation, Road development, Poverty and Tourism etc..
                            </p>
                        </div>
                        <div class="about-read-more-wrap">
                            <button
                                type="button"
                                id="about-read-more-btn"
                                class="about-read-more-btn"
                                aria-expanded="false"
                                aria-controls="about-text-scroll"
                            >
                                Read More
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Bottom of About CTA Section -->
        <section class="about-cta-section" aria-label="Movement and Vision">
            <div class="about-cta-banner">
                <div class="about-cta-inner">
                    <div class="about-cta-group">
                        <div class="about-cta-col-1">
                            <h3 class="about-cta-title">Join The Movement : Make A Diffrentce</h3>
                            <p class="about-cta-subtitle">Join Team Ravindra Jayasinghe,</p>
                            <a href="#join-team" class="about-cta-arrow-link" aria-label="Join Team Ravindra Jayasinghe">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="3" y1="12" x2="21" y2="12"></line>
                                    <polyline points="15 6 21 12 15 18"></polyline>
                                </svg>
                            </a>
                        </div>

                        <div class="about-cta-col-2">
                            <h3 class="about-cta-title">Submit Your Vision For Sri Lanka</h3>
                            <p class="about-cta-subtitle">Share Your Ideas</p>
                            <a href="#share-ideas" class="about-cta-arrow-link" aria-label="Share Your Ideas">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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
            </div>
        </section>
    </main>

    @include('footer')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const box = document.getElementById('about-text-box');
            const scrollArea = document.getElementById('about-text-scroll');
            const btn = document.getElementById('about-read-more-btn');

            if (box && scrollArea && btn) {
                btn.addEventListener('click', function () {
                    const expanded = box.classList.toggle('is-expanded');
                    btn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
                    btn.textContent = expanded ? 'Read Less' : 'Read More';
                    if (!expanded) {
                        scrollArea.scrollTop = 0;
                    }
                });
            }
        });
    </script>
</body>
</html>

