{{-- resources/views/Festival Wisata/detail.blade.php --}}
@extends('layouts.appi')

@section('title', $event->nama)

@section('content')

<!-- Detail Event Section -->
<section id="detail-event" class="section">
    <div class="container">

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/" style="color: #2E7D32;">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('event') }}" style="color: #2E7D32;">Event & Festival</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $event->nama }}</li>
            </ol>
        </nav>

        <div class="row g-4">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Header Event -->
                <div class="mb-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        @if($event->status_event == 'Akan Datang')
                            <span class="badge bg-primary px-3 py-2 rounded-pill">
                                <i class="bi bi-calendar-check me-1"></i> Akan Datang
                            </span>
                        @elseif($event->status_event == 'Berlangsung')
                            <span class="badge bg-success px-3 py-2 rounded-pill">
                                <i class="bi bi-play-circle me-1"></i> Berlangsung
                            </span>
                        @else
                            <span class="badge bg-secondary px-3 py-2 rounded-pill">
                                <i class="bi bi-check-circle me-1"></i> Selesai
                            </span>
                        @endif
                        @if($event->status)
                            <span class="badge bg-info px-3 py-2 rounded-pill">
                                <i class="bi bi-eye me-1"></i> Aktif
                            </span>
                        @endif
                    </div>
                    
                    <h1 class="display-5 fw-bold mb-3" style="color: #2E7D32;">{{ $event->nama }}</h1>
                    
                    <div class="d-flex flex-wrap gap-4 mb-4">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-calendar-event text-primary fs-4 me-2"></i>
                            <div>
                                <div class="small text-muted">Tanggal</div>
                                <strong>{{ \Carbon\Carbon::parse($event->tanggal_mulai)->format('d M Y') }} - {{ \Carbon\Carbon::parse($event->tanggal_selesai)->format('d M Y') }}</strong>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-geo-alt text-danger fs-4 me-2"></i>
                            <div>
                                <div class="small text-muted">Lokasi</div>
                                <strong>{{ $event->lokasi }}</strong>
                            </div>
                        </div>
                        @if($event->jam_mulai)
                        <div class="d-flex align-items-center">
                            <i class="bi bi-clock text-info fs-4 me-2"></i>
                            <div>
                                <div class="small text-muted">Waktu</div>
                                <strong>{{ $event->jam_mulai }} - {{ $event->jam_selesai }} WIT</strong>
                            </div>
                        </div>
                        @endif
                        @if($event->harga)
                        <div class="d-flex align-items-center">
                            <i class="bi bi-ticket text-success fs-4 me-2"></i>
                            <div>
                                <div class="small text-muted">Harga Tiket</div>
                                <strong class="text-success">{{ $event->harga }}</strong>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Gambar Utama -->
                <div class="mb-5">
                    @if($event->gambar)
                        <img src="{{ asset('storage/' . $event->gambar) }}" 
                             alt="{{ $event->nama }}" 
                             class="img-fluid rounded-4 w-100 shadow-sm"
                             style="max-height: 500px; object-fit: cover;">
                    @else
                        <div class="bg-light rounded-4 d-flex align-items-center justify-content-center" style="height: 400px;">
                            <i class="bi bi-calendar-event fs-1 text-muted"></i>
                        </div>
                    @endif
                </div>

                <!-- Deskripsi -->
                <div class="mb-5">
                    <h4 class="mb-3" style="color: #2E7D32;">
                        <i class="bi bi-file-text me-2" style="color: #FF8F00;"></i>
                        Tentang Event
                    </h4>
                    <div class="event-description">
                        {!! nl2br(e($event->deskripsi)) !!}
                    </div>
                </div>

                <!-- Galeri -->
                @if($event->galeri && count($event->galeri) > 0)
                <div class="mb-5">
                    <h4 class="mb-3" style="color: #2E7D32;">
                        <i class="bi bi-images me-2" style="color: #FF8F00;"></i>
                        Galeri Event
                    </h4>
                    <div class="row g-3">
                        @foreach($event->galeri as $gambar)
                        @php
                            $gambarUrl = asset('storage/' . $gambar);
                        @endphp
                        <div class="col-4 col-md-3">
                            <img src="{{ $gambarUrl }}" 
                                 class="img-fluid rounded-3 cursor-pointer" 
                                 style="height: 120px; width: 100%; object-fit: cover; cursor: pointer;"
                                 data-image="{{ $gambarUrl }}"
                                 onclick="openModal(this.getAttribute('data-image'))">
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Kontak & Informasi Tambahan -->
                @if($event->kontak)
                <div class="mb-5">
                    <h4 class="mb-3" style="color: #2E7D32;">
                        <i class="bi bi-telephone me-2" style="color: #FF8F00;"></i>
                        Kontak & Informasi
                    </h4>
                    <div class="card border-0 bg-light">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-telephone-fill text-success me-3 fs-5"></i>
                                <span>{{ $event->kontak }}</span>
                            </div>
                            @if($event->jam_mulai)
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-clock-fill text-primary me-3 fs-5"></i>
                                <span>{{ $event->jam_mulai }} - {{ $event->jam_selesai }} WIT</span>
                            </div>
                            @endif
                            @if($event->harga)
                            <div class="d-flex align-items-center">
                                <i class="bi bi-tag-fill text-warning me-3 fs-5"></i>
                                <span>{{ $event->harga }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                <!-- Tombol Aksi -->
                <div class="d-flex gap-3">
                    <a href="#" class="btn btn-primary rounded-pill px-4 py-2">
                        <i class="bi bi-calendar-plus me-2"></i> Jadwalkan Kunjungan
                    </a>
                    <a href="#" class="btn btn-outline-primary rounded-pill px-4 py-2" onclick="window.print()">
                        <i class="bi bi-printer me-2"></i> Cetak Informasi
                    </a>
                    <a href="{{ route('event') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2">
                        <i class="bi bi-arrow-left me-2"></i> Kembali
                    </a>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Info Box -->
                <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
                    <div class="card-header bg-primary text-white border-0 py-3">
                        <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i> Informasi Event</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3 pb-3 border-bottom">
                            <div class="small text-muted mb-1">Status Event</div>
                            @if($event->status_event == 'Akan Datang')
                                <h6 class="text-primary mb-0">
                                    <i class="bi bi-calendar-check me-1"></i> Akan Datang
                                </h6>
                                <small class="text-muted">Hitung mundur:</small>
                                <div class="countdown-timer mt-1" data-date="{{ $event->tanggal_mulai }}">
                                    <span class="fw-bold text-primary">-</span>
                                </div>
                            @elseif($event->status_event == 'Berlangsung')
                                <h6 class="text-success mb-0">
                                    <i class="bi bi-play-circle me-1"></i> Sedang Berlangsung
                                </h6>
                            @else
                                <h6 class="text-secondary mb-0">
                                    <i class="bi bi-check-circle me-1"></i> Telah Selesai
                                </h6>
                            @endif
                        </div>
                        
                        <div class="mb-3 pb-3 border-bottom">
                            <div class="small text-muted mb-1">Lokasi</div>
                            <h6 class="mb-0">{{ $event->lokasi }}</h6>
                            <a href="https://maps.google.com/?q={{ urlencode($event->lokasi) }}" target="_blank" class="small text-primary mt-1 d-inline-block">
                                <i class="bi bi-map me-1"></i> Lihat di Google Maps
                            </a>
                        </div>
                        
                        @if($event->kontak)
                        <div class="mb-3 pb-3 border-bottom">
                            <div class="small text-muted mb-1">Kontak</div>
                            <h6 class="mb-0">{{ $event->kontak }}</h6>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $event->kontak) }}" target="_blank" class="small text-success mt-1 d-inline-block">
                                <i class="bi bi-whatsapp me-1"></i> Hubungi via WhatsApp
                            </a>
                        </div>
                        @endif
                        
                        @if($event->harga)
                        <div class="mb-3 pb-3 border-bottom">
                            <div class="small text-muted mb-1">Harga Tiket</div>
                            <h6 class="text-success mb-0">{{ $event->harga }}</h6>
                        </div>
                        @endif
                        
                        <div class="mt-3">
                            <a href="#" class="btn btn-success w-100 mb-2">
                                <i class="bi bi-whatsapp me-2"></i> Tanya Pemandu
                            </a>
                            <a href="#" class="btn btn-outline-primary w-100">
                                <i class="bi bi-share me-2"></i> Bagikan Event
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Event Terkait -->
        @if($relatedEvents && $relatedEvents->count() > 0)
        <div class="row mt-5">
            <div class="col-12">
                <h4 class="mb-4" style="color: #2E7D32;">
                    <i class="bi bi-calendar-heart me-2" style="color: #FF8F00;"></i>
                    Event Terkait
                </h4>
            </div>
            @foreach($relatedEvents as $related)
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 hover-card">
                    <div class="position-relative">
                        @if($related->gambar)
                            <img src="{{ asset('storage/' . $related->gambar) }}" 
                                 class="card-img-top" 
                                 alt="{{ $related->nama }}"
                                 style="height: 160px; object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 160px;">
                                <i class="bi bi-calendar-event fs-1 text-primary"></i>
                            </div>
                        @endif
                        <span class="badge bg-primary position-absolute top-0 end-0 m-2">{{ $related->status_event }}</span>
                    </div>
                    <div class="card-body">
                        <h6 class="fw-bold">{{ $related->nama }}</h6>
                        <small class="text-muted d-block mb-2">
                            <i class="bi bi-calendar3 me-1"></i> {{ \Carbon\Carbon::parse($related->tanggal_mulai)->format('d M Y') }}
                        </small>
                        <small class="text-muted d-block">
                            <i class="bi bi-geo-alt me-1"></i> {{ $related->lokasi }}
                        </small>
                        <a href="{{ route('event.detail', $related->slug) }}" class="btn btn-sm btn-outline-primary mt-3 w-100">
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
.event-description {
    line-height: 1.8;
    color: #555;
}
.cursor-pointer {
    cursor: pointer;
}
.countdown-timer {
    font-size: 1rem;
}
.sticky-top {
    position: sticky;
    top: 100px;
    z-index: 1020;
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
    var modalImage = document.getElementById('modalImage');
    if (modalImage) {
        modalImage.src = imageSrc;
        var modalElement = document.getElementById('imageModal');
        var modal = new bootstrap.Modal(modalElement);
        modal.show();
    }
}

function updateCountdown() {
    var timers = document.querySelectorAll('.countdown-timer');
    for (var i = 0; i < timers.length; i++) {
        var el = timers[i];
        var targetDateStr = el.getAttribute('data-date');
        if (!targetDateStr) continue;
        
        var targetDate = new Date(targetDateStr);
        var now = new Date();
        var diff = targetDate - now;
        
        if (diff <= 0) {
            el.innerHTML = '<span class="text-success">Event sedang berlangsung!</span>';
            continue;
        }
        
        var days = Math.floor(diff / (1000 * 60 * 60 * 24));
        var hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        var minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        
        el.innerHTML = '<span class="fw-bold text-primary">' + days + ' hari</span> ' +
                       '<span class="fw-bold text-primary">' + hours + ' jam</span> ' +
                       '<span class="fw-bold text-primary">' + minutes + ' menit</span>';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    updateCountdown();
    setInterval(updateCountdown, 60000);
});
</script>

@endsection