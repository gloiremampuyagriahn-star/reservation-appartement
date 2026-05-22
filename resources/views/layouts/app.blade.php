<!DOCTYPE html>
<html lang="fr">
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
        .btn-primary { border-radius: 50px; padding: 10px 28px; font-weight: 600; transition: all 0.3s; box-shadow: 0 4px 15px rgba(13, 110, 253, 0.2); }
        .btn-primary:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(13, 110, 253, 0.3); }
        .section-padding { padding: 100px 0; }
        .footer { background: #1a1c1e; color: #fff; padding: 80px 0 30px; }
        .footer h5 { font-weight: 700; margin-bottom: 25px; }
        .footer-link { color: #adb5bd; text-decoration: none; transition: 0.3s; display: block; margin-bottom: 10px; }
        .footer-link:hover { color: #fff; padding-left: 5px; }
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
                    <li class="nav-item"><a class="nav-link px-3" href="/">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="/apartments">Appartements</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="/about">À propos</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="/contact">Contact</a></li>
                    <li class="nav-item ms-lg-4"><a class="btn btn-primary px-4 shadow-sm" href="/login">Connexion</a></li>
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
                    <p class="text-light opacity-75 fs-6">Votre partenaire de confiance pour des séjours d'exception dans les plus beaux appartements du monde.</p>
                </div>
                <div class="col-md-2 offset-md-1">
                    <h5 class="text-white">Navigation</h5>
                    <a href="/" class="footer-link">Accueil</a>
                    <a href="/apartments" class="footer-link">Nos Biens</a>
                    <a href="/contact" class="footer-link">Contact</a>
                </div>
                <div class="col-md-4 text-md-end">
                    <h5 class="text-white">Suivez l'Excellence</h5>
                    <p class="fw-bold text-white mb-3" style="letter-spacing: 0.5px;">Rejoignez-nous sur nos réseaux sociaux.</p>
                    <div class="d-flex justify-content-md-end gap-3 mt-3">
                        <a href="#" class="text-white fs-4"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white fs-4"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-white fs-4"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
            </div>
            <hr class="mt-5 mb-4 border-secondary opacity-25">
            <div class="text-center text-light opacity-50 small">
                © 2026 <strong>andros</strong> - Tous droits réservés.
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
