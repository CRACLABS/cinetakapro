<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'CINETAKA - La Nouvelle Ère du Cinéma Africain')</title>
    <meta name="description"
        content="@yield('description', 'CINETAKA, équipe panafricaine spécialisée dans l\'exploitation et la gestion de salles de cinéma modernes. +20 salles installées dans 12 pays africains.')">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/icon.png">

    <!-- Google Fonts - Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- Custom Fonts -->
    <style>
        @font-face {
            font-family: 'Fivo Sans Modern';
            src: url('/fonts/FivoSansModern/FivoSansModern-Regular.otf') format('opentype');
            font-weight: 400;
            font-style: normal;
        }

        @font-face {
            font-family: 'Fivo Sans Modern';
            src: url('/fonts/FivoSansModern/FivoSansModern-Medium.otf') format('opentype');
            font-weight: 500;
            font-style: normal;
        }

        @font-face {
            font-family: 'Fivo Sans Modern';
            src: url('/fonts/FivoSansModern/FivoSansModern-Bold.otf') format('opentype');
            font-weight: 700;
            font-style: normal;
        }

        @font-face {
            font-family: 'Plus Jakarta Sans';
            src: url('/fonts/Plus_Jakarta_Sans/PlusJakartaSans-VariableFont_wght.ttf') format('truetype');
            font-weight: 200 800;
            font-style: normal;
        }
    </style>

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        /* ============================================
           CSS VARIABLES
           ============================================ */
        :root {
            --color-accent: #D4FF00;
            --color-dark: #1a1a1a;
            --color-gray: #808080;
            --color-light-gray: #f5f5f5;
        }

        /* ============================================
           BASE STYLES
           ============================================ */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Fivo Sans Modern', sans-serif;
            background-color: white;
            color: var(--color-dark);
            line-height: 1.6;
        }

        img {
            max-width: 100%;
            height: auto;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* Typography Classes */
        .outfit {
            font-family: 'Outfit', sans-serif;
        }

        .fivo {
            font-family: 'Fivo Sans Modern', sans-serif;
        }

        /* ============================================
           HEADER
           ============================================ */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 3rem;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: white;
            z-index: 100;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .header.scrolled {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
        }

        .header.header-dark {
            background: var(--color-dark);
            border-bottom-color: rgba(255, 255, 255, 0.1);
        }

        .header.header-dark.scrolled {
            background: rgba(26, 26, 26, 0.95);
        }

        .header.header-dark .nav-links a,
        .header.header-dark .header-icons a {
            color: white;
        }

        .header.header-dark .nav-links a:hover {
            color: var(--color-accent);
        }

        .logo img {
            height: 40px;
            width: auto;
        }

        .nav-links {
            display: flex;
            gap: 2.5rem;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--color-dark);
            font-size: 0.85rem;
            font-weight: 500;
            transition: color 0.3s;
            position: relative;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--color-accent);
            transition: width 0.3s;
        }

        .nav-links a:hover::after,
        .nav-links a.active::after {
            width: 100%;
        }

        .nav-links a:hover {
            color: #666;
        }

        .header-right {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }

        .header-cta {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--color-accent);
            color: var(--color-dark);
            padding: 0.75rem 1.5rem;
            font-size: 0.85rem;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }

        .header-cta:hover {
            filter: brightness(1.1);
            transform: translateY(-2px);
        }

        .header-icons {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .header-icons a {
            color: var(--color-dark);
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Mobile Menu Button */
        .mobile-menu-btn {
            display: none;
            flex-direction: column;
            gap: 5px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 5px;
        }

        .mobile-menu-btn span {
            width: 25px;
            height: 2px;
            background: var(--color-dark);
            transition: all 0.3s;
        }

        .header.header-dark .mobile-menu-btn span {
            background: white;
        }

        /* ============================================
           COMMON BUTTONS
           ============================================ */
        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--color-accent);
            color: var(--color-dark);
            padding: 1rem 2rem;
            font-size: 0.9rem;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover {
            filter: brightness(1.1);
            transform: translateX(5px);
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--color-dark);
            color: white;
            padding: 1rem 2rem;
            font-size: 0.9rem;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }

        .btn-secondary:hover {
            background: #333;
            transform: translateX(5px);
        }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: transparent;
            color: var(--color-dark);
            padding: 1rem 2rem;
            font-size: 0.9rem;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            border: 2px solid var(--color-dark);
            cursor: pointer;
        }

        .btn-outline:hover {
            background: var(--color-dark);
            color: white;
        }

        .btn-outline-light {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: transparent;
            color: white;
            padding: 1rem 2rem;
            font-size: 0.9rem;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            border: 2px solid white;
            cursor: pointer;
        }

        .btn-outline-light:hover {
            background: white;
            color: var(--color-dark);
        }

        /* ============================================
           SECTION LABELS & TITLES
           ============================================ */
        .section-label {
            font-size: 0.75rem;
            color: var(--color-accent);
            background: var(--color-dark);
            display: inline-block;
            padding: 0.5rem 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 1.5rem;
        }

        .section-label-alt {
            font-size: 0.75rem;
            color: var(--color-dark);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .section-label-alt::before {
            content: '\\\\';
            opacity: 0.5;
        }

        .section-title {
            font-family: 'Outfit', sans-serif;
            font-size: clamp(2rem, 5vw, 4rem);
            font-weight: 900;
            line-height: 1;
            text-transform: uppercase;
        }

        .section-title .accent {
            color: var(--color-gray);
        }

        .section-subtitle {
            font-size: 0.9rem;
            color: #666;
            margin-top: 1rem;
            line-height: 1.6;
        }

        /* ============================================
           PAGE HERO (for inner pages)
           ============================================ */
        .page-hero {
            min-height: 50vh;
            position: relative;
            display: flex;
            align-items: center;
            padding: 120px 3rem 4rem;
            overflow: hidden;
        }

        .page-hero-bg {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: -1;
        }

        .page-hero-bg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .page-hero-bg::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(26, 26, 26, 0.9) 0%, rgba(50, 50, 50, 0.85) 100%);
        }

        .page-hero-content {
            max-width: 800px;
            color: white;
        }

        .page-hero-title {
            font-family: 'Outfit', sans-serif;
            font-size: clamp(2.5rem, 8vw, 5rem);
            font-weight: 900;
            line-height: 1;
            text-transform: uppercase;
            margin-bottom: 1.5rem;
        }

        .page-hero-title .accent {
            color: var(--color-accent);
        }

        .page-hero-text {
            font-size: 1.1rem;
            opacity: 0.9;
            line-height: 1.7;
            max-width: 600px;
        }

        /* ============================================
           HERO SECTION (Homepage)
           ============================================ */
        .hero {
            min-height: 100vh;
            position: relative;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .hero-background {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: -1;
        }

        .hero-background img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .hero-background::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(128, 128, 128, 0.6) 0%, rgba(80, 80, 80, 0.5) 100%);
        }

        .hero-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 120px 3rem 4rem;
        }

        .hero-title {
            font-family: 'Outfit', sans-serif;
            font-size: clamp(3rem, 10vw, 8rem);
            font-weight: 900;
            line-height: 0.95;
            color: white;
            margin-bottom: 0;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .hero-title .accent {
            color: var(--color-accent);
            font-style: italic;
        }

        .hero-bottom {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            padding: 2rem 3rem 3rem;
            flex-wrap: wrap;
            gap: 2rem;
        }

        .hero-thumbnails {
            display: flex;
            gap: 1rem;
        }

        .thumbnail {
            width: 180px;
            height: 120px;
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.3);
            overflow: hidden;
            cursor: pointer;
            transition: all 0.3s;
        }

        .thumbnail:hover {
            border-color: var(--color-accent);
            transform: scale(1.05);
        }

        .thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.7;
            transition: opacity 0.3s;
        }

        .thumbnail:hover img {
            opacity: 1;
        }

        .slider-nav {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            color: white;
        }

        .slider-nav button {
            background: none;
            border: none;
            color: white;
            cursor: pointer;
            font-size: 1.5rem;
            opacity: 0.7;
            transition: all 0.3s;
            padding: 0.5rem;
        }

        .slider-nav button:hover {
            opacity: 1;
            color: var(--color-accent);
        }

        .slider-counter {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .hero-right {
            text-align: right;
            max-width: 320px;
        }

        .hero-tagline {
            color: rgba(255, 255, 255, 0.85);
            font-size: 0.85rem;
            line-height: 1.6;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 1.5rem;
        }

        .hero-cta {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            background: var(--color-accent);
            color: var(--color-dark);
            padding: 1rem 1.75rem;
            font-size: 0.9rem;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .hero-cta:hover {
            filter: brightness(1.1);
            transform: translateX(5px);
        }

        /* ============================================
           STATS BAR
           ============================================ */
        .stats-bar {
            background: var(--color-dark);
            padding: 3rem 2rem;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
        }

        .stat-item {
            text-align: center;
            color: white;
        }

        .stat-number {
            font-family: 'Outfit', sans-serif;
            font-size: clamp(2.5rem, 5vw, 3.5rem);
            font-weight: 900;
            color: var(--color-accent);
            line-height: 1;
        }

        .stat-label {
            font-size: clamp(0.75rem, 2vw, 0.9rem);
            opacity: 0.8;
            margin-top: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* ============================================
           ABOUT SECTION
           ============================================ */
        .about-section {
            padding: 6rem 3rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .about-title {
            font-family: 'Outfit', sans-serif;
            font-size: clamp(1.75rem, 3vw, 3rem);
            font-weight: 700;
            line-height: 1.1;
            margin-bottom: 1.5rem;
            text-transform: uppercase;
        }

        .about-text {
            color: #666;
            font-size: 0.95rem;
            line-height: 1.8;
            margin-bottom: 2rem;
        }

        .about-visual {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        .about-image {
            aspect-ratio: 1;
            overflow: hidden;
            position: relative;
        }

        .about-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .about-image:hover img {
            transform: scale(1.05);
        }

        .about-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent 40%, rgba(212, 255, 0, 0.1));
            z-index: 1;
            pointer-events: none;
        }

        .about-image.large {
            grid-column: span 2;
            aspect-ratio: 2/1;
        }

        .about-text-block {
            padding: 2rem;
            background: #f5f5f5;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .about-text-block p {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 1.5rem;
            line-height: 1.7;
        }

        .explore-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--color-dark);
            color: white;
            padding: 0.75rem 1.5rem;
            font-size: 0.85rem;
            text-decoration: none;
            transition: all 0.3s;
            width: fit-content;
        }

        .explore-btn:hover {
            background: #333;
            transform: translateX(5px);
        }

        /* ============================================
           SERVICES SECTION
           ============================================ */
        .services-section {
            padding: 6rem 3rem;
            background: var(--color-light-gray);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 3rem;
            flex-wrap: wrap;
            gap: 1.5rem;
        }

        .section-header-left {
            max-width: 500px;
        }

        .view-all-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--color-accent);
            color: var(--color-dark);
            padding: 0.75rem 1.5rem;
            font-size: 0.85rem;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            border: 2px solid var(--color-accent);
        }

        .view-all-btn:hover {
            background: transparent;
            color: var(--color-dark);
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        .service-card-large {
            aspect-ratio: 16/12;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 1.5rem;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            cursor: pointer;
            opacity: 0.85;
            filter: grayscale(30%);
        }

        .service-card-large .card-bg {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: -1;
        }

        .service-card-large .card-bg img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .service-card-large .card-bg::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(180deg, rgba(0, 0, 0, 0.3) 0%, rgba(0, 0, 0, 0.75) 100%);
            transition: all 0.3s;
        }

        .service-card-large.active,
        .service-card-large:hover {
            opacity: 1;
            filter: grayscale(0%);
            transform: scale(1.02);
            z-index: 10;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
        }

        .service-card-large.active .card-bg img,
        .service-card-large:hover .card-bg img {
            transform: scale(1.1);
        }

        .service-card-large.active .card-bg::after,
        .service-card-large:hover .card-bg::after {
            background: linear-gradient(180deg, rgba(0, 0, 0, 0.2) 0%, rgba(0, 0, 0, 0.6) 100%);
        }

        .service-card-large::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 0;
            background: var(--color-accent);
            transition: height 0.3s;
            z-index: 5;
        }

        .service-card-large.active::before,
        .service-card-large:hover::before {
            height: 100%;
        }

        .service-card-label {
            font-size: 0.7rem;
            color: rgba(255, 255, 255, 0.9);
            text-transform: uppercase;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s;
        }

        .service-card-label::before {
            content: '\\\\';
            opacity: 0.5;
        }

        .service-card-large.active .service-card-label,
        .service-card-large:hover .service-card-label {
            color: var(--color-accent);
        }

        .service-card-bottom {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 1rem;
        }

        .service-card-title {
            font-family: 'Outfit', sans-serif;
            font-size: clamp(1.1rem, 2vw, 1.5rem);
            font-weight: 800;
            color: white;
            text-transform: uppercase;
            line-height: 1.1;
        }

        .service-card-title span {
            display: block;
            font-weight: 400;
            font-size: 0.8em;
            opacity: 0.9;
            margin-top: 0.25rem;
        }

        .service-card-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--color-accent);
            color: var(--color-dark);
            padding: 0.6rem 1rem;
            font-size: 0.75rem;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            white-space: nowrap;
            opacity: 0;
            transform: translateY(10px);
        }

        .service-card-large.active .service-card-btn,
        .service-card-large:hover .service-card-btn {
            opacity: 1;
            transform: translateY(0);
        }

        .service-card-btn:hover {
            filter: brightness(1.1);
            transform: translateX(3px);
        }

        /* Service Detail Card (for services page) */
        .service-detail-card {
            background: white;
            padding: 3rem;
            border: 1px solid #eee;
            transition: all 0.3s;
        }

        .service-detail-card:hover {
            border-color: var(--color-accent);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .service-detail-icon {
            width: 70px;
            height: 70px;
            background: var(--color-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .service-detail-icon svg {
            width: 32px;
            height: 32px;
            color: var(--color-accent);
        }

        .service-detail-title {
            font-family: 'Outfit', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-transform: uppercase;
        }

        .service-detail-text {
            color: #666;
            font-size: 0.9rem;
            line-height: 1.7;
            margin-bottom: 1.5rem;
        }

        .service-detail-list {
            list-style: none;
            margin-bottom: 1.5rem;
        }

        .service-detail-list li {
            padding: 0.5rem 0;
            padding-left: 1.5rem;
            position: relative;
            font-size: 0.9rem;
            color: #555;
        }

        .service-detail-list li::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 8px;
            height: 8px;
            background: var(--color-accent);
        }

        /* ============================================
           VALUES SECTION
           ============================================ */
        .values-section {
            padding: 6rem 3rem;
            background: var(--color-dark);
            color: white;
        }

        .values-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .values-label {
            font-size: 0.75rem;
            color: var(--color-accent);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 1rem;
        }

        .values-title {
            font-family: 'Outfit', sans-serif;
            font-size: clamp(2rem, 5vw, 4rem);
            font-weight: 900;
            line-height: 1.1;
            text-transform: uppercase;
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
        }

        .value-card {
            text-align: center;
            padding: 2rem 1.5rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s;
        }

        .value-card:hover {
            border-color: var(--color-accent);
            background: rgba(255, 255, 255, 0.05);
            transform: translateY(-5px);
        }

        .value-icon {
            width: 70px;
            height: 70px;
            background: rgba(212, 255, 0, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.25rem;
            transition: all 0.3s;
        }

        .value-card:hover .value-icon {
            background: rgba(212, 255, 0, 0.2);
            transform: scale(1.1);
        }

        .value-icon svg {
            width: 32px;
            height: 32px;
            color: var(--color-accent);
        }

        .value-title {
            font-family: 'Outfit', sans-serif;
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
            color: var(--color-accent);
            text-transform: uppercase;
        }

        .value-text {
            font-size: 0.85rem;
            opacity: 0.7;
            line-height: 1.6;
        }

        /* ============================================
           TEAM SECTION
           ============================================ */
        .team-section {
            padding: 6rem 3rem;
        }

        .team-header {
            margin-bottom: 4rem;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 1.5rem;
        }

        .team-card {
            text-align: center;
        }

        .team-photo {
            aspect-ratio: 1;
            background: linear-gradient(135deg, #f5f5f5 0%, #e0e0e0 100%);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .team-photo::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--color-accent);
            transform: scaleX(0);
            transition: transform 0.3s;
        }

        .team-card:hover .team-photo::after {
            transform: scaleX(1);
        }

        .team-photo svg {
            width: 50px;
            height: 50px;
            opacity: 0.3;
        }

        .team-name {
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
        }

        .team-role {
            font-size: 0.7rem;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Team card large (for about page) */
        .team-card-large {
            background: white;
            text-align: center;
            padding: 2rem;
            border: 1px solid #eee;
            transition: all 0.3s;
        }

        .team-card-large:hover {
            border-color: var(--color-accent);
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .team-card-large .team-photo {
            width: 150px;
            height: 150px;
            margin: 0 auto 1.5rem;
            border-radius: 50%;
        }

        .team-card-large .team-name {
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
        }

        .team-card-large .team-role {
            font-size: 0.8rem;
            margin-bottom: 1rem;
        }

        .team-card-large .team-desc {
            font-size: 0.85rem;
            color: #666;
            line-height: 1.6;
        }

        /* ============================================
           CONTACT SECTION
           ============================================ */
        .contact-section {
            background: var(--color-dark);
            color: white;
            padding: 6rem 3rem;
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 4rem;
        }

        .contact-title {
            font-family: 'Outfit', sans-serif;
            font-size: clamp(1.75rem, 3.5vw, 3rem);
            font-weight: 900;
            line-height: 1.1;
            text-transform: uppercase;
        }

        .contact-title span {
            color: var(--color-accent);
        }

        .contact-form-wrapper {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 3rem;
        }

        .contact-text {
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 1.5rem;
            line-height: 1.7;
        }

        .contact-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--color-accent);
            color: var(--color-dark);
            padding: 1rem 2rem;
            font-size: 0.9rem;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }

        .contact-btn:hover {
            filter: brightness(1.1);
            transform: translateX(5px);
        }

        .contact-links {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 2rem;
        }

        .contact-link-group h4 {
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--color-accent);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .contact-link-group ul {
            list-style: none;
        }

        .contact-link-group li {
            margin-bottom: 0.5rem;
        }

        .contact-link-group a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            font-size: 0.85rem;
            transition: color 0.3s;
        }

        .contact-link-group a:hover {
            color: white;
        }

        /* Contact Form */
        .contact-form {
            display: grid;
            gap: 1.5rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .form-group label {
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--color-dark);
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            padding: 1rem;
            border: 2px solid #eee;
            font-family: inherit;
            font-size: 0.9rem;
            transition: border-color 0.3s;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--color-accent);
        }

        .form-group textarea {
            min-height: 150px;
            resize: vertical;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        /* ============================================
           PORTFOLIO / REALISATIONS
           ============================================ */
        .portfolio-section {
            padding: 6rem 3rem;
        }

        .portfolio-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        .portfolio-card {
            position: relative;
            overflow: hidden;
            aspect-ratio: 4/3;
        }

        .portfolio-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .portfolio-card:hover img {
            transform: scale(1.1);
        }

        .portfolio-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 2rem;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.9));
            color: white;
            transform: translateY(100%);
            transition: transform 0.3s;
        }

        .portfolio-card:hover .portfolio-overlay {
            transform: translateY(0);
        }

        .portfolio-country {
            font-size: 0.75rem;
            color: var(--color-accent);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }

        .portfolio-title {
            font-family: 'Outfit', sans-serif;
            font-size: 1.25rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        /* ============================================
           FOOTER
           ============================================ */
        .footer {
            background: var(--color-dark);
            color: white;
            padding: 2rem 3rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-logo img {
            height: 50px;
            width: auto;
        }

        .footer-links {
            display: flex;
            gap: 2rem;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            font-size: 0.8rem;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: white;
        }

        /* ============================================
           ANIMATIONS
           ============================================ */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease-out forwards;
        }

        .animate-fade-in {
            animation: fadeIn 0.8s ease-out forwards;
        }

        .animate-slide-left {
            animation: slideInLeft 0.8s ease-out forwards;
        }

        .animate-slide-right {
            animation: slideInRight 0.8s ease-out forwards;
        }

        .delay-1 {
            animation-delay: 0.1s;
        }

        .delay-2 {
            animation-delay: 0.2s;
        }

        .delay-3 {
            animation-delay: 0.3s;
        }

        .delay-4 {
            animation-delay: 0.4s;
        }

        /* ============================================
           RESPONSIVE DESIGN
           ============================================ */

        /* Large Desktop */
        @media (max-width: 1400px) {
            .services-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .portfolio-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        /* Desktop */
        @media (max-width: 1200px) {
            .team-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .values-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .services-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .portfolio-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        /* Tablet Landscape */
        @media (max-width: 1024px) {
            .about-section {
                grid-template-columns: 1fr;
                gap: 3rem;
            }

            .contact-section {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .contact-form-wrapper {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .hero-main {
                padding: 100px 2rem 3rem;
            }

            .hero-bottom {
                padding: 2rem;
            }

            .about-section,
            .services-section,
            .values-section,
            .team-section,
            .contact-section,
            .portfolio-section {
                padding: 4rem 2rem;
            }

            .page-hero {
                padding: 100px 2rem 3rem;
            }
        }

        /* Tablet Portrait */
        @media (max-width: 900px) {
            .services-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }

            .service-card-large {
                aspect-ratio: 4/3;
            }

            .team-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 1rem;
            }

            .form-row {
                grid-template-columns: 1fr;
            }
        }

        /* Large Mobile */
        @media (max-width: 768px) {
            .header {
                padding: 1rem 1.5rem;
            }

            .nav-links {
                display: none;
            }

            .mobile-menu-btn {
                display: flex;
            }

            .header-cta span {
                display: none;
            }

            .hero-title {
                font-size: clamp(2.5rem, 12vw, 4rem);
            }

            .hero-main {
                padding: 100px 1.5rem 2rem;
            }

            .hero-bottom {
                flex-direction: column;
                align-items: flex-start;
                padding: 1.5rem;
                gap: 1.5rem;
            }

            .hero-right {
                text-align: left;
                max-width: 100%;
            }

            .hero-thumbnails {
                width: 100%;
            }

            .thumbnail {
                width: 140px;
                height: 95px;
            }

            .stats-bar {
                grid-template-columns: repeat(3, 1fr);
                gap: 1rem;
                padding: 2rem 1rem;
            }

            .stat-number {
                font-size: 2rem;
            }

            .stat-label {
                font-size: 0.65rem;
            }

            .about-section,
            .services-section,
            .values-section,
            .team-section,
            .contact-section,
            .portfolio-section {
                padding: 3rem 1.5rem;
            }

            .page-hero {
                padding: 100px 1.5rem 2rem;
                min-height: 40vh;
            }

            .about-visual {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .about-image.large {
                grid-column: span 1;
                aspect-ratio: 16/9;
            }

            .services-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .service-card-large {
                aspect-ratio: 16/10;
                opacity: 1;
                filter: grayscale(0%);
            }

            .service-card-large .service-card-btn {
                opacity: 1;
                transform: translateY(0);
            }

            .values-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .value-card {
                padding: 1.5rem;
            }

            .team-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }

            .section-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .contact-links {
                grid-template-columns: repeat(2, 1fr);
                gap: 1.5rem;
            }

            .portfolio-grid {
                grid-template-columns: 1fr;
            }

            .portfolio-overlay {
                transform: translateY(0);
            }

            .footer {
                flex-direction: column;
                gap: 1.5rem;
                text-align: center;
                padding: 2rem 1.5rem;
            }

            .footer-links {
                flex-wrap: wrap;
                justify-content: center;
            }
        }

        /* Mobile */
        @media (max-width: 576px) {
            .hero-title {
                font-size: clamp(2rem, 11vw, 3rem);
            }

            .hero-cta {
                padding: 0.875rem 1.25rem;
                font-size: 0.85rem;
                width: 100%;
                justify-content: center;
            }

            .stats-bar {
                grid-template-columns: 1fr;
                gap: 1.5rem;
                padding: 2rem 1.5rem;
            }

            .stat-number {
                font-size: 2.5rem;
            }

            .stat-label {
                font-size: 0.8rem;
            }

            .about-text-block {
                padding: 1.5rem;
            }

            .section-title {
                font-size: clamp(1.75rem, 7vw, 2.5rem);
            }

            .page-hero-title {
                font-size: clamp(2rem, 10vw, 3rem);
            }

            .service-card-large {
                aspect-ratio: 16/12;
                padding: 1.25rem;
            }

            .service-card-title {
                font-size: 1.1rem;
            }

            .service-card-btn {
                padding: 0.5rem 0.875rem;
                font-size: 0.7rem;
            }

            .team-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .team-name {
                font-size: 0.85rem;
            }

            .team-role {
                font-size: 0.65rem;
            }

            .contact-title {
                font-size: 1.5rem;
            }

            .contact-links {
                grid-template-columns: 1fr;
            }

            .contact-btn,
            .btn-primary,
            .btn-secondary {
                width: 100%;
                justify-content: center;
            }

            .service-detail-card {
                padding: 2rem 1.5rem;
            }
        }

        /* Extra Small Mobile */
        @media (max-width: 380px) {
            .hero-title {
                font-size: 1.75rem;
            }

            .hero-thumbnails {
                gap: 0.5rem;
            }

            .thumbnail {
                width: 100px;
                height: 70px;
            }

            .slider-nav {
                gap: 1rem;
            }

            .team-grid {
                gap: 0.75rem;
            }
        }

        /* ============================================
           LOADER
           ============================================ */
        .page-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--color-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        .page-loader.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .loader-icon {
            width: 120px;
            height: 120px;
            animation: loaderPulse 1.5s ease-in-out infinite;
        }

        .loader-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            filter: brightness(0) invert(1);
        }

        @keyframes loaderPulse {

            0%,
            100% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.1);
                opacity: 0.7;
            }
        }

        @keyframes loaderSpin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }
    </style>

    @stack('head')
</head>

<body>
    <!-- Page Loader -->
    <div class="page-loader" id="pageLoader">
        <div class="loader-icon">
            <img src="/icon.png" alt="Loading...">
        </div>
    </div>

    <!-- Header -->
    <header class="header @yield('header-class')" id="header">
        <div class="logo">
            <a href="/">
                <img src="/fonts/@yield('logo-color', 'noir').png" alt="CINETAKA" id="headerLogo">
            </a>
        </div>
        <nav>
            <ul class="nav-links">
                <li><a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Accueil</a></li>
                <li><a href="/a-propos" class="{{ request()->is('a-propos') ? 'active' : '' }}">À Propos</a></li>
                <li><a href="/services" class="{{ request()->is('services') ? 'active' : '' }}">Nos Services</a></li>
                <li><a href="/realisations" class="{{ request()->is('realisations') ? 'active' : '' }}">Réalisations</a>
                </li>
                <li><a href="/contact" class="{{ request()->is('contact') ? 'active' : '' }}">Contact</a></li>
            </ul>
        </nav>
        <div class="header-right">
            <a href="/contact" class="header-cta">
                <span>Démarrer un projet</span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14m-7-7 7 7-7 7"></path>
                </svg>
            </a>
            <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-logo">
            <a href="/">
                <img src="/fonts/Blanc.png" alt="CINETAKA">
            </a>
        </div>
        <div class="footer-links">
            <a href="#">Mentions légales</a>
            <a href="#">Politique de confidentialité</a>
            <a href="#">© {{ date('Y') }} CINETAKA</a>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Hide loader when DOM is ready (faster than waiting for all images)
        document.addEventListener('DOMContentLoaded', function () {
            const loader = document.getElementById('pageLoader');
            setTimeout(() => {
                loader.classList.add('hidden');
            }, 300);
        });

        // Header scroll effect
        window.addEventListener('scroll', function () {
            const header = document.getElementById('header');
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in-up');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        document.querySelectorAll('.animate-on-scroll').forEach(el => {
            observer.observe(el);
        });

        // Service cards selection
        const serviceCards = document.querySelectorAll('.service-card-large');
        if (serviceCards.length > 0) {
            serviceCards.forEach(card => {
                card.addEventListener('click', function (e) {
                    if (e.target.closest('.service-card-btn')) return;
                    serviceCards.forEach(c => c.classList.remove('active'));
                    this.classList.add('active');
                });
            });
        }
    </script>

    @stack('scripts')
</body>

</html>