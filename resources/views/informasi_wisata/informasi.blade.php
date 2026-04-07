{{-- resources/views/informasi.blade.php --}}
@extends('layouts.appi')

@section('content')

<!-- Hero Section -->
<section class="hero-section py-5" style="background: linear-gradient(135deg, #1B5E20 0%, #2E7D32 100%);">
    <div class="container">
        <div class="row justify-content-center text-center text-white">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-4">Informasi Wisata Wamena</h1>
                <p class="lead mb-4">Temukan penginapan, transportasi, dan kuliner terbaik di Lembah Baliem</p>
            </div>
        </div>
    </div>
</section>

<!-- Quick Info Cards -->
<div class="container mt-5">
    <div class="row g-4 mb-5">
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm text-center h-100 hover-card">
                <div class="card-body">
                    <div class="icon-circle bg-primary bg-opacity-10 mx-auto mb-3">
                        <i class="bi bi-cloud-sun fs-1 text-primary"></i>
                    </div>
                    <h6 class="fw-bold">Cuaca & Suhu</h6>
                    <p class="mb-0 text-muted small">12°C - 25°C</p>
                    <small class="text-muted">Mei-Oktober</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm text-center h-100 hover-card">
                <div class="card-body">
                    <div class="icon-circle bg-success bg-opacity-10 mx-auto mb-3">
                        <i class="bi bi-bar-chart-steps fs-1 text-success"></i>
                    </div>
                    <h6 class="fw-bold">Ketinggian</h6>
                    <p class="mb-0 text-muted small">1.500 - 3.300 mdpl</p>
                    <small class="text-muted">Danau tertinggi</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm text-center h-100 hover-card">
                <div class="card-body">
                    <div class="icon-circle bg-info bg-opacity-10 mx-auto mb-3">
                        <i class="bi bi-airplane fs-1 text-info"></i>
                    </div>
                    <h6 class="fw-bold">Akses</h6>
                    <p class="mb-0 text-muted small">Penerbangan Jayapura</p>
                    <small class="text-muted">45 menit</small>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="card border-0 shadow-sm text-center h-100 hover-card">
                <div class="card-body">
                    <div class="icon-circle bg-warning bg-opacity-10 mx-auto mb-3">
                        <i class="bi bi-chat-dots fs-1 text-warning"></i>
                    </div>
                    <h6 class="fw-bold">Bahasa</h6>
                    <p class="mb-0 text-muted small">Indonesia, Dani</p>
                    <small class="text-muted">Inggris terbatas</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Sekilas Wamena -->
<div class="container mb-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary rounded-circle p-2 me-2" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-info-circle text-white small"></i>
                        </div>
                        <h5 class="mb-0" style="color: #2E7D32;">{{ $profil->nama ?? 'Sekilas tentang Wamena' }}</h5>
                    </div>
                    <p class="text-muted">{{ $profil->deskripsi ?? 'Wamena adalah ibu kota Kabupaten Jayawijaya, Provinsi Papua Pegunungan, yang terletak di Lembah Baliem yang indah.' }}</p>
                    
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                <span>Pusat Lembah Baliem</span>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                <span>Dekat Bandara Wamena</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                <span>Akses ke semua destinasi</span>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                <span>Budaya Suku Dani</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4 text-center">
                    <i class="bi bi-map fs-1 text-primary mb-3 d-block"></i>
                    @if($profil && $profil->gambar)
                        <img src="{{ asset('storage/' . $profil->gambar) }}" 
                             alt="Peta Wamena" 
                             class="img-fluid rounded mb-3"
                             style="height: 120px; width: 100%; object-fit: cover;">
                    @endif
                    <h6 class="fw-bold">Peta Wisata Wamena</h6>
                    <p class="small text-muted">Jelajahi keindahan Lembah Baliem</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Transportasi -->
<div class="container mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold" style="color: #2E7D32;">
            <i class="bi bi-bus-front me-2" style="color: #FF8F00;"></i>
            Transportasi
        </h3>
    </div>
    
    @if($transportasi && count($transportasi) > 0)
        <div class="row g-4">
            @foreach($transportasi as $item)
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-sm h-100 hover-card">
                    <div class="position-relative">
                        @if($item->gambar)
                            <img src="{{ asset('storage/' . $item->gambar) }}" 
                                 class="card-img-top" 
                                 alt="{{ $item->nama }}"
                                 style="height: 200px; object-fit: cover; border-radius: 12px 12px 0 0;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px; border-radius: 12px 12px 0 0;">
                                <i class="bi bi-bus-front fs-1 text-primary"></i>
                            </div>
                        @endif
                        @if($item->harga)
                            <span class="position-absolute top-0 end-0 m-3 bg-white px-2 py-1 rounded-pill shadow-sm small fw-bold">
                                {{ $item->harga }}
                            </span>
                        @endif
                    </div>
                    <div class="card-body p-3">
                        <h6 class="fw-bold mb-2">{{ $item->nama }}</h6>
                        <p class="small text-muted mb-2">
                            <i class="bi bi-geo-alt text-danger me-1"></i> {{ $item->lokasi ?? 'Wamena' }}
                        </p>
                        <p class="small text-muted mb-2">{{ Str::limit($item->deskripsi, 80) }}</p>
                        <div class="d-flex gap-2 mt-2">
                            @if($item->kontak)
                                <small class="text-muted"><i class="bi bi-telephone me-1"></i> {{ $item->kontak }}</small>
                            @endif
                            @if($item->jam_operasional)
                                <small class="text-muted"><i class="bi bi-clock me-1"></i> {{ $item->jam_operasional }}</small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-5 bg-light rounded-4">
            <i class="bi bi-bus-front fs-1 text-muted"></i>
            <p class="text-muted mt-2">Belum ada data transportasi</p>
        </div>
    @endif
</div>

<!-- Akomodasi -->
<div class="container mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold" style="color: #2E7D32;">
            <i class="bi bi-house-door me-2" style="color: #FF8F00;"></i>
            Tempat Menginap
        </h3>
    </div>
    
    @if($akomodasi && count($akomodasi) > 0)
        <div class="row g-4">
            @foreach($akomodasi as $item)
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-sm h-100 hover-card">
                    <div class="position-relative">
                        @if($item->gambar)
                            <img src="{{ asset('storage/' . $item->gambar) }}" 
                                 class="card-img-top" 
                                 alt="{{ $item->nama }}"
                                 style="height: 200px; object-fit: cover; border-radius: 12px 12px 0 0;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px; border-radius: 12px 12px 0 0;">
                                <i class="bi bi-building fs-1 text-success"></i>
                            </div>
                        @endif
                        @if($item->status)
                            <span class="position-absolute top-0 start-0 m-3 bg-success text-white px-2 py-1 rounded-pill shadow-sm small">
                                <i class="bi bi-check-circle me-1"></i> Aktif
                            </span>
                        @endif
                        @if($item->harga)
                            <span class="position-absolute bottom-0 end-0 m-3 bg-white px-2 py-1 rounded-pill shadow-sm small fw-bold">
                                {{ $item->harga }}
                            </span>
                        @endif
                    </div>
                    <div class="card-body p-3">
                        <h6 class="fw-bold mb-2">{{ $item->nama }}</h6>
                        <p class="small text-muted mb-2">
                            <i class="bi bi-geo-alt text-danger me-1"></i> {{ $item->lokasi ?? 'Wamena' }}
                        </p>
                        <p class="small text-muted mb-2">{{ Str::limit($item->deskripsi, 80) }}</p>
                        <div class="d-flex gap-2 mt-2">
                            @if($item->kontak)
                                <small class="text-muted"><i class="bi bi-telephone me-1"></i> {{ $item->kontak }}</small>
                            @endif
                            @if($item->jam_operasional)
                                <small class="text-muted"><i class="bi bi-clock me-1"></i> {{ $item->jam_operasional }}</small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-5 bg-light rounded-4">
            <i class="bi bi-house fs-1 text-muted"></i>
            <p class="text-muted mt-2">Belum ada data akomodasi</p>
        </div>
    @endif
</div>

