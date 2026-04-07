@extends('layouts.appi')

@section('title', $akomodasi->nama)

@section('content')

<!-- Detail Akomodasi Section -->
<section class="detail-akomodasi py-5">
    <div class="container">

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/" style="color: #2E7D32;">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('informasi.akomodasi') }}" style="color: #2E7D32;">Tempat Penginapan</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $akomodasi->nama }}</li>
            </ol>
        </nav>

        <div class="row g-4">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Header -->
                <div class="mb-4">
                    <h1 class="display-5 fw-bold mb-3" style="color: #2E7D32;">{{ $akomodasi->nama }}</h1>
                    
                    <div class="d-flex flex-wrap gap-3 mb-4">
                        @if($akomodasi->lokasi)
                            <div class="d-flex align-items-center">
                                <i class="bi bi-geo-alt-fill text-danger fs-5 me-2"></i>
                                <span>{{ $akomodasi->lokasi }}</span>
                            </div>
                        @endif
                        @if($akomodasi->kontak)
                            <div class="d-flex align-items-center">
                                <i class="bi bi-telephone-fill text-success fs-5 me-2"></i>
                                <span>{{ $akomodasi->kontak }}</span>
                            </div>
                        @endif
                        @if($akomodasi->jam_operasional)
                            <div class="d-flex align-items-center">
                                <i class="bi bi-clock-fill text-primary fs-5 me-2"></i>
                                <span>{{ $akomodasi->jam_operasional }}</span>
                            </div>
                        @endif
                        @if($akomodasi->harga)
                            <div class="d-flex align-items-center">
                                <i class="bi bi-tag-fill text-warning fs-5 me-2"></i>
                                <span class="fw-bold">{{ $akomodasi->harga }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Gambar Utama -->
                <div class="mb-4">
                    @if($akomodasi->gambar)
                        <img src="{{ asset('storage/' . $akomodasi->gambar) }}" 
                             alt="{{ $akomodasi->nama }}" 
                             class="img-fluid rounded-4 w-100 shadow-sm"
                             style="max-height: 400px; object-fit: cover;">
                    @else
                        <div class="bg-light rounded-4 d-flex align-items-center justify-content-center" style="height: 400px;">
                            <i class="bi bi-house-door fs-1 text-success"></i>
                        </div>
                    @endif
                </div>

                <!-- Deskripsi -->
                <div class="mb-4">
                    <h4 class="mb-3" style="color: #2E7D32;">
                        <i class="bi bi-file-text me-2" style="color: #FF8F00;"></i>
                        Tentang Penginapan
                    </h4>
                    <div class="content-description">
                        {!! nl2br(e($akomodasi->deskripsi)) !!}
                    </div>
                </div>

                <!-- Fasilitas -->
                @if($akomodasi->fasilitas && count($akomodasi->fasilitas) > 0)
                <div class="mb-4">
                    <h4 class="mb-3" style="color: #2E7D32;">
                        <i class="bi bi-check-circle me-2" style="color: #FF8F00;"></i>
                        Fasilitas
                    </h4>
                    <div class="row">
                        @foreach($akomodasi->fasilitas as $fasilitas)
                        <div class="col-md-6 mb-2">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            {{ $fasilitas }}
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Galeri -->
                @if($akomodasi->galeri && count($akomodasi->galeri) > 0)
                <div class="mb-4">
                    <h4 class="mb-3" style="color: #2E7D32;">
                        <i class="bi bi-images me-2" style="color: #FF8F00;"></i>
                        Galeri
                    </h4>
                    <div class="row g-3">
                        @foreach($akomodasi->galeri as $gambar)
                        <div class="col-4 col-md-3">
                            <img src="{{ asset('storage/' . $gambar) }}" 
                                 class="img-fluid rounded-3 cursor-pointer" 
                                 style="height: 100px; width: 100%; object-fit: cover; cursor: pointer;"
                                 onclick="openModal('{{ asset('storage/' . $gambar) }}')">
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Tombol Aksi -->
                <div class="d-flex gap-3 mt-4">
                    <a href="https://wa.me/{{ $akomodasi->kontak ? preg_replace('/[^0-9]/', '', $akomodasi->kontak) : '' }}" 
                       class="btn btn-success rounded-pill px-4 py-2" target="_blank">
                        <i class="bi bi-whatsapp me-2"></i> Hubungi via WhatsApp
                    </a>
                    <a href="#" class="btn btn-outline-primary rounded-pill px-4 py-2" onclick="window.print()">
                        <i class="bi bi-printer me-2"></i> Cetak Informasi
                    </a>
                    <a href="{{ route('informasi.akomodasi') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2">
                        <i class="bi bi-arrow-left me-2"></i> Kembali
                    </a>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                    <div class="card-header bg-success text-white border-0 py-3">
                        <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i> Informasi Penting</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3 pb-3 border-bottom">
                            <div class="small text-muted mb-1">Status</div>
                            @if($akomodasi->status)
                                <span class="badge bg-success">Aktif & Buka</span>
                            @else
                                <span class="badge bg-secondary">Tidak Aktif</span>
                            @endif
                        </div>
                        
                        <div class="mb-3 pb-3 border-bottom">
                            <div class="small text-muted mb-1">Lokasi</div>
                            <h6 class="mb-0">{{ $akomodasi->lokasi ?? 'Wamena' }}</h6>
                            <a href="https://maps.google.com/?q={{ urlencode($akomodasi->lokasi ?? 'Wamena') }}" 
                               target="_blank" class="small text-primary mt-1 d-inline-block">
                                <i class="bi bi-map me-1"></i> Lihat di Google Maps
                            </a>
                        </div>
                        
                        @if($akomodasi->kontak)
                        <div class="mb-3 pb-3 border-bottom">
                            <div class="small text-muted mb-1">Kontak</div>
                            <h6 class="mb-0">{{ $akomodasi->kontak }}</h6>
                        </div>
                        @endif
                        
                        @if($akomodasi->jam_operasional)
                        <div class="mb-3 pb-3 border-bottom">
                            <div class="small text-muted mb-1">Jam Operasional</div>
                            <h6 class="mb-0">{{ $akomodasi->jam_operasional }}</h6>
                        </div>
                        @endif
                        
                        @if($akomodasi->harga)
                        <div class="mb-3">
                            <div class="small text-muted mb-1">Estimasi Harga</div>
                            <h5 class="text-success mb-0">{{ $akomodasi->harga }}</h5>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Penginapan Lainnya -->
        @if($akomodasiLain && $akomodasiLain->count() > 0)
        <div class="row mt-5">
            <div class="col-12">
                <h4 class="mb-4" style="color: #2E7D32;">
                    <i class="bi bi-building me-2" style="color: #FF8F00;"></i>
                    Penginapan Lainnya
                </h4>
            </div>
            @foreach($akomodasiLain as $item)
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 hover-card">
                    <div class="position-relative">
                        @if($item->gambar)
                            <img src="{{ asset('storage/' . $item->gambar) }}" 
                                 class="card-img-top" 
                                 alt="{{ $item->nama }}"
                                 style="height: 160px; object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 160px;">
                                <i class="bi bi-building fs-1 text-muted"></i>
                            </div>
                        @endif
                    </div>
                    <div class="card-body">
                        <h6 class="fw-bold">{{ $item->nama }}</h6>
                        @if($item->lokasi)
                            <small class="text-muted d-block mb-2">
                                <i class="bi bi-geo-alt me-1"></i> {{ $item->lokasi }}
                            </small>
                        @endif
                        <a href="{{ route('akomodasi.detail', $item->id) }}" class="btn btn-sm btn-outline-success mt-2 w-100">
                            Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif

    </div>
</section>

<!-- Modal untuk Galeri -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body text-center">
                <img src="" id="modalImage" class="img-fluid rounded-3" style="max-height: 80vh;">
            </div>
            <div class="text-center mt-2">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-1"></i> Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.hover-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.75rem 1.5rem rgba(0,0,0,.15)!important;
}
.content-description {
    line-height: 1.8;
    color: #555;
}
.cursor-pointer {
    cursor: pointer;
}
.sticky-top {
    position: sticky;
    top: 100px;
    z-index: 1020;
}
@media (max-width: 768px) {
    .sticky-top {
        position: relative;
        top: 0;
        margin-top: 30px;
    }
}
</style>

<script>
function openModal(imageSrc) {
    document.getElementById('modalImage').src = imageSrc;
    new bootstrap.Modal(document.getElementById('imageModal')).show();
}
</script>

@endsection