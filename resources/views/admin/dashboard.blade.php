@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid px-4">
    <!-- Header with Welcome Message -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <div>
            <h1 class="mt-4" style="color: #2E7D32; font-weight: 700;">
                <i class="bi bi-speedometer2 me-2" style="color: #FF8F00;"></i>
                Dashboard Wisata Wamena
            </h1>
            <ol class="breadcrumb mb-0 bg-transparent p-0">
                <li class="breadcrumb-item">
                    <a href="#" style="color: #2E7D32; text-decoration: none;">Home</a>
                </li>
                <li class="breadcrumb-item active" style="color: #6c757d;">Dashboard</li>
            </ol>
        </div>
        <div class="bg-white p-2 px-4 rounded-pill shadow-sm mt-3 mt-md-0">
            <i class="bi bi-calendar3 me-2" style="color: #FF8F00;"></i>
            <span class="fw-semibold">{{ now()->format('l, d F Y') }}</span>
        </div>
    </div>

    <!-- Statistik Cards dengan desain lebih menarik -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card bg-gradient-green">
                <div class="d-flex align-items-center">
                    <div class="stat-icon-wrapper bg-white bg-opacity-25 rounded-circle">
                        <i class="bi bi-compass fs-1"></i>
                    </div>
                    <div class="ms-3 flex-grow-1">
                        <p class="mb-1 opacity-75">Total Wisata</p>
                        <h2 class="mb-0 fw-bold">24</h2>
                        <small class="opacity-75">
                            <i class="bi bi-arrow-up me-1"></i>+3 bulan ini
                        </small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="stat-card bg-gradient-orange">
                <div class="d-flex align-items-center">
                    <div class="stat-icon-wrapper bg-white bg-opacity-25 rounded-circle">
                        <i class="bi bi-calendar-event fs-1"></i>
                    </div>
                    <div class="ms-3 flex-grow-1">
                        <p class="mb-1 opacity-75">Total Event</p>
                        <h2 class="mb-0 fw-bold">12</h2>
                        <small class="opacity-75">
                            <i class="bi bi-calendar-check me-1"></i>8 upcoming
                        </small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="stat-card bg-gradient-blue">
                <div class="d-flex align-items-center">
                    <div class="stat-icon-wrapper bg-white bg-opacity-25 rounded-circle">
                        <i class="bi bi-star fs-1"></i>
                    </div>
                    <div class="ms-3 flex-grow-1">
                        <p class="mb-1 opacity-75">Total Review</p>
                        <h2 class="mb-0 fw-bold">2.847</h2>
                        <small class="opacity-75">
                            <i class="bi bi-star-fill me-1" style="color: #FFD700;"></i>Rating 4.8
                        </small>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="stat-card bg-gradient-brown">
                <div class="d-flex align-items-center">
                    <div class="stat-icon-wrapper bg-white bg-opacity-25 rounded-circle">
                        <i class="bi bi-people fs-1"></i>
                    </div>
                    <div class="ms-3 flex-grow-1">
                        <p class="mb-1 opacity-75">Pengunjung</p>
                        <h2 class="mb-0 fw-bold">15.2k</h2>
                        <small class="opacity-75">
                            <i class="bi bi-arrow-up me-1"></i>+12% bulan lalu
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions dengan desain card -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0" style="color: #2E7D32;">
                        <i class="bi bi-lightning-charge-fill me-2" style="color: #FF8F00;"></i>
                        Aksi Cepat
                    </h5>
                </div>
                <div class="card-body pt-0">
                    <div class="row g-3">
                        <div class="col-lg-2 col-md-4 col-6">
                            <a href="#" class="quick-action-link">
                                <div class="quick-action-card">
                                    <div class="quick-action-icon bg-soft-green">
                                        <i class="bi bi-plus-circle"></i>
                                    </div>
                                    <span>Tambah Wisata</span>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-2 col-md-4 col-6">
                            <a href="#" class="quick-action-link">
                                <div class="quick-action-card">
                                    <div class="quick-action-icon bg-soft-orange">
                                        <i class="bi bi-calendar-plus"></i>
                                    </div>
                                    <span>Buat Event</span>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-2 col-md-4 col-6">
                            <a href="#" class="quick-action-link">
                                <div class="quick-action-card">
                                    <div class="quick-action-icon bg-soft-blue">
                                        <i class="bi bi-check-circle"></i>
                                    </div>
                                    <span>Moderasi Review <span class="badge bg-danger ms-1">12</span></span>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-2 col-md-4 col-6">
                            <a href="#" class="quick-action-link">
                                <div class="quick-action-card">
                                    <div class="quick-action-icon bg-soft-purple">
                                        <i class="bi bi-image"></i>
                                    </div>
                                    <span>Upload Galeri</span>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-2 col-md-4 col-6">
                            <a href="#" class="quick-action-link">
                                <div class="quick-action-card">
                                    <div class="quick-action-icon bg-soft-brown">
                                        <i class="bi bi-file-pdf"></i>
                                    </div>
                                    <span>Buat Laporan</span>
                                </div>
                            </a>
                        </div>
                        <div class="col-lg-2 col-md-4 col-6">
                            <a href="#" class="quick-action-link">
                                <div class="quick-action-card">
                                    <div class="quick-action-icon bg-soft-pink">
                                        <i class="bi bi-megaphone"></i>
                                    </div>
                                    <span>Pengumuman</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-4 mb-4">
        <div class="col-xl-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0" style="color: #2E7D32;">
                        <i class="bi bi-graph-up me-2" style="color: #FF8F00;"></i>
                        Tren Kunjungan 2026
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="visitorChart" width="100%" height="40"></canvas>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0" style="color: #2E7D32;">
                        <i class="bi bi-bar-chart me-2" style="color: #FF8F00;"></i>
                        Rating per Destinasi
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="ratingChart" width="100%" height="40"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Data Row -->
    <div class="row g-4 mb-4">
        <!-- Recent Reviews -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0" style="color: #2E7D32;">
                        <i class="bi bi-star me-2" style="color: #FF8F00;"></i>
                        Review Terbaru
                    </h5>
                    <a href="#" class="btn btn-sm btn-outline-primary rounded-pill px-3">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item p-3 border-0 border-bottom">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle bg-soft-green me-2">
                                        <span class="fw-bold text-white">BS</span>
                                    </div>
                                    <div>
                                        <span class="fw-bold">Budi Santoso</span>
                                        <div class="rating-stars">
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                        </div>
                                    </div>
                                </div>
                                <small class="text-muted">2 jam lalu</small>
                            </div>
                            <p class="mb-2 small">"Festival Lembah Baliem luar biasa! Sangat direkomendasikan."</p>
                            <span class="badge bg-soft-green text-white">Festival</span>
                        </div>
                        <div class="list-group-item p-3 border-0 border-bottom">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle bg-soft-orange me-2">
                                        <span class="fw-bold text-white">SW</span>
                                    </div>
                                    <div>
                                        <span class="fw-bold">Sarah Wijaya</span>
                                        <div class="rating-stars">
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star text-warning"></i>
                                        </div>
                                    </div>
                                </div>
                                <small class="text-muted">5 jam lalu</small>
                            </div>
                            <p class="mb-2 small">"Danau Habema indah, tapi akses jalan perlu perbaikan."</p>
                            <span class="badge bg-soft-blue text-white">Danau</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upcoming Events -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0" style="color: #2E7D32;">
                        <i class="bi bi-calendar-event me-2" style="color: #FF8F00;"></i>
                        Event Mendatang
                    </h5>
                    <a href="#" class="btn btn-sm btn-outline-primary rounded-pill px-3">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item p-3 border-0 border-bottom">
                            <div class="d-flex align-items-center">
                                <div class="event-date bg-soft-green text-white text-center rounded-3 p-2 me-3" style="min-width: 60px;">
                                    <span class="d-block fw-bold">7-8</span>
                                    <small>Ags</small>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">Festival Lembah Baliem</h6>
                                    <small class="text-muted"><i class="bi bi-geo-alt me-1"></i>Wosilimo, Jayawijaya</small>
                                </div>
                            </div>
                        </div>
                        <div class="list-group-item p-3 border-0 border-bottom">
                            <div class="d-flex align-items-center">
                                <div class="event-date bg-soft-orange text-white text-center rounded-3 p-2 me-3" style="min-width: 60px;">
                                    <span class="d-block fw-bold">Feb-Mar</span>
                                    <small>2026</small>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">Festival Ramadhan</h6>
                                    <small class="text-muted"><i class="bi bi-geo-alt me-1"></i>Mal Wamena</small>
                                </div>
                            </div>
                        </div>
                        <div class="list-group-item p-3 border-0">
                            <div class="d-flex align-items-center">
                                <div class="event-date bg-soft-blue text-white text-center rounded-3 p-2 me-3" style="min-width: 60px;">
                                    <span class="d-block fw-bold">4</span>
                                    <small>Ags</small>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-1">Festival Danau Sentani</h6>
                                    <small class="text-muted"><i class="bi bi-geo-alt me-1"></i>Sentani, Jayapura</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center flex-wrap">
            <h5 class="mb-0" style="color: #2E7D32;">
                <i class="bi bi-table me-2" style="color: #FF8F00;"></i>
                Data Destinasi Wisata
            </h5>
            <div class="mt-2 mt-sm-0">
                <button class="btn btn-sm btn-outline-success me-2 rounded-pill px-3">
                    <i class="bi bi-download me-1"></i> Export
                </button>
                <button class="btn btn-sm btn-primary rounded-pill px-3">
                    <i class="bi bi-plus me-1"></i> Tambah
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0 rounded-start">Nama Destinasi</th>
                            <th class="border-0">Kategori</th>
                            <th class="border-0">Lokasi</th>
                            <th class="border-0">Harga</th>
                            <th class="border-0">Rating</th>
                            <th class="border-0">Status</th>
                            <th class="border-0 rounded-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="destinasi-icon bg-soft-green me-2">
                                        <i class="bi bi-geo-alt-fill text-white"></i>
                                    </div>
                                    Pasir Putih Aikima
                                </div>
                            </td>
                            <td><span class="badge bg-success">Alam</span></td>
                            <td>Distrik Pisugi</td>
                            <td class="fw-semibold">Rp25.000</td>
                            <td>
                                <span class="rating-display">
                                    <i class="bi bi-star-fill text-warning"></i> 4.8
                                </span>
                            </td>
                            <td><span class="badge bg-success">Aktif</span></td>
                            <td>
                                <a href="#" class="btn btn-sm btn-outline-primary rounded-circle me-1" style="width: 32px; height: 32px; padding: 0;">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="#" class="btn btn-sm btn-outline-danger rounded-circle" style="width: 32px; height: 32px; padding: 0;">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="destinasi-icon bg-soft-blue me-2">
                                        <i class="bi bi-water text-white"></i>
                                    </div>
                                    Danau Habema
                                </div>
                            </td>
                            <td><span class="badge bg-info">Danau</span></td>
                            <td>Kaki Trikora</td>
                            <td class="fw-semibold">Rp30.000</td>
                            <td>
                                <span class="rating-display">
                                    <i class="bi bi-star-fill text-warning"></i> 4.9
                                </span>
                            </td>
                            <td><span class="badge bg-success">Aktif</span></td>
                            <td>
                                <a href="#" class="btn btn-sm btn-outline-primary rounded-circle me-1" style="width: 32px; height: 32px; padding: 0;">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="#" class="btn btn-sm btn-outline-danger rounded-circle" style="width: 32px; height: 32px; padding: 0;">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="destinasi-icon bg-soft-brown me-2">
                                        <i class="bi bi-brightness-alt-high-fill text-white"></i>
                                    </div>
                                    Mumi Jiwika
                                </div>
                            </td>
                            <td><span class="badge bg-secondary">Budaya</span></td>
                            <td>Kampung Aikima</td>
                            <td class="fw-semibold">Rp100K+</td>
                            <td>
                                <span class="rating-display">
                                    <i class="bi bi-star-fill text-warning"></i> 4.7
                                </span>
                            </td>
                            <td><span class="badge bg-success">Aktif</span></td>
                            <td>
                                <a href="#" class="btn btn-sm btn-outline-primary rounded-circle me-1" style="width: 32px; height: 32px; padding: 0;">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="#" class="btn btn-sm btn-outline-danger rounded-circle" style="width: 32px; height: 32px; padding: 0;">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
