{{-- resources/views/Detail/detail-wisata.blade.php --}}
@extends('layouts.appi')

@section('title', $wisata->nama)

@section('content')
<section class="detail-wisata py-5">
    <div class="container">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/" style="color: #2E7D32;">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('rekomendasi') }}" style="color: #2E7D32;">Rekomendasi Wisata</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $wisata->nama }}</li>
            </ol>
        </nav>

        <div class="row">
            <div class="col-lg-8">
                <!-- Gambar Utama -->
                <div class="main-image mb-4">
                    <img src="{{ $wisata->gambar ? asset('storage/' . $wisata->gambar) : 'https://via.placeholder.com/800x500' }}" 
                         alt="{{ $wisata->nama }}" 
                         class="img-fluid rounded-3 w-100" 
                         style="max-height: 500px; object-fit: cover; border-radius: 20px;">
                </div>
                
                <!-- Galeri -->
                @if($wisata->galeri && count($wisata->galeri) > 0)
                <div class="galeri mb-4">
                    <h4 class="mb-3" style="color: #2E7D32;">Galeri</h4>
                    <div class="row g-2">
                        @foreach($wisata->galeri as $gambar)
                        <div class="col-3">
                            <img src="{{ asset('storage/' . $gambar) }}" 
                                 class="img-fluid rounded-3" 
                                 style="height: 100px; width: 100%; object-fit: cover; cursor: pointer; border-radius: 10px;"
                                 onclick="openModal('{{ asset('storage/' . $gambar) }}')">
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
                
                <!-- Deskripsi -->
                <div class="deskripsi mb-4">
                    <h4 class="mb-3" style="color: #2E7D32;">Deskripsi</h4>
                    <p style="line-height: 1.8;">{{ $wisata->deskripsi }}</p>
                </div>
                
                <!-- Fasilitas -->
                @if($wisata->fasilitas && count($wisata->fasilitas) > 0)
                <div class="fasilitas mb-4">
                    <h4 class="mb-3" style="color: #2E7D32;">Fasilitas</h4>
                    <div class="row">
                        @foreach($wisata->fasilitas as $fasilitas)
                        <div class="col-4 col-md-3 mb-2">
                            <i class="bi bi-check-circle-fill" style="color: #FF8F00;"></i>
                            {{ $fasilitas }}
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
            
            <!-- Sidebar Informasi -->
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 sticky-top" style="top: 100px; border-radius: 20px;">
                    <div class="card-body p-4">
                        <h3 class="card-title" style="color: #1B5E20;">{{ $wisata->nama }}</h3>
                        
                        <div class="rating mb-3">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= floor($wisata->rating))
                                    <i class="bi bi-star-fill" style="color: #FF8F00;"></i>
                                @elseif($i - $wisata->rating < 1 && $i - $wisata->rating > 0)
                                    <i class="bi bi-star-half" style="color: #FF8F00;"></i>
                                @else
                                    <i class="bi bi-star" style="color: #FF8F00;"></i>
                                @endif
                            @endfor
                            <span class="ms-2">{{ number_format($wisata->rating, 1) }} ({{ $wisata->total_review }} ulasan)</span>
                        </div>
                        
                        <hr>
                        
                        <div class="info-item mb-3">
                            <i class="bi bi-geo-alt-fill" style="color: #B71C1C; margin-right: 10px;"></i>
                            <strong>Lokasi:</strong> {{ $wisata->lokasi }}
                        </div>
                        
                        <div class="info-item mb-3">
                            <i class="bi bi-clock-fill" style="color: #0288D1; margin-right: 10px;"></i>
                            <strong>Jam Operasional:</strong> {{ $wisata->jam_operasional ?? '24 Jam' }}
                        </div>
                        
                        <div class="info-item mb-3">
                            <i class="bi bi-ticket-perforated-fill" style="color: #2E7D32; margin-right: 10px;"></i>
                            <strong>Harga Tiket:</strong> 
                            <span class="fw-bold" style="color: #2E7D32;">{{ $wisata->harga_formatted }}</span>
                        </div>
                        
                        <div class="info-item mb-3">
                            <i class="bi bi-tag-fill" style="color: #FF8F00; margin-right: 10px;"></i>
                            <strong>Kategori:</strong> 
                            <span class="badge" style="background: linear-gradient(135deg, #2E7D32, #FF8F00); color: white; padding: 5px 10px;">{{ $wisata->kategori }}</span>
                        </div>
                        
                        <hr>
                        
                        <div class="d-grid gap-2">
                            <a href="https://wa.me/?text={{ urlencode('Saya tertarik dengan ' . $wisata->nama) }}" 
                               class="btn" 
                               style="background: linear-gradient(135deg, #2E7D32, #FF8F00); color: white; border-radius: 30px; padding: 12px;"
                               target="_blank">
                                <i class="bi bi-whatsapp me-2"></i> Hubungi Pemandu
                            </a>
                            <button class="btn btn-outline-primary" style="border-radius: 30px; padding: 12px;" onclick="window.print()">
                                <i class="bi bi-printer me-2"></i> Cetak Informasi
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Wisata Lainnya -->
        @if($wisataLain && count($wisataLain) > 0)
        <div class="wisata-lainnya mt-5">
            <h4 class="mb-4" style="color: #2E7D32;">Wisata Lainnya di Kategori {{ $wisata->kategori }}</h4>
            <div class="row">
                @foreach($wisataLain as $lain)
                <div class="col-md-4 mb-3">
                    <div class="card h-100 shadow-sm" style="border-radius: 15px; border: none;">
                        <img src="{{ $lain->gambar ? asset('storage/' . $lain->gambar) : 'https://via.placeholder.com/400x300' }}" 
                             class="card-img-top" 
                             style="height: 150px; object-fit: cover; border-radius: 15px 15px 0 0;">
                        <div class="card-body">
                            <h6 class="card-title" style="color: #1B5E20;">{{ $lain->nama }}</h6>
                            <a href="{{ route('wisata.detail', $lain->slug) }}" 
                               class="btn btn-sm" 
                               style="background: #2E7D32; color: white; border-radius: 30px; padding: 5px 15px;">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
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
                <button type="button" class="btn" style="background: #FF8F00; color: white; border-radius: 30px; padding: 8px 30px;" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.sticky-top {
    position: sticky;
    top: 100px;
    z-index: 1020;
}

.info-item {
    font-size: 1rem;
}

.info-item i {
    font-size: 1.2rem;
    width: 25px;
}

.breadcrumb-item + .breadcrumb-item::before {
    color: #FF8F00;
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