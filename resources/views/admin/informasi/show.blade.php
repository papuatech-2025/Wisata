{{-- resources/views/admin/informasi/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Detail ' . $informasi->nama)

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Detail {{ ucfirst($informasi->tipe) }}</h1>
    
    <div class="card">
        <div class="card-body">
            <h5>{{ $informasi->nama }}</h5>
            <p>{{ $informasi->deskripsi }}</p>
            <!-- Tambahkan detail lainnya -->
            
            <a href="{{ route('admin.informasi.edit', $informasi) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('admin.informasi.index', ['tipe' => $informasi->tipe]) }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
@endsection