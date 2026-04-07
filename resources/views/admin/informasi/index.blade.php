@extends('layouts.app')

@section('title', 'Informasi Wisata')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="mt-4" style="color: #2E7D32;">
                <i class="bi bi-info-circle me-2" style="color: #FF8F00;"></i>
                Informasi Wisata
            </h1>
            <ol class="breadcrumb mb-0 bg-transparent p-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" style="color: #2E7D32;">Dashboard</a></li>
                <li class="breadcrumb-item active">Informasi Wisata</li>
            </ol>
        </div>
        <a href="{{ route('admin.informasi.create') }}?tipe={{ $tipe }}" class="btn btn-primary rounded-pill px-4">
            <i class="bi bi-plus-circle me-1"></i> Tambah {{ ucfirst($tipe) }}
        </a>
    </div>

    <!-- Tab Menu -->
    <ul class="nav nav-tabs mb-4">
        <li class="nav-item">
            <a class="nav-link {{ $tipe == 'transportasi' ? 'active' : '' }}" 
               href="{{ route('admin.informasi.index', ['tipe' => 'transportasi']) }}">
                <i class="bi bi-bus-front me-1"></i> Transportasi
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $tipe == 'akomodasi' ? 'active' : '' }}" 
               href="{{ route('admin.informasi.index', ['tipe' => 'akomodasi']) }}">
                <i class="bi bi-house me-1"></i> Akomodasi
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $tipe == 'kuliner' ? 'active' : '' }}" 
               href="{{ route('admin.informasi.index', ['tipe' => 'kuliner']) }}">
                <i class="bi bi-cup-hot me-1"></i> Kuliner
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $tipe == 'profil' ? 'active' : '' }}" 
               href="{{ route('admin.informasi.index', ['tipe' => 'profil']) }}">
                <i class="bi bi-building me-1"></i> Profil Wisata
            </a>
        </li>
    </ul>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0">Gambar</th>
                            <th class="border-0">Nama</th>
                            <th class="border-0">Lokasi</th>
                            <th class="border-0">Kontak</th>
                            <th class="border-0">Jam Operasional</th>
                            <th class="border-0">Status</th>
                            <th class="border-0">Urutan</th>
                            <th class="border-0">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($informasi as $item)
                        <tr>
                            <td>
                                @if($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}" 
                                     alt="{{ $item->nama }}" 
                                     style="width: 60px; height: 60px; object-fit: cover; border-radius: 10px;">
                                @else
                                <div style="width: 60px; height: 60px; background: #f0f0f0; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-image text-muted"></i>
                                </div>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $item->nama }}</td>
                            <td><i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $item->lokasi ?? '-' }}</td>
                            <td>{{ $item->kontak ?? '-' }}</td>
                            <td>{{ $item->jam_operasional ?? '-' }}</td>
                            <td>
                                @if($item->status)
                                <span class="badge bg-success">Aktif</span>
                                @else
                                <span class="badge bg-secondary">Tidak Aktif</span>
                                @endif
                            </td>
                            <td>
                                <input type="number" class="form-control form-control-sm" 
                                       value="{{ $item->urutan }}" style="width: 60px;" 
                                       data-id="{{ $item->id }}"
                                       onchange="updateUrutan(this)">
                            </td>
                            <td>
                                <a href="{{ route('admin.informasi.edit', $item) }}" 
                                   class="btn btn-sm btn-outline-primary rounded-circle me-1"
                                   style="width: 32px; height: 32px; padding: 0;">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.informasi.destroy', $item) }}" 
                                      method="POST" 
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-sm btn-outline-danger rounded-circle"
                                            style="width: 32px; height: 32px; padding: 0;">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                                <h5 class="text-muted">Belum ada data {{ $tipe }}</h5>
                                <a href="{{ route('admin.informasi.create') }}?tipe={{ $tipe }}" class="btn btn-primary mt-3">
                                    Tambah Sekarang
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-4">
                {{ $informasi->links() }}
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function updateUrutan(element) {
    var id = element.getAttribute('data-id');
    var urutan = element.value;
    
    fetch('{{ route("admin.informasi.update-urutan") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ id: id, urutan: urutan })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Tampilkan notifikasi sukses (opsional)
            console.log('Urutan berhasil diupdate');
        } else {
            alert('Gagal mengupdate urutan');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan');
    });
}
</script>
@endpush
@endsection