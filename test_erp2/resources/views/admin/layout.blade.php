<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Paneli') - ERP</title>
    
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
    <!-- Üst Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">ERP Admin</a>
            
            <div class="d-flex">
                <span class="navbar-text text-white me-3">
                    {{ auth()->user()->name }} ({{ auth()->user()->role }})
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-light btn-sm">Çıkış</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- SOL MENÜ (SADECE BURADA OLMALI) -->
            <div class="col-md-3 col-lg-2 bg-light p-0" style="min-height: 100vh;">
                <div class="p-3">
                    <h6 class="fw-bold mb-3">Admin Paneli</h6>
                    <ul class="nav flex-column">
                        <li class="nav-item mb-2">
                            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active bg-primary text-white' : 'text-dark' }}" 
                               href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-house-door me-2"></i>Anasayfa
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link {{ request()->routeIs('admin.reports.system') ? 'active bg-primary text-white' : 'text-dark' }}" 
                               href="{{ route('admin.reports.system') }}">
                                <i class="bi bi-graph-up me-2"></i>Sistem Raporları
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- SAĞ İÇERİK (BURADA SADECE İÇERİK OLMALI, MENÜ DEĞİL) -->
            <div class="col-md-9 col-lg-10 p-4">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>