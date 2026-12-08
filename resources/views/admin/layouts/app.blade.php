<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Admin Dashboard') — Genny Legal Office AdminLTE 4</title>
    @php
        $adminFavicon = setting('site_favicon') ?: setting('site_logo', '');
        $resolvedAdminFavicon = $adminFavicon ? (str_starts_with($adminFavicon, 'http') ? $adminFavicon : asset($adminFavicon)) : '';
    @endphp
    @if($resolvedAdminFavicon)
        <link rel="icon" href="{{ $resolvedAdminFavicon }}">
        <link rel="shortcut icon" href="{{ $resolvedAdminFavicon }}">
    @endif

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Cinzel:wght@600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 & AdminLTE 4 Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta2/dist/css/adminlte.min.css">
    
    <!-- Icons: Bootstrap Icons & FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --admin-primary: #14532D;
            --admin-hover: #15803D;
            --admin-gold: #C5A059;
            --admin-light-green: #ECFDF5;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f4f6f9;
        }

        /* -------------------------------------------------------------
           SIDEBAR STYLING & STRICT LETTER CONTAINMENT
           ------------------------------------------------------------- */
        .app-sidebar {
            background-color: #0b331b !important;
            border-right: 1px solid rgba(197, 160, 89, 0.2);
            display: flex !important;
            flex-direction: column !important;
            height: 100vh !important;
            max-height: 100vh !important;
        }
        .sidebar-brand {
            background-color: #072613 !important;
            border-bottom: 2px solid var(--admin-gold) !important;
            padding: 0.75rem 1rem !important;
            flex-shrink: 0 !important;
        }
        .app-sidebar .sidebar-wrapper {
            flex: 1 1 auto !important;
            min-height: 0 !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            padding-bottom: 2rem !important;
            scrollbar-width: thin;
            scrollbar-color: rgba(197, 160, 89, 0.55) rgba(7, 38, 19, 0.4);
        }
        .app-sidebar .sidebar-wrapper::-webkit-scrollbar {
            width: 6px;
        }
        .app-sidebar .sidebar-wrapper::-webkit-scrollbar-track {
            background: rgba(7, 38, 19, 0.45);
        }
        .app-sidebar .sidebar-wrapper::-webkit-scrollbar-thumb {
            background-color: rgba(197, 160, 89, 0.55);
            border-radius: 6px;
        }
        .app-sidebar .sidebar-wrapper::-webkit-scrollbar-thumb:hover {
            background-color: rgba(197, 160, 89, 0.85);
        }

        /* Sidebar Section Headers (Strict letter containment, no spreading) */
        .app-sidebar .nav-header {
            font-size: 0.65rem !important;
            letter-spacing: 0.05em !important;
            color: #C5A059 !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            padding: 0.85rem 0.75rem 0.25rem !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }

        /* Sidebar Menu Links */
        .app-sidebar .sidebar-menu {
            padding: 0.35rem 0.5rem;
        }
        .app-sidebar .sidebar-menu .nav-item {
            margin-bottom: 2px;
        }
        .app-sidebar .sidebar-menu .nav-link {
            color: #d1fae5 !important;
            font-size: 0.835rem !important;
            font-weight: 500 !important;
            padding: 0.45rem 0.75rem !important;
            border-radius: 6px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            transition: all 0.18s ease;
        }
        .app-sidebar .sidebar-menu .nav-link .nav-icon {
            font-size: 0.95rem !important;
            width: 1.25rem !important;
            text-align: center !important;
            margin-right: 0.35rem;
            flex-shrink: 0;
            color: #86efac;
        }
        .app-sidebar .sidebar-menu .nav-link p {
            margin: 0 !important;
            flex-grow: 1 !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            font-size: 0.835rem !important;
        }
        .app-sidebar .sidebar-menu .nav-link:hover {
            background-color: rgba(21, 128, 61, 0.4) !important;
            color: #ffffff !important;
        }
        .app-sidebar .sidebar-menu .nav-link.active {
            background-color: var(--admin-hover) !important;
            color: #ffffff !important;
            font-weight: 600 !important;
            box-shadow: 0 2px 6px rgba(0,0,0,0.18);
        }
        .app-sidebar .sidebar-menu .nav-link.active .nav-icon {
            color: #ffffff !important;
        }

        /* Header Navbar */
        .app-header {
            background-color: #ffffff !important;
            border-bottom: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.03);
        }

        /* Content Header */
        .app-content-header {
            padding: 1rem 0 0.5rem 0;
        }

        /* Buttons & Badges */
        .btn-success {
            background-color: var(--admin-primary);
            border-color: var(--admin-primary);
        }
        .btn-success:hover {
            background-color: var(--admin-hover);
            border-color: var(--admin-hover);
        }

        /* Multi-language Tab Navigation */
        .nav-tabs-glo .nav-link {
            color: #475569 !important;
            font-weight: 600;
            font-size: 0.85rem;
            border: 1px solid transparent;
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
            padding: 0.55rem 1.15rem;
        }
        .nav-tabs-glo .nav-link.active {
            color: var(--admin-primary) !important;
            background-color: #ffffff !important;
            border-color: #cbd5e1 #cbd5e1 #ffffff;
            border-top: 3px solid var(--admin-primary);
        }

        /* Auto-Translate Button */
        .btn-auto-translate {
            background: linear-gradient(135deg, #15803D, #0f766e);
            color: #ffffff;
            font-weight: 600;
            font-size: 0.82rem;
            border: none;
            box-shadow: 0 2px 8px rgba(21, 128, 61, 0.25);
            transition: all 0.2s ease;
        }
        .btn-auto-translate:hover {
            background: linear-gradient(135deg, #14532D, #115e59);
            color: #ffffff;
            transform: translateY(-1px);
        }
    </style>
    @yield('styles')
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <!-- 1. Header Navbar -->
    <nav class="app-header navbar navbar-expand bg-white">
        <div class="container-fluid px-3 px-md-4">
            <!-- Left Header -->
            <ul class="navbar-nav align-items-center">
                <li class="nav-item">
                    <a class="nav-link text-dark p-2" data-lte-toggle="sidebar" href="#" role="button" aria-label="Toggle Navigation">
                        <i class="bi bi-list fs-4"></i>
                    </a>
                </li>
                <li class="nav-item d-none d-md-block ms-2">
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 small">
                        <i class="bi bi-circle-fill text-success me-1" style="font-size: 0.5rem;"></i> Genny Legal Management System
                    </span>
                </li>
            </ul>

            <!-- Right Header -->
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                <!-- View Public Frontend Button -->
                <li class="nav-item">
                    <a href="{{ route('public.home') }}" target="_blank" class="btn btn-sm btn-outline-success d-inline-flex align-items-center gap-1">
                        <i class="bi bi-box-arrow-up-right"></i>
                        <span class="d-none d-sm-inline">Public Website</span>
                    </a>
                </li>

                <!-- Client Consultations & Case Intake Notification Dropdown -->
                <li class="nav-item dropdown notification-dropdown">
                    <a class="nav-link text-dark position-relative p-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" title="Client Consultations & Case Intake">
                        <i class="bi bi-bell-fill fs-5 text-secondary"></i>
                        @if(($unreadIntakeCount ?? 0) > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light" style="font-size: 0.65rem; padding: 0.25em 0.5em;">
                                {{ $unreadIntakeCount }}
                                <span class="visually-hidden">unread consultation intake</span>
                            </span>
                        @endif
                    </a>
                    <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 p-0 notification-menu" style="width: 360px; max-width: 90vw; border-radius: 12px; overflow: hidden;">
                        <!-- Dropdown Header -->
                        <div class="p-3 text-white d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #072613, #14532D); border-bottom: 2px solid #C5A059;">
                            <div>
                                <h6 class="mb-0 fw-bold" style="font-size: 0.9rem; letter-spacing: 0.02em;">
                                    <i class="fa-solid fa-briefcase text-warning me-1"></i> Consultations & Case Intake
                                </h6>
                                <small class="text-white-50" style="font-size: 0.72rem;">
                                    {{ $unreadIntakeCount ?? 0 }} Pending Client Inquiry(s)
                                </small>
                            </div>
                            @if(($unreadIntakeCount ?? 0) > 0)
                                <span class="badge bg-danger rounded-pill">{{ $unreadIntakeCount }} New</span>
                            @else
                                <span class="badge bg-success-subtle text-success rounded-pill">All Reviewed</span>
                            @endif
                        </div>

                        <!-- Intake Items List -->
                        <div class="list-group list-group-flush" style="max-height: 320px; overflow-y: auto;">
                            @forelse($recentIntakes ?? [] as $intake)
                                <a href="{{ route('admin.contact-messages.show', $intake->id) }}" class="list-group-item list-group-item-action p-3 {{ $intake->status === 'unread' ? 'bg-light-subtle fw-semibold' : '' }}" style="border-left: 3px solid {{ $intake->status === 'unread' ? '#dc3545' : '#e2e8f0' }}; transition: background 0.15s ease;">
                                    <div class="d-flex align-items-start gap-2">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0" style="width: 34px; height: 34px; background: {{ $intake->status === 'unread' ? 'linear-gradient(135deg, #dc2626, #b91c1c)' : '#64748b' }}; font-size: 0.8rem;">
                                            <i class="bi bi-person-fill"></i>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden">
                                            <div class="d-flex justify-content-between align-items-baseline">
                                                <span class="text-dark fw-bold text-truncate" style="font-size: 0.825rem; max-width: 170px;">
                                                    {{ $intake->name }}
                                                </span>
                                                <span class="text-muted small" style="font-size: 0.68rem;">
                                                    {{ $intake->created_at->diffForHumans() }}
                                                </span>
                                            </div>
                                            <div class="text-success small fw-medium text-truncate mb-1" style="font-size: 0.75rem;">
                                                <i class="bi bi-tag-fill me-1" style="font-size: 0.65rem;"></i>{{ $intake->subject ?: 'Legal Matter Consultation' }}
                                            </div>
                                            <div class="text-muted small text-truncate" style="font-size: 0.72rem;">
                                                {{ Str::limit($intake->message, 50) }}
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <div class="p-4 text-center text-muted">
                                    <i class="bi bi-check2-circle text-success fs-2 d-block mb-1"></i>
                                    <span class="small fw-semibold">No pending consultations or case intake requests.</span>
                                </div>
                            @endforelse
                        </div>

                        <!-- Dropdown Footer -->
                        <div class="p-2 text-center bg-light border-top">
                            <a href="{{ route('admin.contact-messages.index') }}" class="btn btn-sm btn-link text-success fw-bold text-decoration-none w-100" style="font-size: 0.8rem;">
                                View All Consultations & Case Intake <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </li>

                <!-- User Dropdown Menu -->
                <li class="nav-item dropdown user-menu">
                    <a href="#" class="nav-link dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <span class="d-none d-md-inline fw-semibold text-dark">{{ Auth::user()->name ?? 'Administrator' }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end shadow-sm">
                        <li class="user-header bg-success text-white p-3 text-center">
                            <i class="bi bi-person-circle fs-1 mb-2"></i>
                            <p class="mb-0 fw-bold">{{ Auth::user()->name ?? 'Admin' }}</p>
                            <small class="text-white-50">{{ Auth::user()->email ?? 'admin@gennylegal.com' }}</small>
                        </li>
                        <li class="user-footer p-2 d-flex justify-content-between">
                            <a href="{{ route('admin.settings.index') }}" class="btn btn-sm btn-outline-secondary">Settings</a>
                            <form action="{{ route('admin.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-box-arrow-right me-1"></i> Sign Out
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    <!-- 2. Sidebar Navigation (AdminLTE 4) -->
    <aside class="app-sidebar shadow" data-bs-theme="dark">
        <!-- Sidebar Brand -->
        @php
            $adminRawLogo = setting('site_logo', '');
            $adminLogoUrl = $adminRawLogo ? (str_starts_with($adminRawLogo, 'http') ? $adminRawLogo : asset($adminRawLogo)) : '';
            $adminBrandName = setting('site_name', 'GENNY LEGAL');
        @endphp
        <div class="sidebar-brand">
            <a href="{{ route('admin.dashboard') }}" class="brand-link d-flex align-items-center gap-2 text-decoration-none">
                @if($adminLogoUrl)
                    <img src="{{ $adminLogoUrl }}" alt="{{ $adminBrandName }}" style="height: 36px; width: auto; max-width: 46px; object-fit: contain; background: transparent; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.45));" class="flex-shrink-0">
                @else
                    <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 32px; height: 32px;">
                        <i class="fa-solid fa-scale-balanced fs-6"></i>
                    </div>
                @endif
                <div class="brand-text-wrap text-truncate">
                    <span class="brand-text fw-bold text-white d-block" style="font-family: 'Cinzel', serif; font-size: 0.92rem; letter-spacing: 0.05em; line-height: 1.2;">{{ strtoupper($adminBrandName) }}</span>
                    <span class="d-block text-warning small fw-semibold" style="font-size: 0.6rem; letter-spacing: 0.12em;">ADMIN PANEL 4.x</span>
                </div>
            </a>
        </div>

        <!-- Sidebar Navigation Menu -->
        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                    
                    <!-- Main Dashboard -->
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-header">HERO & HOMEPAGE</li>

                    <!-- Hero Sliders (Revolution Style) -->
                    <li class="nav-item">
                        <a href="{{ route('admin.sliders.index') }}" class="nav-link {{ request()->routeIs('admin.sliders.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-images"></i>
                            <p>Hero Slider Manager</p>
                        </a>
                    </li>

                    <!-- About Genny Legal Office CRUD -->
                    <li class="nav-item">
                        <a href="{{ route('admin.about-sections.index') }}" class="nav-link {{ request()->routeIs('admin.about-sections.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-building-check"></i>
                            <p>About Genny Legal</p>
                        </a>
                    </li>

                    <li class="nav-header">PAGES & NAVIGATION</li>

                    <!-- Pages CRUD -->
                    <li class="nav-item">
                        <a href="{{ route('admin.pages.index') }}" class="nav-link {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-file-earmark-text"></i>
                            <p>Dynamic Pages</p>
                        </a>
                    </li>

                    <!-- Menu Builder CRUD -->
                    <li class="nav-item">
                        <a href="{{ route('admin.menus.index') }}" class="nav-link {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-menu-button-wide"></i>
                            <p>Menu Builder</p>
                        </a>
                    </li>

                    <li class="nav-header">SERVICES & PRACTICE</li>

                    <!-- Practice Areas CRUD -->
                    <li class="nav-item">
                        <a href="{{ route('admin.practice-areas.index') }}" class="nav-link {{ request()->routeIs('admin.practice-areas.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-briefcase"></i>
                            <p>Practice Areas</p>
                        </a>
                    </li>

                    <!-- Team Members CRUD -->
                    <li class="nav-item">
                        <a href="{{ route('admin.team-members.index') }}" class="nav-link {{ request()->routeIs('admin.team-members.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-people"></i>
                            <p>Advocates & Team</p>
                        </a>
                    </li>

                    <li class="nav-header">BLOG & INSIGHTS</li>

                    <!-- Blog Categories CRUD -->
                    <li class="nav-item">
                        <a href="{{ route('admin.blog-categories.index') }}" class="nav-link {{ request()->routeIs('admin.blog-categories.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-tags"></i>
                            <p>Blog Categories</p>
                        </a>
                    </li>

                    <!-- Articles & Blog CRUD -->
                    <li class="nav-item">
                        <a href="{{ route('admin.articles.index') }}" class="nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-journal-text"></i>
                            <p>Articles & Blog</p>
                        </a>
                    </li>

                    <li class="nav-header">CLIENTS & PARTNERS</li>

                    <!-- Testimonials CRUD -->
                    <li class="nav-item">
                        <a href="{{ route('admin.testimonials.index') }}" class="nav-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-chat-square-quote"></i>
                            <p>Client Testimonials</p>
                        </a>
                    </li>

                    <!-- Partners CRUD -->
                    <li class="nav-item">
                        <a href="{{ route('admin.partners.index') }}" class="nav-link {{ request()->routeIs('admin.partners.*') ? 'active' : '' }}">
                            <i class="nav-icon fa-solid fa-handshake"></i>
                            <p>Partners & Alliances</p>
                        </a>
                    </li>

                    <li class="nav-header">CLIENT INTAKE</li>

                    <!-- Inquiries / Contact Messages -->
                    <li class="nav-item">
                        <a href="{{ route('admin.contact-messages.index') }}" class="nav-link {{ request()->routeIs('admin.contact-messages.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-chat-left-dots"></i>
                            <p>
                                Consultations Intake
                                @if(($unreadIntakeCount ?? 0) > 0)
                                    <span class="badge rounded-pill bg-danger ms-auto px-2">{{ $unreadIntakeCount }}</span>
                                @endif
                            </p>
                        </a>
                    </li>

                    <li class="nav-header">CONFIGURATION</li>

                    <!-- Languages & Flags CRUD -->
                    <li class="nav-item">
                        <a href="{{ route('admin.languages.index') }}" class="nav-link {{ request()->routeIs('admin.languages.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-translate"></i>
                            <p>Languages & Flags</p>
                        </a>
                    </li>

                    <!-- General Settings -->
                    <li class="nav-item">
                        <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-gear"></i>
                            <p>General Settings & API</p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>

    <!-- 3. Main Content App -->
    <main class="app-main">
        
        <!-- App Content Header / Breadcrumbs (Aligned with Navbar) -->
        <div class="app-content-header">
            <div class="container-fluid px-3 px-md-4">
                <div class="row align-items-center">
                    <div class="col-12 col-sm-6 mb-2 mb-sm-0">
                        <h3 class="mb-0 text-dark fw-bold">@yield('page_title', 'Dashboard')</h3>
                    </div>
                    <div class="col-12 col-sm-6">
                        <ol class="breadcrumb float-sm-end mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-success text-decoration-none">Admin</a></li>
                            @yield('breadcrumb')
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- App Content Body -->
        <div class="app-content">
            <div class="container-fluid px-3 px-md-4 pb-4">
                
                <!-- Flash Alerts -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                        <strong>{{ session('success') }}</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                        <strong>{{ session('error') }}</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <div class="fw-bold mb-1"><i class="bi bi-exclamation-octagon me-1"></i> Please resolve the following errors:</div>
                        <ul class="mb-0 small ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')

            </div>
        </div>
    </main>

    <!-- 4. Footer -->
    <footer class="app-footer text-muted py-3 border-top bg-white">
        <div class="container-fluid px-3 px-md-4 d-flex justify-content-between align-items-center small flex-wrap gap-2">
            <div>
                <strong>Genny Legal Office</strong> &copy; {{ date('Y') }}. Timor-Leste.
            </div>
            <div>
                <span class="text-success fw-bold"><i class="bi bi-shield-check me-1"></i> Laravel 12 & AdminLTE 4</span>
            </div>
        </div>
    </footer>

</div>

<!-- Bootstrap 5 Bundle & AdminLTE 4 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta2/dist/js/adminlte.min.js"></script>

<!-- Global Google Translation Auto-Translate Script -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Keep active sidebar link visible inside scrollable sidebar
        const activeSidebarLink = document.querySelector('.app-sidebar .sidebar-menu .nav-link.active');
        if (activeSidebarLink) {
            activeSidebarLink.scrollIntoView({ block: 'nearest', behavior: 'instant' });
        }

        const autoTranslateBtns = document.querySelectorAll('.btn-auto-translate');

        autoTranslateBtns.forEach(btn => {
            btn.addEventListener('click', async function () {
                const form = this.closest('form');
                if (!form) return;

                // Find all inputs in the English (default) tab
                const enInputs = form.querySelectorAll('[name*="[en]"]');
                if (enInputs.length === 0) {
                    alert('No English fields found to translate from.');
                    return;
                }

                // Collect field names and their English texts
                const fieldsToTranslate = {};
                enInputs.forEach(input => {
                    const rawName = input.name;
                    // Extract base name e.g. "title[en]" -> "title" or "bio[en]" -> "bio"
                    const match = rawName.match(/^([a-zA-Z0-9_]+)\[en\]$/);
                    if (match && input.value.trim() !== '') {
                        fieldsToTranslate[match[1]] = input.value.trim();
                    }
                });

                if (Object.keys(fieldsToTranslate).length === 0) {
                    alert('Please enter at least one value in the English (EN) tab before clicking Auto-Translate.');
                    return;
                }

                const originalBtnHtml = this.innerHTML;
                this.disabled = true;
                this.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Translating (Google API)...';

                try {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    const response = await fetch("{{ route('admin.api.translate') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            fields: fieldsToTranslate,
                            source: 'en'
                        })
                    });

                    const data = await response.json();

                    if (data.success && data.translations) {
                        // Populate matching input elements for id, pt, tet
                        for (const [fieldName, langMap] of Object.entries(data.translations)) {
                            for (const [targetLang, translatedText] of Object.entries(langMap)) {
                                const targetInput = form.querySelector(`[name="${fieldName}[${targetLang}]"]`);
                                if (targetInput) {
                                    targetInput.value = translatedText;
                                    // Visual flash effect to show updated field
                                    targetInput.classList.add('bg-success-subtle');
                                    setTimeout(() => targetInput.classList.remove('bg-success-subtle'), 1500);
                                }
                            }
                        }

                        // Success notification
                        const toast = document.createElement('div');
                        toast.className = 'alert alert-success alert-dismissible fade show position-fixed top-0 end-0 m-3 shadow-lg';
                        toast.style.zIndex = '9999';
                        toast.innerHTML = `
                            <i class="bi bi-check-circle-fill me-2"></i>
                            <strong>Auto-Translation Complete!</strong> Values populated into ID, PT, and TET tabs.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        `;
                        document.body.appendChild(toast);
                        setTimeout(() => toast.remove(), 4000);
                    } else {
                        alert(data.message || 'Auto-translation failed. Check console or API key.');
                    }
                } catch (err) {
                    console.error('Translation error:', err);
                    alert('An error occurred during translation request.');
                } finally {
                    this.disabled = false;
                    this.innerHTML = originalBtnHtml;
                }
            });
        });
    });
</script>

@yield('scripts')
</body>
</html>