/* Custom CSS untuk dashboard */
.stat-card {
    border-radius: 20px;
    padding: 1.5rem;
    color: white;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    height: 100%;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(46, 125, 50, 0.2);
}

.bg-gradient-green {
    background: linear-gradient(135deg, #2E7D32 0%, #1B5E20 100%);
}

.bg-gradient-orange {
    background: linear-gradient(135deg, #FF8F00 0%, #F57C00 100%);
}

.bg-gradient-blue {
    background: linear-gradient(135deg, #0288D1 0%, #01579B 100%);
}

.bg-gradient-brown {
    background: linear-gradient(135deg, #8D6E63 0%, #5D4037 100%);
}

.stat-icon-wrapper {
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.stat-icon-wrapper i {
    font-size: 2rem;
}

.quick-action-link {
    text-decoration: none;
    display: block;
}

.quick-action-card {
    background: white;
    border-radius: 15px;
    padding: 1rem 0.5rem;
    text-align: center;
    transition: all 0.3s ease;
    border: 1px solid #f0f0f0;
    box-shadow: 0 3px 10px rgba(0,0,0,0.02);
}

.quick-action-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(46, 125, 50, 0.1);
    border-color: #2E7D32;
}

.quick-action-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 10px;
}

.quick-action-icon i {
    font-size: 1.5rem;
    color: white;
}

.bg-soft-green {
    background: linear-gradient(135deg, #2E7D32, #4CAF50);
}

.bg-soft-orange {
    background: linear-gradient(135deg, #FF8F00, #FFB74D);
}

.bg-soft-blue {
    background: linear-gradient(135deg, #0288D1, #4FC3F7);
}

.bg-soft-purple {
    background: linear-gradient(135deg, #8E24AA, #BA68C8);
}

.bg-soft-brown {
    background: linear-gradient(135deg, #8D6E63, #A1887F);
}

.bg-soft-pink {
    background: linear-gradient(135deg, #D81B60, #F06292);
}

.quick-action-card span {
    color: #333;
    font-size: 0.85rem;
    font-weight: 500;
}

.quick-action-card .badge {
    font-size: 0.7rem;
    padding: 0.2rem 0.4rem;
}

.avatar-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    font-weight: 600;
}

.rating-stars i {
    font-size: 0.8rem;
    margin-right: 2px;
}

.event-date {
    font-size: 0.8rem;
    line-height: 1.2;
}

.destinasi-icon {
    width: 35px;
    height: 35px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.table thead th {
    color: #495057;
    font-weight: 600;
    font-size: 0.9rem;
    padding: 1rem;
}

.table tbody tr {
    transition: all 0.3s ease;
}

.table tbody tr:hover {
    background-color: #FFF8E7;
}

.rating-display i {
    margin-right: 3px;
}

.btn-outline-primary, .btn-outline-danger {
    border-width: 2px;
}

.btn-outline-primary:hover {
    background: #2E7D32;
    border-color: #2E7D32;
}

.btn-outline-danger:hover {
    background: #B71C1C;
    border-color: #B71C1C;
}

@media (max-width: 768px) {
    .stat-card {
        padding: 1rem;
    }
    
    .stat-icon-wrapper {
        width: 50px;
        height: 50px;
    }
    
    .stat-icon-wrapper i {
        font-size: 1.5rem;
    }
    
    .quick-action-card {
        padding: 0.8rem 0.3rem;
    }
    
    .quick-action-icon {
        width: 40px;
        height: 40px;
    }
    
    .quick-action-icon i {
        font-size: 1.2rem;
    }
}
</style>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Visitor Chart
    const ctx = document.getElementById('visitorChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [{
                label: 'Jumlah Pengunjung',
                data: [1200, 1350, 1500, 1800, 2200, 2500, 3200, 5800, 4200, 3800, 2900, 2100],
                borderColor: '#2E7D32',
                backgroundColor: 'rgba(46, 125, 50, 0.1)',
                borderWidth: 3,
                pointBackgroundColor: '#FF8F00',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7,
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: '#1B5E20',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    borderColor: '#FF8F00',
                    borderWidth: 1
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0,0,0,0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Rating Chart
    const ctx2 = document.getElementById('ratingChart').getContext('2d');
    new Chart(ctx2, {
        type: 'bar',
        data: {
            labels: ['Aikima', 'Habema', 'Mumi', 'Wesaput', 'Pasar'],
            datasets: [{
                label: 'Rating',
                data: [4.8, 4.9, 4.7, 4.6, 4.4],
                backgroundColor: [
                    '#2E7D32',
                    '#FF8F00',
                    '#0288D1',
                    '#8D6E63',
                    '#B71C1C'
                ],
                borderRadius: 8,
                barPercentage: 0.6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    max: 5,
                    min: 0,
                    grid: {
                        color: 'rgba(0,0,0,0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>
@endpush