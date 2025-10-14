<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- CSRF Token - PENTING untuk form -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>Lab Ilmu Politik - @yield('title', 'Dashboard')</title>
    
    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    {{-- Icons --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #1e3a8a;
            --secondary-color: #3b82f6;
            --accent-color: #f59e0b;
            --dark-color: #0f172a;
            --light-color: #f8fafc;
            --text-color: #334155;
            --border-color: #e2e8f0;
        }

        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            color: var(--text-color);
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        }

        .navbar-custom {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(30, 58, 138, 0.1);
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
            font-size: 1.5rem;
            color: white !important;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .navbar-brand:hover {
            transform: translateY(-2px);
            color: var(--accent-color) !important;
        }

        .navbar-brand img {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transition: all 0.3s ease;
        }

        .navbar-brand:hover img {
            transform: scale(1.05);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            position: relative;
            transition: all 0.3s ease;
            margin: 0 8px;
            padding: 8px 16px !important;
            border-radius: 25px;
        }

        .nav-link:hover {
            color: white !important;
            background: rgba(255, 255, 255, 0.1);
            transform: translateY(-2px);
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 50%;
            background: var(--accent-color);
            transition: all 0.3s ease;
        }

        .nav-link:hover::after {
            width: 80%;
            left: 10%;
        }

        .btn-custom {
            background: linear-gradient(135deg, var(--accent-color) 0%, #f97316 100%);
            border: none;
            border-radius: 25px;
            padding: 8px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
        }

        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
        }

        .btn-outline-custom {
            border: 2px solid var(--accent-color);
            color: var(--accent-color);
            background: transparent;
            border-radius: 25px;
            padding: 6px 18px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-outline-custom:hover {
            background: var(--accent-color);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(245, 158, 11, 0.3);
        }

        .user-greeting {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 25px;
            padding: 8px 16px;
            color: white;
            font-weight: 500;
            backdrop-filter: blur(10px);
        }

        main {
            margin-top: 80px;
            min-height: calc(100vh - 160px);
        }

        .footer-custom {
            background: linear-gradient(135deg, var(--dark-color) 0%, #1e293b 100%);
            color: white;
            padding: 40px 0 20px;
            margin-top: auto;
            position: relative;
            overflow: hidden;
        }

        .footer-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--accent-color), transparent);
        }

        .footer-content {
            text-align: center;
        }

        .footer-logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 600;
            color: white;
            margin-bottom: 15px;
        }

        .footer-description {
            color: #94a3b8;
            margin-bottom: 20px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .social-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-radius: 50%;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            background: var(--accent-color);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
        }

        .navbar-toggler {
            border: none;
            padding: 4px 8px;
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.9%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='m4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        @media (max-width: 768px) {
            .nav-link {
                margin: 4px 0;
                text-align: center;
            }
            
            .navbar-nav {
                align-items: center;
            }
            
            .user-greeting {
                margin: 10px 0;
                text-align: center;
            }
        }

        /* Scroll Animation */
        .navbar-custom.scrolled {
            background: rgba(30, 58, 138, 0.95);
            backdrop-filter: blur(20px);
        }

        /* Loading Animation */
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
            animation: fadeInUp 0.6s ease-out;
        }

        /* Form Styles untuk login/register */
        .form-control {
            border-radius: 8px;
            padding: 12px 16px;
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(30, 58, 138, 0.1);
        }

        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .alert {
            border-radius: 12px;
            border: none;
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <div class="d-flex flex-column min-vh-100">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-custom position-fixed w-100 shadow-lg" style="z-index: 1030;">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center animate-fade-in-up" href="{{ route('home') }}">
                    <img src="{{ asset('images/OIP (1).jpeg') }}" alt="Logo" style="height: 45px; margin-right: 12px;">
                    <span>Lab Ilmu Politik</span>
                </a>
    
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
    
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto ms-4">
                        <li class="nav-item">
                            <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                                <i class="fas fa-home me-1"></i> Beranda
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('books.index') }}" class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}">
                                <i class="fas fa-book me-1"></i> Produk Ilmiah
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('opinions.index') }}" class="nav-link {{ request()->routeIs('opinions.*') ? 'active' : '' }}">
                                <i class="fas fa-comment me-1"></i> Opini
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('journals') }}" class="nav-link {{ request()->routeIs('journals') ? 'active' : '' }}">
                                <i class="fas fa-journal-whills me-1"></i> Jurnal
                            </a>
                        </li>
                    </ul>
    
                    <ul class="navbar-nav align-items-center">
                        @auth
                            <li class="nav-item d-flex align-items-center gap-3">
                                <span class="user-greeting">
                                    <i class="fas fa-user me-2"></i>
                                    Halo, {{ Auth::user()->name }}
                                    @if(Auth::user()->isAdmin())
                                        <span class="badge bg-warning text-dark ms-2">Admin</span>
                                    @endif
                                </span>
                                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-custom" onclick="return confirm('Yakin ingin logout?')">
                                        <i class="fas fa-sign-out-alt me-1"></i> Logout
                                    </button>
                                </form>
                            </li>
                        @else
                            <li class="nav-item me-2">
                                <a href="{{ route('login') }}" class="btn btn-outline-custom">
                                    <i class="fas fa-sign-in-alt me-1"></i> Login
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('register') }}" class="btn btn-custom">
                                    <i class="fas fa-user-plus me-1"></i> Register
                                </a>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>
    
        <!-- Konten -->
        <main class="flex-grow-1">
            <div class="container">
                <!-- Flash Messages --> 
                @if (session('success'))
                    <div class="container mt-3">
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="container mt-3">
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    
        <!-- Footer -->
        <footer class="footer-custom">
            <div class="container">
                <div class="footer-content">
                    <div class="footer-logo">
                        <i class="fas fa-university me-2"></i>
                        Lab Ilmu Politik
                    </div>
                    <p class="footer-description">
                        Pusat penelitian dan pengembangan ilmu politik yang berdedikasi untuk kemajuan 
                        pendidikan dan penelitian di bidang politik dan pemerintahan.
                    </p>
                    <div class="social-links">
                        <a href="#" class="social-link" title="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-link" title="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://www.instagram.com/prodiipol_uinam?igsh=MXZ2OGo3aTB0ZXV0Yw==    " class="social-link" title="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-link" title="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="social-link" title="YouTube">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                    <hr style="border-color: rgba(255, 255, 255, 0.1); margin: 20px 0;">
                    <small class="text-muted">
                        &copy; {{ date('Y') }} Lab Ilmu Politik - Universitas XYZ. 
                        <span class="text-warning">Semua hak dilindungi.</span>
                    </small>
                </div>
            </div>
        </footer>
    </div>

    <!-- Script Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom Scripts - FIXED VERSION -->
    <script>
        // Setup CSRF token for AJAX requests
        window.Laravel = {
            csrfToken: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        };

        // Setup CSRF for jQuery if used
        if (typeof $ !== 'undefined') {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': window.Laravel.csrfToken
                }
            });
        }

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar-custom');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // FIXED: Smooth scroll for anchor links - with proper exclusions
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                
                // Only handle internal anchor links, skip external or special links
                if (href === '#' || !href.startsWith('#') || href.includes('http')) {
                    return; // Let default behavior handle it
                }
                
                // IMPROVED: Skip reference links and external links
                if (this.classList.contains('reference-btn') || 
                    this.classList.contains('reference-link') || 
                    this.closest('.alert') || 
                    this.hasAttribute('target') ||
                    this.hasAttribute('data-url') ||
                    this.getAttribute('onclick')) {
                    return; // Let default behavior handle it
                }
                
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // FIXED: Form submission with loading state - with exclusions
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                // Skip if form contains reference buttons
                if (this.querySelector('.reference-btn')) {
                    return;
                }
                
                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn && !submitBtn.disabled) {
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Loading...';
                    submitBtn.disabled = true;
                    
                    // Re-enable if form submission fails (fallback)
                    setTimeout(() => {
                        if (submitBtn.disabled) {
                            submitBtn.innerHTML = originalText;
                            submitBtn.disabled = false;
                        }
                    }, 5000);
                }
            });
        });

        // REMOVED: Problematic external link protection
        // The previous code was interfering with reference buttons

        // IMPROVED: Only protect specific navigation links
        document.querySelectorAll('.navbar a, .nav-link').forEach(link => {
            link.addEventListener('click', function(e) {
                // Only handle navbar navigation
                if (this.href.includes('http') && !this.href.includes(window.location.hostname)) {
                    e.stopPropagation();
                }
            });
        });

        // Add animation to elements when they come into view
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in-up');
                }
            });
        }, observerOptions);

        // Observe elements
        document.querySelectorAll('.animate-on-scroll').forEach(el => {
            observer.observe(el);
        });

        // Auto-hide alerts after 5 seconds
        setTimeout(() => {
        document.querySelectorAll('.alert').forEach(alert => {
            // Skip reference sections and permanent alerts
            if (alert.id === 'reference-section' || 
                alert.classList.contains('alert-secondary') ||
                alert.hasAttribute('data-permanent') ||
                alert.querySelector('.reference-btn')) {
                return; // Don't auto-hide these
            }
            
            // Only auto-hide flash messages (success/error)
            if (alert.classList.contains('alert-success') || 
                alert.classList.contains('alert-danger') ||
                alert.classList.contains('alert-warning') ||
                alert.classList.contains('alert-info')) {
                try {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                } catch (e) {
                    // Fallback if bootstrap alert fails
                    alert.style.display = 'none';
                }
            }
        });
    }, 5000);
    </script>

    @stack('scripts')
</body>
</html>