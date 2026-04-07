{{-- resources/views/branda.blade.php --}}
@extends('layouts.appi')

@section('content')
<!-- ===================================================== -->
<!-- HERO SECTION - Versi Lebih Besar & Dramatis -->
<!-- ===================================================== -->
    <section class="hero-section position-relative overflow-hidden"
        style="
        min-height: 100vh;
        background:
        linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.5)),
        url('{{ isset($wisataPopuler) && $wisataPopuler->first() && $wisataPopuler->first()->gambar ? asset('storage/' . $wisataPopuler->first()->gambar) : 'https://images.unsplash.com/photo-1544735716-392fe2489ffa?w=1600' }}');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    ">

    <!-- Overlay Blur -->
    <div class="position-absolute top-0 start-0 w-100 h-100"
        style="backdrop-filter: blur(3px); background: rgba(0,0,0,0.3);"></div>

    <div class="container h-100 d-flex align-items-center justify-content-center position-relative">
        <div class="text-center text-white" data-aos="zoom-in">

            <!-- Judul -->
            <h1 class="fw-bold mb-4"
                style="
                font-size: clamp(4rem, 12vw, 10rem);
                letter-spacing: 0.15em;
                text-shadow: 0 0 40px rgba(0,0,0,0.8);
            ">
                {{ $profil->judul_hero ?? 'WAMENA' }}
            </h1>

            <!-- Garis glow -->
            <div class="mx-auto mb-4"
                style="
                width: 120px;
                height: 5px;
                background: linear-gradient(90deg,#E67E22,#fff,#E67E22);
                border-radius: 50px;
                box-shadow: 0 0 20px #E67E22;
            ">
            </div>

            <!-- Subtitle -->
            <p class="mb-5"
                style="
                font-size: 1.5rem;
                letter-spacing: 0.3em;
                opacity: 0.9;
            ">
                {{ $profil->subtitle_hero ?? 'Lembah Baliem' }}
            </p>

            <!-- BUTTON CTA -->
            <div class="d-flex justify-content-center gap-3 flex-wrap">

                <a href="#content"
                    class="btn btn-warning px-4 py-2 rounded-pill fw-semibold shadow-lg">
                    Jelajahi Wisata
                </a>

                <a href="#testimoni"
                    class="btn btn-outline-light px-4 py-2 rounded-pill">
                    Lihat Testimoni
                </a>

            </div>

            <!-- Scroll -->
            <div class="mt-5">
                <a href="#content" class="text-white">
                    <i class="bi bi-mouse" style="font-size: 2rem;"></i>
                </a>
            </div>

        </div>
    </div>

</section>
<!-- OBJEK WISATA SECTION - Data dari tabel wisata -->
<!-- ===================================================== -->
<section class="py-5">
    <div class="container py-4">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="fw-bold" style="color: #1B5E20;">Objek Wisata</h2>
            <p class="text-muted">Destinasi terbaik yang wajib Anda kunjungi di Lembah Baliem</p>
        </div>
        <div class="row g-4">
            @forelse($wisataPopuler ?? [] as $index => $wisata)
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                <div class="card h-100 border-0 shadow-sm hover-card rounded-4 overflow-hidden">
                    <div class="position-relative">
                        @if($wisata->gambar)
                            <img src="{{ asset('storage/' . $wisata->gambar) }}" 
                                 class="card-img-top" 
                                 alt="{{ $wisata->nama }}" 
                                 style="height: 220px; object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 220px;">
                                <i class="bi bi-image fs-1 text-muted"></i>
                            </div>
                        @endif
                        <span class="badge bg-primary position-absolute top-0 start-0 m-2">{{ $wisata->kategori }}</span>
                        <span class="badge bg-warning position-absolute top-0 end-0 m-2">
                            <i class="bi bi-star-fill text-warning"></i> {{ number_format($wisata->rating, 1) }}
                        </span>
                    </div>
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold fs-4">{{ $wisata->nama }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($wisata->deskripsi, 90) }}</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="text-success fw-semibold">{{ $wisata->harga_formatted }}</span>
                            <a href="{{ route('wisata.detail', $wisata->slug) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                Selengkapnya →
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted"></i>
                <h5 class="text-muted mt-3">Belum ada data wisata</h5>
                <p class="text-muted">Admin akan segera menambahkan wisata terbaru</p>
            </div>
            @endforelse
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('rekomendasi') }}" class="btn btn-outline-success rounded-pill px-5 py-3 fw-semibold">
                Lihat Semua Wisata <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- ===================================================== -->
