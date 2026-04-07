@extends('layouts.appi')

@section('content')
<!-- Rekomendasi Wisata Section -->
<section id="wisata-wamena" class="section">
    <div class="container section-title" data-aos="fade-up">
        <h2>Rekomendasi Wisata Wamena</h2>
        <p>Jelajahi keajaiban alam dan budaya Lembah Baliem, Papua Pegunungan</p>
    </div>

    <div class="container">
        <div class="row gy-4" id="wisata-grid">
            @forelse($wisata as $item)
            <div class="col-lg-4 col-md-6 filter-item filter-{{ strtolower($item->kategori) }}" data-aos="fade-up" data-aos-delay="200">
                <div class="card h-100 shadow-sm hover-effect">
                    <div class="position-relative">
                        <img src="{{ $item->gambar ? asset('storage/' . $item->gambar) : 'https://via.placeholder.com/400x300' }}" 
                             class="card-img-top" 
                             alt="{{ $item->nama }}" 
                             style="height: 220px; object-fit: cover;">
                        <span class="badge bg-warning position-absolute top-0 end-0 m-2">
                            <i class="bi bi-star-fill text-warning"></i> {{ number_format($item->rating, 1) }}
                        </span>
                        <span class="badge bg-primary position-absolute top-0 start-0 m-2">{{ $item->kategori }}</span>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="card-title mb-0">{{ $item->nama }}</h5>
                            <small class="text-muted">
                                <i class="bi bi-geo-alt-fill text-danger"></i> {{ $item->lokasi }}
                            </small>
                        </div>
                        <p class="card-text text-muted small mb-2">
                            <i class="bi bi-clock"></i> {{ $item->jam_operasional ?? '24 Jam' }}
                        </p>
                        <p class="card-text">{{ Str::limit($item->deskripsi, 100) }}</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div>
                                <span class="h5 text-primary mb-0">{{ $item->harga_formatted }}</span>
                            </div>
                            <a href="{{ route('wisata.detail', $item->slug) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top-0">
                        <small class="text-muted">
                            <i class="bi bi-suit-heart"></i> {{ $item->total_review }} ulasan
                        </small>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                <h4 class="text-muted">Belum ada data wisata</h4>
            </div>
            @endforelse
        </div>
    </div>
</section>

@push('scripts')
<script>
    // Filter JavaScript
    document.querySelectorAll('[data-filter]').forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class
            document.querySelectorAll('[data-filter]').forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            const filter = this.dataset.filter;
            const items = document.querySelectorAll('.filter-item');
            
            items.forEach(item => {
                if (filter === '*' || item.classList.contains(filter)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
</script>
@endpush
@endsection