<!-- Kuliner -->
<div class="container mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold" style="color: #2E7D32;">
            <i class="bi bi-cup-hot me-2" style="color: #FF8F00;"></i>
            Kuliner Khas
        </h3>
    </div>
    
    @if($kuliner && count($kuliner) > 0)
        <div class="row g-4">
            @foreach($kuliner as $item)
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-sm h-100 hover-card">
                    <div class="position-relative">
                        @if($item->gambar)
                            <img src="{{ asset('storage/' . $item->gambar) }}" 
                                 class="card-img-top" 
                                 alt="{{ $item->nama }}"
                                 style="height: 200px; object-fit: cover; border-radius: 12px 12px 0 0;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px; border-radius: 12px 12px 0 0;">
                                <i class="bi bi-cup-hot fs-1 text-warning"></i>
                            </div>
                        @endif
                        @if($item->harga)
                            <span class="position-absolute bottom-0 end-0 m-3 bg-white px-2 py-1 rounded-pill shadow-sm small fw-bold">
                                {{ $item->harga }}
                            </span>
                        @endif
                    </div>
                    <div class="card-body p-3">
                        <h6 class="fw-bold mb-2">{{ $item->nama }}</h6>
                        <p class="small text-muted mb-2">
                            <i class="bi bi-geo-alt text-danger me-1"></i> {{ $item->lokasi ?? 'Wamena' }}
                        </p>
                        <p class="small text-muted mb-2">{{ Str::limit($item->deskripsi, 80) }}</p>
                        <div class="d-flex gap-2 mt-2">
                            @if($item->kontak)
                                <small class="text-muted"><i class="bi bi-telephone me-1"></i> {{ $item->kontak }}</small>
                            @endif
                            @if($item->jam_operasional)
                                <small class="text-muted"><i class="bi bi-clock me-1"></i> {{ $item->jam_operasional }}</small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="row">
            <div class="col-md-6">
                <h6 class="fw-bold">🍽️ Makanan Khas:</h6>
                <ul class="list-unstyled">
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Ubi Jalar</li>
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Babi Panggang</li>
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Papeda</li>
                </ul>
            </div>
            <div class="col-md-6">
                <h6 class="fw-bold">☕ Minuman Khas:</h6>
                <ul class="list-unstyled">
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Kopi Wamena</li>
                    <li><i class="bi bi-check-circle-fill text-success me-2"></i> Air tebu asli</li>
                </ul>
            </div>
        </div>
    @endif
</div>
<!-- Tips Penting -->
<div class="container mb-5">
    <div class="bg-light rounded-4 p-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h5 class="fw-bold mb-2">✨ Tips Penting untuk Wisatawan</h5>
                <p class="mb-0">Bawa jaket tebal, siapkan uang tunai, dan sewa guide lokal untuk pengalaman terbaik di Wamena.</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <button class="btn btn-outline-primary rounded-pill px-4">Info Selengkapnya</button>
            </div>
        </div>
    </div>
</div>

<!-- Kontak Darurat -->
<div class="container mb-5">
    <div class="bg-danger text-white rounded-4 p-4">
        <h5 class="text-center mb-4"><i class="bi bi-telephone-fill me-2"></i> Nomor Darurat di Wamena</h5>
        <div class="row text-center">
            <div class="col-md-3 col-6 mb-3">
                <i class="bi bi-truck fs-3 d-block mb-2"></i>
                <h6>🚑 Ambulans</h6>
                <p class="mb-0 small">118 / 969-1010</p>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <i class="bi bi-shield fs-3 d-block mb-2"></i>
                <h6>👮 Polisi</h6>
                <p class="mb-0 small">110 / 969-22110</p>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <i class="bi bi-fire fs-3 d-block mb-2"></i>
                <h6>🔥 Pemadam</h6>
                <p class="mb-0 small">113 / 969-22113</p>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <i class="bi bi-hospital fs-3 d-block mb-2"></i>
                <h6>🏥 RS Wamena</h6>
                <p class="mb-0 small">969-21032</p>
            </div>
        </div>
    </div>
</div>

<style>
.hover-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border-radius: 12px;
    overflow: hidden;
}
.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 1rem 2rem rgba(0,0,0,.15)!important;
}
.icon-circle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
}
</style>

@endsection