<!-- EVENT & FESTIVAL SECTION - Data dari tabel events -->
<!-- ===================================================== -->
<section class="py-5 bg-light">
    <div class="container py-4">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="fw-bold" style="color: #1B5E20;">Event & Festival Wisata</h2>
            <p class="text-muted">Momen terbaik menyaksikan kearifan lokal Lembah Baliem</p>
        </div>
        <div class="row g-4">
            @forelse($events ?? [] as $index => $event)
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                <div class="card h-100 border-0 shadow-sm hover-card rounded-4 overflow-hidden">
                    <div class="position-relative">
                        @if($event->gambar)
                            <img src="{{ asset('storage/' . $event->gambar) }}" 
                                 class="card-img-top" 
                                 alt="{{ $event->nama }}" 
                                 style="height: 200px; object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="bi bi-calendar-event fs-1 text-muted"></i>
                            </div>
                        @endif
                        <span class="badge bg-danger position-absolute top-0 end-0 m-3 rounded-pill px-3 py-2">
                            {{ \Carbon\Carbon::parse($event->tanggal_mulai)->isoFormat('MMM Y') }}
                        </span>
                    </div>
                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold fs-4">{{ $event->nama }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($event->deskripsi, 80) }}</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            @if($event->harga)
                                <span class="text-primary fw-semibold">{{ $event->harga }}</span>
                            @else
                                <span class="text-success fw-semibold">Gratis</span>
                            @endif
                            <a href="{{ route('event.detail', $event->slug) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                Selengkapnya →
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-calendar-x fs-1 text-muted"></i>
                <h5 class="text-muted mt-3">Belum ada data event</h5>
                <p class="text-muted">Event terbaru akan hadir segera</p>
            </div>
            @endforelse
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('event') }}" class="btn btn-outline-primary rounded-pill px-5 py-3 fw-semibold">
                Lihat Semua Event <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- ===================================================== -->
<!-- INFORMASI WISATA SECTION (Transportasi, Akomodasi, Kuliner) -->
<!-- ===================================================== -->
<section class="py-5">
    <div class="container py-4">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="fw-bold" style="color: #1B5E20;">Informasi Wisata Wamena</h2>
            <p class="text-muted">Panduan lengkap sebelum menjelajahi Lembah Baliem</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6" data-aos="fade-up">
                <div class="card h-100 border-0 shadow-sm text-center p-4 hover-card rounded-4">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-bus-front fs-1 text-primary"></i>
                    </div>
                    <h4 class="fw-bold">Transportasi</h4>
                    <p class="text-muted">Informasi penerbangan, sewa mobil, dan transportasi lokal di Wamena.</p>
                    <a href="{{ route('informasi.transportasi') }}" class="btn btn-link text-primary fw-semibold mt-auto">Selengkapnya →</a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="card h-100 border-0 shadow-sm text-center p-4 hover-card rounded-4">
                    <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-house-door fs-1 text-success"></i>
                    </div>
                    <h4 class="fw-bold">Akomodasi</h4>
                    <p class="text-muted">Rekomendasi hotel, homestay, dan penginapan tradisional Honai.</p>
                    <a href="{{ route('informasi.akomodasi') }}" class="btn btn-link text-success fw-semibold mt-auto">Selengkapnya →</a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="card h-100 border-0 shadow-sm text-center p-4 hover-card rounded-4">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-cup-hot fs-1 text-warning"></i>
                    </div>
                    <h4 class="fw-bold">Kuliner Khas</h4>
                    <p class="text-muted">Ubi jalar, babi panggang, papeda, dan kopi Wamena yang terkenal.</p>
                    <a href="{{ route('informasi.kuliner') }}" class="btn btn-link text-warning fw-semibold mt-auto">Selengkapnya →</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================================================== -->
<!-- TESTIMONI SECTION -->
<!-- ===================================================== -->
<section class="py-5" style="background-color: #a8c0b0;">
    <div class="container">
        <div class="row">
            <div class="col-12" data-aos="fade-right">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-3">Masukkan Testimoni Anda</h5>

                        <form action="#" method="POST">
                            @csrf

                            <div class="row g-3 align-items-center">
                                
                                <!-- Input Nama -->
                                <div class="col-md-4">
                                    <input type="text" 
                                        class="form-control rounded-pill bg-light border-0" 
                                        placeholder="Nama Anda">
                                </div>

                                <!-- Input Pesan -->
                                <div class="col-md-6">
                                    <textarea 
                                        class="form-control bg-light border-0 rounded-pill" 
                                        rows="1"
                                        placeholder="Pesan Anda"></textarea>
                                </div>

                                <!-- Tombol -->
                                <div class="col-md-2 text-end">
                                    <button type="submit" 
                                        class="btn btn-dark rounded-pill px-3">
                                        <i class="bi bi-send"></i>
                                    </button>
                                </div>

                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<style>
/* ===== Gaya tambahan ===== */
.hero-section {
    min-height: 90vh;
    position: relative;
}
.hero-section .hero-bg {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 0;
}
.hover-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.hover-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 1rem 2rem rgba(0,0,0,.12) !important;
}
.btn-primary {
    background: linear-gradient(135deg, #2E7D32, #1B5E20);
    border: none;
    transition: all 0.3s ease;
}
.btn-primary:hover {
    background: linear-gradient(135deg, #1B5E20, #2E7D32);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(46,125,50,0.3);
}
.btn-outline-light {
    border: 2px solid #fff;
    transition: all 0.3s ease;
}
.btn-outline-light:hover {
    background: rgba(255,255,255,0.2);
    transform: translateY(-2px);
}
.btn-outline-success {
    border-color: #2E7D32;
    color: #2E7D32;
}
.btn-outline-success:hover {
    background: #2E7D32;
    border-color: #2E7D32;
}
.btn-outline-primary {
    border-color: #2E7D32;
    color: #2E7D32;
}
.btn-outline-primary:hover {
    background: #2E7D32;
    border-color: #2E7D32;
}
.rating i {
    cursor: pointer;
    transition: color 0.2s;
    color: #dee2e6;
}
.rating i.active,
.rating i:hover {
    color: #FF8F00;
}
.stat-footer {
    transition: transform 0.3s ease;
}
.stat-footer:hover {
    transform: translateY(-5px);
}
@media (max-width: 768px) {
    .hero-section {
        min-height: 70vh;
    }
    .display-3 {
        font-size: 2rem;
    }
}


/* Hero Section Minimalis */
.hero-section {
    position: relative;
    overflow: hidden;
}

.hero-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle at center, transparent 0%, rgba(0,0,0,0.2) 100%);
    pointer-events: none;
}

/* Garis dekoratif */
.hero-divider {
    margin: 20px 0;
}

.divider-line {
    width: 60px;
    height: 2px;
    background: linear-gradient(90deg, transparent, #E67E22, #ffffff, #E67E22, transparent);
    display: inline-block;
}

/* Scroll Indicator */
.scroll-indicator {
    animation: bounce 2s infinite;
}

.scroll-down {
    display: inline-block;
    font-size: 2rem;
    opacity: 0.7;
    transition: all 0.3s ease;
    color: #ffffff;
}

.scroll-down:hover {
    opacity: 1;
    transform: translateY(5px);
    color: var(--sunset-color);
}

@keyframes bounce {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(10px);
    }
}

/* Responsive */
@media (max-width: 768px) {
    .hero-subtitle {
        font-size: 1.2rem !important;
        letter-spacing: 0.2em !important;
    }
    
    .scroll-down {
        font-size: 1.5rem;
    }
}

@media (max-width: 576px) {
    .hero-divider {
        margin: 12px 0;
    }
    
    .divider-line {
        width: 40px;
    }
}
</style>

@push('scripts')
<script>
    AOS.init({
        duration: 800,
        once: true,
        offset: 100
    });
    
    // Rating interaktif
    document.querySelectorAll('.rating i').forEach(function(star) {
        star.addEventListener('mouseover', function() {
            var siblings = Array.from(this.parentElement.children);
            siblings.forEach(function(s) {
                s.classList.remove('active');
            });
            var index = siblings.indexOf(this);
            for (var i = 0; i <= index; i++) {
                siblings[i].classList.add('active');
            }
        });
        star.addEventListener('mouseout', function() {
            var siblings = Array.from(this.parentElement.children);
            siblings.forEach(function(s) {
                s.classList.remove('active');
            });
        });
    });
</script>
@endpush

@endsection