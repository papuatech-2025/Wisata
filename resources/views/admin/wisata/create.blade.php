@extends('layouts.app')

@section('title', 'Tambah Wisata')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="mt-4" style="color: #2E7D32;">
                <i class="bi bi-plus-circle me-2" style="color: #FF8F00;"></i>
                Tambah Wisata
            </h1>
            <ol class="breadcrumb mb-0 bg-transparent p-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" style="color: #2E7D32;">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.wisata.index') }}" style="color: #2E7D32;">Data Wisata</a></li>
                <li class="breadcrumb-item active">Tambah</li>
            </ol>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.wisata.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Wisata <span class="text-danger">*</span></label>
                        <input type="text" 
                               name="nama" 
                               class="form-control @error('nama') is-invalid @enderror" 
                               value="{{ old('nama') }}" 
                               required>
                        @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select name="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                            <option value="">Pilih Kategori</option>
                            <option value="Alam" {{ old('kategori') == 'Alam' ? 'selected' : '' }}>Alam</option>
                            <option value="Budaya" {{ old('kategori') == 'Budaya' ? 'selected' : '' }}>Budaya</option>
                            <option value="Danau" {{ old('kategori') == 'Danau' ? 'selected' : '' }}>Danau</option>
                            <option value="Kuliner" {{ old('kategori') == 'Kuliner' ? 'selected' : '' }}>Kuliner</option>
                            <option value="Sejarah" {{ old('kategori') == 'Sejarah' ? 'selected' : '' }}>Sejarah</option>
                        </select>
                        @error('kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Lokasi <span class="text-danger">*</span></label>
                        <input type="text" 
                               name="lokasi" 
                               class="form-control @error('lokasi') is-invalid @enderror" 
                               value="{{ old('lokasi') }}" 
                               required>
                        @error('lokasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jam Operasional</label>
                        <input type="text" 
                               name="jam_operasional" 
                               class="form-control" 
                               value="{{ old('jam_operasional') }}" 
                               placeholder="Contoh: 08:00 - 17:00 WIT">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga Tiket (Rp)</label>
                        <input type="number" 
                               name="harga" 
                               class="form-control" 
                               value="{{ old('harga') }}" 
                               placeholder="Kosongkan jika gratis">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Rating Awal</label>
                        <input type="number" 
                               name="rating" 
                               class="form-control" 
                               value="{{ old('rating', 0) }}" 
                               step="0.1" 
                               min="0" 
                               max="5">
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Deskripsi <span class="text-danger">*</span></label>
                        <textarea name="deskripsi" 
                                  class="form-control @error('deskripsi') is-invalid @enderror" 
                                  rows="5" 
                                  required>{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Gambar Utama</label>
                        <input type="file" 
                               name="gambar" 
                               class="form-control" 
                               accept="image/*">
                        <small class="text-muted">Format: JPG, JPEG, PNG (Max: 2MB)</small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Galeri (Bisa pilih banyak)</label>
                        <input type="file" 
                               name="galeri[]" 
                               class="form-control" 
                               multiple 
                               accept="image/*">
                        <small class="text-muted">Format: JPG, JPEG, PNG (Max: 2MB per file)</small>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Fasilitas</label>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fasilitas[]" value="Parkir" id="parkir">
                                    <label class="form-check-label" for="parkir">Parkir</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fasilitas[]" value="Toilet" id="toilet">
                                    <label class="form-check-label" for="toilet">Toilet</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fasilitas[]" value="Mushola" id="mushola">
                                    <label class="form-check-label" for="mushola">Mushola</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fasilitas[]" value="Warung Makan" id="warung">
                                    <label class="form-check-label" for="warung">Warung Makan</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fasilitas[]" value="Penginapan" id="penginapan">
                                    <label class="form-check-label" for="penginapan">Penginapan</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fasilitas[]" value="Pemandu Wisata" id="pemandu">
                                    <label class="form-check-label" for="pemandu">Pemandu Wisata</label>
                                </div>
                            </div>
                        </div>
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
                    <a href="{{ route('admin.wisata.index') }}" class="btn btn-outline-secondary rounded-pill px-5">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection