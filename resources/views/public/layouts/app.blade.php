<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Genny Legal Office — Strategic Corporate & Investment Legal Counsel in Timor-Leste')</title>
    <meta name="description" content="@yield('meta_description', 'Genny Legal Office provides statutory certainty, contract audit, company licensing, corporate retainers, and dispute advocacy in Dili, Timor-Leste.')">
    @php
        $rawFavicon = setting('site_favicon') ?: setting('site_logo', '');
        $resolvedFavicon = $rawFavicon ? (str_starts_with($rawFavicon, 'http') ? $rawFavicon : asset($rawFavicon)) : '';
    @endphp
    @if($resolvedFavicon)
        <link rel="icon" href="{{ $resolvedFavicon }}">
        <link rel="shortcut icon" href="{{ $resolvedFavicon }}">
        <link rel="apple-touch-icon" href="{{ $resolvedFavicon }}">
    @endif
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --primary-forest: #14532D;
            --primary-emerald: #15803D;
            --primary-light: #ECFDF5;
            --accent-gold: #C5A059;
            --accent-gold-hover: #B38E46;
            --text-dark: #0F172A;
            --text-muted: #64748B;
            --bg-light: #F8FAFC;
            --white: #FFFFFF;
        }

        html {
            scroll-behavior: smooth;
        }
        section[id] {
            scroll-margin-top: 90px;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text-dark);
            background-color: var(--white);
            overflow-x: hidden;
        }
        @media (max-width: 991.98px) {
            .navbar-glo .navbar-collapse {
                max-height: 75vh;
                overflow-y: auto;
                padding-bottom: 0.75rem;
            }
        }

        h1, h2, h3, .font-heading {
            font-family: 'Cinzel', serif;
            letter-spacing: -0.02em;
        }

        /* Top Bar */
        .top-bar {
            background-color: #0b3b1f;
            color: #d1fae5;
            font-size: 0.825rem;
            border-bottom: 1px solid rgba(197, 160, 89, 0.25);
            position: relative;
            z-index: 1040;
        }
        .top-bar a {
            color: #e2e8f0;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .top-bar a:hover {
            color: var(--accent-gold);
        }

        /* Main Navbar */
        .navbar-glo {
            background-color: var(--white);
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.06);
            transition: all 0.3s ease;
            padding: 0.85rem 0;
        }
        .navbar-glo.scrolled {
            padding: 0.5rem 0;
            box-shadow: 0 10px 25px rgba(20, 83, 45, 0.12);
        }
        .navbar-brand-title {
            font-family: 'Cinzel', serif;
            font-weight: 700;
            font-size: 1.45rem;
            color: var(--primary-forest);
            letter-spacing: 0.05em;
            line-height: 1.1;
        }
        .navbar-brand-subtitle {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.65rem;
            color: var(--accent-gold);
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
        }
        .nav-link {
            font-weight: 600;
            font-size: 0.885rem;
            color: #1e293b !important;
            padding: 0.5rem 0.65rem !important;
            white-space: nowrap;
            transition: all 0.2s ease;
            position: relative;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--primary-emerald) !important;
        }
        .nav-link:not(.dropdown-toggle)::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background-color: var(--accent-gold);
            transition: all 0.25s ease;
            transform: translateX(-50%);
        }
        .nav-link:not(.dropdown-toggle):hover::after, .nav-link:not(.dropdown-toggle).active::after {
            width: 60%;
        }

        .dropdown-menu {
            border: 1px solid rgba(20, 83, 45, 0.1);
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            padding: 0.5rem;
        }
        .dropdown-item {
            font-size: 0.875rem;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            transition: background 0.2s ease;
        }
        .dropdown-item:hover {
            background-color: var(--primary-light);
            color: var(--primary-forest);
        }

        /* Buttons */
        .btn-glo-primary {
            background-color: var(--primary-forest);
            color: var(--white);
            font-weight: 600;
            padding: 0.65rem 1.45rem;
            border-radius: 6px;
            border: 2px solid var(--primary-forest);
            transition: all 0.25s ease;
            box-shadow: 0 4px 12px rgba(20, 83, 45, 0.2);
        }
        .btn-glo-primary:hover {
            background-color: var(--primary-emerald);
            border-color: var(--primary-emerald);
            color: var(--white);
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(20, 83, 45, 0.3);
        }

        .btn-glo-gold {
            background-color: var(--accent-gold);
            color: var(--white);
            font-weight: 600;
            padding: 0.65rem 1.45rem;
            border-radius: 6px;
            border: 2px solid var(--accent-gold);
            transition: all 0.25s ease;
        }
        .btn-glo-gold:hover {
            background-color: var(--accent-gold-hover);
            border-color: var(--accent-gold-hover);
            color: var(--white);
            transform: translateY(-2px);
        }

        .btn-glo-outline {
            background-color: transparent;
            color: var(--primary-forest);
            font-weight: 600;
            padding: 0.65rem 1.45rem;
            border-radius: 6px;
            border: 2px solid var(--primary-forest);
            transition: all 0.25s ease;
        }
        .btn-glo-outline:hover {
            background-color: var(--primary-forest);
            color: var(--white);
            transform: translateY(-2px);
        }

        /* Hero Slider (Revolution Style) */
        .rev-slider-container {
            position: relative;
            width: 100%;
            height: 82vh;
            min-height: 580px;
            max-height: 780px;
            overflow: hidden;
            background-color: #051b0f;
        }
        .rev-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            visibility: hidden;
            transition: opacity 1.2s cubic-bezier(0.25, 1, 0.5, 1), visibility 1.2s ease;
            display: flex;
            align-items: center;
        }
        .rev-slide.active {
            opacity: 1;
            visibility: visible;
            z-index: 2;
        }
        .rev-bg-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            transform: scale(1.05);
            transition: transform 7s ease-out;
        }
        .rev-slide.active .rev-bg-image {
            transform: scale(1);
        }
        .rev-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(11, 46, 24, 0.92) 0%, rgba(15, 23, 42, 0.85) 100%);
        }
        .rev-content {
            position: relative;
            z-index: 5;
            color: var(--white);
        }
        
        /* Layer Keyframe Animations */
        .layer-badge {
            display: inline-flex;
            align-items: center;
            background: rgba(197, 160, 89, 0.2);
            border: 1px solid var(--accent-gold);
            color: #fef08a;
            padding: 0.35rem 1rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 1.25rem;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.8s ease 0.2s;
        }
        .layer-title {
            font-size: 3rem;
            font-weight: 700;
            line-height: 1.15;
            color: #ffffff;
            margin-bottom: 1rem;
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.9s ease 0.4s;
            text-shadow: 0 4px 15px rgba(0,0,0,0.4);
        }
        .layer-subtitle {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--accent-gold);
            margin-bottom: 1rem;
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.9s ease 0.6s;
        }
        .layer-desc {
            font-size: 1.05rem;
            line-height: 1.7;
            color: #e2e8f0;
            max-width: 680px;
            margin-bottom: 1.75rem;
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.9s ease 0.8s;
        }
        .layer-actions {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.9s ease 1s;
        }

        .rev-slide.active .layer-badge,
        .rev-slide.active .layer-title,
        .rev-slide.active .layer-subtitle,
        .rev-slide.active .layer-desc,
        .rev-slide.active .layer-actions {
            opacity: 1;
            transform: translateY(0);
        }

        /* Slider Controls */
        .rev-nav-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #ffffff;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            backdrop-filter: blur(4px);
        }
        .rev-nav-btn:hover {
            background: var(--primary-forest);
            border-color: var(--accent-gold);
            color: var(--accent-gold);
        }
        .rev-nav-prev { left: 24px; }
        .rev-nav-next { right: 24px; }

        .rev-bullets {
            position: absolute;
            bottom: 25px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10;
            display: flex;
            gap: 10px;
        }
        .rev-bullet {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.4);
            border: 2px solid transparent;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .rev-bullet.active {
            background: var(--accent-gold);
            transform: scale(1.2);
            border-color: #ffffff;
        }

        /* Section Styling */
        .section-tag {
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            color: var(--primary-emerald);
            background-color: var(--primary-light);
            padding: 0.3rem 0.9rem;
            border-radius: 30px;
            display: inline-block;
            margin-bottom: 0.75rem;
        }
        .section-title {
            font-size: 2.35rem;
            font-weight: 700;
            color: var(--primary-forest);
            margin-bottom: 0.85rem;
        }
        .section-subtitle {
            color: var(--text-muted);
            font-size: 1.05rem;
            max-width: 640px;
        }

        /* Card Hover Effects */
        .card-practice {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 2rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
        }
        .card-practice:hover {
            border-color: var(--primary-emerald);
            box-shadow: 0 16px 36px rgba(20, 83, 45, 0.1);
            transform: translateY(-5px);
        }
        .card-practice::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-forest), var(--accent-gold));
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .card-practice:hover::before {
            opacity: 1;
        }
        .practice-icon {
            width: 58px;
            height: 58px;
            border-radius: 10px;
            background-color: var(--primary-light);
            color: var(--primary-emerald);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            margin-bottom: 1.25rem;
            transition: all 0.3s ease;
        }
        .card-practice:hover .practice-icon {
            background-color: var(--primary-forest);
            color: var(--white);
        }

        /* 4 Steps Section */
        .step-box {
            background: #ffffff;
            border: 1px solid rgba(20, 83, 45, 0.12);
            border-radius: 10px;
            padding: 1.75rem 1.5rem;
            position: relative;
            transition: all 0.3s ease;
        }
        .step-box:hover {
            background: var(--primary-light);
            border-color: var(--primary-emerald);
            transform: translateY(-4px);
        }
        .step-number {
            font-family: 'Cinzel', serif;
            font-size: 2.25rem;
            font-weight: 700;
            color: var(--accent-gold);
            line-height: 1;
            margin-bottom: 0.75rem;
        }

        /* Team Cards */
        .team-card {
            border-radius: 12px;
            overflow: hidden;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }
        .team-card:hover {
            box-shadow: 0 16px 36px rgba(20, 83, 45, 0.12);
            transform: translateY(-5px);
        }
        .team-img-wrap {
            height: 320px;
            overflow: hidden;
            position: relative;
        }
        .team-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .team-card:hover .team-img-wrap img {
            transform: scale(1.04);
        }

        /* Footer */
        .footer-glo {
            background-color: #082414;
            color: #cbd5e1;
            padding: 4.5rem 0 2rem;
            border-top: 3px solid var(--accent-gold);
        }
        .footer-glo h5 {
            color: #ffffff;
            font-family: 'Cinzel', serif;
            font-size: 1.15rem;
            margin-bottom: 1.35rem;
            position: relative;
            padding-bottom: 0.65rem;
        }
        .footer-glo h5::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 36px;
            height: 2px;
            background-color: var(--accent-gold);
        }
        .footer-glo a {
            color: #94a3b8;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .footer-glo a:hover {
            color: var(--accent-gold);
            padding-left: 3px;
        }
        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 3.5rem;
            padding-top: 1.75rem;
            font-size: 0.85rem;
        }

        @media (max-width: 991px) {
            .layer-title { font-size: 2.15rem; }
            .rev-slider-container { height: 75vh; }
        }

        /* Floating WhatsApp Button */
        .floating-whatsapp {
            position: fixed;
            bottom: 26px;
            right: 26px;
            z-index: 1090;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.25, 1, 0.5, 1);
        }
        .floating-whatsapp-btn {
            width: 58px;
            height: 58px;
            background: linear-gradient(135deg, #25D366 0%, #128C7E 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 30px;
            box-shadow: 0 8px 24px rgba(37, 211, 102, 0.45);
            transition: all 0.3s ease;
            position: relative;
        }
        .floating-whatsapp-btn::before {
            content: '';
            position: absolute;
            inset: -4px;
            border-radius: 50%;
            border: 2px solid rgba(37, 211, 102, 0.6);
            animation: wa-pulse 2s infinite;
        }
        @keyframes wa-pulse {
            0% { transform: scale(1); opacity: 0.8; }
            70% { transform: scale(1.3); opacity: 0; }
            100% { transform: scale(1.3); opacity: 0; }
        }
        .floating-whatsapp:hover .floating-whatsapp-btn {
            transform: scale(1.08);
            box-shadow: 0 12px 28px rgba(37, 211, 102, 0.6);
            color: #ffffff;
        }
        .floating-whatsapp-label {
            background-color: #072613;
            color: #ffffff;
            font-size: 0.8rem;
            font-weight: 700;
            padding: 0.5rem 0.95rem;
            border-radius: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.25);
            border: 1px solid #C5A059;
            white-space: nowrap;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .floating-whatsapp-label .wa-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #25D366;
            display: inline-block;
            box-shadow: 0 0 8px #25D366;
        }
        @media (max-width: 576px) {
            .floating-whatsapp-label {
                display: none;
            }
            .floating-whatsapp {
                bottom: 18px;
                right: 18px;
            }
            .floating-whatsapp-btn {
                width: 52px;
                height: 52px;
                font-size: 26px;
            }
        }

        /* Flag Language Switcher Dropdown */
        .lang-flag-svg {
            border-radius: 2px;
            box-shadow: 0 0 0 1px rgba(15, 23, 42, 0.18);
            flex-shrink: 0;
            display: inline-block;
            vertical-align: middle;
        }
        .btn-lang-topbar {
            background-color: rgba(255, 255, 255, 0.08);
            color: #f8fafc;
            border: 1px solid rgba(197, 160, 89, 0.45);
            font-size: 0.775rem;
            font-weight: 600;
            padding: 0.25rem 0.65rem;
            border-radius: 6px;
            transition: all 0.2s ease;
        }
        .btn-lang-topbar:hover, .btn-lang-topbar:focus, .btn-lang-topbar.show {
            background-color: rgba(255, 255, 255, 0.16);
            border-color: var(--accent-gold);
            color: #ffffff;
        }
        .btn-lang-navbar {
            background-color: #f8fafc;
            color: var(--primary-forest);
            border: 1px solid rgba(20, 83, 45, 0.22);
            font-size: 0.8rem;
            padding: 0.35rem 0.65rem;
            border-radius: 6px;
            transition: all 0.2s ease;
        }
        .btn-lang-navbar:hover, .btn-lang-navbar:focus, .btn-lang-navbar.show {
            background-color: var(--primary-light);
            border-color: var(--primary-emerald);
            color: var(--primary-forest);
        }
        .lang-dropdown-menu {
            min-width: 225px;
            border: 1px solid rgba(20, 83, 45, 0.14);
            border-radius: 10px;
            padding: 0.4rem;
            z-index: 1080;
        }
        .top-bar .lang-dropdown-menu .dropdown-item,
        .lang-dropdown-menu .dropdown-item {
            color: var(--text-dark);
            border-radius: 7px;
            padding: 0.45rem 0.75rem;
        }
        .top-bar .lang-dropdown-menu .dropdown-item:hover,
        .lang-dropdown-menu .dropdown-item:hover {
            background-color: var(--primary-light);
            color: var(--primary-forest);
        }
        .top-bar .lang-dropdown-menu .dropdown-item.lang-active,
        .lang-dropdown-menu .dropdown-item.lang-active {
            background-color: var(--primary-light);
            color: var(--primary-forest);
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- 1. Top Bar with Direct Contact & Language Switcher -->
    <div class="top-bar py-2 d-none d-md-block">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-4">
                    <span><i class="bi bi-geo-alt-fill text-warning me-1"></i> {{ setting('address', 'Rua de Nu Laran, Dili, Timor-Leste') }}</span>
                    <span><i class="bi bi-clock-fill text-warning me-1"></i> {{ __('ui.office_hours') }}</span>
                    <span><i class="bi bi-telephone-fill text-warning me-1"></i> {{ setting('contact_phone', '+67078743386') }}</span>
                    <span>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('contact_whatsapp', '67078743386')) }}" target="_blank" class="text-white d-inline-flex align-items-center text-decoration-none">
                            <i class="bi bi-whatsapp text-success me-1 fs-6"></i>
                            <span class="text-success fw-bold">WhatsApp:</span>&nbsp;{{ setting('contact_whatsapp', '+67078743386') }}
                        </a>
                    </span>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <!-- Top Bar Social Media Icons (Facebook, Instagram, YouTube) -->
                    @php
                        $fbUrl = setting('social_facebook', 'https://facebook.com/gennylegal');
                        $igUrl = setting('social_instagram', 'https://instagram.com/gennylegal');
                        $ytUrl = setting('social_youtube', 'https://youtube.com/@gennylegal');
                    @endphp
                    @if(!empty($fbUrl) || !empty($igUrl) || !empty($ytUrl))
                        <div class="d-inline-flex align-items-center gap-2 pe-2" style="border-right: 1px solid rgba(197, 160, 89, 0.35);">
                            @if(!empty($fbUrl))
                                <a href="{{ $fbUrl }}" target="_blank" rel="noopener" title="Facebook" class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 24px; height: 24px; background: rgba(255,255,255,0.1); font-size: 0.72rem;">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                            @endif
                            @if(!empty($igUrl))
                                <a href="{{ $igUrl }}" target="_blank" rel="noopener" title="Instagram" class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 24px; height: 24px; background: rgba(255,255,255,0.1); font-size: 0.75rem;">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            @endif
                            @if(!empty($ytUrl))
                                <a href="{{ $ytUrl }}" target="_blank" rel="noopener" title="YouTube" class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 24px; height: 24px; background: rgba(255,255,255,0.1); font-size: 0.75rem;">
                                    <i class="fab fa-youtube"></i>
                                </a>
                            @endif
                        </div>
                    @endif

                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-warning fw-bold text-dark px-2 py-1" style="font-size: 0.75rem;"><i class="bi bi-speedometer2 me-1"></i> Admin</a>
                    @else
                        <a href="{{ route('admin.login') }}" class="text-white-50 small"><i class="bi bi-lock me-1"></i> Admin Login</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Sticky Navbar with Brand & Dynamic Menus -->
    <nav class="navbar navbar-expand-lg navbar-glo sticky-top">
        <div class="container">
            @php
                $rawSiteLogo = setting('site_logo', '');
                $resolvedLogo = $rawSiteLogo ? (str_starts_with($rawSiteLogo, 'http') ? $rawSiteLogo : asset($rawSiteLogo)) : '';
                $brandTitle = setting('site_name', 'GENNY LEGAL');
                $brandTagline = setting('navbar_tagline', 'ADVOCATES & LEGAL CONSULTANTS');
            @endphp
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('public.home') }}">
                @if($resolvedLogo)
                    <img src="{{ $resolvedLogo }}" alt="{{ $brandTitle }}" style="height: 50px; width: auto; max-width: 160px; object-fit: contain; background: transparent; filter: drop-shadow(0 2px 4px rgba(15, 23, 42, 0.16));" class="flex-shrink-0">
                @else
                    <div class="d-flex align-items-center justify-content-center bg-success text-white rounded-circle flex-shrink-0" style="width: 44px; height: 44px; background: linear-gradient(135deg, #14532D, #15803D) !important; border: 2px solid #C5A059;">
                        <i class="fa-solid fa-scale-balanced fs-5 text-warning"></i>
                    </div>
                @endif
                <div>
                    <div class="navbar-brand-title">{{ $brandTitle }}</div>
                    <div class="navbar-brand-subtitle">{{ $brandTagline }}</div>
                </div>
            </a>

            <!-- Mobile Language Flag Dropdown + Toggle Button -->
            <div class="d-flex d-lg-none align-items-center gap-2">
                @include('public.partials.lang-dropdown', ['variant' => 'mobile'])
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarGloNav" aria-controls="navbarGloNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <!-- Dynamic Header Menu Navigation -->
            <div class="collapse navbar-collapse" id="navbarGloNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    @if(isset($headerMenus) && $headerMenus->count() > 0)
                        @foreach($headerMenus as $menu)
                            @if($menu->children->count() > 0)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="{{ $menu->url }}" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        {{ $menu->trans('title') }}
                                    </a>
                                    <ul class="dropdown-menu">
                                        @foreach($menu->children as $child)
                                            <li>
                                                <a class="dropdown-item" href="{{ $child->url }}" target="{{ $child->target }}">
                                                    {{ $child->trans('title') }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </li>
                            @else
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ $menu->url }}" target="{{ $menu->target }}">
                                        {{ $menu->trans('title') }}
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    @else
                        <!-- Fallback default menu items -->
                        <li class="nav-item"><a class="nav-link" href="{{ route('public.home') }}">{{ __('ui.home') }}</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('public.page', 'about-us') }}">{{ __('ui.about') }}</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('public.practice-areas') }}">{{ __('ui.practice_areas') }}</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('public.articles') }}">{{ __('ui.articles') }}</a></li>
                    @endif

                    <li class="nav-item d-none d-lg-block ms-lg-2">
                        @include('public.partials.lang-dropdown', ['variant' => 'navbar'])
                    </li>

                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <a href="#consultation" class="btn btn-glo-primary btn-sm d-inline-flex align-items-center gap-2 text-nowrap">
                            <i class="bi bi-calendar-check text-warning"></i>
                            <span>{{ __('ui.book_consultation') }}</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- 3. Flash Messages -->
    @if(session('success'))
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert" style="background-color: #ECFDF5; color: #14532D; border-left: 5px solid #15803D !important;">
                <i class="bi bi-check-circle-fill me-2 fs-5 text-success"></i>
                <strong>{{ session('success') }}</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="container mt-3">
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                <strong>{{ session('error') }}</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    <!-- 4. Main Body Content -->
    <main>
        @yield('content')
    </main>

    <!-- 5. Footer with Dynamic Information -->
    <footer class="footer-glo">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        @if(!empty($resolvedLogo))
                            <img src="{{ $resolvedLogo }}" alt="{{ $brandTitle }}" style="height: 48px; width: auto; max-width: 150px; object-fit: contain; background: transparent; filter: drop-shadow(0 2px 6px rgba(0, 0, 0, 0.45));">
                        @else
                            <div class="d-flex align-items-center justify-content-center bg-success text-white rounded-circle" style="width: 42px; height: 42px; background: linear-gradient(135deg, #15803D, #14532D) !important; border: 2px solid #C5A059;">
                                <i class="fa-solid fa-scale-balanced fs-5 text-warning"></i>
                            </div>
                        @endif
                        <div>
                            <h4 class="text-white mb-0" style="font-family: 'Cinzel', serif; font-size: 1.25rem;">{{ strtoupper($brandTitle) }}</h4>
                            <span style="font-size: 0.65rem; color: #C5A059; letter-spacing: 0.15em; font-weight: 700;">{{ strtoupper($brandTagline) }}</span>
                        </div>
                    </div>
                    <p class="small text-white-50 mb-3" style="line-height: 1.7;">
                        {{ setting('site_tagline', __('ui.tagline')) }}
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        @if(!empty(setting('social_facebook', 'https://facebook.com/gennylegal')))
                            <a href="{{ setting('social_facebook', 'https://facebook.com/gennylegal') }}" target="_blank" rel="noopener" title="Facebook" class="btn btn-sm btn-outline-light rounded-circle" style="width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center;"><i class="fab fa-facebook-f"></i></a>
                        @endif
                        @if(!empty(setting('social_instagram', 'https://instagram.com/gennylegal')))
                            <a href="{{ setting('social_instagram', 'https://instagram.com/gennylegal') }}" target="_blank" rel="noopener" title="Instagram" class="btn btn-sm btn-outline-light rounded-circle" style="width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center;"><i class="fab fa-instagram"></i></a>
                        @endif
                        @if(!empty(setting('social_youtube', 'https://youtube.com/@gennylegal')))
                            <a href="{{ setting('social_youtube', 'https://youtube.com/@gennylegal') }}" target="_blank" rel="noopener" title="YouTube" class="btn btn-sm btn-outline-light rounded-circle" style="width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center;"><i class="fab fa-youtube"></i></a>
                        @endif
                        @if(!empty(setting('social_linkedin')))
                            <a href="{{ setting('social_linkedin') }}" target="_blank" rel="noopener" title="LinkedIn" class="btn btn-sm btn-outline-light rounded-circle" style="width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center;"><i class="fab fa-linkedin-in"></i></a>
                        @endif
                        @if(!empty(setting('social_twitter')))
                            <a href="{{ setting('social_twitter') }}" target="_blank" rel="noopener" title="Twitter / X" class="btn btn-sm btn-outline-light rounded-circle" style="width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center;"><i class="fab fa-x-twitter"></i></a>
                        @endif
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h5>{{ __('ui.quick_links') }}</h5>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                        @if(isset($footerMenus) && $footerMenus->count() > 0)
                            @foreach($footerMenus as $fmenu)
                                <li><a href="{{ $fmenu->url }}" target="{{ $fmenu->target }}"><i class="bi bi-chevron-right text-warning small me-1"></i> {{ $fmenu->trans('title') }}</a></li>
                            @endforeach
                        @else
                            <li><a href="{{ route('public.home') }}"><i class="bi bi-chevron-right text-warning small me-1"></i> {{ __('ui.home') }}</a></li>
                            <li><a href="{{ route('public.page', 'about-us') }}"><i class="bi bi-chevron-right text-warning small me-1"></i> {{ __('ui.about') }}</a></li>
                            <li><a href="{{ route('public.practice-areas') }}"><i class="bi bi-chevron-right text-warning small me-1"></i> {{ __('ui.practice_areas') }}</a></li>
                            <li><a href="{{ route('public.articles') }}"><i class="bi bi-chevron-right text-warning small me-1"></i> {{ __('ui.articles') }}</a></li>
                        @endif
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5>{{ __('ui.practice_areas') }}</h5>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                        <li><a href="{{ route('public.practice-area', 'corporate-legal-advisory-tech-startups') }}"><i class="bi bi-chevron-right text-warning small me-1"></i> Corporate & Tech Startups</a></li>
                        <li><a href="{{ route('public.practice-area', 'contract-audit-legal-opinion') }}"><i class="bi bi-chevron-right text-warning small me-1"></i> Contract Audit & Legal Opinion</a></li>
                        <li><a href="{{ route('public.practice-area', 'company-formation-licensing') }}"><i class="bi bi-chevron-right text-warning small me-1"></i> Company Formation & SERVE</a></li>
                        <li><a href="{{ route('public.practice-area', 'monthly-corporate-retainer') }}"><i class="bi bi-chevron-right text-warning small me-1"></i> Monthly Corporate Retainer</a></li>
                        <li><a href="{{ route('public.practice-area', 'investment-law-cross-border') }}"><i class="bi bi-chevron-right text-warning small me-1"></i> Investment & Cross-Border</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5>{{ __('ui.office_location') }}</h5>
                    <ul class="list-unstyled small d-flex flex-column gap-2 text-white-50 mb-3">
                        <li><i class="bi bi-geo-alt text-warning me-2"></i> {{ setting('address', 'Rua de Nu Laran, Bairo Pite, Dili, Timor-Leste') }}</li>
                        <li><i class="bi bi-envelope text-warning me-2"></i> {{ setting('contact_email', 'info@gennylegal.com') }}</li>
                        <li><i class="bi bi-telephone text-warning me-2"></i> {{ setting('contact_phone', '+67078743386') }}</li>
                        <li>
                            <i class="bi bi-whatsapp text-success me-2"></i> WhatsApp:
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', setting('contact_whatsapp', '67078743386')) }}" target="_blank" class="text-white text-decoration-none fw-semibold">
                                {{ setting('contact_whatsapp', '+67078743386') }}
                            </a>
                        </li>
                        <li><i class="bi bi-clock text-warning me-2"></i> {{ setting('office_hours', __('ui.office_hours')) }}</li>
                    </ul>
                    <a href="#consultation" class="btn btn-glo-gold btn-sm w-100 fw-bold">
                        <i class="bi bi-chat-text-fill me-1"></i> {{ __('ui.consult_expert') }}
                    </a>
                </div>
            </div>

            <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <div class="text-white-50">
                    &copy; {{ date('Y') }} <strong>Genny Legal Office</strong>. {{ __('ui.all_rights_reserved') }}
                </div>
                <div class="d-flex gap-3 text-white-50">
                    <a href="{{ route('public.page', 'about-us') }}" class="text-white-50 text-decoration-none">{{ __('ui.about') }}</a>
                    <span>&bull;</span>
                    <a href="{{ route('public.practice-areas') }}" class="text-white-50 text-decoration-none">{{ __('ui.practice_areas') }}</a>
                    <span>&bull;</span>
                    <a href="#consultation" class="text-white-50 text-decoration-none">{{ __('ui.contact') }}</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Instant Legal Inquiry Button -->
    @php
        $rawWaPhone = setting('contact_whatsapp', '+67078743386');
        $cleanWaPhone = preg_replace('/[^0-9]/', '', $rawWaPhone);
        if (empty($cleanWaPhone)) {
            $cleanWaPhone = '67078743386';
        }

        $waGreetings = [
            'en' => 'Hello Genny Legal Office, I would like to consult regarding your legal services in Timor-Leste.',
            'id' => 'Halo Genny Legal Office, saya ingin berkonsultasi mengenai layanan hukum di Timor-Leste.',
            'pt' => 'Olá Genny Legal Office, gostaria de agendar uma consulta jurídica em Timor-Leste.',
            'tet' => 'Ola Genny Legal Office, ha\'u hakarak halo konsultasaun legál iha Timor-Leste.',
        ];
        $currentLocale = app()->getLocale();
        $waMessage = $waGreetings[$currentLocale] ?? $waGreetings['en'];
    @endphp

    <a href="https://wa.me/{{ $cleanWaPhone }}?text={{ urlencode($waMessage) }}" target="_blank" class="floating-whatsapp" aria-label="Chat with Genny Legal Office on WhatsApp">
        <div class="floating-whatsapp-label">
            <span class="wa-dot"></span>
            <span>WhatsApp Legal Chat</span>
        </div>
        <div class="floating-whatsapp-btn">
            <i class="bi bi-whatsapp"></i>
        </div>
    </a>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const navbar = document.querySelector('.navbar-glo');
            const navLinks = Array.from(document.querySelectorAll('.navbar-glo .navbar-nav .nav-link'));
            const homeUrl = @json(rtrim(route('public.home'), '/'));
            const currentUrl = window.location.origin + window.location.pathname.replace(/\/+$/, '');
            const isHomePage = (currentUrl === homeUrl || window.location.pathname === '/' || window.location.pathname.endsWith('/public') || window.location.pathname.endsWith('/public/'));

            // Collect hash-targeted sections present on this page
            const sectionEntries = [];
            let homeNavLink = null;

            navLinks.forEach(function(link) {
                const rawHref = (link.getAttribute('href') || '').trim();
                const normalizedHref = rawHref.replace(/\/+$/, '');

                if (normalizedHref === homeUrl || rawHref === '/' || rawHref === '#hero-slider') {
                    homeNavLink = link;
                }

                // Extract #hash if present
                const hashIndex = rawHref.indexOf('#');
                if (hashIndex !== -1) {
                    const hash = rawHref.slice(hashIndex);
                    if (hash.length > 1) {
                        const targetEl = document.querySelector(hash);
                        if (targetEl) {
                            sectionEntries.push({ id: hash.slice(1), el: targetEl, link: link });
                        }
                    }
                }
            });

            function setActiveLink(activeEl) {
                navLinks.forEach(function(l) { l.classList.remove('active'); });
                if (activeEl) {
                    activeEl.classList.add('active');
                }
            }

            // Highlight current page link on non-home pages
            if (!isHomePage) {
                navLinks.forEach(function(link) {
                    const href = (link.getAttribute('href') || '').replace(/\/+$/, '');
                    if (href && href === currentUrl) {
                        link.classList.add('active');
                    }
                });
            }

            // ScrollSpy + Navbar Scrolled State
            let ticking = false;
            function handleScroll() {
                if (navbar) {
                    if (window.scrollY > 40) {
                        navbar.classList.add('scrolled');
                    } else {
                        navbar.classList.remove('scrolled');
                    }
                }

                if (isHomePage && sectionEntries.length > 0) {
                    const navHeight = navbar ? navbar.offsetHeight : 80;
                    const scrollPos = window.scrollY + navHeight + 120;

                    // Sort sections by vertical position
                    const ordered = sectionEntries
                        .map(function(item) {
                            return { item: item, top: item.el.getBoundingClientRect().top + window.scrollY };
                        })
                        .sort(function(a, b) { return a.top - b.top; });

                    // If scrolled near the very bottom, activate last section (usually Contact/Consultation)
                    if ((window.innerHeight + window.scrollY) >= (document.documentElement.scrollHeight - 40)) {
                        setActiveLink(ordered[ordered.length - 1].item.link);
                    } else {
                        let matched = null;
                        for (let i = 0; i < ordered.length; i++) {
                            if (scrollPos >= ordered[i].top) {
                                matched = ordered[i].item.link;
                            }
                        }
                        setActiveLink(matched || homeNavLink);
                    }
                }
                ticking = false;
            }

            window.addEventListener('scroll', function() {
                if (!ticking) {
                    window.requestAnimationFrame(handleScroll);
                    ticking = true;
                }
            }, { passive: true });

            // Smooth scroll click handler & cross-page hash redirect
            navLinks.forEach(function(link) {
                link.addEventListener('click', function(e) {
                    const rawHref = (link.getAttribute('href') || '').trim();
                    const hashIndex = rawHref.indexOf('#');
                    if (hashIndex === -1) return;

                    const hash = rawHref.slice(hashIndex);
                    if (hash.length <= 1) return;

                    const targetEl = document.querySelector(hash);
                    if (targetEl) {
                        e.preventDefault();
                        const navHeight = navbar ? navbar.offsetHeight : 80;
                        const topPos = targetEl.getBoundingClientRect().top + window.scrollY - navHeight + 4;
                        window.scrollTo({ top: Math.max(0, topPos), behavior: 'smooth' });
                        setActiveLink(link);

                        // Close mobile collapse menu if open
                        const collapseEl = document.getElementById('navbarGloNav');
                        if (collapseEl && collapseEl.classList.contains('show') && window.bootstrap) {
                            const bsCollapse = bootstrap.Collapse.getInstance(collapseEl) || new bootstrap.Collapse(collapseEl, { toggle: false });
                            bsCollapse.hide();
                        }
                    } else if (!isHomePage) {
                        e.preventDefault();
                        window.location.href = homeUrl + hash;
                    }
                });
            });

            // Run once on load
            handleScroll();
        });
    </script>
    @yield('scripts')
</body>
</html>
