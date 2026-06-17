<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand" href="{{ route('dashboard') }}">ERP</a>

        <!-- Hamburger Menü Butonu -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menü Linkleri -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <!-- ADMIN MENÜSÜ -->
                @if(auth()->user()?->role === 'admin')
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">Admin Paneli</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('users.index') }}">Kullanıcılar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.translators') }}">Çevirmenler</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('projects.index') }}">Dosyalar</a>
                    </li>
                    
                    <!-- MOLLALAR -->
                    <li class="nav-item">
                        <a class="nav-link text-white" data-bs-toggle="collapse" href="#breaksCollapse" role="button">
                            Mollalar <i class="bi bi-chevron-down"></i>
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
                    
                    <!-- RAPORLAR -->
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
                    
                    <!-- AYARLAR -->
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

                <!-- SUPERADMIN MENÜSÜ -->
                @if(auth()->user()?->role === 'superadmin')
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('bayiler.index') }}">Bayiler</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('users.index') }}">Kullanıcılar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('projects.index') }}">Dosyalar</a>
                    </li>
                @endif
            </ul>
            
            <!-- SAĞ MENÜ (Kullanıcı Bilgileri) -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <span class="navbar-text text-white me-3">
                        {{ auth()->user()->email }}
                    </span>
                </li>
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-outline-light btn-sm">Çıkış</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>