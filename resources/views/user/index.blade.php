<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Virtual Room Tour</title>
    
    <!-- External Dependencies -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/pannellum/2.5.6/pannellum.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        /* CSS Custom Properties */
        :root {
            --primary: #E6EAAE;
            --primary-dark: #D4D993;
            --primary-darker: #BCC178;
            --secondary: #A8B86B;
            --accent: #7A8F5E;
            --success: #6B8F51;
            --warning: #E6C86B;
            --error: #D97A6B;
            
            --neutral-50: #fefefe;
            --neutral-100: #f8f9f4;
            --neutral-200: #f0f2e8;
            --neutral-300: #e6eadc;
            --neutral-400: #b8bca8;
            --neutral-500: #8a8e7a;
            --neutral-600: #6e724c;
            --neutral-700: #525640;
            --neutral-800: #3a3d34;
            --neutral-900: #2a2d28;
            
            --gradient-primary: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            --gradient-secondary: linear-gradient(135deg, var(--accent) 0%, var(--primary-dark) 100%);
            --gradient-accent: linear-gradient(135deg, var(--warning) 0%, var(--primary) 100%);
            
            --shadow-sm: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px -1px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            --shadow-2xl: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            
            --radius-sm: 0.375rem;
            --radius: 0.5rem;
            --radius-lg: 0.75rem;
            --radius-xl: 1rem;
            --radius-2xl: 1.5rem;
            --radius-full: 9999px;
            
            --font-sans: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            
            --transition-fast: 150ms cubic-bezier(0.4, 0, 0.2, 1);
            --transition-normal: 300ms cubic-bezier(0.4, 0, 0.2, 1);
            --transition-slow: 500ms cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        /* Global Styles */
        * {
            box-sizing: border-box;
        }
        
        body {
            font-family: var(--font-sans);
            line-height: 1.6;
            color: var(--neutral-900);
            background: linear-gradient(135deg, var(--neutral-50) 0%, #f4f6eb 30%, var(--neutral-100) 70%, #eef2d8 100%);
            min-height: 100vh;
            margin: 0;
            padding: 0;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        /* Hero Section */
        .hero {
            background: var(--gradient-primary);
            padding: 5rem 0 8rem;
            position: relative;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='60' viewBox='0 0 60 60'%3E%3Cg fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.15' fill-rule='nonzero'%3E%3Ccircle cx='30' cy='30' r='2'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
            text-align: center;
            color: white;
        }
        
        .hero-title {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 800;
            margin-bottom: 1.5rem;
            line-height: 1.1;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.25);
        }
        
        .hero-subtitle {
            font-size: clamp(1.125rem, 2vw, 1.375rem);
            font-weight: 300;
            opacity: 0.95;
            max-width: 42rem;
            margin: 0 auto;
        }
        
        /* Main Content */
        .main-content {
            margin-top: -4rem;
            position: relative;
            z-index: 2;
        }
        
        /* Room Cards */
        .room-card {
            background: white;
            border-radius: var(--radius-2xl);
            box-shadow: var(--shadow-lg);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all var(--transition-normal);
            height: 100%;
            overflow: hidden;
            backdrop-filter: blur(20px);
        }
        
        .room-card:hover {
            transform: translateY(-8px) scale(1.01);
            box-shadow: var(--shadow-2xl);
        }
        
        .room-cover {
            width: 100%;
            height: 16rem;
            object-fit: cover;
            cursor: pointer;
            transition: transform var(--transition-normal);
            position: relative;
        }
        
        .room-card:hover .room-cover {
            transform: scale(1.03);
        }
        
        .cover-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(230, 234, 174, 0.15) 0%, rgba(168, 184, 107, 0.2) 100%);
            opacity: 0;
            transition: opacity var(--transition-normal);
        }
        
        .room-card:hover .cover-overlay {
            opacity: 1;
        }
        
        .tour-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: var(--gradient-accent);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: var(--radius-full);
            font-size: 0.75rem;
            font-weight: 600;
            opacity: 0;
            transform: translateY(-0.5rem);
            transition: all var(--transition-normal);
            box-shadow: var(--shadow-lg);
            backdrop-filter: blur(10px);
        }
        
        .room-card:hover .tour-badge {
            opacity: 1;
            transform: translateY(0);
        }
        
        .card-content {
            padding: 2rem;
        }
        
        .room-title {
            font-size: 1.375rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
            color: var(--neutral-900);
            line-height: 1.3;
        }
        
        .room-description {
            color: var(--neutral-600);
            font-size: 0.9375rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
        }
        
        .room-meta {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
            font-size: 0.8125rem;
            color: var(--neutral-500);
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.375rem;
        }
        
        .meta-icon {
            color: var(--primary);
            font-size: 0.875rem;
        }
        
        .tour-btn {
            width: 100%;
            background: var(--gradient-primary);
            border: none;
            color: white;
            padding: 0.875rem 1.5rem;
            border-radius: var(--radius-xl);
            font-weight: 600;
            font-size: 0.9375rem;
            cursor: pointer;
            transition: all var(--transition-normal);
            box-shadow: var(--shadow-md);
            position: relative;
            overflow: hidden;
        }
        
        .tour-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left var(--transition-slow);
        }
        
        .tour-btn:hover::before {
            left: 100%;
        }
        
        .tour-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-xl);
        }
        
        .tour-btn:active {
            transform: translateY(0);
        }
        
        /* Empty State */
        .empty-state {
            background: white;
            border-radius: var(--radius-2xl);
            padding: 4rem 2rem;
            text-align: center;
            box-shadow: var(--shadow-lg);
        }
        
        .empty-icon {
            font-size: 4rem;
            color: var(--neutral-300);
            margin-bottom: 1.5rem;
        }
        
        .empty-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--neutral-700);
            margin-bottom: 0.75rem;
        }
        
        .empty-description {
            color: var(--neutral-500);
            font-size: 1rem;
        }
        
        /* Modal Styles */
        .tour-modal .modal-dialog {
            max-width: 95vw;
            width: 95vw;
            height: 95vh;
            margin: 2.5vh auto;
        }
        
        .tour-modal .modal-content {
            height: 100%;
            border: none;
            border-radius: var(--radius-2xl);
            background: var(--neutral-900);
            box-shadow: var(--shadow-2xl);
            overflow: hidden;
        }
        
        .modal-header {
            background: var(--gradient-primary);
            color: white;
            border: none;
            padding: 1.5rem 2rem;
            position: relative;
        }
        
        .modal-title {
            font-weight: 700;
            font-size: 1.375rem;
            margin: 0;
        }
        
        .btn-close {
            position: absolute;
            top: 1.5rem;
            right: 2rem;
            width: 2.5rem;
            height: 2.5rem;
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: var(--radius-full);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all var(--transition-fast);
            opacity: 1;
            margin: 0;
            padding: 0;
        }
        
        .btn-close::before {
            content: '✕';
            color: white;
            font-size: 1.125rem;
            font-weight: 400;
            line-height: 1;
        }
        
        .btn-close:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.05);
        }
        
        .modal-body {
            padding: 0;
            height: calc(100% - 5rem);
            position: relative;
        }
        
        #panorama {
            width: 100%;
            height: 100%;
        }
        
        /* Tour Controls */
        .tour-controls {
            position: absolute;
            top: 1.5rem;
            left: 1.5rem;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }
        
        .control-btn {
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            padding: 0.75rem 1rem;
            border-radius: var(--radius-xl);
            font-size: 0.8125rem;
            font-weight: 500;
            cursor: pointer;
            transition: all var(--transition-normal);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            min-width: 8rem;
            white-space: nowrap;
        }
        
        .control-btn:hover {
            background: rgba(168, 184, 107, 0.9);
            transform: translateY(-1px);
            box-shadow: var(--shadow-lg);
        }
        
        .control-icon {
            font-size: 0.875rem;
        }
        
        /* Pagination */
        .pagination {
            justify-content: center;
            margin-top: 4rem;
        }
        
        .page-link {
            color: var(--primary);
            border: 2px solid transparent;
            border-radius: var(--radius-xl);
            margin: 0 0.25rem;
            padding: 0.75rem 1rem;
            font-weight: 600;
            transition: all var(--transition-normal);
            background: white;
            box-shadow: var(--shadow-sm);
        }
        
        .page-link:hover {
            background: var(--gradient-primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }
        
        .page-item.active .page-link {
            background: var(--gradient-primary);
            color: white;
            box-shadow: var(--shadow-md);
        }
        
        /* Animations */
        .fade-in {
            animation: fadeIn 0.6s cubic-bezier(0.4, 0, 0.2, 1) both;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(1rem);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .hero {
                padding: 3rem 0 6rem;
            }
            
            .main-content {
                margin-top: -3rem;
            }
            
            .room-cover {
                height: 12rem;
            }
            
            .card-content {
                padding: 1.5rem;
            }
            
            .tour-controls {
                top: 1rem;
                left: 1rem;
                gap: 0.5rem;
            }
            
            .control-btn {
                padding: 0.625rem 0.875rem;
                font-size: 0.75rem;
                min-width: 7rem;
            }
            
            .tour-modal .modal-dialog {
                width: 100vw;
                height: 100vh;
                margin: 0;
                max-width: 100vw;
            }
            
            .tour-modal .modal-content {
                border-radius: 0;
            }
            
            .modal-header {
                padding: 1rem 1.5rem;
            }
            
            .btn-close {
                top: 1rem;
                right: 1.5rem;
            }
        }
        
        @media (max-width: 480px) {
            .room-meta {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
        }
        
        /* Footer Styles */
        .footer {
            background: linear-gradient(135deg, var(--neutral-900) 0%, var(--neutral-800) 30%, #3a3d34 70%, #2a2d28 100%);
            color: var(--neutral-100);
            padding: 4rem 0 2rem;
            margin-top: 6rem;
            position: relative;
            overflow: hidden;
        }
        
        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'%3E%3Cg fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03' fill-rule='nonzero'%3E%3Cpath d='M20 20c0-5.5-4.5-10-10-10s-10 4.5-10 10 4.5 10 10 10 10-4.5 10-10zM0 20c0-11 9-20 20-20s20 9 20 20-9 20-20 20S0 31 0 20z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        
        .footer-content {
            position: relative;
            z-index: 1;
        }
        
        .footer-brand {
            margin-bottom: 3rem;
        }
        
        .footer-logo {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
            text-decoration: none;
            color: white;
        }
        
        .footer-logo:hover {
            color: var(--primary);
            transition: color var(--transition-normal);
        }
        
        .logo-icon {
            width: 3rem;
            height: 3rem;
            background: var(--gradient-primary);
            border-radius: var(--radius-xl);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: var(--shadow-lg);
        }
        
        .logo-text {
            font-size: 1.5rem;
            font-weight: 800;
            margin: 0;
        }
        
        .footer-tagline {
            font-size: 1.125rem;
            color: var(--neutral-300);
            margin: 0;
            max-width: 24rem;
            line-height: 1.6;
        }
        
        .footer-section {
            margin-bottom: 2rem;
        }
        
        .footer-title {
            font-size: 1.125rem;
            font-weight: 700;
            color: white;
            margin-bottom: 1.5rem;
            position: relative;
        }
        
        .footer-title::after {
            content: '';
            position: absolute;
            bottom: -0.5rem;
            left: 0;
            width: 2rem;
            height: 2px;
            background: var(--gradient-primary);
            border-radius: var(--radius-full);
        }
        
        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .footer-links li {
            margin-bottom: 0.75rem;
        }
        
        .footer-link {
            color: var(--neutral-300);
            text-decoration: none;
            font-size: 0.9375rem;
            transition: all var(--transition-fast);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .footer-link:hover {
            color: var(--accent);
            transform: translateX(0.25rem);
        }
        
        .footer-link i {
            font-size: 0.875rem;
            width: 1rem;
        }
        
        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }
        
        .social-link {
            width: 2.5rem;
            height: 2.5rem;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: var(--radius-xl);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--neutral-300);
            text-decoration: none;
            transition: all var(--transition-normal);
            font-size: 1.125rem;
        }
        
        .social-link:hover {
            background: var(--gradient-primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }
        
        .footer-stats {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: var(--radius-2xl);
            padding: 2rem;
            margin: 3rem 0;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 2rem;
            text-align: center;
        }
        
        .stat-item {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 800;
            background: var(--gradient-accent);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
        }
        
        .stat-label {
            font-size: 0.875rem;
            color: var(--neutral-400);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 2rem;
            margin-top: 3rem;
        }
        
        .footer-bottom-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .footer-copyright {
            color: var(--neutral-400);
            font-size: 0.875rem;
            margin: 0;
        }
        
        .footer-legal {
            display: flex;
            gap: 2rem;
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .footer-legal a {
            color: var(--neutral-400);
            text-decoration: none;
            font-size: 0.875rem;
            transition: color var(--transition-fast);
        }
        
        .footer-legal a:hover {
            color: var(--accent);
        }
        
        .back-to-top {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 3.5rem;
            height: 3.5rem;
            background: var(--gradient-primary);
            color: white;
            border: none;
            border-radius: var(--radius-full);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: var(--shadow-xl);
            transition: all var(--transition-normal);
            opacity: 0;
            visibility: hidden;
            transform: translateY(1rem);
            z-index: 1000;
        }
        
        .back-to-top.visible {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        
        .back-to-top:hover {
            transform: translateY(-0.25rem);
            box-shadow: var(--shadow-2xl);
        }
        
        /* Footer Responsive */
        @media (max-width: 768px) {
            .footer {
                padding: 3rem 0 1.5rem;
                margin-top: 4rem;
            }
            
            .footer-brand {
                margin-bottom: 2rem;
                text-align: center;
            }
            
            .footer-stats {
                margin: 2rem 0;
                padding: 1.5rem;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 1.5rem;
            }
            
            .stat-number {
                font-size: 1.5rem;
            }
            
            .footer-bottom-content {
                flex-direction: column;
                text-align: center;
                gap: 1.5rem;
            }
            
            .footer-legal {
                justify-content: center;
                flex-wrap: wrap;
                gap: 1rem;
            }
            
            .back-to-top {
                bottom: 1rem;
                right: 1rem;
                width: 3rem;
                height: 3rem;
            }
        }
    </style>
</head>

<body>
    <!-- Hero Section -->
    <header class="hero">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Virtual Room Tours</h1>
                <p class="hero-subtitle">Immerse yourself in stunning 360° virtual reality experiences and explore beautiful spaces from anywhere</p>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container main-content py-5">
        <!-- Room Cards Grid -->
        <div class="row g-4 mb-5" id="roomsGrid">
            @forelse($data as $room)
            <div class="col-xl-4 col-md-6 fade-in" style="animation-delay: {{ $loop->index * 0.1 }}s;">
                <article class="card room-card">
                    <div class="position-relative">
                        <img src="{{ asset('storage/' . $room->image_cover) }}" 
                             class="room-cover" 
                             alt="{{ $room->title }}"
                             onclick="openTour({{ $room->id }}, '{{ $room->title }}', '{{ asset('storage/' . $room->image_detail) }}')">
                        
                        <div class="cover-overlay"></div>
                        
                        <div class="tour-badge">
                            <span>360° Tour</span>
                        </div>
                    </div>
                    
                    <div class="card-content">
                        <h2 class="room-title">{{ $room->title }}</h2>
                        <p class="room-description">Step into this beautifully designed space and explore every corner in stunning 360° detail</p>
                        
                        <div class="room-meta">
                            <div class="meta-item">
                                <i class="meta-icon fas fa-calendar-alt"></i>
                                <span>{{ $room->created_at->format('M d, Y') }}</span>
                            </div>
                            <div class="meta-item">
                                <i class="meta-icon fas fa-eye"></i>
                                <span>Interactive Tour</span>
                            </div>
                        </div>
                        
                        <button class="tour-btn" 
                                onclick="openTour({{ $room->id }}, '{{ $room->title }}', '{{ asset('storage/' . $room->image_detail) }}')">
                            <i class="fas fa-vr-cardboard me-2"></i>
                            Start Virtual Tour
                        </button>
                    </div>
                </article>
            </div>
            @empty
            <div class="col-12">
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <h3 class="empty-title">No virtual tours available yet</h3>
                    <p class="empty-description">Check back soon for amazing 360° room experiences!</p>
                </div>
            </div>
            @endforelse
        </div>
        
        <!-- Pagination -->
        @if($data->hasPages())
        <nav aria-label="Room tours pagination">
            <div class="d-flex justify-content-center">
                {{ $data->links() }}
            </div>
        </nav>
        @endif
    </main>
    
    
    
    <!-- Back to Top Button -->
    <button class="back-to-top" onclick="scrollToTop()" aria-label="Back to top">
        <i class="fas fa-chevron-up"></i>
    </button>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
        <div class="footer-content">
            <!-- (Brand, Sejarah, Lokasi, Status, Legenda sections tetap sama) -->
    
            <!-- Links & Sources Section -->
            <div class="row mt-4">
            <div class="col-lg-12">
                <div class="footer-section">
                <h4 class="footer-title">Links & Sources</h4>
                <ul class="footer-links">
                    <li><a href="https://budaya-indonesia.org/Kraton-Ismahayana-Landak" target="_blank" class="footer-link"><i class="fas fa-globe"></i> Artikel tentang Keraton – Budaya-Indonesia.org</a></li>
                    <li><a href="https://en.wikipedia.org/wiki/Landak_Kingdom" target="_blank" class="footer-link"><i class="fas fa-book"></i> Kerajaan Landak – Wikipedia (EN)</a></li>
                    <li><a href="https://indonesiakaya.com/pustaka-indonesia/ekspedisi-pamalayu-cikal-bakal-kerajaan-ismahayana/" target="_blank" class="footer-link"><i class="fas fa-history"></i> Ekspedisi Pamalayu & Sejarah – Indonesiakaya</a></li>
                    <li><a href="https://www.suarakalbar.co.id/2022/04/keraton-ismahayana-landak-jadi-ikon-wisata-sejarah/" target="_blank" class="footer-link"><i class="fas fa-landmark"></i> Keraton Sebagai Ikon Wisata – Suara Kalbar</a></li>
                    <li><a href="https://www.google.com/maps/search/?api=1&query=Keraton+Ismahayana+Landak" target="_blank" class="footer-link"><i class="fas fa-map-marker-alt"></i> Lokasi – Google Maps</a></li>
                </ul>
                </div>
            </div>
            </div>
    
            <!-- Footer Bottom -->
            <div class="footer-bottom">
            <div class="footer-bottom-content">
                <p>© 2025 Virtual Tour Keraton Ismahayana Landak. All rights reserved.</p>
            </div>
            </div>
        </div>
        </div>
    </footer>
  
  
    

    
    <!-- Virtual Tour Modal -->
    <div class="modal fade tour-modal" id="tourModal" tabindex="-1" aria-labelledby="tourModalTitle" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title" id="tourModalTitle">Virtual Tour</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="tour-controls">
                        <button class="control-btn" onclick="resetView()" aria-label="Reset view">
                            <i class="control-icon fas fa-home"></i>
                            <span>Reset View</span>
                        </button>
                        <button class="control-btn" onclick="toggleAutoRotate()" aria-label="Toggle auto rotate">
                            <i class="control-icon fas fa-sync-alt"></i>
                            <span>Auto Rotate</span>
                        </button>
                        <button class="control-btn" onclick="toggleFullscreen()" aria-label="Toggle fullscreen">
                            <i class="control-icon fas fa-expand"></i>
                            <span>Fullscreen</span>
                        </button>
                    </div>
                    
                    <div id="panorama"></div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pannellum/2.5.6/pannellum.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
    
    <script>
        // Application State
        const AppState = {
            viewer: null,
            isAutoRotating: false,
            modal: null
        };
        
        // DOM Elements
        const Elements = {
            modal: document.getElementById('tourModal'),
            modalTitle: document.getElementById('tourModalTitle'),
            panorama: document.getElementById('panorama')
        };
        
        // Initialize Application
        document.addEventListener('DOMContentLoaded', function() {
            AppState.modal = new bootstrap.Modal(Elements.modal);
            initializeScrollAnimations();
            initializePaginationScrolling();
            initializeBackToTop();
        });
        
        // Back to Top Functionality
        function initializeBackToTop() {
            const backToTopButton = document.querySelector('.back-to-top');
            
            window.addEventListener('scroll', function() {
                if (window.pageYOffset > 300) {
                    backToTopButton.classList.add('visible');
                } else {
                    backToTopButton.classList.remove('visible');
                }
            });
        }
        
        function scrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }
        
        // Tour Management
        function openTour(roomId, title, imageUrl) {
            try {
                // Update modal title
                Elements.modalTitle.textContent = title;
                
                // Show modal
                AppState.modal.show();
                
                // Initialize panorama after modal is visible
                setTimeout(() => {
                    initializePanorama(imageUrl);
                }, 300);
                
            } catch (error) {
                console.error('Error opening tour:', error);
                showErrorMessage('Failed to open virtual tour. Please try again.');
            }
        }
        
        function initializePanorama(imageUrl) {
            try {
                // Cleanup existing viewer
                if (AppState.viewer) {
                    AppState.viewer.destroy();
                }
                
                // Create new panorama viewer
                AppState.viewer = pannellum.viewer('panorama', {
                    type: 'equirectangular',
                    panorama: imageUrl,
                    autoLoad: true,
                    autoRotate: -2,
                    showZoomCtrl: false,
                    showFullscreenCtrl: false,
                    showControls: true,
                    mouseZoom: true,
                    keyboardZoom: true,
                    draggable: true,
                    hotSpotDebug: false,
                    backgroundColor: [26, 32, 44],
                    hfov: 110,
                    pitch: 0,
                    yaw: 0,
                    onLoad: function() {
                        console.log('Panorama loaded successfully');
                        AppState.isAutoRotating = true;
                    },
                    onError: function(error) {
                        console.error('Panorama loading error:', error);
                        showErrorMessage('Error loading 360° image. Please check your connection and try again.');
                    }
                });
                
            } catch (error) {
                console.error('Error initializing panorama:', error);
                showErrorMessage('Failed to initialize panorama viewer.');
            }
        }
        
        // Tour Controls
        function resetView() {
            if (!AppState.viewer) return;
            
            try {
                AppState.viewer.setPitch(0);
                AppState.viewer.setYaw(0);
                AppState.viewer.setHfov(110);
            } catch (error) {
                console.error('Error resetting view:', error);
            }
        }
        
        function toggleAutoRotate() {
            if (!AppState.viewer) return;
            
            try {
                if (AppState.isAutoRotating) {
                    AppState.viewer.stopAutoRotate();
                    AppState.isAutoRotating = false;
                } else {
                    AppState.viewer.startAutoRotate(-2);
                    AppState.isAutoRotating = true;
                }
            } catch (error) {
                console.error('Error toggling auto rotate:', error);
            }
        }
        
        function toggleFullscreen() {
            if (!AppState.viewer) return;
            
            try {
                AppState.viewer.toggleFullscreen();
            } catch (error) {
                console.error('Error toggling fullscreen:', error);
            }
        }
        
        // Event Listeners
        Elements.modal.addEventListener('hidden.bs.modal', function() {
            cleanupPanorama();
        });
        
        window.addEventListener('resize', function() {
            if (AppState.viewer) {
                try {
                    AppState.viewer.resize();
                } catch (error) {
                    console.error('Error resizing panorama:', error);
                }
            }
        });
        
        // Utility Functions
        function cleanupPanorama() {
            if (AppState.viewer) {
                try {
                    AppState.viewer.destroy();
                    AppState.viewer = null;
                } catch (error) {
                    console.error('Error destroying panorama:', error);
                }
            }
            AppState.isAutoRotating = false;
        }
        
        function showErrorMessage(message) {
            // Create a simple error notification
            const errorDiv = document.createElement('div');
            errorDiv.className = 'alert alert-danger alert-dismissible fade show position-fixed';
            errorDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; max-width: 300px;';
            errorDiv.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `;
            
            document.body.appendChild(errorDiv);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                if (errorDiv.parentNode) {
                    errorDiv.remove();
                }
            }, 5000);
        }
        
        function initializeScrollAnimations() {
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('fade-in');
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);
            
            // Observe all room cards
            document.querySelectorAll('.room-card').forEach(card => {
                observer.observe(card);
            });
        }
        
        function initializePaginationScrolling() {
            const paginationLinks = document.querySelectorAll('.pagination a');
            paginationLinks.forEach(link => {
                link.addEventListener('click', function() {
                    setTimeout(() => {
                        window.scrollTo({
                            top: 0,
                            behavior: 'smooth'
                        });
                    }, 100);
                });
            });
        }
    </script>
</body>
</html>