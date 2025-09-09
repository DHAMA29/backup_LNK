<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Marketplace</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-color: #3b82f6;
            --secondary-color: #64748b;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
            --light-bg: #f8fafc;
            --border-color: #e2e8f0;
            --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        * {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        body {
            background-color: var(--light-bg);
            color: #1f2937;
        }

        /* Modern Navigation */
        .navbar-modern {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
        }

        .navbar-brand-modern {
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--primary-color) !important;
            text-decoration: none;
        }

        .nav-link-modern {
            font-weight: 500;
            color: var(--secondary-color) !important;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link-modern:hover {
            color: var(--primary-color) !important;
            transform: translateY(-1px);
        }

        .nav-link-modern::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 50%;
            background: var(--primary-color);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-link-modern:hover::after {
            width: 100%;
        }
        
        /* Enhanced Navigation Icons */
        .nav-link-modern i {
            font-size: 1.1em;
            margin-right: 0.5rem;
        }
        
        .nav-link-modern .fs-5 {
            font-size: 1.25rem !important;
        }
        
        /* Profile avatar enhancement */
        .nav-link-modern .rounded-circle {
            border: 2px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }
        
        .nav-link-modern:hover .rounded-circle {
            border-color: rgba(255, 255, 255, 0.6);
            transform: scale(1.05);
        }

        /* Buttons */
        .btn-modern-primary {
            background: linear-gradient(135deg, var(--primary-color), #1d4ed8);
            border: none;
            font-weight: 600;
            padding: 12px 24px;
            border-radius: 12px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 14px rgba(59, 130, 246, 0.3);
        }

        .btn-modern-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.4);
        }

        .btn-modern-outline {
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            font-weight: 600;
            padding: 10px 22px;
            border-radius: 12px;
            background: transparent;
            transition: all 0.3s ease;
        }

        .btn-modern-outline:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(59, 130, 246, 0.3);
        }

        /* Cards */
        .card-modern {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s ease;
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow);
        }

        .card-modern:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
            border-color: var(--primary-color);
        }

        .product-image-modern {
            height: 240px;
            object-fit: cover;
            width: 100%;
            background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
            transition: transform 0.4s ease;
        }

        .card-modern:hover .product-image-modern {
            transform: scale(1.05);
        }

        /* Cart Badge Enhancement */
        .cart-badge-modern {
            position: absolute;
            top: -8px;
            right: -8px;
            background: linear-gradient(135deg, var(--danger-color), #dc2626);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.4);
            border: 2px solid white;
            min-width: 20px;
        }
        
        .cart-badge-modern.bg-primary {
            background: linear-gradient(135deg, var(--primary-color), #2563eb) !important;
            box-shadow: 0 2px 8px rgba(37, 99, 235, 0.4);
        }
        
        .cart-badge-modern.bg-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626) !important;
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.4);
        }

        /* Navigation Link Icons */
        .nav-link-modern {
            color: var(--text-color) !important;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.3s ease;
            padding: 8px 12px;
            margin: 0 2px;
            position: relative;
        }

        .nav-link-modern:hover {
            color: var(--primary-color) !important;
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-1px);
        }

        .nav-link-modern i {
            font-size: 1.1em;
        }

        /* Ensure icons are visible */
        .fas, .far {
            display: inline-block;
            font-style: normal;
            font-variant: normal;
            text-rendering: auto;
            line-height: 1;
        }

        /* Profile dropdown enhancement */
        .dropdown-menu-modern {
            background: white;
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            padding: 1rem 0;
            margin-top: 0.5rem;
            min-width: 200px;
        }

        .dropdown-item-modern {
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            display: flex;
            align-items: center;
            text-decoration: none;
            color: var(--text-color);
        }

        .dropdown-item-modern:hover {
            background: var(--background-light);
            color: var(--primary-color);
            transform: translateX(5px);
        }

        /* Hero Section */
        .hero-modern {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            overflow: hidden;
            min-height: 80vh;
            display: flex;
            align-items: center;
        }

        .hero-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Ccircle cx='30' cy='30' r='2'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        /* Search Bar */
        .search-bar-modern {
            border-radius: 15px;
            border: 2px solid var(--border-color);
            padding: 15px 20px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: white;
            box-shadow: var(--shadow);
        }

        .search-bar-modern:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            outline: none;
        }

        /* Badges */
        .badge-modern {
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 12px;
        }

        .badge-success-modern {
            background: linear-gradient(135deg, var(--success-color), #059669);
            color: white;
        }

        .badge-warning-modern {
            background: linear-gradient(135deg, var(--warning-color), #d97706);
            color: white;
        }

        .badge-danger-modern {
            background: linear-gradient(135deg, var(--danger-color), #dc2626);
            color: white;
        }

        .badge-primary-modern {
            background: linear-gradient(135deg, var(--primary-color), #1d4ed8);
            color: white;
        }

        /* Dropdown */
        .dropdown-menu-modern {
            border: none;
            border-radius: 16px;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border-color);
            padding: 10px 0;
            margin-top: 10px;
        }

        .dropdown-item-modern {
            padding: 12px 20px;
            font-weight: 500;
            transition: all 0.2s ease;
            border-radius: 8px;
            margin: 0 8px;
        }

        .dropdown-item-modern:hover {
            background: var(--light-bg);
            color: var(--primary-color);
        }

        /* Notifications */
        .notification-toast {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            background: white;
            border-radius: 12px;
            padding: 16px 20px;
            box-shadow: var(--shadow-lg);
            border-left: 4px solid var(--success-color);
            transform: translateX(100%);
            transition: transform 0.3s ease;
        }

        .notification-toast.show {
            transform: translateX(0);
        }

        /* Animations */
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

        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease forwards;
        }

        /* Smooth transitions */
        * {
            transition-property: all;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 150ms;
        }

        /* Scroll behavior */
        html {
            scroll-behavior: smooth;
        }

        /* Fix overflow */
        body {
            overflow-x: hidden;
        }

        /* Stats cards */
        .stats-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            text-align: center;
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
        }

        .stats-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
        }
        /* Product Cards Enhancement */
        .product-image-modern {
            width: 100%;
            height: 220px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .card-modern:hover .product-image-modern {
            transform: scale(1.05);
        }

        /* Enhanced Badges */
        .badge-warning-modern {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 20px;
            box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);
        }

        .badge-danger-modern {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 20px;
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
        }

        .badge-success-modern {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 20px;
            box-shadow: 0 2px 8px rgba(16, 185, 129, 0.3);
        }

        .badge-primary-modern {
            background: linear-gradient(135deg, var(--primary-color), #2563eb);
            color: white;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 20px;
            box-shadow: 0 2px 8px rgba(37, 99, 235, 0.3);
        }

        /* Stats Cards */
        .stats-card {
            text-align: center;
            padding: 1rem;
        }

        /* Animation Classes */
        .animate-fade-in-up {
            animation: fadeInUp 1s ease-out;
        }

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

        /* Filter Buttons Enhancement */
        .btn-check:checked + .btn-outline-secondary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
        }

        .btn-check:checked + .btn-outline-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
        }

        /* Category Cards Animation */
        .card-modern[data-category] {
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .card-modern[data-category]:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        /* Hero Section Enhancement */
        .hero-modern {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            min-height: 60vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero-modern::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 20"><defs><radialGradient id="a" cx="50" cy="50" r="50"><stop offset="0" stop-color="white" stop-opacity="0.1"/><stop offset="1" stop-color="white" stop-opacity="0"/></radialGradient></defs><circle cx="50" cy="10" r="10" fill="url(%23a)"/></svg>') repeat;
            opacity: 0.1;
        }

        /* Simplified Product Cards */
        .product-card-simple {
            transition: all 0.3s ease;
            border-radius: 12px;
            overflow: hidden;
        }

        .product-card-simple:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .product-image-simple {
            height: 200px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .product-card-simple:hover .product-image-simple {
            transform: scale(1.05);
        }

        /* Category Cards Simplified */
        .category-card-simple {
            transition: all 0.3s ease;
            border-radius: 12px;
            cursor: pointer;
        }

        .category-card-simple:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        /* Wishlist Button Enhancement */
        .wishlist-btn {
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .wishlist-btn:hover {
            transform: scale(1.1);
        }

        .wishlist-btn.btn-danger {
            background-color: #dc3545 !important;
            border-color: #dc3545 !important;
            color: white !important;
        }

        /* Navigation Icon Enhancement */
        .nav-link-modern .fs-5 {
            transition: all 0.3s ease;
        }

        .nav-link-modern:hover .fs-5 {
            transform: scale(1.1);
        }

        /* Button Improvements */
        .btn-sm {
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
            border-radius: 8px;
        }

        /* Search Bar Hero */
        .hero-modern .search-bar-modern {
            border-radius: 50px 0 0 50px;
            border: none;
            padding: 15px 20px;
        }

        .hero-modern .btn {
            border-radius: 0 50px 50px 0;
            padding: 15px 25px;
        }

        /* Stats Enhancement */
        .bg-light {
            background-color: #f8f9fa !important;
        }

        /* Responsive Improvements */
        @media (max-width: 768px) {
            .hero-modern {
                min-height: 50vh;
                text-align: center;
            }

            .display-4 {
                font-size: 2rem;
            }

            .nav-link-modern .fw-semibold {
                display: none !important;
            }

            .category-card-simple {
                margin-bottom: 1rem;
            }

            .product-card-simple {
                margin-bottom: 1.5rem;
            }
        }

        /* Responsive Improvements */
        @media (max-width: 768px) {
            .hero-modern {
                min-height: 50vh;
                text-align: center;
            }

            .display-4 {
                font-size: 2rem;
            }

            .display-5 {
                font-size: 1.8rem;
            }

            .lead {
                font-size: 1rem;
            }

            .btn-group {
                display: flex;
                flex-wrap: wrap;
                gap: 0.5rem;
            }

            .btn-group .btn {
                flex: 1;
                min-width: auto;
            }

            .stats-card h3 {
                font-size: 1.5rem;
            }
        }

        /* Enhanced Typography */
        .display-4, .display-5, .display-6 {
            font-weight: 700;
            line-height: 1.2;
        }

        /* Product Grid Animation */
        .product-item {
            transition: all 0.3s ease;
        }

        /* Force icon visibility */
        .fas, .far, .fab {
            font-family: "Font Awesome 6 Free", "Font Awesome 5 Free", "FontAwesome" !important;
            font-weight: 900 !important;
            display: inline-block !important;
        }

        .far {
            font-weight: 400 !important;
        }

        /* Icon fallbacks using Unicode */
        .fa-heart::before { content: "\f004"; }
        .fa-shopping-cart::before { content: "\f07a"; }
        .fa-user::before { content: "\f007"; }
        .fa-clipboard-list::before { content: "\f46d"; }
        .fa-store::before { content: "\f54e"; }
        .fa-search::before { content: "\f002"; }
        .fa-sign-out-alt::before { content: "\f2f5"; }
        .fa-sign-in-alt::before { content: "\f2f6"; }
        .fa-user-plus::before { content: "\f234"; }

        /* Ensure navigation items are visible */
        .navbar-nav .nav-item {
            position: relative;
        }

        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            padding: 0.5rem 1rem !important;
        }

        .navbar-nav .nav-link:hover {
            color: white !important;
        }

        /* Force navbar to always show icons */
        .navbar-nav {
            display: flex !important;
            flex-direction: row !important;
        }

        .navbar-collapse {
            display: flex !important;
        }

        /* Ensure icons are visible on all screen sizes */
        @media (max-width: 991px) {
            .navbar-nav {
                flex-direction: row !important;
                justify-content: center;
                width: 100%;
                margin-top: 1rem;
            }
            
            .navbar-nav .nav-item {
                margin: 0 10px;
            }
            
            .navbar-toggler {
                display: none !important;
            }
        }

        /* Badge positioning fix */
        .position-relative .cart-badge-modern {
            position: absolute !important;
            top: -5px !important;
            right: -5px !important;
            z-index: 10;
        }

        /* Dropdown menu visibility */
        .dropdown-menu {
            display: none;
        }

        .dropdown-menu.show {
            display: block;
        }

        /* Mobile navigation */
        @media (max-width: 991.98px) {
            .navbar-nav {
                background: rgba(0, 0, 0, 0.1);
                border-radius: 10px;
                padding: 1rem;
                margin-top: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-modern sticky-top">
        <div class="container">
            <a class="navbar-brand-modern" href="{{ route('peminjaman.index') }}">
                <i class="fas fa-store me-2"></i><strong>Lonika Store</strong>
            </a>
            
            <button class="navbar-toggler d-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="navbar-collapse show" id="navbarNav">
                <!-- Search Bar - Hide on small screens -->
                <div class="mx-auto d-none d-lg-block" style="max-width: 500px;">
                    <div class="input-group">
                        <input type="text" class="form-control search-bar-modern" placeholder="Cari produk..." id="searchInput">
                        <button class="btn btn-modern-primary" type="button">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Icons for all screen sizes -->
                <ul class="navbar-nav ms-auto align-items-center d-flex">
                    <!-- Debug Info -->
                    <li class="nav-item me-2 d-none" id="debug-info">
                        <small class="text-muted">Debug Mode</small>
                    </li>
                    
                    <!-- Favorites/Wishlist -->
                    <li class="nav-item me-2">
                        <a class="nav-link nav-link-modern position-relative d-flex flex-column align-items-center" href="#" onclick="showWishlist()" title="Favorit">
                            <i class="fas fa-heart fs-5" style="color: #dc3545;"></i>
                            <small style="font-size: 10px; margin-top: -2px;">Favorit</small>
                            <span class="cart-badge-modern bg-danger wishlist-badge" style="display: none;">0</span>
                        </a>
                    </li>
                    
                    <!-- Cart -->
                    <li class="nav-item me-3">
                        <a class="nav-link nav-link-modern position-relative d-flex flex-column align-items-center" href="{{ route('peminjaman.cart') }}" title="Keranjang">
                            <i class="fas fa-shopping-cart fs-5" style="color: #3b82f6;"></i>
                            <small style="font-size: 10px; margin-top: -2px;">Keranjang</small>
                            <span class="cart-badge-modern bg-primary cart-badge" style="display: inline-block; min-width: 20px; background: #007bff !important; color: white !important; font-weight: bold; position: absolute; top: -5px; right: 5px;">0</span>
                        </a>
                    </li>
                    
                    @auth
                        <!-- Orders -->
                        <li class="nav-item me-2">
                            <a class="nav-link nav-link-modern d-flex flex-column align-items-center" href="{{ route('peminjaman.orders') }}" title="Riwayat Pesanan">
                                <i class="fas fa-clipboard-list fs-5" style="color: #28a745;"></i>
                                <small style="font-size: 10px; margin-top: -2px;">History</small>
                            </a>
                        </li>
                        
                        <!-- Profile Dropdown -->
                        <li class="nav-item dropdown">
                            <a class="nav-link nav-link-modern dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" title="Profil">
                                <div class="bg-primary rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                    <i class="fas fa-user text-white fs-6"></i>
                                </div>
                                <span class="fw-semibold d-none d-md-inline">{{ Auth::user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-modern dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item dropdown-item-modern" href="{{ route('profile.edit') }}">
                                        <i class="fas fa-user-edit me-2 text-primary"></i>Profil
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item dropdown-item-modern" href="{{ route('peminjaman.orders') }}">
                                        <i class="fas fa-history me-2 text-success"></i>Pesanan
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item dropdown-item-modern text-danger">
                                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="btn btn-modern-outline me-2" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt me-1"></i>Masuk
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-modern-primary" href="{{ route('register') }}">
                                <i class="fas fa-user-plus me-1"></i>Daftar
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>Lonika Store</h5>
                    <p class="text-light">Platform peminjaman barang terpercaya dengan koleksi lengkap dan harga terjangkau.</p>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-light"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-light"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-light"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-light"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
                <div class="col-md-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('peminjaman.index') }}" class="text-light text-decoration-none">Beranda</a></li>
                        <li class="mb-2"><a href="{{ route('peminjaman.orders') }}" class="text-light text-decoration-none">Pesanan Saya</a></li>
                        <li class="mb-2"><a href="{{ route('peminjaman.cart') }}" class="text-light text-decoration-none">Keranjang</a></li>
                        <li class="mb-2"><a href="#" class="text-light text-decoration-none">Bantuan</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Contact Info</h5>
                    <div class="text-light">
                        <p class="mb-2"><i class="fas fa-envelope me-2"></i>info@lonikastore.com</p>
                        <p class="mb-2"><i class="fas fa-phone me-2"></i>+62 123 456 789</p>
                        <p class="mb-2"><i class="fas fa-map-marker-alt me-2"></i>Jakarta, Indonesia</p>
                        <p class="mb-0"><i class="fas fa-clock me-2"></i>24/7 Customer Service</p>
                    </div>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p class="mb-0">&copy; {{ date('Y') }} Lonika Store. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        // Unified cart and wishlist functions
        function updateCartCount() {
            console.log('=== UPDATE CART COUNT DEBUG ===');
            
            // Check for CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (!csrfToken) {
                console.error('CSRF token not found for cart count!');
                return;
            }
            
            // Get cart count from session via AJAX
            fetch('/peminjaman/cart/count', {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                console.log('Cart count response status:', response.status);
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('Cart count data received:', data);
                const cartBadge = document.querySelector('.cart-badge');
                console.log('Cart badge element:', cartBadge);
                
                if (cartBadge) {
                    cartBadge.textContent = data.count;
                    cartBadge.style.display = data.count > 0 ? 'inline-block' : 'none';
                    console.log('Cart badge updated to:', data.count);
                    
                    // Force visibility for testing
                    if (data.count > 0) {
                        cartBadge.style.visibility = 'visible';
                        cartBadge.style.opacity = '1';
                    }
                } else {
                    console.error('Cart badge element not found! Available elements:');
                    console.log('All elements with cart-badge class:', document.querySelectorAll('.cart-badge'));
                    console.log('All elements with cart-badge-modern class:', document.querySelectorAll('.cart-badge-modern'));
                }
            })
            .catch(error => {
                console.error('Error updating cart count:', error);
                // Fallback to show error badge
                const cartBadge = document.querySelector('.cart-badge');
                if (cartBadge) {
                    cartBadge.textContent = '?';
                    cartBadge.style.display = 'inline-block';
                    cartBadge.style.backgroundColor = '#dc3545';
                }
            });
        }

        function updateWishlistCount() {
            const wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
            const wishlistBadge = document.querySelector('.wishlist-badge');
            if (wishlistBadge) {
                wishlistBadge.textContent = wishlist.length;
                wishlistBadge.style.display = wishlist.length > 0 ? 'inline-block' : 'none';
            }
        }

        // Debug: Add error handling and detailed logging
        function addToCart(barangId, quantity = 1) {
            console.log('=== ADD TO CART DEBUG ===');
            console.log('Barang ID:', barangId, 'Type:', typeof barangId);
            console.log('Quantity:', quantity, 'Type:', typeof quantity);
            
            // Check for CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (!csrfToken) {
                console.error('CSRF token not found!');
                showNotification('Error: CSRF token tidak ditemukan', 'error');
                return;
            }
            console.log('CSRF Token found:', csrfToken.getAttribute('content'));
            
            // Send AJAX request to Laravel backend
            const requestData = {
                barang_id: parseInt(barangId),
                quantity: parseInt(quantity)
            };
            console.log('Request data:', requestData);
            
            fetch('/peminjaman/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify(requestData)
            })
            .then(response => {
                console.log('Response status:', response.status);
                console.log('Response headers:', response.headers);
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('Success response:', data);
                if (data.success) {
                    showNotification(data.message || 'Produk berhasil ditambahkan ke keranjang!', 'success');
                    updateCartCount();
                } else {
                    console.error('Server returned success=false:', data);
                    showNotification('Gagal menambahkan ke keranjang: ' + (data.message || 'Unknown error'), 'error');
                }
            })
            .catch(error => {
                console.error('Fetch error:', error);
                showNotification('Terjadi kesalahan: ' + error.message, 'error');
            });
        }

        function showNotification(message, type = 'info') {
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `alert alert-${type} position-fixed`;
            notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px; animation: slideInRight 0.3s ease;';
            notification.innerHTML = `
                <div class="d-flex align-items-center">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'info-circle'} me-2"></i>
                    <span>${message}</span>
                    <button type="button" class="btn-close ms-auto" onclick="this.parentElement.parentElement.remove()"></button>
                </div>
            `;
            
            document.body.appendChild(notification);
            
            // Auto remove after 3 seconds
            setTimeout(() => {
                if (notification.parentElement) {
                    notification.remove();
                }
            }, 3000);
        }

        function showWishlist() {
            showNotification('Fitur wishlist akan segera hadir!', 'info');
        }

        // Debug: Test cart functionality
        function testCart() {
            console.log('=== TESTING CART FUNCTIONALITY ===');
            document.getElementById('debug-info').classList.remove('d-none');
            
            // Test add to cart with first available product
            console.log('Testing add to cart...');
            addToCart(1, 1);
            
            // Test update cart count
            setTimeout(() => {
                updateCartCount();
            }, 1000);
            
            // Test cart count endpoint directly
            setTimeout(() => {
                fetch('/peminjaman/cart/count', {
                    method: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    console.log('Direct cart count result:', data);
                    alert('Cart count test result: ' + JSON.stringify(data));
                })
                .catch(error => {
                    console.error('Direct cart count error:', error);
                    alert('Cart count test error: ' + error.message);
                });
            }, 2000);
        }

        // Force badge to show for testing
        function forceShowBadge() {
            const cartBadge = document.querySelector('.cart-badge');
            if (cartBadge) {
                cartBadge.style.display = 'inline-block';
                cartBadge.style.backgroundColor = '#ff0000';
                cartBadge.textContent = 'TEST';
                console.log('Badge force shown');
            }
        }

        // Initialize counts on page load
        document.addEventListener('DOMContentLoaded', function() {
            console.log('=== PAGE LOADED ===');
            console.log('CSRF Token:', document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'));
            console.log('Current URL:', window.location.href);
            console.log('User authenticated:', '{{ auth()->check() ? "true" : "false" }}');
            
            updateCartCount();
            updateWishlistCount();
            
            // Add test buttons for debugging
            if (window.location.search.includes('debug=1')) {
                const testBtn = document.createElement('button');
                testBtn.textContent = 'Test Cart';
                testBtn.className = 'btn btn-warning btn-sm position-fixed';
                testBtn.style.cssText = 'top: 10px; left: 10px; z-index: 9999;';
                testBtn.onclick = testCart;
                document.body.appendChild(testBtn);
                
                const badgeBtn = document.createElement('button');
                badgeBtn.textContent = 'Show Badge';
                badgeBtn.className = 'btn btn-info btn-sm position-fixed';
                badgeBtn.style.cssText = 'top: 50px; left: 10px; z-index: 9999;';
                badgeBtn.onclick = forceShowBadge;
                document.body.appendChild(badgeBtn);
            }
        });

        // Search functionality
        if (document.getElementById('searchInput')) {
            document.getElementById('searchInput').addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                // Add search logic here if needed
            });
        }

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>
