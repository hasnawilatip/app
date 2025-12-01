@php
    // Default background since BackgroundSetting was removed
    $heroBackground = 'background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);';
@endphp
<!DOCTYPE html>
<html lang="id" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default" data-assets-path="{{ asset('sneat/assets/') }}" data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>@yield('title', config('app.name', 'Yayasan Pendidikan'))</title>
    <meta name="description" content="@yield('description', 'Profil dan informasi lembaga pendidikan ' . config('app.name'))" />
    <meta name="keywords" content="pendidikan, madrasah, sekolah, yayasan, {{ config('app.name') }}" />
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('sneat/assets/img/favicon/favicon.ico') }}" />
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    
    <!-- Icons -->
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/fonts/boxicons.css') }}" />
    
    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/css/core.css') }}" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/css/theme-default.css') }}" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('sneat/assets/css/demo.css') }}" />
    
    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('sneat/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    
    <!-- Page CSS -->
    @stack('styles')
    
    <!-- Custom Public Styles -->
    <style>
        .modern-hero {
            color: white;
            padding: 100px 0;
            min-height: 100vh;
            position: relative;
            overflow: hidden;
        }
        
        .hero-background {
            {{ $heroBackground }}
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }
        
        .hero-shapes {
            {{ $heroBackground }}
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
        
        .hero-section {
            color: white;
            padding: 100px 0;
            min-height: 100vh;
            position: relative;
            overflow: hidden;
        }
        
        .stats-card {
            transition: transform 0.3s ease;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
        }
        
        .lembaga-card {
            transition: all 0.3s ease;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .lembaga-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        /* Navbar styling */
        .navbar-public {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.1);
            z-index: 1050;
        }
        
        .navbar-nav .nav-link {
            color: #374151 !important;
            font-weight: 500;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }
        
        .navbar-nav .nav-link:hover {
            color: #1d4ed8 !important;
        }
        
        /* Login button styling */
        .navbar-nav .btn-outline-primary {
            border: 2px solid #1d4ed8 !important;
            color: #1d4ed8 !important;
            background: transparent !important;
            font-weight: 500;
            padding: 0.375rem 1rem;
            border-radius: 20px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            font-size: 0.875rem;
        }
        
        .navbar-nav .btn-outline-primary:hover {
            background: #1d4ed8 !important;
            color: white !important;
            border-color: #1d4ed8 !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(29, 78, 216, 0.3);
        }
        
        /* Gate Scanner Nav Link (similar to login button) */
        .navbar-nav .btn-gate-scanner-nav {
            border: 2px solid #fd7e14 !important;
            color: #fd7e14 !important;
            background: transparent !important;
            font-weight: 600;
            border-radius: 25px;
            padding: 8px 16px;
            transition: all 0.3s ease;
            font-size: 0.875rem;
        }
        
        .navbar-nav .btn-gate-scanner-nav:hover {
            background: #fd7e14 !important;
            color: white !important;
            border-color: #fd7e14 !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(253, 126, 20, 0.3);
        }
        
        .navbar-nav .dropdown-toggle {
            border: 2px solid #1d4ed8 !important;
            color: #1d4ed8 !important;
            background: transparent !important;
            font-weight: 600;
            padding: 0.5rem 1.25rem;
            border-radius: 25px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }
        
        .navbar-nav .dropdown-toggle::after {
            margin-left: 0.5rem;
            border-top-color: #1d4ed8;
        }
        
        .navbar-nav .dropdown-toggle:hover {
            background: #1d4ed8 !important;
            color: white !important;
            border-color: #1d4ed8 !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(29, 78, 216, 0.3);
        }
        
        .navbar-nav .dropdown-toggle:hover::after {
            border-top-color: white;
        }
        
        .navbar-nav .dropdown-toggle[aria-expanded="true"] {
            background: #1d4ed8 !important;
            color: white !important;
            border-color: #1d4ed8 !important;
            box-shadow: 0 4px 15px rgba(29, 78, 216, 0.3);
        }
        
        .navbar-nav .dropdown-toggle[aria-expanded="true"]::after {
            border-top-color: white;
        }
        
        .footer-public {
            background: #2c3e50;
            color: white;
            padding: 60px 0 30px;
            margin-top: 80px;
        }
        
        .jenjang-badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.75rem;
        }
        
        .achievement-item {
            border-left: 3px solid #667eea;
            padding-left: 1rem;
            margin-bottom: 1rem;
        }
        
        .news-card {
            transition: all 0.3s ease;
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        }
        
        .news-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
        }
        
        .news-card .card-img-top {
            height: 200px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .news-card:hover .card-img-top {
            transform: scale(1.05);
        }
        
        .news-meta {
            font-size: 0.875rem;
            color: #6c757d;
        }
        
        .news-meta i {
            margin-right: 0.25rem;
        }
        
        .news-excerpt {
            color: #6c757d;
            line-height: 1.6;
        }
        
        .badge-kategori {
            font-size: 0.75rem;
            padding: 0.375rem 0.75rem;
        }
        
        .card-img-wrapper {
            position: relative;
            overflow: hidden;
        }
        
        .featured-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(255, 193, 7, 0.9);
            color: #212529;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.875rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }
        
        .card-meta .badge {
            font-size: 0.7rem;
            letter-spacing: 0.5px;
        }
        
        .card-footer-info {
            margin-top: auto;
            padding-top: 1rem;
            border-top: 1px solid #f8f9fa;
        }
        
        /* Hero News Carousel Styles */
        .hero-news-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
            margin: 0 15px;
            transition: all 0.3s ease;
        }
        
        .hero-news-card:hover {
            box-shadow: 0 12px 40px rgba(0,0,0,0.18);
            transform: translateY(-2px);
        }
        
        .hero-news-image {
            position: relative;
            height: 400px;
            overflow: hidden;
        }
        
        .hero-news-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .hero-news-card:hover .hero-news-img {
            transform: scale(1.05);
        }
        
        .hero-featured-badge {
            position: absolute;
            top: 20px;
            left: 20px;
            background: linear-gradient(45deg, #ffc107, #ff9800);
            color: white;
            padding: 8px 16px;
            border-radius: 25px;
            font-size: 0.8rem;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .hero-news-content {
            padding: 2rem !important;
        }
        
        .hero-news-title {
            font-size: 1.5rem;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 1rem;
        }
        
        .hero-news-title a:hover {
            color: #667eea !important;
        }
        
        .hero-news-excerpt {
            font-size: 1rem;
            line-height: 1.6;
            color: #6c757d;
        }
        
        .hero-news-meta .badge {
            font-size: 0.75rem;
            padding: 0.5rem 1rem;
            letter-spacing: 0.5px;
        }
        
        .hero-news-info {
            font-size: 0.9rem;
        }
        
        /* Carousel Custom Controls */
        .carousel {
            overflow: hidden;
        }
        
        .carousel-item {
            transition: transform 0.8s ease-in-out;
        }
        
        .carousel-control-prev,
        .carousel-control-next {
            width: 50px;
            height: 50px;
            background: rgba(102, 126, 234, 0.9);
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
            opacity: 0.8;
            transition: all 0.3s ease;
            border: none;
        }
        
        .carousel-control-prev {
            left: -25px;
        }
        
        .carousel-control-next {
            right: -25px;
        }
        
        .carousel-control-prev:hover,
        .carousel-control-next:hover {
            opacity: 1;
            background: rgba(102, 126, 234, 1);
            transform: translateY(-50%) scale(1.1);
        }
        
        .carousel-control-prev:focus,
        .carousel-control-next:focus {
            opacity: 1;
            background: rgba(102, 126, 234, 1);
        }
        
        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            width: 20px;
            height: 20px;
        }
        
        .carousel-indicators {
            bottom: 20px;
            margin-bottom: 0;
        }
        
        .carousel-indicators button {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin: 0 4px;
            background-color: rgba(255, 255, 255, 0.5);
            border: 2px solid white;
            transition: all 0.3s ease;
        }
        
        .carousel-indicators button.active {
            background-color: #667eea;
            border-color: #667eea;
            transform: scale(1.2);
        }
        
        /* Progress Bar Styles */
        .carousel-progress {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 15;
            display: flex;
            gap: 8px;
        }
        
        .progress-item {
            width: 40px;
            height: 4px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 2px;
            overflow: hidden;
            cursor: pointer;
        }
        
        .progress-item.active .progress-bar {
            animation: progressFill 5s linear;
        }
        
        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #667eea, #764ba2);
            width: 0;
            border-radius: 2px;
            transition: width 0.3s ease;
        }
        
        @keyframes progressFill {
            from { width: 0; }
            to { width: 100%; }
        }
        
        /* Hero News Carousel Styles */
        .hero-news-card-mini {
            transition: all 0.3s ease;
            min-height: 400px;
        }
        
        .hero-news-card-mini:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        
        .hero-news-image-mini {
            position: relative;
            height: 180px;
            overflow: hidden;
            border-radius: 8px;
        }
        
        .hero-news-img-mini {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .hero-news-card-mini:hover .hero-news-img-mini {
            transform: scale(1.05);
        }
        
        .hero-featured-badge-mini {
            position: absolute;
            top: 8px;
            right: 8px;
            background: linear-gradient(45deg, #ffc107, #ff9800);
            color: white;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: 600;
        }
        
        .hero-news-title-mini {
            font-size: 1rem;
            font-weight: 600;
            line-height: 1.3;
        }
        
        .hero-news-title-mini a:hover {
            color: #667eea !important;
        }
        
        .hero-news-excerpt-mini {
            font-size: 0.85rem;
            line-height: 1.4;
        }
        
        .hero-news-meta-mini .badge {
            font-size: 0.65rem;
            padding: 0.3rem 0.6rem;
        }
        
        /* Hero Carousel Controls */
        .carousel-control-prev-hero,
        .carousel-control-next-hero {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 35px;
            height: 35px;
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 50%;
            color: #667eea;
            font-size: 1.2rem;
            opacity: 0.8;
            transition: all 0.3s ease;
            z-index: 10;
        }
        
        .carousel-control-prev-hero {
            left: 10px;
        }
        
        .carousel-control-next-hero {
            right: 10px;
        }
        
        .carousel-control-prev-hero:hover,
        .carousel-control-next-hero:hover {
            opacity: 1;
            background: white;
            transform: translateY(-50%) scale(1.1);
        }
        
        /* Hero Progress Bar */
        .carousel-progress-hero {
            position: absolute;
            top: 15px;
            right: 15px;
            z-index: 15;
            display: flex;
            gap: 6px;
        }
        
        .progress-item-hero {
            width: 30px;
            height: 3px;
            background: rgba(255, 255, 255, 0.4);
            border-radius: 2px;
            overflow: hidden;
            cursor: pointer;
        }
        
        .progress-item-hero.active .progress-bar-hero {
            animation: progressFillHero 4s linear;
        }
        
        .progress-bar-hero {
            height: 100%;
            background: white;
            width: 0;
            border-radius: 2px;
            transition: width 0.3s ease;
        }
        
        /* Modern Homepage Styles */
        :root {
            --primary-color: #1e40af;
            --secondary-color: #7c3aed;
            --success-color: #059669;
            --warning-color: #d97706;
            --danger-color: #dc2626;
            --info-color: #0284c7;
            --purple-color: #7c3aed;
            --gradient-primary: linear-gradient(135deg, #1e293b, #334155);
            --gradient-success: linear-gradient(135deg, #059669, #047857);
            --gradient-warning: linear-gradient(135deg, #d97706, #b45309);
            --shadow-light: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --shadow-medium: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            --shadow-heavy: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        
        .bg-purple { background-color: var(--purple-color) !important; }
        
        /* Modern Hero Section */
        .modern-hero {
            background: var(--gradient-primary);
            position: relative;
            overflow: hidden;
            min-height: 100vh;
        }
        
        .hero-background {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 1;
        }
        
        .hero-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
        }
        
        .shape {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            animation: float 6s ease-in-out infinite;
        }
        
        .shape-1 {
            width: 300px;
            height: 300px;
            top: -150px;
            right: -150px;
            animation-delay: 0s;
        }
        
        .shape-2 {
            width: 200px;
            height: 200px;
            bottom: -100px;
            left: -100px;
            animation-delay: 2s;
        }
        
        .shape-3 {
            width: 150px;
            height: 150px;
            top: 50%;
            right: 10%;
            animation-delay: 4s;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
            color: white;
        }
        
        .hero-content .hero-title {
            color: white;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }
        
        .hero-content .hero-subtitle {
            color: #e2e8f0;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
        }

        /* Compact News Style */
        .hero-content.news-style {
            text-align: right;
        }

        .hero-content.news-style .hero-title {
            font-size: 2.2rem;
            font-weight: 600;
            line-height: 1.3;
            margin-bottom: 1rem;
            color: #e2e8f0;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
            text-align: right;
        }

        .hero-content.news-style .text-gradient {
            background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
            font-size: inherit;
        }

        .hero-content.news-style .hero-subtitle {
            font-size: 0.95rem;
            line-height: 1.5;
            color: #94a3b8;
            font-weight: 400;
            margin-bottom: 1rem;
            text-align: right;
        }

        .hero-content.news-style .hero-badge {
            text-align: right;
        }

        .hero-content.news-style .hero-badge .badge {
            background: rgba(255, 255, 255, 0.1) !important;
            color: #e2e8f0 !important;
            font-weight: 500;
            font-size: 0.8rem;
            padding: 0.5rem 1rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .hero-content.news-style .hero-meta {
            text-align: right;
        }

        .hero-content.news-style .hero-meta .row {
            justify-content: flex-end;
        }

        .hero-content.news-style .meta-item {
            font-size: 0.8rem;
            color: #94a3b8;
            font-weight: 400;
            padding: 0.3rem 0.6rem;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .hero-content.news-style .hero-actions {
            text-align: right;
        }

        .hero-content.news-style .btn {
            font-size: 0.9rem;
            padding: 0.6rem 1.2rem;
            font-weight: 500;
        }

        .hero-content.news-style .hero-stats {
            text-align: right;
            margin-top: 2rem;
        }

        .hero-content.news-style .hero-stats .row {
            margin-bottom: 0;
        }

        .hero-content.news-style .hero-stats .col-6,
        .hero-content.news-style .hero-stats .col-md-3 {
            margin-bottom: 0.8rem;
        }

        .hero-content.news-style .stat-number {
            font-size: 1.1rem;
            font-weight: 600;
            color: #cbd5e1;
            margin-bottom: 0.2rem;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
            line-height: 1;
        }

        .hero-content.news-style .stat-label {
            font-size: 0.7rem;
            color: #94a3b8;
            margin: 0;
            font-weight: 400;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            line-height: 1;
        }

        .hero-content.news-style .stat-item {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 12px;
            padding: 0.8rem 0.5rem;
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.3s ease;
            text-align: center;
            min-height: auto;
        }

        .hero-content.news-style .stat-item:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateY(-2px);
        }

        .hero-content.news-style .more-news {
            text-align: right;
        }

        .hero-content.news-style .more-news h5 {
            text-align: right;
        }

        .hero-content.news-style .news-preview-item {
            text-align: right;
        }

        .hero-content.news-style .news-preview-item .row {
            flex-direction: row-reverse;
        }
        
        .hero-badge {
            animation: fadeInUp 0.8s ease-out;
        }
        
        .hero-badge .badge {
            background: rgba(255, 255, 255, 0.95) !important;
            color: #1d4ed8 !important;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }
        
        .hero-badge .badge i {
            color: #f59e0b;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 2rem;
            animation: fadeInUp 0.8s ease-out 0.2s both;
        }
        
        .text-gradient {
            background: linear-gradient(45deg, #fbbf24, #f59e0b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 900;
            text-shadow: 0 2px 4px rgba(251, 191, 36, 0.3);
        }
        
        .hero-subtitle {
            font-size: 1.25rem;
            line-height: 1.6;
            color: #e2e8f0;
            font-weight: 400;
            animation: fadeInUp 0.8s ease-out 0.4s both;
        }
        
        .hero-actions {
            animation: fadeInUp 0.8s ease-out 0.6s both;
        }
        
        .hero-stats {
            animation: fadeInUp 0.8s ease-out 0.8s both;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: #fbbf24;
            margin-bottom: 0.5rem;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
        }
        
        .stat-label {
            font-size: 0.875rem;
            color: #e2e8f0;
            margin: 0;
            font-weight: 500;
        }
        
        /* Featured News in Hero */
        .hero-visual {
            position: relative;
            z-index: 2;
            animation: fadeInUp 0.8s ease-out 1s both;
        }

        /* Hero News Image Styles */
        .hero-news-image {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .hero-news-image img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .hero-news-image:hover img {
            transform: scale(1.05);
        }

        .featured-overlay {
            position: absolute;
            top: 15px;
            right: 15px;
            z-index: 3;
        }

        /* Hero Meta Styles */
        .hero-meta .meta-item {
            font-size: 0.9rem;
            color: #6c757d;
            font-weight: 500;
            padding: 0.4rem 0.8rem;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 15px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            display: inline-block;
        }

        /* More News Preview */
        .more-news {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 1.5rem;
        }

        .news-preview-item {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 0.8rem;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .news-preview-item:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(10px);
        }

        .news-preview-item h6 a:hover {
            color: #667eea !important;
        }
        
        .featured-news-container {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            border-radius: 25px;
            padding: 2.5rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .news-header h3 {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: white;
        }
        
        .news-header p {
            font-size: 1rem;
            opacity: 0.8;
            color: #e2e8f0;
        }
        
        /* Enhanced Large News Cards */
        .modern-news-card-large {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            transition: all 0.4s ease;
            height: 500px;
            position: relative;
            backdrop-filter: blur(10px);
        }
        
        .modern-news-card-large:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.2);
        }
        
        .news-image-large {
            height: 250px;
            position: relative;
            overflow: hidden;
        }
        
        .news-image-large img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }
        
        .modern-news-card-large:hover .news-image-large img {
            transform: scale(1.05);
        }
        
        .image-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.1) 100%);
        }
        
        .featured-badge-large {
            position: absolute;
            top: 15px;
            left: 15px;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            padding: 0.75rem 1.25rem;
            border-radius: 25px;
            font-size: 0.875rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
        }
        
        .news-content-large {
            padding: 2rem;
            height: 250px;
            display: flex;
            flex-direction: column;
        }
        
        .news-meta-large {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
            flex-wrap: wrap;
            gap: 0.75rem;
        }
        
        .category-badge-large {
            padding: 0.625rem 1.25rem;
            border-radius: 25px;
            font-size: 0.875rem;
            font-weight: 600;
            color: white;
            display: flex;
            align-items: center;
        }
        
        .news-date-large {
            color: #6b7280;
            font-size: 0.875rem;
            font-weight: 500;
            display: flex;
            align-items: center;
        }
        
        .news-title-large {
            font-size: 1.5rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 1rem;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .news-excerpt-large {
            color: #4b5563;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            flex: 1;
            font-size: 1rem;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .news-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: auto;
        }
        
        .news-actions .btn {
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        
        .news-actions .btn:hover {
            transform: translateX(5px);
        }
        
        .news-stats {
            display: flex;
            align-items: center;
            gap: 1rem;
            color: #6b7280;
            font-size: 0.875rem;
        }
        
        /* News Placeholder for No Image */
        .news-placeholder-large {
            height: 250px;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .placeholder-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        
        /* News Card without Image */
        .modern-news-card-large.no-image {
            height: 450px;
        }
        
        .modern-news-card-large.no-image .news-content-large {
            height: 200px;
            padding: 2.5rem;
        }
        
        .modern-news-card-large.no-image .news-title-large {
            font-size: 1.75rem;
            margin-bottom: 1.5rem;
        }
        
        .modern-news-card-large.no-image .news-excerpt-large {
            font-size: 1.1rem;
            -webkit-line-clamp: 4;
        }
        
        /* Enhanced Carousel Controls */
        .carousel-control-prev,
        .carousel-control-next {
            width: 60px;
            height: 60px;
            top: 50%;
            transform: translateY(-50%);
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.95);
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            opacity: 0;
        }
        
        .carousel:hover .carousel-control-prev,
        .carousel:hover .carousel-control-next {
            opacity: 1;
        }
        
        .carousel-control-prev {
            left: -30px;
        }
        
        .carousel-control-next {
            right: -30px;
        }
        
        .carousel-control-prev:hover,
        .carousel-control-next:hover {
            background: white;
            transform: translateY(-50%) scale(1.1);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        
        .carousel-control-icon {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #1d4ed8;
            font-size: 1.5rem;
        }
        
        /* Enhanced Indicators */
        .carousel-indicators-modern {
            position: absolute;
            bottom: -60px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 1rem;
            margin: 0;
            padding: 0;
        }
        
        .indicator-modern {
            width: 60px;
            height: 4px;
            background: rgba(255, 255, 255, 0.3);
            border: none;
            border-radius: 2px;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .indicator-modern.active {
            background: rgba(255, 255, 255, 0.6);
        }
        
        .indicator-progress {
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            background: white;
            width: 0;
            transition: width 5s linear;
        }
        
        .indicator-modern.active .indicator-progress {
            width: 100%;
        }
        
        .modern-news-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow-medium);
            transition: all 0.3s ease;
        }
        
        .modern-news-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-heavy);
        }
        
        .news-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .featured-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--gradient-warning);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .news-content {
            padding: 1.5rem;
        }
        
        .news-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .category-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 600;
            color: white;
        }
        
        .news-date {
            font-size: 0.875rem;
            color: #6b7280;
        }
        
        .news-title {
            font-size: 1.125rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: #1f2937;
        }
        
        .news-excerpt {
            color: #6b7280;
            line-height: 1.6;
            margin-bottom: 1rem;
        }
        
        .read-more {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .read-more:hover {
            color: var(--secondary-color);
        }
        
        /* Section Headers */
        .section-header {
            margin-bottom: 4rem;
        }
        
        .section-badge .badge {
            font-size: 0.875rem;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border: none;
        }
        
        .section-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: #111827;
            margin-bottom: 1rem;
        }
        
        .section-subtitle {
            font-size: 1.125rem;
            color: #374151;
            font-weight: 400;
            max-width: 600px;
            margin: 0 auto;
        }
        
        /* Section Header Improvements */
        .section-header {
            position: relative;
            z-index: 2;
        }
        
        .section-header .section-badge {
            margin-bottom: 1rem;
        }
        
        .section-header .section-title {
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }
        
        .section-header .section-subtitle {
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }
        
        /* Feature Cards */
        .features-section {
            background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
            position: relative;
        }
        
        .features-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23e2e8f0' fill-opacity='0.4'%3E%3Ccircle cx='30' cy='30' r='2'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            opacity: 0.5;
        }
        
        .feature-card {
            background: white;
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: var(--shadow-light);
            transition: all 0.3s ease;
            height: 100%;
            border: 1px solid #e5e7eb;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-heavy);
            border-color: var(--primary-color);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            font-size: 2rem;
            color: white;
        }
        
        .feature-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 1rem;
        }
        
        .feature-description {
            color: #374151;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            font-weight: 400;
        }
        
        .feature-stats {
            margin-top: auto;
            text-align: center;
            padding-top: 1rem;
            border-top: 1px solid #e5e7eb;
        }
        
        .feature-stats .stat-number {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            display: block;
        }
        
        .feature-stats .stat-label {
            font-size: 0.875rem;
            color: #6b7280;
        }
        
        /* Program Cards */
        .programs-section {
            background: white;
        }
        
        .program-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow-light);
            transition: all 0.3s ease;
            height: 100%;
            border: 1px solid #e5e7eb;
        }
        
        .program-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-heavy);
        }
        
        .program-header {
            background: var(--gradient-primary);
            padding: 2rem;
            text-align: center;
            position: relative;
        }
        
        .program-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 2rem;
            color: white;
            background: rgba(255, 255, 255, 0.2);
        }
        
        .program-level {
            position: absolute;
            top: 15px;
            right: 15px;
        }
        
        .level-badge {
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-size: 0.75rem;
            font-weight: 700;
            color: white;
        }
        
        .program-content {
            padding: 2rem;
        }
        
        .program-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 0.5rem;
        }
        
        .program-description {
            color: #374151;
            margin-bottom: 1.5rem;
            font-weight: 400;
        }
        
        .program-stats {
            margin-bottom: 1.5rem;
        }
        
        .stat-box {
            text-align: center;
        }
        
        .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
        }
        
        .stat-label {
            font-size: 0.75rem;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .program-features {
            margin-bottom: 1.5rem;
        }
        
        .feature-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .feature-list li {
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
        }
        
        .feature-list i {
            margin-right: 0.5rem;
        }
        
        /* About Section */
        .about-section {
            background: #f9fafb;
        }
        
        .about-content {
            padding-right: 2rem;
        }
        
        .about-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: #111827;
        }
        
        .about-description {
            font-size: 1.125rem;
            line-height: 1.7;
            color: #374151;
            font-weight: 400;
        }
        
        .about-highlights {
            display: grid;
            gap: 1.5rem;
        }
        
        .highlight-item {
            display: flex;
            align-items: center;
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: var(--shadow-light);
        }
        
        .highlight-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-size: 1.5rem;
        }
        
        .highlight-title {
            font-size: 0.875rem;
            color: #6b7280;
            margin-bottom: 0.25rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .highlight-value {
            font-size: 1.125rem;
            font-weight: 600;
            color: #1f2937;
            margin: 0;
        }
        
        .vision-mission-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: var(--shadow-medium);
            height: 100%;
        }
        
        .card-header {
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .card-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #111827;
            margin: 0;
        }
        
        .vision-section, .mission-section {
            margin-bottom: 1.5rem;
        }
        
        .section-title {
            font-size: 1.125rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
        }
        
        .mission-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .mission-list li {
            display: flex;
            align-items: flex-start;
            margin-bottom: 0.5rem;
            padding-left: 1.5rem;
            position: relative;
        }
        
        .mission-list li::before {
            content: "✓";
            position: absolute;
            left: 0;
            color: var(--success-color);
            font-weight: 700;
        }
        
        /* News Section */
        .news-section {
            background: white;
        }
        
        .news-card-modern {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow-light);
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .news-card-modern:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-heavy);
        }
        
        .news-image-container {
            position: relative;
            height: 250px;
            overflow: hidden;
        }
        
        .news-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .news-card-modern:hover .news-image {
            transform: scale(1.05);
        }
        
        .featured-label {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--gradient-warning);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-size: 0.75rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }
        
        .news-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0,0,0,0.7));
            padding: 2rem 1.5rem 1rem;
        }
        
        .news-category {
            display: flex;
            justify-content: flex-end;
        }
        
        .category-tag {
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 600;
            color: white;
        }
        
        .news-content-modern {
            padding: 1.5rem;
        }
        
        .news-meta-modern {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1rem;
            font-size: 0.875rem;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            color: #4b5563;
            font-weight: 500;
        }
        
        .news-title-modern {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 1rem;
            line-height: 1.4;
        }
        
        .news-title-modern a {
            color: #111827;
            text-decoration: none;
            transition: color 0.3s ease;
            font-weight: 700;
        }
        
        .news-title-modern a:hover {
            color: var(--primary-color);
        }
        
        .news-excerpt-modern {
            color: #6b7280;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }
        
        .news-footer-modern {
            margin-top: auto;
        }
        
        .read-more-btn {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }
        
        .read-more-btn:hover {
            color: var(--secondary-color);
            gap: 0.75rem;
        }
        
        /* Contact Section */
        .contact-section {
            background: #f9fafb;
        }
        
        .contact-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: var(--shadow-light);
            transition: all 0.3s ease;
            height: 100%;
            text-align: center;
        }
        
        .contact-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-medium);
        }
        
        .contact-icon {
            width: 80px;
            height: 80px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: white;
        }
        
        .contact-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 1rem;
        }
        
        .contact-info {
            color: #374151;
            margin-bottom: 1rem;
            line-height: 1.6;
            font-weight: 400;
        }
        
        .contact-link {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            transition: all 0.3s ease;
        }
        
        .contact-link:hover {
            color: var(--secondary-color);
        }
        
        /* CTA Section */
        .cta-section {
            margin-top: 3rem;
        }
        
        .cta-card {
            background: var(--gradient-primary);
            border-radius: 20px;
            padding: 3rem;
            color: white;
        }
        
        .cta-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .cta-description {
            font-size: 1.125rem;
            opacity: 0.9;
            line-height: 1.6;
            margin-bottom: 0;
        }
        
        /* Empty State */
        .empty-state {
            padding: 4rem 2rem;
        }
        
        .empty-icon {
            font-size: 4rem;
            color: #d1d5db;
            margin-bottom: 1rem;
        }
        
        .empty-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #4b5563;
            margin-bottom: 0.5rem;
        }
        
        .empty-description {
            color: #6b7280;
            font-weight: 400;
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
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-80px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        @keyframes bounceIn {
            0% {
                opacity: 0;
                transform: scale(0.3);
            }
            50% {
                opacity: 1;
                transform: scale(1.05);
            }
            70% {
                transform: scale(0.9);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }
        
        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(var(--primary-rgb), 0.7);
            }
            70% {
                box-shadow: 0 0 0 20px rgba(var(--primary-rgb), 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(var(--primary-rgb), 0);
            }
        }
        
        @keyframes shimmer {
            0% {
                background-position: -468px 0;
            }
            100% {
                background-position: 468px 0;
            }
        }
        
        .animate-fadeInUp {
            animation: fadeInUp 1s ease-out forwards;
        }
        
        .animate-slideIn {
            animation: slideIn 0.8s ease-out forwards;
        }
        
        .animate-scaleIn {
            animation: scaleIn 0.6s ease-out forwards;
        }
        
        .animate-bounceIn {
            animation: bounceIn 0.8s ease-out forwards;
        }
        
        .animate-pulse {
            animation: pulse 2s infinite;
        }
        
        .animate-in {
            animation: fadeInUp 0.8s ease-out forwards;
        }
        
        /* Loading shimmer effect */
        .shimmer {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
        }
        
        /* Modern Hover Effects */
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .hover-lift:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }
        
        .hover-scale {
            transition: transform 0.3s ease;
        }
        
        .hover-scale:hover {
            transform: scale(1.05);
        }
        
        .hover-glow {
            transition: box-shadow 0.3s ease;
        }
        
        .hover-glow:hover {
            box-shadow: 0 0 30px rgba(var(--primary-rgb), 0.3);
        }
        
        /* Button Improvements for Better Contrast */
        .btn-primary {
            background: linear-gradient(135deg, #1d4ed8, #1e40af) !important;
            border: none !important;
            color: white !important;
            font-weight: 600;
            padding: 0.875rem 2rem;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(29, 78, 216, 0.3);
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #1e40af, #1d4ed8) !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(29, 78, 216, 0.4);
            color: white !important;
        }
        
        .btn-outline-primary {
            border: 2px solid white !important;
            color: white !important;
            background: transparent !important;
            font-weight: 600;
            padding: 0.875rem 2rem;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        
        .btn-outline-primary:hover {
            background: white !important;
            color: #1d4ed8 !important;
            border-color: white !important;
            transform: translateY(-2px);
        }
        
        /* Additional Text Contrast Improvements */
        .text-muted {
            color: #4b5563 !important;
        }
        
        .text-secondary {
            color: #374151 !important;
        }
        
        .small, small {
            color: #4b5563 !important;
        }
        
        /* Improve readability on all cards */
        .card-text {
            color: #374151 !important;
            font-weight: 400;
        }
        
        .card-title {
            color: #111827 !important;
            font-weight: 700;
        }
        
        /* Badge improvements */
        .badge {
            font-weight: 600;
        }
        
        .bg-primary {
            background-color: #1d4ed8 !important;
        }
        
        .text-primary {
            color: #1d4ed8 !important;
        }
        
        /* Hero badge specific overrides */
        .hero-badge .bg-primary {
            background: rgba(255, 255, 255, 0.95) !important;
        }
        
        .hero-badge .text-primary {
            color: #1d4ed8 !important;
        }
        
        .hero-badge .bg-opacity-10 {
            background: rgba(255, 255, 255, 0.95) !important;
        }
        
        /* Section badges styling */
        .section-badge .badge {
            background: rgba(29, 78, 216, 0.15) !important;
            color: #1d4ed8 !important;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            border: 2px solid rgba(29, 78, 216, 0.2);
            backdrop-filter: blur(5px);
        }
        
        .section-badge .bg-primary {
            background: rgba(29, 78, 216, 0.15) !important;
        }
        
        .section-badge .text-primary {
            color: #1d4ed8 !important;
            font-weight: 700;
        }
        
        .section-badge .bg-opacity-10 {
            background: rgba(29, 78, 216, 0.15) !important;
        }
        
        /* Login Dropdown Styling */
        .login-dropdown {
            min-width: 320px;
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            padding: 1rem 0;
            margin-top: 0.5rem;
            z-index: 1060;
            background: white;
        }
        
        .login-dropdown .dropdown-header {
            padding: 0.75rem 1.5rem 0.5rem;
            font-size: 0.875rem;
            color: #374151;
            border-bottom: 1px solid #e5e7eb;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: #f8fafc;
            font-weight: 600;
        }
        
        .login-dropdown .dropdown-item {
            padding: 0.75rem 1.5rem;
            border: none;
            transition: all 0.3s ease;
            color: #374151;
            text-decoration: none;
        }
        
        .login-dropdown .dropdown-item:hover {
            background: #f8fafc;
            transform: translateX(5px);
            color: #1d4ed8;
        }
        
        .login-dropdown .dropdown-item:focus {
            background: #f8fafc;
            color: #1d4ed8;
        }
        
        .login-option {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .login-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.25rem;
            flex-shrink: 0;
        }
        
        .login-info {
            flex: 1;
        }
        
        .login-info strong {
            display: block;
            color: #111827;
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        
        .login-info small {
            color: #6b7280;
            font-size: 0.75rem;
        }
        
        .login-dropdown .dropdown-divider {
            margin: 0.75rem 1.5rem;
            border-color: #e5e7eb;
        }
        
        .login-dropdown .dropdown-item:last-child {
            border-top: 1px solid #e5e7eb;
            margin-top: 0.5rem;
            padding-top: 1rem;
        }
        
        .login-dropdown .dropdown-item:last-child:hover {
            background: #f3f4f6;
            transform: none;
        }
        
        /* Navbar dropdown toggle styling */
        .navbar-nav .dropdown-toggle::after {
            margin-left: 0.5rem;
            vertical-align: middle;
        }
        
        .navbar-nav .dropdown-toggle {
            display: flex;
            align-items: center;
        }
        
        /* Responsive dropdown */
        @media (max-width: 768px) {
            .login-dropdown {
                min-width: 280px;
                position: static !important;
                transform: none !important;
                margin-top: 0;
            }
            
            .login-option {
                gap: 0.75rem;
            }
            
            .login-icon {
                width: 40px;
                height: 40px;
                font-size: 1.125rem;
            }
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .about-content {
                padding-right: 0;
                margin-bottom: 2rem;
            }
            
            .cta-card {
                padding: 2rem;
                text-align: center;
            }
            
            .cta-title {
                font-size: 1.5rem;
            }
            
            .cta-actions {
                margin-top: 1rem;
            }
            
            /* Mobile News Cards */
            .modern-news-card-large {
                height: 400px;
            }
            
            .modern-news-card-large.no-image {
                height: 350px;
            }
            
            .news-image-large,
            .news-placeholder-large {
                height: 180px;
            }
            
            .news-content-large {
                height: 220px;
                padding: 1.5rem;
            }
            
            .modern-news-card-large.no-image .news-content-large {
                height: 170px;
                padding: 2rem 1.5rem;
            }
            
            .news-title-large {
                font-size: 1.25rem;
            }
            
            .modern-news-card-large.no-image .news-title-large {
                font-size: 1.375rem;
            }
            
            .news-excerpt-large {
                font-size: 0.875rem;
                -webkit-line-clamp: 2;
            }
            
            .modern-news-card-large.no-image .news-excerpt-large {
                -webkit-line-clamp: 3;
            }
            
            .carousel-control-prev,
            .carousel-control-next {
                display: none;
            }
            
            .carousel-indicators-modern {
                bottom: -40px;
            }
            
            .indicator-modern {
                width: 40px;
                height: 3px;
            }
            
            .featured-news-container {
                padding: 1.5rem;
            }
            
            .news-header h3 {
                font-size: 1.5rem;
            }
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-news-image {
                height: 250px;
            }
            
            .hero-news-content {
                padding: 1.5rem !important;
            }
            
            .hero-news-title {
                font-size: 1.25rem;
            }
            
            .carousel-control-prev,
            .carousel-control-next {
                display: none;
            }
        }
        
        /* Registration Section Styles */
        .registration-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            overflow: hidden;
        }
        
        .registration-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="rgba(255,255,255,0.1)"><polygon points="0,100 1000,0 1000,100"/></svg>');
            background-size: cover;
            pointer-events: none;
        }
        
        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        }
        
        .registration-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .registration-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        }
        
        .registration-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        }
        
        .registration-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }
        
        .registration-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin-bottom: 0;
        }
        
        .registration-level .level-badge {
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            color: white;
        }
        
        .registration-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1a202c;
            margin-bottom: 0.5rem;
            line-height: 1.3;
        }
        
        .registration-description {
            color: #718096;
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
        }
        
        .registration-info {
            margin-bottom: 1.5rem;
        }
        
        .registration-info .info-item {
            display: flex;
            align-items: center;
            margin-bottom: 0.75rem;
            font-size: 0.9rem;
            color: #4a5568;
        }
        
        .registration-info .info-item i {
            margin-right: 0.5rem;
            font-size: 1rem;
        }
        
        .registration-features {
            margin-bottom: 2rem;
        }
        
        .registration-features .feature-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .registration-features .feature-list li {
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            color: #4a5568;
        }
        
        .registration-features .feature-list li i {
            margin-right: 0.5rem;
            font-size: 1rem;
        }
        
        .registration-action .btn {
            border-radius: 12px;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
        }
        
        .registration-action .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }
        
        .registration-action .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
        }
        
        .registration-action .btn-outline-primary {
            border: 2px solid #e2e8f0;
            color: #4a5568;
            background: transparent;
        }
        
        .registration-action .btn-outline-primary:hover {
            background: #f7fafc;
            border-color: #cbd5e0;
            color: #2d3748;
        }
        
        .registration-cta {
            position: relative;
            z-index: 2;
        }
        
        .registration-cta .cta-card {
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }
        
        .registration-cta .cta-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .registration-cta .cta-description {
            font-size: 1rem;
            margin-bottom: 0;
        }
        
        .registration-cta .btn {
            border-radius: 12px;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
        }
        
        .registration-cta .btn-success {
            background: #25d366;
            border-color: #25d366;
        }
        
        .registration-cta .btn-success:hover {
            background: #128c7e;
            border-color: #128c7e;
            transform: translateY(-2px);
        }
        
        @media (max-width: 768px) {
            .registration-card {
                padding: 1.5rem;
            }
            
            .registration-title {
                font-size: 1.25rem;
            }
            
            .registration-cta .cta-card {
                padding: 1.5rem;
            }
            
            .registration-cta .cta-title {
                font-size: 1.25rem;
            }
            
            .registration-cta .btn {
                width: 100%;
                margin-bottom: 0.5rem;
            }
        }
        
        /* Gate Scanner Styles */
        .bg-orange {
            background: linear-gradient(135deg, #fd7e14, #e8711c) !important;
        }
        
        .btn-gate-scanner {
            background: linear-gradient(135deg, #fd7e14, #e8711c);
            color: white !important;
            border: 1px solid #fd7e14;
            font-weight: 500;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .btn-gate-scanner::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-gate-scanner:hover::before {
            left: 100%;
        }
        
        .btn-gate-scanner:hover {
            background: linear-gradient(135deg, #e8711c, #dc6610);
            border-color: #e8711c;
            transform: translateY(-2px);
            box-shadow: 0 0.25rem 0.5rem rgba(232, 113, 28, 0.4);
            color: white !important;
        }
        
        .gate-scanner-card {
            background: linear-gradient(135deg, rgba(253, 126, 20, 0.05), rgba(232, 113, 28, 0.05));
            border: 1px solid rgba(253, 126, 20, 0.2);
            position: relative;
            overflow: hidden;
        }
        
        .gate-scanner-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(253, 126, 20, 0.1), transparent);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .gate-scanner-card:hover::before {
            opacity: 1;
        }
        
        .gate-scanner-card:hover {
            background: linear-gradient(135deg, rgba(253, 126, 20, 0.1), rgba(232, 113, 28, 0.1));
            border-color: rgba(253, 126, 20, 0.4);
            box-shadow: 0 0.5rem 1rem rgba(253, 126, 20, 0.2);
            transform: translateY(-5px);
        }
        
        .gate-scanner-card .feature-icon {
            box-shadow: 0 0.25rem 0.5rem rgba(253, 126, 20, 0.3);
        }
        
        .feature-action {
            padding-top: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top navbar-public">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('homepage') }}">
                @if(file_exists(public_path('storage/logo.png')))
                    <img src="{{ asset('storage/logo.png') }}" alt="Logo" height="40" class="me-2">
                @endif
                <span class="fw-bold text-primary">{{ config('app.name') }}</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('homepage') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('homepage') }}#lembaga">Lembaga</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('homepage') }}#pendaftaran">Pendaftaran</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('homepage') }}#kontak">Kontak</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn-gate-scanner-nav ms-2 px-3" href="/unified-gate/scanner">
                            <i class="bx bx-qr me-1"></i>🚪 Gate Scanner
                        </a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="nav-link btn btn-outline-danger ms-2 px-3" style="border:none; background:none;">
                                    <i class="bx bx-log-out me-1"></i>Logout
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link btn btn-outline-primary ms-2" href="{{ route('login') }}">
                                <i class="bx bx-user me-1"></i>Portal Login
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main style="margin-top: 76px;">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer-public">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5 class="text-white mb-3">{{ config('app.name') }}</h5>
                    <p class="text-light mb-2">
                        {{ config('app.alamat', 'Alamat belum diatur') }}
                    </p>
                    @if(config('app.telepon'))
                        <p class="text-light mb-2">
                            <i class="bx bx-phone me-2"></i>{{ config('app.telepon') }}
                        </p>
                    @endif
                    @if(config('app.email'))
                        <p class="text-light mb-2">
                            <i class="bx bx-envelope me-2"></i>{{ config('app.email') }}
                        </p>
                    @endif
                </div>
                
                <div class="col-lg-4 mb-4">
                    <h5 class="text-white mb-3">Informasi</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('homepage') }}" class="text-light text-decoration-none">Beranda</a></li>
                        <li><a href="{{ route('homepage') }}#lembaga" class="text-light text-decoration-none">Profil Lembaga</a></li>
                        <li><a href="{{ route('homepage') }}#kontak" class="text-light text-decoration-none">Kontak</a></li>
                    </ul>
                    
                    <h6 class="text-white mb-2 mt-3">Akses Login</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('login', ['role' => 'superadmin']) }}" class="text-light text-decoration-none small"><i class="bx bx-crown me-1"></i>Super Admin</a></li>
                        <li><a href="{{ route('login') }}" class="text-light text-decoration-none small"><i class="bx bx-user me-1"></i>Portal Login</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-4 mb-4">
                    <h5 class="text-white mb-3">Sosial Media</h5>
                    <div class="d-flex">
                        @if(config('app.website'))
                            <a href="{{ config('app.website') }}" class="text-light me-3" target="_blank">
                                <i class="bx bx-globe" style="font-size: 1.5rem;"></i>
                            </a>
                        @endif
                        <a href="#" class="text-light me-3">
                            <i class="bx bxl-facebook" style="font-size: 1.5rem;"></i>
                        </a>
                        <a href="#" class="text-light me-3">
                            <i class="bx bxl-instagram" style="font-size: 1.5rem;"></i>
                        </a>
                        <a href="#" class="text-light">
                            <i class="bx bxl-youtube" style="font-size: 1.5rem;"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <hr class="my-4" style="border-color: #34495e;">
            
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="text-light mb-0">
                        &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="text-light mb-0">
                        @if(config('app.tahun_berdiri'))
                            Berdiri sejak {{ config('app.tahun_berdiri') }}
                        @endif
                        @if(config('app.akreditasi'))
                            | Akreditasi {{ config('app.akreditasi') }}
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Core JS -->
    <script src="{{ asset('sneat/assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('sneat/assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('sneat/assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('sneat/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    
    <!-- Main JS -->
    {{-- <script src="{{ asset('sneat/assets/js/main.js') }}"></script> --}}
    
    @stack('scripts')
    
    <!-- Custom Public Scripts -->
    <script>
        // Smooth scrolling for anchor links, skip href="#" and invalid selectors
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                // Skip if href is '#' or empty or not a valid selector
                if (!href || href === '#' || href.length < 2) return;
                try {
                    const target = document.querySelector(href);
                    if (target) {
                        e.preventDefault();
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                } catch (err) {
                    // Invalid selector, do nothing
                }
            });
        });
        
        // Navbar background on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar-public');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(255, 255, 255, 0.98)';
            } else {
                navbar.style.background = 'rgba(255, 255, 255, 0.95)';
            }
        });
        
        // Login dropdown enhancement
        document.addEventListener('DOMContentLoaded', function() {
            const loginDropdown = document.getElementById('loginDropdown');
            const dropdownMenu = document.querySelector('.login-dropdown');
            
            if (loginDropdown && dropdownMenu) {
                // Add animation classes
                loginDropdown.addEventListener('show.bs.dropdown', function() {
                    dropdownMenu.style.opacity = '0';
                    dropdownMenu.style.transform = 'translateY(-10px)';
                    setTimeout(() => {
                        dropdownMenu.style.transition = 'all 0.3s ease';
                        dropdownMenu.style.opacity = '1';
                        dropdownMenu.style.transform = 'translateY(0)';
                    }, 10);
                });
                
                // Add hover effects for dropdown items
                const dropdownItems = dropdownMenu.querySelectorAll('.dropdown-item');
                dropdownItems.forEach(item => {
                    item.addEventListener('mouseenter', function() {
                        const icon = this.querySelector('.login-icon');
                        if (icon) {
                            icon.style.transform = 'scale(1.1)';
                            icon.style.transition = 'transform 0.3s ease';
                        }
                    });
                    
                    item.addEventListener('mouseleave', function() {
                        const icon = this.querySelector('.login-icon');
                        if (icon) {
                            icon.style.transform = 'scale(1)';
                        }
                    });
                });
                
                // Store selected login type for analytics (optional)
                // (smooth scroll event listener sudah ada di luar DOMContentLoaded, tidak perlu duplikasi di sini)
            }
        });
    </script>
</body>
</html>
