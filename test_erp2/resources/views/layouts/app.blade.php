<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kullanıcı Yönetimi</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    {{-- Bootstrap Icons (menü ikonu için) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'ERP') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Vite (Alpine.js için) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])



{{-- ÜST NAVBAR (sadece logo ve menü butonu) --}}
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        {{-- SOL MENÜ BUTONU --}}
        <button class="btn btn-dark" type="button" data-bs-toggle="offcanvas" data-bs-target="#solMenu">
            <i class="bi bi-list fs-3"></i> {{-- hamburger ikonu --}}
        </button>
        

        
        {{-- ORTA LOGO --}}
        <a class="navbar-brand mx-auto" href="#">ERP Panel</a>
        
        {{-- SAĞ KULLANICI --}}
        <div class="dropdown">
            <button class="btn btn-dark dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle"></i> {{ auth()->user()->email }}
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="dropdown-item" type="submit">Çıkış</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

{{-- SOL OFFCANVAS MENÜ (soldan açılan) --}}
<div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="solMenu">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title text-white">ERP Menü</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-0">
        <ul class="nav nav-pills flex-column">
            @php $role = strtolower(auth()->user()->role); @endphp

            {{-- SUPERADMIN MENÜSÜ --}}
            @if($role === 'superadmin')
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('bayiler.index') }}">
                        <i class="bi bi-building me-2"></i> Bayiler
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('bayiler.create') }}">
                        <i class="bi bi-plus-circle me-2"></i> Bayi Ekle
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('users.index') }}">
                        <i class="bi bi-people me-2"></i> Kullanıcılar
                    </a>
                </li>
            @endif

            {{-- ADMIN MENÜSÜ --}}
            @if($role === 'admin')
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-speedometer2 me-2"></i> Admin Paneli
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('users.index') }}">
                        <i class="bi bi-people me-2"></i> Kullanıcılar
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('admin.translators') }}">
                        <i class="bi bi-translate me-2"></i> Çevirmenler
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('projects.index') }}">
                        <i class="bi bi-files me-2"></i> Dosyalar
                    </a>
                </li>
          <!-- MOLALAR - Collapse (tıklayınca açılır) -->
                    <li class="nav-item">
                        <a class="nav-link text-white" data-bs-toggle="collapse" href="#breaksCollapse" role="button">
                            Molalar <i class="bi bi-chevron-down"></i>
                        </a>
                        <div class="collapse" id="breaksCollapse">
                            <ul class="nav flex-column ms-3">
                                <li class="nav-item">
                                    <a class="nav-link text-white-50 small" href="{{ route('admin.breaks.settings') }}">Mola Ayarları</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-white-50 small" href="{{ route('admin.breaks.status') }}">Mola Durumları</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                  <!-- RAPORLAR - Collapse -->
                    <li class="nav-item">
                        <a class="nav-link text-white" data-bs-toggle="collapse" href="#reportsCollapse" role="button">
                            Raporlar <i class="bi bi-chevron-down"></i>
                        </a>
                        <div class="collapse" id="reportsCollapse">
                            <ul class="nav flex-column ms-3">
                                <li class="nav-item">
                                    <a class="nav-link text-white-50 small" href="{{ route('admin.reports.system') }}">Sistem Raporları</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-white-50 small" href="{{ route('admin.reports.break') }}">Mola Raporları</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-white-50 small" href="{{ route('admin.reports.file') }}">Dosya Raporları</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <!-- AYARLAR - Collapse -->
                    <li class="nav-item">
                        <a class="nav-link text-white" data-bs-toggle="collapse" href="#settingsCollapse" role="button">
                            Ayarlar <i class="bi bi-chevron-down"></i>
                        </a>
                        <div class="collapse" id="settingsCollapse">
                            <ul class="nav flex-column ms-3">
                                <li class="nav-item">
                                    <a class="nav-link text-white-50 small" href="{{ route('admin.settings.user') }}">Kullanıcı Ayarları</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-white-50 small" href="{{ route('admin.settings.system') }}">Sistem Ayarları</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-white-50 small" href="{{ route('admin.settings.tariff') }}">Tarife Ayarları</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link text-white-50 small" href="{{ route('admin.settings.customer') }}">Müşteri Ayarları</a>
                                </li>
                            </ul>
                        </div>
                    </li>
               
            @endif

            {{-- DİĞER ROLLER --}}
            @if(in_array($role, ['staff', 'translator', 'editor']))
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('dashboard') }}">
                        <i class="bi bi-house me-2"></i> Dashboard
                    </a>
                </li>
            @endif
        </ul>
    </div>
</div>

{{-- SAYFA İÇERİĞİ --}}
<div class="container-fluid mt-3">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>

