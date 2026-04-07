@extends('layouts.app')

@section('title', 'Edit Wisata')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="mt-4" style="color: #2E7D32;">
                <i class="bi bi-pencil-square me-2" style="color: #FF8F00;"></i>
                Edit Wisata: {{ $wisatum->nama }}
            </h1>
            <ol class="breadcrumb mb-0 bg-transparent p-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" style="color: #2E7D32;">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.wisata.index') }}" style="color: #2E7D32;">Data Wisata</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.wisata.update', $wisatum) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Wisata <span class="text-danger">*</span></label>
                        <input type="text" 
                               name="nama" 
                               class="form-control @error('nama') is-invalid @enderror" 
                               value="{{ old('nama', $wisatum->nama) }}" 
                               required>
                        @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select name="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                            <option value="">Pilih Kategori</option>
                            <option value="Alam" {{ (old('kategori', $wisatum->kategori) == 'Alam') ? 'selected' : '' }}>Alam</option>
                            <option value="Budaya" {{ (old('kategori', $wisatum->kategori) == 'Budaya') ? 'selected' : '' }}>Budaya</option>
                            <option value="Danau" {{ (old('kategori', $wisatum->kategori) == 'Danau') ? 'selected' : '' }}>Danau</option>
                            <option value="Kuliner" {{ (old('kategori', $wisatum->kategori) == 'Kuliner') ? 'selected' : '' }}>Kuliner</option>
                            <option value="Sejarah" {{ (old('kategori', $wisatum->kategori) == 'Sejarah') ? 'selected' : '' }}>Sejarah</option>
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
                               value="{{ old('lokasi', $wisatum->lokasi) }}" 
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
                               value="{{ old('jam_operasional', $wisatum->jam_operasional) }}" 
                               placeholder="Contoh: 08:00 - 17:00 WIT">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga Tiket (Rp)</label>
                        <input type="number" 
                               name="harga" 
                               class="form-control" 
                               value="{{ old('harga', $wisatum->harga) }}" 
                               placeholder="Kosongkan jika gratis">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Rating</label>
                        <input type="number" 
                               name="rating" 
                               class="form-control" 
                               value="{{ old('rating', $wisatum->rating) }}" 
                               step="0.1" 
                               min="0" 
                               max="5">
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Deskripsi <span class="text-danger">*</span></label>
                        <textarea name="deskripsi" 
                                  class="form-control @error('deskripsi') is-invalid @enderror" 
                                  rows="5" 
                                  required>{{ old('deskripsi', $wisatum->deskripsi) }}</textarea>
                        @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Gambar Utama Saat Ini</label>
                        @if($wisatum->gambar)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $wisatum->gambar) }}" 
                                 alt="{{ $wisatum->nama }}" 
                                 style="width: 150px; height: 150px; object-fit: cover; border-radius: 10px;">
                        </div>
                        @endif
                        <label class="form-label">Ganti Gambar Utama (biarkan kosong jika tidak diganti)</label>
                        <input type="file" 
                               name="gambar" 
                               class="form-control" 
                               accept="image/*">
                        <small class="text-muted">Format: JPG, JPEG, PNG (Max: 2MB)</small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Galeri Saat Ini</label>
                        @if($wisatum->galeri && count($wisatum->galeri) > 0)
                        <div class="row mb-2">
                            @foreach($wisatum->galeri as $galeri)
                            <div class="col-3 mb-2">
                                <img src="{{ asset('storage/' . $galeri) }}" 
                                     style="width: 100%; height: 80px; object-fit: cover; border-radius: 5px;">
                            </div>
                            @endforeach
                        </div>
                        @endif
                        <label class="form-label">Tambah Galeri Baru</label>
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
                            @php
                                $fasilitas = old('fasilitas', $wisatum->fasilitas ?? []);
                            @endphp
                            <div class="col-md-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fasilitas[]" value="Parkir" id="parkir" {{ in_array('Parkir', $fasilitas) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="parkir">Parkir</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fasilitas[]" value="Toilet" id="toilet" {{ in_array('Toilet', $fasilitas) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="toilet">Toilet</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fasilitas[]" value="Mushola" id="mushola" {{ in_array('Mushola', $fasilitas) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="mushola">Mushola</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fasilitas[]" value="Warung Makan" id="warung" {{ in_array('Warung Makan', $fasilitas) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="warung">Warung Makan</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fasilitas[]" value="Penginapan" id="penginapan" {{ in_array('Penginapan', $fasilitas) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="penginapan">Penginapan</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="fasilitas[]" value="Pemandu Wisata" id="pemandu" {{ in_array('Pemandu Wisata', $fasilitas) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="pemandu">Pemandu Wisata</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="status" value="1" id="status" {{ $wisatum->status ? 'checked' : '' }}>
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
                    <a href="{{ route('admin.wisata.index') }}" class="btn btn-outline-secondary rounded-pill px-5">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection