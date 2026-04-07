@extends('layouts.appi')

@section('title', 'Contact Us')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <h1 class="text-center mb-4" style="color: #2E7D32;">Contact Us</h1>
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <h5><i class="bi bi-geo-alt text-success me-2"></i> Alamat</h5>
                            <p>Wamena, Lembah Baliem<br>Papua Pegunungan, Indonesia</p>
                        </div>
                        <div class="col-md-6 mb-4">
                            <h5><i class="bi bi-telephone text-success me-2"></i> Kontak</h5>
                            <p>Email: contact@example.com<br>Telp: +1 5589 55488 55</p>
                        </div>
                    </div>
                    <hr>
                    <div class="text-center mt-3">
                        <p class="text-muted">Ikuti kami di media sosial:</p>
                        <a href="#" class="btn btn-outline-success btn-sm me-2"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="btn btn-outline-success btn-sm me-2"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="btn btn-outline-success btn-sm"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection