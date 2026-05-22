<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <title>{{ $site_name ?? 'ImmoResa' }} Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --sidebar-width: 260px; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; transition: background 0.3s; }
        .sidebar { 
            width: var(--sidebar-width); 
            background: linear-gradient(180deg, #1a1c1e 0%, #2b2d31 100%); 
            min-height: 100vh; 
            position: fixed; 
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .main-content { margin-left: var(--sidebar-width); flex: 1; min-height: 100vh; }
        
        /* Mobile Menu at Bottom */
        .mobile-bottom-nav { 
            position: fixed; 
            bottom: 0; 
            left: 0; 
            right: 0; 
            background: #fff; 
            display: none; 
            justify-content: space-around; 
            padding: 10px 0; 
            box-shadow: 0 -2px 10px rgba(0,0,0,0.1); 
            z-index: 1000;
        }
        .mobile-bottom-nav a { color: #6c757d; text-decoration: none; text-align: center; flex: 1; font-size: 0.8rem; }
        .mobile-bottom-nav a.active { color: #0d6efd; font-weight: bold; }
        .mobile-bottom-nav i { font-size: 1.2rem; display: block; margin-bottom: 2px; }

        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-content { margin-left: 0; padding-bottom: 80px !important; }
            .mobile-bottom-nav { display: flex; }
        }

        .nav-link { 
            color: #bdc1c6; 
            padding: 12px 20px; 
            border-radius: 8px; 
            margin: 4px 0; 
            transition: all 0.2s; 
            display: flex; 
            align-items: center;
        }
        .nav-link i { width: 25px; font-size: 1.1rem; }
        .nav-link:hover { background: rgba(255,255,255,0.1); color: #fff; transform: translateX(5px); }
        .nav-link.active { background: #0d6efd; color: #fff; box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3); }
        .card { border: none; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); border-radius: 12px; transition: transform 0.3s; }
        .card:hover { transform: translateY(-5px); }
        .badge-notification { position: absolute; right: 15px; }
        
        [data-bs-theme="dark"] .sidebar { background: #000; }
        [data-bs-theme="dark"] .card { background: #1a1c1e; color: #fff; }
        
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade { animation: fadeIn 0.4s ease-out; }
    </style>
</head>
<body class="bg-light">
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar p-3">
            <div class="d-flex align-items-center mb-4 ps-2">
                <i class="fas fa-building text-primary fs-3 me-2"></i>
                <h4 class="text-white mb-0 fw-bold">{{ $site_name ?? 'ImmoResa' }}<span class="text-primary text-xs small">Admin</span></h4>
            </div>
            
            <ul class="nav flex-column mt-4">
                <li class="nav-item mb-1">
                    <a class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}" href="/admin/dashboard">
                        <i class="fas fa-th-large me-2"></i> Tableau de Bord
                    </a>
                </li>
                <li class="nav-item mb-1">
                    <a class="nav-link {{ request()->is('admin/apartments*') ? 'active' : '' }}" href="/admin/apartments">
                        <i class="fas fa-home me-2"></i> Appartements
                    </a>
                </li>
                <li class="nav-item mb-1">
                    <a class="nav-link {{ request()->is('admin/reservations*') ? 'active' : '' }}" href="/admin/reservations">
                        <i class="fas fa-calendar-check me-2"></i> Réservations
                        @if($unread_count > 0)
                            <span class="badge bg-danger rounded-pill badge-notification">{{ $unread_count }}</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item mb-1">
                    <a class="nav-link {{ request()->is('admin/users*') ? 'active' : '' }}" href="/admin/users">
                        <i class="fas fa-users me-2"></i> Utilisateurs
                    </a>
                </li>
                <li class="nav-item mb-1">
                    <a class="nav-link {{ request()->is('admin/notifications*') ? 'active' : '' }}" href="/admin/notifications">
                        <i class="fas fa-bell me-2"></i> Notifications
                    </a>
                </li>
                <li class="nav-item mb-1 mt-4">
                    <a class="nav-link {{ request()->is('admin/settings*') ? 'active' : '' }}" href="/admin/settings">
                        <i class="fas fa-cog me-2"></i> Paramètres
                    </a>
                </li>
            </ul>
            
            <div class="mt-auto border-top border-secondary pt-3 mt-5">
                <button id="themeToggle" class="btn btn-outline-light w-100 mb-2 btn-sm">
                    <i class="fas fa-moon me-1"></i> Mode Sombre
                </button>
                <a href="/" class="btn btn-primary w-100 btn-sm">
                    <i class="fas fa-external-link-alt me-1"></i> Voir le site
                </a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="main-content p-4 p-md-5 animate-fade">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="/admin/dashboard" class="text-decoration-none text-muted">Admin</a></li>
                        <li class="breadcrumb-item active fw-bold" aria-current="page">{{ ucfirst(request()->segment(2)) }}</li>
                    </ol>
                </nav>
                <div class="dropdown">
                    <button class="btn btn-white border dropdown-toggle shadow-sm rounded-pill px-3" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle me-1"></i> Admin
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                        <li><a class="dropdown-item" href="/admin/settings"><i class="fas fa-user-cog me-2"></i>Profil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><form action="/logout" method="POST">@csrf<button class="dropdown-item text-danger"><i class="fas fa-sign-out-alt me-2"></i>Déconnexion</button></form></li>
                    </ul>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </div>
    </div>
    <!-- Mobile Bottom Navigation -->
    <div class="mobile-bottom-nav">
        <a href="/admin/dashboard" class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <i class="fas fa-th-large"></i>
            <span>Tableau</span>
        </a>
        <a href="/admin/apartments" class="{{ request()->is('admin/apartments*') ? 'active' : '' }}">
            <i class="fas fa-home"></i>
            <span>Apparts</span>
        </a>
        <a href="/admin/reservations" class="{{ request()->is('admin/reservations*') ? 'active' : '' }}">
            <i class="fas fa-calendar-check"></i>
            <span>Résas</span>
        </a>
        <a href="/admin/notifications" class="{{ request()->is('admin/notifications*') ? 'active' : '' }}">
            <i class="fas fa-bell"></i>
            <span>Notifs</span>
        </a>
        <a href="/admin/settings" class="{{ request()->is('admin/settings*') ? 'active' : '' }}">
            <i class="fas fa-cog"></i>
            <span>Params</span>
        </a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const themeToggle = document.getElementById('themeToggle');
        const html = document.documentElement;
        
        // Check saved theme
        if(localStorage.getItem('theme') === 'dark') {
            html.setAttribute('data-bs-theme', 'dark');
            themeToggle.innerHTML = '<i class="fas fa-sun me-1"></i> Mode Clair';
        }

        themeToggle.addEventListener('click', () => {
            if(html.getAttribute('data-bs-theme') === 'light') {
                html.setAttribute('data-bs-theme', 'dark');
                localStorage.setItem('theme', 'dark');
                themeToggle.innerHTML = '<i class="fas fa-sun me-1"></i> Mode Clair';
            } else {
                html.setAttribute('data-bs-theme', 'light');
                localStorage.setItem('theme', 'light');
                themeToggle.innerHTML = '<i class="fas fa-moon me-1"></i> Mode Sombre';
            }
        });
    </script>
</body>
</html>
