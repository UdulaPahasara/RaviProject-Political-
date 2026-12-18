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
            background-color: #f00000;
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
            .hero-slogan-accent {
                animation: none;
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
            padding-top: 72px;
        }

        .reach-out-inner {
            max-width: 1440px;
            height: 701px;
            margin: 0 auto;
            position: relative;
        }

        .reach-out-image {
            position: absolute;
            width: 587px;
            height: 654px;
            top: 10px;
            left: 96px;
            object-fit: contain;
            object-position: bottom center;
        }

        .reach-out-heading {
            position: absolute;
            width: 682px;
            height: 194px;
            top: 0;
            left: 683px;
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 56px;
            line-height: 97px;
            letter-spacing: 0px;
            color: #000000;
        }

        .reach-out-accent {
            color: #aa192a;
        }

        .reach-out-label {
            position: absolute;
            width: 140px;
            height: 97px;
            top: 165px;
            left: 683px;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            font-size: 18px;
            line-height: 97px;
            letter-spacing: 0px;
            color: rgba(0, 0, 0, 0.5);
            white-space: nowrap;
        }

        .reach-out-item {
            position: absolute;
            display: flex;
            align-items: flex-start;
            gap: 24px;
        }

        .reach-out-address {
            width: 370px;
            top: 262px;
            left: 753px;
        }

        .reach-out-email {
            width: 453px;
            top: 414px;
            left: 753px;
        }

        .reach-out-phone {
            width: 342px;
            top: 534px;
            left: 754px;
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
                align-items: center;
                justify-content: space-between;
                gap: 24px;
            }

            .footer-logo-link,
            .footer-meta {
                position: static;
                width: auto;
                height: auto;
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
                background-color: #d90000;
                flex-direction: column;
                align-items: flex-start;
                padding: 16px 24px;
                gap: 16px;
            }

            .navbar-links.is-open {
                display: flex;
            }

            .hero-section {
                height: 460px;
            }

            .slogan-card {
                grid-template-columns: 1fr;
                text-align: center;
                justify-items: center;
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

            .reach-out-inner {
                grid-template-columns: 1fr;
            }

            .reach-out-heading {
                font-size: 32px;
                line-height: 1.3;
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
                <p class="hero-slogan-text">
                    කොළඹට උගත් , බුද්ධිමත් , ප්‍රතිපත්තිගරුක නායකත්වය
                </p>
                <span class="hero-slogan-accent" aria-hidden="true"></span>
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

        <!-- Reach Out Section -->
        <section id="contact-us" class="reach-out-section" aria-label="Reach Out">
            <div class="reach-out-inner">
                <img
                    src="{{ asset('images/home/Group 6.png') }}"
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
                                <p><strong>Colombo Office Address: .</strong></p>
                                <p>No. 1316, Nelum Mawatha,</p>
                                <p>Jayanthipura,</p>
                                <p>Battaramulla, Sri Lanka.</p>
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
                                <p><strong>SLPP Office:</strong> <a href="mailto:info@slpp.org.lk">info@slpp.org.lk</a></p>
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
                                <p><strong>Colombo Office:</strong> <a href="tel:+94112866277">+94 11 2866277</a></p>
                            </div>
                        </div>
                    </div>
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

