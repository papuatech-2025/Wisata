<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Dashboard') - Wisata Wamena Admin</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Simple DataTables -->
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <!-- Font Awesome (optional, bisa dihapus jika tidak perlu) -->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js"></script>
    <!-- Custom Admin CSS -->
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    
    <style>
        /* Additional inline styles for better consistency */
        .navbar {
            padding: 0.8rem 1.5rem;
            background: linear-gradient(135deg, #1B5E20 0%, #2E7D32 100%) !important;
            border-bottom: 3px solid #FF8F00;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.4rem;
            color: white !important;
            display: flex;
            align-items: center;
        }
        
        .navbar-brand i {
            color: #FFB74D;
            font-size: 1.8rem;
            margin-right: 10px;
            transition: all 0.3s ease;
        }
        
        .navbar-brand:hover i {
            transform: rotate(10deg) scale(1.1);
        }
        
        .sidebar {
            background: linear-gradient(180deg, #1B5E20 0%, #2E7D32 100%) !important;
            border-right: 3px solid #FF8F00;
            transition: all 0.3s ease;
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8) !important;
            border-radius: 12px;
            padding: 0.8rem 1rem;
            margin: 3px 0;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .sidebar .nav-link:hover {
            background: rgba(255,255,255,0.15);
            color: white !important;
            transform: translateX(5px);
        }
        
        .sidebar .nav-link.active {
            background: linear-gradient(135deg, #FF8F00, #FFB74D);
            color: white !important;
            box-shadow: 0 5px 15px rgba(255,143,0,0.3);
        }
        
        .sidebar .nav-link i {
            margin-right: 10px;
            width: 22px;
            text-align: center;
            color: #FFB74D;
        }
        
        .sidebar .nav-link.active i {
            color: white;
        }
        
        .sidebar .collapse .nav-link {
            padding-left: 2.8rem;
            font-size: 0.9rem;
            background: rgba(0,0,0,0.1);
        }
        
        .sidebar hr {
            border-color: rgba(255,255,255,0.1);
            margin: 1.2rem 0;
        }
        
        .badge.bg-warning {
            background: linear-gradient(135deg, #FF8F00, #F57C00) !important;
            color: white;
        }
        
        /* Main content area */
        .main-content {
            background: #f8f9fa;
            min-height: 100vh;
        }
        
        /* Custom scrollbar for sidebar */
        .sidebar::-webkit-scrollbar {
            width: 5px;
        }
        
        .sidebar::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.1);
        }
        
        .sidebar::-webkit-scrollbar-thumb {
            background: #FF8F00;
            border-radius: 5px;
        }
        
        /* Dropdown menu styling */
        .dropdown-menu {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            padding: 0.8rem 0;
        }
        
        .dropdown-item {
            padding: 0.7rem 1.5rem;
            transition: all 0.3s ease;
        }
        
        .dropdown-item:hover {
            background: linear-gradient(135deg, #FFF8E7, #E8F5E9);
            color: #1B5E20;
            padding-left: 2rem;
        }
        
        .dropdown-item i {
            margin-right: 10px;
            width: 20px;
            color: #2E7D32;
        }
        
        .dropdown-item.text-danger i {
            color: #B71C1C;
        }
        
        /* Notification badge animation */
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }
        
        .navbar .badge {
            animation: pulse 2s infinite;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .sidebar {
                position: sticky;
                top: 0;
                z-index: 1000;
                min-height: auto;
                max-height: 100vh;
                overflow-y: auto;
            }
            
            .navbar-brand {
                font-size: 1.2rem;
            }
            
            .navbar-brand i {
                font-size: 1.5rem;
            }
        }
    </style>
    
    @stack('styles')
</head>

<body class="sb-nav-fixed bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
            <i class="bi bi-tree-fill"></i>
            <span class="d-none d-sm-inline">Admin Wisata Wamena</span>
            <span class="d-inline d-sm-none">Admin</span>
        </a>
        
        <div class="d-flex align-items-center">
            <!-- Notifikasi -->
            <div class="dropdown me-2 me-md-3">
                <button class="btn btn-link text-white position-relative p-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-bell fs-5"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        3
                        <span class="visually-hidden">notifikasi baru</span>
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><h6 class="dropdown-header">Notifikasi</h6></li>
                    <li><a class="dropdown-item" href="#">
                        <i class="bi bi-star me-2 text-warning"></i> Review baru
                        <small class="text-muted d-block">2 menit lalu</small>
                    </a></li>
                    <li><a class="dropdown-item" href="#">
                        <i class="bi bi-calendar me-2 text-info"></i> Event mendatang
                        <small class="text-muted d-block">H-7 Festival</small>
                    </a></li>
                    <li><a class="dropdown-item" href="#">
                        <i class="bi bi-person me-2 text-success"></i> Pengunjung baru
                        <small class="text-muted d-block">+12 hari ini</small>
                    </a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-center" href="#">Lihat semua</a></li>
                </ul>
            </div>
            
            <!-- Profile Admin -->
            <div class="dropdown">
                <button class="btn btn-link text-white dropdown-toggle d-flex align-items-center p-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle fs-5 me-1"></i>
                    <span class="d-none d-md-inline">Admin</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <div class="dropdown-header">
                            <strong>Administrator</strong>
                            <br>
                            <small class="text-muted">admin@wisatawamena.com</small>
                        </div>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profile</a></li>
                    <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Pengaturan</a></li>
                    <li><a class="dropdown-item" href="#"><i class="bi bi-shield-check me-2"></i>Keamanan</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item text-danger" href="{{ route('logout') }}" 
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <!-- SIDEBAR -->
        <div class="col-md-3 col-lg-2 sidebar min-vh-100 p-3">
            <div class="mb-4">
                <h5 class="text-white-50 small fw-bold text-uppercase mb-3">
                    <i class="bi bi-grid me-2"></i> Menu Utama
                </h5>
            </div>
            
            <ul class="nav flex-column">

                <!-- Dashboard -->
                <li class="nav-item mb-2">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" 
                       href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <!-- ========== MENU REKOMENDASI WISATA (BARU) ========== -->
                <!-- Menu ini untuk mengelola data wisata (CRUD) -->
                <li class="nav-item mb-2">
                    <a class="nav-link {{ request()->routeIs('admin.wisata.*') ? 'active' : '' }}" 
                       data-bs-toggle="collapse" 
                       href="#menuWisata" 
                       role="button" 
                       aria-expanded="{{ request()->routeIs('admin.wisata.*') ? 'true' : 'false' }}">
                        <i class="bi bi-compass"></i>
                        <span>Rekomendasi Wisata</span>
                        <i class="bi bi-chevron-down float-end"></i>
                    </a>
                    <div class="collapse {{ request()->routeIs('admin.wisata.*') ? 'show' : '' }}" id="menuWisata">
                        <ul class="nav flex-column ms-3 mt-1">
                            <!-- Link ke halaman daftar semua wisata -->
                            <li>
                                <a href="{{ route('admin.wisata.index') }}" 
                                   class="nav-link small py-1 {{ request()->routeIs('admin.wisata.index') ? 'active' : '' }}">
                                    <i class="bi bi-list-ul"></i> Semua Wisata
                                </a>
                            </li>
                            <!-- Link ke form tambah wisata baru -->
                            <li>
                                <a href="{{ route('admin.wisata.create') }}" 
                                   class="nav-link small py-1 {{ request()->routeIs('admin.wisata.create') ? 'active' : '' }}">
                                    <i class="bi bi-plus-circle"></i> Tambah Wisata
                                </a>
                            </li>
                            <!-- Link ke halaman kelola kategori (masih placeholder) -->
                            <li>
                                <a href="#" class="nav-link small py-1">
                                    <i class="bi bi-tags"></i> Kelola Kategori
                                </a>
                            </li>
                            <!-- Link ke halaman galeri (masih placeholder) -->
                            <li>
                                <a href="#" class="nav-link small py-1">
                                    <i class="bi bi-images"></i> Galeri
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <!-- ========== END MENU REKOMENDASI WISATA ========== -->

                <!-- Informasi Wisata -->
                <!-- Informasi Wisata - UPDATE dengan link aktif -->
                <li class="nav-item mb-2">
                    <a class="nav-link {{ request()->routeIs('admin.informasi.*') ? 'active' : '' }}" 
                    data-bs-toggle="collapse" 
                    href="#menuInfo" 
                    role="button"
                    aria-expanded="{{ request()->routeIs('admin.informasi.*') ? 'true' : 'false' }}">
                        <i class="bi bi-info-circle"></i>
                        <span>Informasi Wisata</span>
                        <i class="bi bi-chevron-down float-end"></i>
                    </a>
                    <div class="collapse {{ request()->routeIs('admin.informasi.*') ? 'show' : '' }}" id="menuInfo">
                        <ul class="nav flex-column ms-3 mt-1">
                            <li>
                                <a href="{{ route('admin.informasi.index', ['tipe' => 'transportasi']) }}" 
                                class="nav-link small py-1 {{ request()->get('tipe') == 'transportasi' ? 'active' : '' }}">
                                    <i class="bi bi-bus-front"></i> Transportasi
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.informasi.index', ['tipe' => 'akomodasi']) }}" 
                                class="nav-link small py-1 {{ request()->get('tipe') == 'akomodasi' ? 'active' : '' }}">
                                    <i class="bi bi-house"></i> Akomodasi
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.informasi.index', ['tipe' => 'kuliner']) }}" 
                                class="nav-link small py-1 {{ request()->get('tipe') == 'kuliner' ? 'active' : '' }}">
                                    <i class="bi bi-cup-hot"></i> Kuliner
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.informasi.index', ['tipe' => 'profil']) }}" 
                                class="nav-link small py-1 {{ request()->get('tipe') == 'profil' ? 'active' : '' }}">
                                    <i class="bi bi-building"></i> Profil Wisata
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
              <!-- Event & Festival - UPDATE dengan link aktif -->
                <li class="nav-item mb-2">
                    <a class="nav-link {{ request()->routeIs('admin.event.*') ? 'active' : '' }}" 
                    data-bs-toggle="collapse" 
                    href="#menuEvent" 
                    role="button"
                    aria-expanded="{{ request()->routeIs('admin.event.*') ? 'true' : 'false' }}">
                        <i class="bi bi-calendar-event"></i>
                        <span>Event & Festival</span>
                        <i class="bi bi-chevron-down float-end"></i>
                    </a>
                    <div class="collapse {{ request()->routeIs('admin.event.*') ? 'show' : '' }}" id="menuEvent">
                        <ul class="nav flex-column ms-3 mt-1">
                            <li>
                                <a href="{{ route('admin.event.index') }}" 
                                class="nav-link small py-1 {{ request()->routeIs('admin.event.index') ? 'active' : '' }}">
                                    <i class="bi bi-list-ul"></i> Semua Event
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.event.create') }}" 
                                class="nav-link small py-1 {{ request()->routeIs('admin.event.create') ? 'active' : '' }}">
                                    <i class="bi bi-plus-circle"></i> Tambah Event
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.event.index', ['status' => 'upcoming']) }}" 
                                class="nav-link small py-1">
                                    <i class="bi bi-calendar-week"></i> Event Mendatang
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <!-- Review & Rating -->
                <li class="nav-item mb-2">
                    <a class="nav-link" data-bs-toggle="collapse" href="#menuReview" role="button">
                        <i class="bi bi-star"></i>
                        <span>Review & Rating</span>
                        <span class="badge bg-warning ms-1">12</span>
                        <i class="bi bi-chevron-down float-end"></i>
                    </a>
                    <div class="collapse" id="menuReview">
                        <ul class="nav flex-column ms-3 mt-1">
                            <li><a href="#" class="nav-link small py-1"><i class="bi bi-list"></i> Semua Review</a></li>
                            <li><a href="#" class="nav-link small py-1"><i class="bi bi-check-circle"></i> Moderasi</a></li>
                            <li><a href="#" class="nav-link small py-1"><i class="bi bi-graph-up"></i> Statistik Rating</a></li>
                        </ul>
                    </div>
                </li>

                <!-- Profil Wisata -->
                <li class="nav-item mb-2">
                    <a class="nav-link" href="#">
                        <i class="bi bi-building"></i>
                        <span>Profil Wisata</span>
                    </a>
                </li>

                <!-- Data Pengunjung -->
                <li class="nav-item mb-2">
                    <a class="nav-link" href="#">
                        <i class="bi bi-people"></i>
                        <span>Data Pengunjung</span>
                    </a>
                </li>

                <!-- Laporan -->
                <li class="nav-item mb-2">
                    <a class="nav-link" data-bs-toggle="collapse" href="#menuLaporan" role="button">
                        <i class="bi bi-file-text"></i>
                        <span>Laporan</span>
                        <i class="bi bi-chevron-down float-end"></i>
                    </a>
                    <div class="collapse" id="menuLaporan">
                        <ul class="nav flex-column ms-3 mt-1">
                            <li><a href="#" class="nav-link small py-1"><i class="bi bi-graph-up"></i> Kunjungan</a></li>
                            <li><a href="#" class="nav-link small py-1"><i class="bi bi-calendar"></i> Event</a></li>
                            <li><a href="#" class="nav-link small py-1"><i class="bi bi-star"></i> Review</a></li>
                        </ul>
                    </div>
                </li>

                <!-- Separator -->
                <li class="nav-item my-3">
                    <hr class="bg-white-50 opacity-25">
                </li>

                <!-- Pengaturan -->
                <li class="nav-item mb-2">
                    <a class="nav-link" href="#">
                        <i class="bi bi-gear"></i>
                        <span>Pengaturan</span>
                    </a>
                </li>
            </ul>
        </div>

        <!-- MAIN CONTENT -->
        <main class="col-md-9 col-lg-10 p-4 main-content">
            @yield('content')
        </main>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>

<script>
    // Auto-hide sidebar on mobile
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
        
        // Auto close alerts
        setTimeout(function() {
            document.querySelectorAll('.alert').forEach(function(alert) {
                new bootstrap.Alert(alert).close();
            });
        }, 5000);
    });
</script>

@stack('scripts')
</body>
</html>