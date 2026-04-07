@extends('layouts.app')

@section('title', 'Event & Festival')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="mt-4" style="color: #2E7D32;">
                <i class="bi bi-calendar-event me-2" style="color: #FF8F00;"></i>
                Event & Festival
            </h1>
            <ol class="breadcrumb mb-0 bg-transparent p-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" style="color: #2E7D32;">Dashboard</a></li>
                <li class="breadcrumb-item active">Event & Festival</li>
            </ol>
        </div>
        <a href="{{ route('admin.event.create') }}" class="btn btn-primary rounded-pill px-4">
            <i class="bi bi-plus-circle me-1"></i> Tambah Event
        </a>
    </div>

    <!-- Filter Status -->
    <ul class="nav nav-tabs mb-4">
        <li class="nav-item">
            <a class="nav-link {{ $status == 'semua' ? 'active' : '' }}" 
               href="{{ route('admin.event.index', ['status' => 'semua']) }}">
                <i class="bi bi-list-ul me-1"></i> Semua
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $status == 'upcoming' ? 'active' : '' }}" 
               href="{{ route('admin.event.index', ['status' => 'upcoming']) }}">
                <i class="bi bi-calendar-week me-1"></i> Akan Datang
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $status == 'past' ? 'active' : '' }}" 
               href="{{ route('admin.event.index', ['status' => 'past']) }}">
                <i class="bi bi-clock-history me-1"></i> Sudah Berlalu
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
                            <th class="border-0">Nama Event</th>
                            <th class="border-0">Lokasi</th>
                            <th class="border-0">Tanggal</th>
                            <th class="border-0">Status Event</th>
                            <th class="border-0">Status Tampil</th>
                            <th class="border-0">Aksi</th>
                        </thead>
                    <tbody>
                        @forelse($events as $item)
                        <tr>
                            <td>
                                @if($item->gambar)
                                <img src="{{ asset('storage/' . $item->gambar) }}" 
                                     alt="{{ $item->nama }}" 
                                     style="width: 60px; height: 60px; object-fit: cover; border-radius: 10px;">
                                @else
                                <div style="width: 60px; height: 60px; background: #f0f0f0; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-calendar-event text-muted"></i>
                                </div>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $item->nama }}</td>
                            <td><i class="bi bi-geo-alt-fill text-danger me-1"></i>{{ $item->lokasi }}</td>
                            <td>
                                <small>{{ $item->tanggal_formatted }}</small>
                                @if($item->jam_mulai)
                                    <br><small class="text-muted">{{ $item->jam_mulai }} - {{ $item->jam_selesai }}</small>
                                @endif
                            </td>
                            <td>
                                @if($item->status_event == 'Akan Datang')
                                    <span class="badge bg-primary">Akan Datang</span>
                                @elseif($item->status_event == 'Berlangsung')
                                    <span class="badge bg-success">Berlangsung</span>
                                @else
                                    <span class="badge bg-secondary">Selesai</span>
                                @endif
                            </td>
                            <td>
                                @if($item->status)
                                <span class="badge bg-success">Aktif</span>
                                @else
                                <span class="badge bg-secondary">Tidak Aktif</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.event.edit', $item) }}" 
                                   class="btn btn-sm btn-outline-primary rounded-circle me-1"
                                   style="width: 32px; height: 32px; padding: 0;">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.event.destroy', $item) }}" 
                                      method="POST" 
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus event ini?')">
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
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                                <h5 class="text-muted">Belum ada data event</h5>
                                <a href="{{ route('admin.event.create') }}" class="btn btn-primary mt-3">
                                    Tambah Event Sekarang
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="mt-4">
                {{ $events->links() }}
            </div>
        </div>
    </div>
</div>
@endsection