<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ravindra Jayasinghe — Home</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Gemunu+Libre:wght@600;700;800&family=Inter:wght@400;500;600&family=Noto+Sans+Sinhala:wght@600;700;800&family=Poppins:wght@500;600;700&family=Yaldevi:wght@600;700&display=swap" rel="stylesheet">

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
            background-color: #f8f9fa;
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

        /* Hero Section */
        .hero-section {
            width: 100%;
            height: 800px;
            position: relative;
            overflow: hidden;
            background-color: #111827;
        }

        .hero-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
        }

        /* Hero Bottom Sinhala Slogan Banner */
        .hero-slogan-banner {
            width: 100%;
            background: linear-gradient(135deg, #991322 0%, #aa192a 50%, #7f0f1c 100%);
            position: relative;
            overflow: hidden;
            padding: 32px 24px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.14);
            margin-top: 30px;
        }

        .hero-slogan-banner::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(
                110deg,
                transparent 25%,
                rgba(255, 255, 255, 0.08) 45%,
                rgba(251, 191, 36, 0.12) 50%,
                rgba(255, 255, 255, 0.08) 55%,
                transparent 75%
            );
            transform: translateX(-100%);
            animation: sloganShimmer 5.5s ease-in-out infinite;
            pointer-events: none;
        }

        .hero-slogan-inner {
            max-width: 1440px;
            margin: 0 auto;
            text-align: center;
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-slogan-content {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 36px;
            flex-wrap: wrap;
        }

        .hero-slogan-text-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .hero-slogan-logo {
            height: 74px;
            width: auto;
            object-fit: contain;
            flex-shrink: 0;
            display: block;
            scale: 1.22;
            transform-origin: left center;
            animation: sloganFadeUp 0.9s cubic-bezier(0.22, 1, 0.36, 1) 0.15s both;
        }

        .hero-slogan-text {
            font-family: 'Gemunu Libre', 'Yaldevi', 'Noto Sans Sinhala', 'Iskoola Pota', 'Nirmala UI', sans-serif;
            font-weight: 800;
            font-size: clamp(22px, 2.8vw, 40px);
            line-height: 1.45;
            letter-spacing: 0.01em;
            color: #ffffff;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.25);
            animation: sloganFadeUp 0.9s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .hero-slogan-accent {
            display: block;
            width: 120px;
            height: 4px;
            margin: 12px auto 0;
            border-radius: 9999px;
            background: linear-gradient(90deg, #f59e0b, #fde68a, #f59e0b);
            background-size: 200% 100%;
            animation: sloganLineExpand 1s cubic-bezier(0.22, 1, 0.36, 1) 0.25s both,
                       sloganGoldFlow 3.5s linear infinite;
        }

        @keyframes sloganFadeUp {
            0% {
                opacity: 0;
                transform: translateY(18px) scale(0.98);
            }
            100% {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes sloganLineExpand {
            0% {
                opacity: 0;
                transform: scaleX(0);
            }
            100% {
                opacity: 1;
                transform: scaleX(1);
            }
        }

        @keyframes sloganGoldFlow {
            0% {
                background-position: 0% 50%;
            }
            100% {
                background-position: 200% 50%;
            }
        }

        @keyframes sloganShimmer {
            0%, 20% {
                transform: translateX(-100%);
            }
            65%, 100% {
                transform: translateX(100%);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .hero-slogan-banner::before,
            .hero-slogan-text,
            .hero-slogan-accent,
            .hero-slogan-logo {
                animation: none;
            }
        }

        @media (max-width: 640px) {
            .hero-slogan-content {
                gap: 14px;
            }

            .hero-slogan-logo {
                height: 54px;
                scale: 1;
                transform-origin: center;
            }
        }

        /* Slogan Bar (Bottom of Hero) */
        .slogan-section {
            max-width: 1440px;
            margin: 0 auto;
            position: relative;
            padding-bottom: 64px;
        }

        .slogan-card {
            width: 1248px;
            height: 230px;
            margin: 0 auto;
            border-radius: 8px;
            background-color: #ffffff;
            box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.12);
            position: relative;
            z-index: 20;
        }

        .slogan-ravi-img {
            position: absolute;
            width: 247px;
            height: 271px;
            top: -41px;
            left: 71px;
            object-fit: cover;
            border-radius: 4px;
            box-shadow: 0px 4px 4px 0px rgba(0, 0, 0, 0.25);
        }

        .slogan-name-img {
            position: absolute;
            width: 157px;
            height: 79px;
            top: 157px;
            left: 243px;
            object-fit: contain;
        }

        .slogan-cta-title {
            position: absolute;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 18px;
            line-height: 24px;
            letter-spacing: 0px;
            color: #111827;
        }

        .slogan-cta-subtitle {
            position: absolute;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            font-size: 14px;
            line-height: 24px;
            letter-spacing: 0px;
            color: #4b5563;
        }

        .slogan-cta-arrow {
            position: absolute;
            width: 30.89px;
            height: 30.89px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #f00000;
            text-decoration: none;
            transform: rotate(45deg);
            transition: transform 0.2s ease, color 0.2s ease;
        }

        .slogan-cta-arrow:hover {
            transform: rotate(45deg) scale(1.1);
            color: #b91c1c;
        }

        /* CTA 1: Join The Movement */
        .cta-movement-title {
            width: 189px;
            height: 48px;
            top: 50px;
            left: 504px;
        }

        .cta-movement-subtitle {
            width: 231px;
            height: 24px;
            top: 119px;
            left: 504px;
        }

        .cta-movement-arrow {
            top: 136px;
            left: 497px;
        }

        /* CTA 2: Submit Your Vision */
        .cta-vision-title {
            width: 213px;
            height: 48px;
            top: 50px;
            left: 908px;
        }

        .cta-vision-subtitle {
            width: 119px;
            height: 24px;
            top: 119px;
            left: 908px;
        }

        .cta-vision-arrow {
            top: 136px;
            left: 903px;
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
            max-width: 1200px;
            min-height: 620px;
            margin: 0 auto;
            padding: 32px 24px;
            display: grid;
            grid-template-columns: 526px minmax(0, 610px);
            align-items: center;
            justify-content: center;
            gap: 48px;
        }

        .about-image-frame {
            width: 526px;
            height: 577px;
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
            object-fit: fill;
            display: block;
        }

        .about-text-box {
            width: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
            font-weight: 400;
            font-size: 17px;
            line-height: 1.7;
            letter-spacing: 0px;
            color: rgba(0, 0, 0, 1);
        }

        .about-text-content {
            text-align: justify;
        }

        .about-text-content p + p {
            margin-top: 12px;
        }

        .about-lead-name {
            font-weight: 600;
        }

        .about-read-more-wrap {
            padding-top: 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .about-ravi-logo {
            width: 170px;
            height: auto;
            max-height: 84px;
            object-fit: contain;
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
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.2s ease;
        }

        .about-read-more-btn:hover {
            background-color: #8c1422;
        }

        .about-read-more-btn:active {
            transform: translateY(1px);
        }

        /* Top News Section */
        .top-news-section {
            width: 100%;
            background-color: #f8f9fa;
            padding: 56px 24px 32px;
        }

        .top-news-heading-wrap {
            max-width: 1184px;
            margin: 0 auto 36px;
            text-align: center;
        }

        .top-news-heading {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 40px;
            line-height: 1.25;
            color: #111827;
        }

        .top-news-heading-accent {
            color: #aa192a;
        }

        .top-news-card {
            max-width: 1100px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 16px;
            padding: 36px;
            box-shadow: 0 12px 34px rgba(17, 24, 39, 0.08);
            border: 1px solid rgba(170, 25, 42, 0.12);
            display: grid;
            grid-template-columns: 360px 1fr;
            gap: 44px;
            align-items: center;
        }

        .top-news-media {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            border: 3px solid #aa192a;
            box-shadow: 0 10px 24px rgba(170, 25, 42, 0.18);
        }

        .top-news-image {
            width: 100%;
            aspect-ratio: 3 / 4;
            object-fit: cover;
            object-position: top center;
            display: block;
        }

        .top-news-body {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .top-news-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 9999px;
            background: linear-gradient(90deg, #aa192a 0%, #8c1422 100%);
            color: #fde68a;
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 12px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 18px;
        }

        .top-news-quote-mark {
            font-family: Georgia, serif;
            font-size: 56px;
            line-height: 0.7;
            color: #f59e0b;
            margin-bottom: 10px;
            user-select: none;
        }

        .top-news-quote {
            font-family: 'Noto Sans Sinhala', 'Yaldevi', 'Nirmala UI', sans-serif;
            font-weight: 600;
            font-size: clamp(18px, 1.8vw, 23px);
            line-height: 1.85;
            color: #1f2937;
            border-left: 4px solid #aa192a;
            padding-left: 20px;
        }

        .top-news-accent-bar {
            width: 96px;
            height: 4px;
            margin-top: 24px;
            border-radius: 9999px;
            background: linear-gradient(90deg, #aa192a 0%, #f59e0b 100%);
        }

        @media (max-width: 900px) {
            .top-news-section {
                padding: 48px 20px 56px;
            }

            .top-news-heading {
                font-size: 32px;
            }

            .top-news-card {
                grid-template-columns: 1fr;
                padding: 24px;
                gap: 28px;
            }

            .top-news-media {
                max-width: 360px;
                margin: 0 auto;
            }
        }

        /* Auto Slider Section */
        .home-slider-section {
            width: 100%;
            background-color: #f8f9fa;
            padding: 8px 0 24px;
            overflow: hidden;
        }

        .home-slider-viewport {
            width: 100%;
            padding: 0 16px;
            overflow: hidden;
            position: relative;
        }

        .home-slider-track {
            display: flex;
            align-items: center;
            gap: 16px;
            width: max-content;
            animation: homeSliderScroll 45s linear infinite;
        }

        .home-slider-viewport:hover .home-slider-track {
            animation-play-state: paused;
        }

        .home-slider-item {
            width: calc((100vw - 64px) / 3);
            height: 340px;
            flex-shrink: 0;
            border-radius: 12px;
            overflow: hidden;
            border: 2px solid rgba(170, 25, 42, 0.16);
            box-shadow: 0 8px 20px rgba(17, 24, 39, 0.08);
            background-color: #f3f4f6;
        }

        .home-slider-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
            transition: transform 0.35s ease;
        }

        .home-slider-item:hover .home-slider-img {
            transform: scale(1.05);
        }

        @keyframes homeSliderScroll {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-50%);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .home-slider-track {
                animation: none;
                overflow-x: auto;
            }
        }

        @media (max-width: 768px) {
            .home-slider-section {
                padding: 8px 0 18px;
            }

            .home-slider-item {
                width: 82vw;
                height: 220px;
            }
        }

        .home-section-divider {
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #aa192a 0%, #f59e0b 50%, #aa192a 100%);
        }

        /* Bottom of About Banner (Second Image) */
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

        /* Reach Out Section */
        .reach-out-section {
            width: 100%;
            background-color: #ffffff;
            padding: 16px 24px 0;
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

        /* Footer */
        .site-footer {
            width: 100%;
            height: 318px;
            background-color: #aa192a;
            margin-top: 0;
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

        /* Responsive adjustments for smaller screens */
        @media (max-width: 1280px) {
            .navbar-links {
                left: auto;
                right: 32px;
            }

            .slogan-section {
                padding: 24px 20px 48px;
            }

            .slogan-card {
                width: 100%;
                height: auto;
                padding: 24px;
                display: grid;
                grid-template-columns: auto 1fr 1fr;
                align-items: center;
                gap: 24px;
            }

            .slogan-ravi-img,
            .slogan-name-img,
            .slogan-cta-title,
            .slogan-cta-subtitle,
            .slogan-cta-arrow {
                position: static;
                width: auto;
                height: auto;
            }

            .slogan-ravi-img {
                width: 180px;
                height: 200px;
            }

            .slogan-name-img {
                width: 140px;
                height: auto;
                margin-top: 8px;
            }

            .slogan-cta-arrow {
                width: 31px;
                height: 31px;
                margin-top: 8px;
            }

            .about-inner {
                min-height: auto;
                padding: 40px 24px;
                display: grid;
                grid-template-columns: 1fr 1.2fr;
                gap: 32px;
                align-items: center;
            }

            .about-image-frame,
            .about-text-box {
                width: 100%;
                height: auto;
            }

            .about-image-frame {
                max-width: 440px;
                margin: 0 auto;
                aspect-ratio: 526 / 577;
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

            .reach-out-section {
                padding: 56px 24px 40px;
            }

            .reach-out-inner {
                height: auto;
                display: grid;
                grid-template-columns: 1fr 1.15fr;
                gap: 40px;
                align-items: center;
            }

            .reach-out-image,
            .reach-out-heading,
            .reach-out-label,
            .reach-out-item {
                position: static;
                width: auto;
                height: auto;
            }

            .reach-out-image {
                width: 100%;
                max-width: 480px;
                margin: 0 auto;
            }

            .reach-out-content {
                display: flex;
                flex-direction: column;
                gap: 20px;
            }

            .reach-out-heading {
                font-size: 44px;
                line-height: 1.25;
            }

            .reach-out-label {
                line-height: 1.4;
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

            .hero-section {
                height: auto;
            }

            .hero-image {
                width: 100%;
                height: auto;
                object-fit: contain;
            }

            .slogan-card {
                grid-template-columns: 1fr;
                text-align: center;
                justify-items: center;
            }

            .about-section {
                padding-top: 48px;
            }

            .about-heading-wrap {
                margin-bottom: 28px;
            }

            .about-heading {
                font-size: 36px;
            }

            .about-inner {
                grid-template-columns: 1fr;
                text-align: center;
                justify-items: center;
                padding: 32px 20px;
                gap: 24px;
            }

            .about-text-content {
                text-align: center;
            }

            .about-read-more-wrap {
                justify-content: center;
                flex-wrap: wrap;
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
        }
    </style>
</head>
<body>
    @include('navbar')

    <main>
        <!-- Hero Section -->
        <section class="hero-section" aria-label="Hero">
            <img
                src="{{ asset('images/home/intro.jpg') }}"
                alt="Ravindra Jayasinghe Intro"
                class="hero-image"
            >
        </section>

        <!-- Hero Bottom Sinhala Slogan -->
        <section class="hero-slogan-banner" aria-label="Campaign Slogan">
            <div class="hero-slogan-inner">
                <div class="hero-slogan-content">
                    <div class="hero-slogan-text-wrap">
                        <p class="hero-slogan-text">
                            කොළඹට උගත් , බුද්ධිමත් , ප්‍රතිපත්තිගරුක නායකත්වය
                        </p>
                        <span class="hero-slogan-accent" aria-hidden="true"></span>
                    </div>
                    <img
                        src="{{ asset('images/raviname/new.png') }}"
                        alt=""
                        class="hero-slogan-logo"
                        aria-hidden="true"
                    >
                </div>
            </div>
        </section>
       

        <!-- About Us Section -->
        <section id="about-ravi" class="about-section" aria-label="About Ravi">
            <div class="about-heading-wrap">
                <h2 class="about-heading">
                    About <span class="about-heading-accent">Ravindra Jayasinghe</span>
                </h2>
            </div>

            <div class="about-band">
                <div class="about-inner">
                    <div class="about-image-frame">
                        <img
                            src="{{ asset('images/home/Group 1-red.png') }}"
                            alt="Ravindra Shiran Jayasinghe"
                            class="about-portrait-img"
                        >
                    </div>

                    <div class="about-text-box">
                        <div class="about-text-content">
                            <p>
                                <span class="about-lead-name">Hapuarachchige Don Ravindra Shiran Jayasinghe</span> was born on 26th February 1969. He completed his primary education at St. John Bosco College, Kaluaggala and with the talents he had and the keenness he paid towards his studies he got lucky enough to go to a reputed school like D.S. Senanayake College, Colombo 7 for secondary education. During his school time he was a very confident, skillful and bright student and those characteristics of him led to many of his achivements. He has placed first in the Bandaranayake Memorial Oratory contest and he was also a member of the Senior Debating Team (1987/1988) which says that he was an extremely talented speaker and debater even at very young age. During school time he was never an introvert character. He always participated in every possible event and his dedication, commitment and well-being he often showed helped him being a Senior Prefect at D. S. Senanayake College, Colombo 7.
                            </p>
                        </div>
                        <div class="about-read-more-wrap">
                            <a href="{{ url('/about-ravi') }}" class="about-read-more-btn">
                                Read More
                            </a>
                            <img
                                src="{{ asset('images/logo/logo-black.png') }}"
                                alt="Ravindra Jayasinghe Logo"
                                class="about-ravi-logo"
                            >
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Top News Section -->
        <section id="top-news" class="top-news-section" aria-label="Top News">
            <div class="top-news-heading-wrap">
                <h2 class="top-news-heading">
                    Top <span class="top-news-heading-accent">News</span>
                </h2>
            </div>

            <div class="top-news-card">
                <div class="top-news-media">
                    <img
                        src="{{ asset('images/home/top-news.jpg') }}"
                        alt="Top News"
                        class="top-news-image"
                    >
                </div>

                <div class="top-news-body">
                    <span class="top-news-badge">Top News</span>
                    <span class="top-news-quote-mark" aria-hidden="true">&ldquo;</span>
                    <p class="top-news-quote">
                        ජීවිතයේ අසීරු කාලසීමාවන් කිසි විටෙක අප කඩා බිඳ නොදමන අතර ඒ අසීරු කාලසීමාවන් අපගේ ඉවසීමත්, දරාගැනීමේ ධෛර්යයත්, සැඟවුණු ශක්තියත් පරික්ෂා කිරීමට උපකාරී වන මිණුම් දඬු වන්නේ ය.
                    </p>
                    <span class="top-news-accent-bar" aria-hidden="true"></span>
                </div>
            </div>
        </section>

        @php
            $sliderFiles = glob(public_path('images/home/slider*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}'), GLOB_BRACE) ?: [];
            natsort($sliderFiles);
            $sliderImages = array_map(fn ($path) => asset('images/home/' . rawurlencode(basename($path))), array_values($sliderFiles));
        @endphp

        @if (count($sliderImages) > 0)
            <!-- Auto Image Slider Section -->
            <section class="home-slider-section" aria-label="Highlights Slider">
                <div class="home-slider-viewport">
                    <div class="home-slider-track">
                        @foreach ($sliderImages as $imgUrl)
                            <div class="home-slider-item">
                                <img src="{{ $imgUrl }}" alt="Ravindra Jayasinghe Highlight" class="home-slider-img" loading="lazy">
                            </div>
                        @endforeach
                        @foreach ($sliderImages as $imgUrl)
                            <div class="home-slider-item" aria-hidden="true">
                                <img src="{{ $imgUrl }}" alt="" class="home-slider-img" loading="lazy">
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <div class="home-section-divider" aria-hidden="true"></div>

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
                                <p><strong>Colombo Office:</strong> <a href="tel:+94777711229">+94 77 7711229</a></p>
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

