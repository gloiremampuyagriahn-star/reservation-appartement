<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $site_name ?? 'ImmoResa' }} | Luxe & Confort</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root { --primary-color: #0d6efd; --luxury-gold: #c5a059; }
        body { font-family: 'Outfit', sans-serif; background-color: #fcfcfc; color: #2d3436; overflow-x: hidden; }
        .navbar { backdrop-filter: blur(15px); background: rgba(255, 255, 255, 0.8) !important; padding: 1.2rem 0; transition: all 0.4s; }
        .navbar.scrolled { padding: 0.8rem 0; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .navbar-brand { font-weight: 800; font-size: 1.8rem; letter-spacing: -1.5px; color: #1a1c1e !important; }
        .btn-primary { border-radius: 50px; padding: 10px 28px; font-weight: 600; transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); box-shadow: 0 4px 15px rgba(13, 110, 253, 0.2); position: relative; overflow: hidden; }
        .btn-primary::after { content: ''; position: absolute; top: 50%; left: 50%; width: 300%; height: 300%; background: rgba(255,255,255,0.1); transform: translate(-50%, -50%) scale(0); border-radius: 50%; transition: transform 0.6s; z-index: 1; }
        .btn-primary:hover::after { transform: translate(-50%, -50%) scale(1); }
        .btn-primary:hover { transform: translateY(-3px) scale(1.02); box-shadow: 0 10px 30px rgba(13, 110, 253, 0.4); }
        .nav-link { transition: all 0.3s ease; position: relative; }
        .nav-link::after { content: ''; position: absolute; width: 0; height: 2px; bottom: 0; left: 50%; background-color: var(--primary-color); transition: all 0.3s ease; transform: translateX(-50%); }
        .nav-link:hover::after { width: 80%; }
        .section-padding { padding: 100px 0; }
        .footer { background: #1a1c1e; color: #fff; padding: 80px 0 30px; }
        .footer h5 { font-weight: 700; margin-bottom: 25px; }
        .footer-link { color: #adb5bd; text-decoration: none; transition: all 0.3s ease; display: block; margin-bottom: 10px; position: relative; }
        .footer-link:hover { color: #fff; padding-left: 8px; text-shadow: 0 0 10px rgba(255,255,255,0.2); }
        /* Link animation */
        a { transition: all 0.3s ease; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light sticky-top" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand" href="/"><i class="fas fa-gem text-primary me-2"></i>{{ $site_name ?? 'ImmoResa' }}</a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto fw-semibold align-items-center">
                    <li class="nav-item"><a class="nav-link px-3" href="/">{{ __('messages.nav.home') }}</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="/apartments">{{ __('messages.nav.apartments') }}</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="/about">{{ __('messages.nav.about') }}</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="/contact">{{ __('messages.nav.contact') }}</a></li>
                    
                    <!-- Sélecteur de Langue -->
                    <li class="nav-item dropdown ms-lg-3 me-lg-2">
                        <a class="nav-link dropdown-toggle px-3 text-dark d-flex align-items-center" href="#" id="langDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-globe text-primary me-2"></i>
                            <span class="text-uppercase fw-bold">{{ app()->getLocale() }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow" aria-labelledby="langDropdown">
                            <li>
                                <a class="dropdown-item d-flex align-items-center {{ app()->getLocale() == 'fr' ? 'active' : '' }}" href="{{ route('lang.switch', 'fr') }}">
                                    <span class="me-2">🇫🇷</span> Français
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center {{ app()->getLocale() == 'en' ? 'active' : '' }}" href="{{ route('lang.switch', 'en') }}">
                                    <span class="me-2">🇬🇧</span> English
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- Gestion Connexion/Inscription -->
                    @guest
                        <li class="nav-item ms-lg-2"><a class="nav-link px-3" href="/login">{{ __('messages.nav.login') }}</a></li>
                        <li class="nav-item ms-lg-2"><a class="btn btn-primary px-4 shadow-sm" href="/register">{{ __('messages.nav.register') }}</a></li>
                    @else
                        <li class="nav-item dropdown ms-lg-3">
                            <a class="nav-link dropdown-toggle btn btn-primary text-white px-4 shadow-sm d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user me-2"></i>{{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow" aria-labelledby="userDropdown">
                                @if(Auth::user()->role === 'admin')
                                    <li><a class="dropdown-item" href="/admin/dashboard"><i class="fas fa-tachometer-alt me-2 text-primary"></i>{{ __('messages.nav.dashboard') }}</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger"><i class="fas fa-sign-out-alt me-2"></i>{{ __('messages.nav.logout') }}</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>
    <div style="min-height: 80vh;">
        @yield('content')
    </div>
    <footer class="footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-5">
                    <h5 class="text-primary fw-bold"><i class="fas fa-gem me-2"></i>{{ $site_name ?? 'andros' }}</h5>
                    <p class="text-light opacity-75 fs-6">{{ __('messages.footer.desc') }}</p>
                </div>
                <div class="col-md-2 offset-md-1">
                    <h5 class="text-white">{{ __('messages.footer.nav_title') }}</h5>
                    <a href="/" class="footer-link">{{ __('messages.nav.home') }}</a>
                    <a href="/apartments" class="footer-link">{{ __('messages.nav.apartments') }}</a>
                    <a href="/contact" class="footer-link">{{ __('messages.nav.contact') }}</a>
                </div>
                <div class="col-md-4 text-md-end">
                    <h5 class="text-white">{{ __('messages.footer.follow') }}</h5>
                    <p class="fw-bold text-white mb-3" style="letter-spacing: 0.5px;">{{ __('messages.footer.socials') }}</p>
                    <div class="d-flex justify-content-md-end gap-3 mt-3">
                        <a href="#" class="text-white fs-4"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white fs-4"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-white fs-4"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
            <hr class="mt-5 mb-4 border-secondary opacity-25">
            <div class="text-center text-light opacity-50 small">
                © 2026 <strong>{{ $site_name ?? 'andros' }}</strong> - {{ __('messages.footer.rights') }}
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });
        window.onscroll = function() {
            if (document.documentElement.scrollTop > 50) {
                document.getElementById('mainNavbar').classList.add('scrolled');
            } else {
                document.getElementById('mainNavbar').classList.remove('scrolled');
            }
        };
    </script>
</body>
</html>
