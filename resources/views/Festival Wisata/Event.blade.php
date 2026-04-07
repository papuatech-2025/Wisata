{{-- resources/views/event.blade.php --}}
@extends('layouts.appi')

@section('content')

<!-- Event & Festival Wamena Section -->
<section id="event-festival" class="section">
    <div class="container section-title" data-aos="fade-up">
        <h2>Event & Festival Wamena</h2>
        <p>Kalender budaya tahunan di Lembah Baliem, Papua Pegunungan</p>
    </div>

    <div class="container">>

        <div class="row gy-4 mb-5">
            @forelse($eventsUpcoming as $event)
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="card h-100 shadow-sm hover-effect border-0">
                    <div class="position-relative">
                        @if($event->gambar)
                            <img src="{{ asset('storage/' . $event->gambar) }}" 
                                 class="card-img-top" 
                                 alt="{{ $event->nama }}" 
                                 style="height: 200px; object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="bi bi-calendar-event fs-1 text-primary"></i>
                            </div>
                        @endif
                        <span class="badge bg-primary position-absolute top-0 end-0 m-2">
                            {{ $event->status_event }}
                        </span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">{{ $event->nama }}</h5>
                        <div class="d-flex mb-2">
                            <i class="bi bi-calendar3 text-primary me-2"></i>
                            <small class="text-muted">{{ $event->tanggal_formatted }}</small>
                        </div>
                        <div class="d-flex mb-2">
                            <i class="bi bi-geo-alt text-danger me-2"></i>
                            <small class="text-muted">{{ $event->lokasi }}</small>
                        </div>
                        @if($event->harga)
                        <div class="d-flex mb-2">
                            <i class="bi bi-ticket text-success me-2"></i>
                            <small class="text-muted fw-bold">{{ $event->harga }}</small>
                        </div>
                        @endif
                        <p class="card-text">{{ Str::limit($event->deskripsi, 100) }}</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            @if($event->jam_mulai)
                                <small class="text-muted"><i class="bi bi-clock me-1"></i> {{ $event->jam_mulai }} - {{ $event->jam_selesai }}</small>
                            @endif
                            <a href="{{ route('event.detail', $event->slug) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-calendar-x fs-1 text-muted"></i>
                <h5 class="text-muted mt-3">Belum ada event mendatang</h5>
                <p class="text-muted">Pantau terus untuk informasi event terbaru</p>
            </div>
            @endforelse
        </div>      

    </div>
</section>

<style>
.hover-effect {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.hover-effect:hover {
    transform: translateY(-5px);
    box-shadow: 0 1rem 2rem rgba(0,0,0,.15)!important;
}
.card {
    border-radius: 12px;
    overflow: hidden;
}
.badge {
    padding: 6px 12px;
}
</style>

@endsection