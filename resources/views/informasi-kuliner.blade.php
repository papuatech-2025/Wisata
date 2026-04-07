@extends('layouts.appi')

@section('title', 'Kuliner Khas Wamena')

@section('content')

<!-- Header Section -->
<section class="page-header py-2">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <i class="bi {{ $icon }} fs-2 mb-1 d-block text-dark"></i>
                <h1 class="h3 fw-bold mb-1 text-dark">{{ $title }}</h1>
                <p class="small text-secondary mb-0">Nikmati kelezatan makanan khas Lembah Baliem</p>
            </div>
        </div>
    </div>
</section>

<!-- Content Section -->
<section class="py-5">
    <div class="container">
        @if($data && count($data) > 0)
            <div class="row g-4">
                @foreach($data as $item)
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100 border-0 shadow-sm hover-card rounded-4 overflow-hidden">
                        <div class="position-relative">
                            @if($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}" 
                                     class="card-img-top" 
                                     alt="{{ $item->nama }}" 
                                     style="height: 200px; object-fit: cover;">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="bi {{ $icon }} fs-1 text-warning"></i>
                                </div>
                            @endif
                        </div>
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold fs-4">{{ $item->nama }}</h5>
                            @if($item->deskripsi)
                                <p class="card-text text-muted">{{ Str::limit($item->deskripsi, 120) }}</p>
                            @endif
                            <div class="mt-3">
                                @if($item->lokasi)
                                    <p class="mb-2"><i class="bi bi-geo-alt-fill text-danger me-2"></i> {{ $item->lokasi }}</p>
                                @endif
                                @if($item->kontak)
                                    <p class="mb-2"><i class="bi bi-telephone-fill text-success me-2"></i> {{ $item->kontak }}</p>
                                @endif
                                @if($item->jam_operasional)
                                    <p class="mb-2"><i class="bi bi-clock-fill text-primary me-2"></i> {{ $item->jam_operasional }}</p>
                                @endif
                                @if($item->harga)
                                    <p class="mb-2"><i class="bi bi-tag-fill text-warning me-2"></i> {{ $item->harga }}</p>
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
                    <h5 class="fw-bold">🍽️ Makanan Khas:</h5>
                    <ul class="list-unstyled">
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i> Ubi Jalar (semua warna)</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i> Babi Panggang</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i> Papeda</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i> Ikan Bubara</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i> Sayur Miskram</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h5 class="fw-bold">☕ Minuman Khas:</h5>
                    <ul class="list-unstyled">
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i> Air tebu asli</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i> Kopi Wamena</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i> Teh hijau lokal</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i> Nira (tuak manis)</li>
                    </ul>
                </div>
            </div>
            <p class="text-muted small mt-3 text-center"><i class="bi bi-geo-alt"></i> Rekomendasi tempat makan: Rumah Makan Honai, Pasar Jibama, Hotel Jerman.</p>
        @endif
    </div>
</section>

<style>
.hover-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.hover-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 1rem 2rem rgba(0,0,0,.12) !important;
}
</style>

@endsection