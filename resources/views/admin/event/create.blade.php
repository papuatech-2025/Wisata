@extends('layouts.app')

@section('title', 'Tambah Event')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="mt-4" style="color: #2E7D32;">
                <i class="bi bi-plus-circle me-2" style="color: #FF8F00;"></i>
                Tambah Event & Festival
            </h1>
            <ol class="breadcrumb mb-0 bg-transparent p-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" style="color: #2E7D32;">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.event.index') }}" style="color: #2E7D32;">Event & Festival</a></li>
                <li class="breadcrumb-item active">Tambah</li>
            </ol>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.event.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Event <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" 
                               value="{{ old('nama') }}" required>
                        @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Lokasi <span class="text-danger">*</span></label>
                        <input type="text" name="lokasi" class="form-control @error('lokasi') is-invalid @enderror" 
                               value="{{ old('lokasi') }}" required>
                        @error('lokasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid @enderror" 
                               value="{{ old('tanggal_mulai') }}" required>
                        @error('tanggal_mulai')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_selesai" class="form-control @error('tanggal_selesai') is-invalid @enderror" 
                               value="{{ old('tanggal_selesai') }}" required>
                        @error('tanggal_selesai')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jam Mulai</label>
                        <input type="time" name="jam_mulai" class="form-control" value="{{ old('jam_mulai') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jam Selesai</label>
                        <input type="time" name="jam_selesai" class="form-control" value="{{ old('jam_selesai') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kontak (Telepon/WA)</label>
                        <input type="text" name="kontak" class="form-control" value="{{ old('kontak') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga Tiket</label>
                        <input type="text" name="harga" class="form-control" value="{{ old('harga') }}" 
                               placeholder="Contoh: Gratis / Rp 50.000">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Urutan Tampil</label>
                        <input type="number" name="urutan" class="form-control" value="{{ old('urutan', 0) }}">
                        <small class="text-muted">Semakin kecil angka, semakin atas tampilannya</small>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Deskripsi <span class="text-danger">*</span></label>
                        <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" 
                                  rows="5" required>{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Gambar Utama</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                        <small class="text-muted">Format: JPG, JPEG, PNG (Max: 2MB)</small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Galeri (Bisa pilih banyak)</label>
                        <input type="file" name="galeri[]" class="form-control" multiple accept="image/*">
                        <small class="text-muted">Format: JPG, JPEG, PNG (Max: 2MB per file)</small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="status" value="1" id="status" checked>
                            <label class="form-check-label" for="status">
                                Aktif (Ditampilkan di halaman publik)
                            </label>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary rounded-pill px-5">
                        <i class="bi bi-save me-2"></i> Simpan
                    </button>
                    <a href="{{ route('admin.event.index') }}" class="btn btn-outline-secondary rounded-pill px-5">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection