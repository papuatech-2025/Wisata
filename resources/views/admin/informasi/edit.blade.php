@extends('layouts.app')

@section('title', 'Edit Informasi')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="mt-4" style="color: #2E7D32;">
                <i class="bi bi-pencil-square me-2" style="color: #FF8F00;"></i>
                Edit {{ $informasi->tipe_label }}
            </h1>
            <ol class="breadcrumb mb-0 bg-transparent p-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" style="color: #2E7D32;">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.informasi.index', ['tipe' => $informasi->tipe]) }}" style="color: #2E7D32;">Informasi Wisata</a></li>
                <li class="breadcrumb-item active">Edit: {{ $informasi->nama }}</li>
            </ol>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.informasi.update', $informasi) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="tipe" value="{{ $informasi->tipe }}">
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" 
                               value="{{ old('nama', $informasi->nama) }}" required>
                        @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Lokasi</label>
                        <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $informasi->lokasi) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kontak (Telepon/WA)</label>
                        <input type="text" name="kontak" class="form-control" value="{{ old('kontak', $informasi->kontak) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jam Operasional</label>
                        <input type="text" name="jam_operasional" class="form-control" value="{{ old('jam_operasional', $informasi->jam_operasional) }}" 
                               placeholder="Contoh: 08:00 - 17:00 WIT">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga (jika ada)</label>
                        <input type="text" name="harga" class="form-control" value="{{ old('harga', $informasi->harga) }}" 
                               placeholder="Contoh: Rp 25.000 / Rp 100K+">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Urutan Tampil</label>
                        <input type="number" name="urutan" class="form-control" value="{{ old('urutan', $informasi->urutan ?? 0) }}">
                        <small class="text-muted">Semakin kecil angka, semakin atas tampilannya</small>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Deskripsi <span class="text-danger">*</span></label>
                        <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" 
                                  rows="5" required>{{ old('deskripsi', $informasi->deskripsi) }}</textarea>
                        @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Gambar Saat Ini</label>
                        @if($informasi->gambar)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $informasi->gambar) }}" 
                                 alt="{{ $informasi->nama }}" 
                                 style="width: 150px; height: 150px; object-fit: cover; border-radius: 10px;">
                        </div>
                        @else
                        <div class="mb-2 text-muted">
                            <i class="bi bi-image"></i> Belum ada gambar
                        </div>
                        @endif
                        <label class="form-label">Ganti Gambar (biarkan kosong jika tidak diganti)</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                        <small class="text-muted">Format: JPG, JPEG, PNG (Max: 2MB)</small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Fasilitas (pisahkan dengan koma)</label>
                        @php
                            $fasilitasValue = '';
                            if (is_array(old('fasilitas', $informasi->fasilitas))) {
                                $fasilitasValue = implode(', ', old('fasilitas', $informasi->fasilitas ?? []));
                            } else {
                                $fasilitasValue = old('fasilitas', $informasi->fasilitas);
                            }
                        @endphp
                        <input type="text" name="fasilitas" class="form-control" 
                               value="{{ $fasilitasValue }}" 
                               placeholder="Contoh: Parkir, Toilet, Mushola">
                        <small class="text-muted">Pisahkan dengan koma (,)</small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="status" value="1" id="status" 
                                   {{ old('status', $informasi->status) ? 'checked' : '' }}>
                            <label class="form-check-label" for="status">
                                Aktif (Ditampilkan di halaman publik)
                            </label>
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary rounded-pill px-5">
                        <i class="bi bi-save me-2"></i> Update
                    </button>
                    <a href="{{ route('admin.informasi.index', ['tipe' => $informasi->tipe]) }}" 
                       class="btn btn-outline-secondary rounded-pill px-5">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection