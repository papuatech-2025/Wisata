@extends('layouts.appi')

@section('content')

<!-- Profile Wisata Wamena Section -->
<section id="profile-wisata" class="section">
    <div class="container section-title" data-aos="fade-up">
        <h2>Tentang Wamena</h2>
        <p>Mengenal lebih dekat surga tersembunyi di Lembah Baliem, Papua Pegunungan</p>
    </div>

    <div class="container">

        <!-- Hero Image -->
        <div class="row mb-5" data-aos="fade-up">
            <div class="col-12">
                <div class="position-relative">
                    <img src="assets/img/wisata/lembah-baliem-panorama.webp" class="img-fluid rounded-3 shadow" alt="Lembah Baliem" style="width: 100%; max-height: 500px; object-fit: cover;" onerror="this.src='assets/img/portfolio/portfolio-3.webp'">
                    <div class="position-absolute bottom-0 start-0 bg-dark bg-opacity-50 text-white p-3 rounded-bottom">
                        <h3>Lembah Baliem, Wamena</h3>
                        <p class="mb-0">"Negeri di Atas Awan" yang mempesona</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sekilas Info Cards -->
        <div class="row gy-4 mb-5" data-aos="fade-up" data-aos-delay="100">
            <div class="col-lg-3 col-md-6">
                <div class="card bg-primary text-white text-center h-100">
                    <div class="card-body">
                        <i class="bi bi-mountain fs-1"></i>
                        <h4 class="mt-3">Ketinggian</h4>
                        <h3>1.500 - 3.300 mdpl</h3>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card bg-success text-white text-center h-100">
                    <div class="card-body">
                        <i class="bi bi-thermometer-snow fs-1"></i>
                        <h4 class="mt-3">Suhu Rata-rata</h4>
                        <h3>12°C - 25°C</h3>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card bg-info text-white text-center h-100">
                    <div class="card-body">
                        <i class="bi bi-flag fs-1"></i>
                        <h4 class="mt-3">Suku Asli</h4>
                        <h3>Suku Dani, Lani, Yali</h3>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card bg-warning text-white text-center h-100">
                    <div class="card-body">
                        <i class="bi bi-calendar-check fs-1"></i>
                        <h4 class="mt-3">Festival Tahunan</h4>
                        <h3>Festival Lembah Baliem</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2 Kolom: Tentang + Keunikan -->
        <div class="row g-4 mb-5">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="card h-100 shadow border-0">
                    <div class="card-body p-4">
                        <h4 class="card-title text-primary mb-4">
                            <i class="bi bi-info-circle-fill me-2"></i>
                            Tentang Wamena
                        </h4>
                        <p class="card-text">Wamena adalah ibu kota Kabupaten Jayawijaya, Provinsi Papua Pegunungan, yang terletak di jantung Lembah Baliem. Dikelilingi oleh pegunungan hijau yang menjulang, lembah ini merupakan rumah bagi suku Dani, Lani, dan Yali yang masih memegang teguh tradisi leluhur.</p>
                        <p class="card-text">Ditemukan oleh dunia luar pada tahun 1938 melalui ekspedisi Richard Archbold, Lembah Baliem sejak itu menjadi destinasi impian para petualang, antropolog, dan pecinta budaya dari seluruh dunia.</p>
                        <p class="card-text">Dengan keindahan alam yang memukau, kekayaan budaya yang autentik, serta keramahan masyarakat lokal, Wamena menawarkan pengalaman wisata yang tak terlupakan.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6" data-aos="fade-left">
                <div class="card h-100 shadow border-0">
                    <div class="card-body p-4">
                        <h4 class="card-title text-success mb-4">
                            <i class="bi bi-star-fill me-2"></i>
                            Keunikan Wamena
                        </h4>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex">
                                <span class="badge bg-primary rounded-circle me-3 p-2">1</span>
                                <div>
                                    <strong>Budaya Autentik</strong>
                                    <p class="mb-0 small">Suku Dani dengan honai, koteka, dan mumi berusia 350 tahun</p>
                                </div>
                            </li>
                            <li class="list-group-item d-flex">
                                <span class="badge bg-primary rounded-circle me-3 p-2">2</span>
                                <div>
                                    <strong>Danau Tertinggi</strong>
                                    <p class="mb-0 small">Danau Habema (3.300 mdpl) - danau tertinggi di Indonesia</p>
                                </div>
                            </li>
                            <li class="list-group-item d-flex">
                                <span class="badge bg-primary rounded-circle me-3 p-2">3</span>
                                <div>
                                    <strong>Pasir Putih di Pegunungan</strong>
                                    <p class="mb-0 small">Fenomena alam Pasir Putih Aikima, bekas Danau Wio purba</p>
                                </div>
                            </li>
                            <li class="list-group-item d-flex">
                                <span class="badge bg-primary rounded-circle me-3 p-2">4</span>
                                <div>
                                    <strong>Festival Spektakuler</strong>
                                    <p class="mb-0 small">Festival Lembah Baliem dengan perang-perangan antar suku</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profil Pengelola -->
        <div class="row mb-5" data-aos="fade-up">
            <div class="col-12">
                <div class="card shadow border-primary">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="bi bi-people-fill me-2"></i> Pengelola Wisata Wamena</h4>
                    </div>
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-lg-4 text-center mb-4 mb-lg-0">
                                <img src="assets/img/logo-dinas-wisata.webp" class="img-fluid" style="max-width: 200px;" alt="Logo Dinas Pariwisata" onerror="this.src='https://via.placeholder.com/200x200?text=Logo'">
                            </div>
                            <div class="col-lg-8">
                                <h5>Dinas Pariwisata dan Kebudayaan Kabupaten Jayawijaya</h5>
                                <p class="text-muted">Mitra resmi pengembangan destinasi wisata Lembah Baliem</p>
                                
                                <div class="row mt-4">
                                    <div class="col-md-6">
                                        <p><i class="bi bi-geo-alt-fill text-danger me-2"></i> Jl. Trikora No. 1, Wamena, Jayawijaya</p>
                                        <p><i class="bi bi-telephone-fill text-primary me-2"></i> (0969) 31234</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><i class="bi bi-envelope-fill text-warning me-2"></i> dispar@jayawijayakab.go.id</p>
                                        <p><i class="bi bi-globe text-info me-2"></i> www.jayawijayakab.go.id/dispar</p>
                                    </div>
                                </div>
                                
                                <div class="mt-3">
                                    <a href="#" class="btn btn-sm btn-outline-primary me-2"><i class="bi bi-facebook"></i></a>
                                    <a href="#" class="btn btn-sm btn-outline-info me-2"><i class="bi bi-twitter"></i></a>
                                    <a href="#" class="btn btn-sm btn-outline-danger me-2"><i class="bi bi-instagram"></i></a>
                                    <a href="#" class="btn btn-sm btn-outline-success"><i class="bi bi-youtube"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Partner & Rekomendasi -->
        <div class="row mb-5" data-aos="fade-up">
            <div class="col-12">
                <h3 class="text-center mb-4">Mitra & Rekomendasi Layanan</h3>
            </div>
            
            <!-- Agen Travel -->
            <div class="col-lg-4 col-md-6 mb-4" data-aos="zoom-in">
                <div class="card h-100 shadow-sm border-0 hover-effect">
                    <div class="card-body text-center p-4">
                        <img src="assets/img/partner/partner-1.webp" class="rounded-circle mb-3" width="100" height="100" alt="Travel Agent" onerror="this.src='https://via.placeholder.com/100x100'">
                        <h5>Baliem Adventure</h5>
                        <p class="small text-muted">Agen perjalanan resmi</p>
                        <p><i class="bi bi-telephone me-2"></i> 0812-3456-7890</p>
                        <span class="badge bg-success">Partner Resmi</span>
                    </div>
                </div>
            </div>
            
            <!-- Guide Lokal -->
            <div class="col-lg-4 col-md-6 mb-4" data-aos="zoom-in" data-aos-delay="100">
                <div class="card h-100 shadow-sm border-0 hover-effect">
                    <div class="card-body text-center p-4">
                        <img src="assets/img/partner/guide-1.webp" class="rounded-circle mb-3" width="100" height="100" alt="Guide" onerror="this.src='https://via.placeholder.com/100x100'">
                        <h5>Yakobus Wetipo</h5>
                        <p class="small text-muted">Guide Senior (10+ tahun)</p>
                        <p><i class="bi bi-translate me-2"></i> Indonesia, Inggris, Dani</p>
                        <span class="badge bg-info">Rated 4.9</span>
                    </div>
                </div>
            </div>
            
            <!-- Homestay -->
            <div class="col-lg-4 col-md-6 mb-4" data-aos="zoom-in" data-aos-delay="200">
                <div class="card h-100 shadow-sm border-0 hover-effect">
                    <div class="card-body text-center p-4">
                        <img src="assets/img/partner/homestay-1.webp" class="rounded-circle mb-3" width="100" height="100" alt="Homestay" onerror="this.src='https://via.placeholder.com/100x100'">
                        <h5>Honai Homestay</h5>
                        <p class="small text-muted">Pengalaman menginap di honai asli</p>
                        <p><i class="bi bi-wifi me-2"></i> Free WiFi • Mulai Rp250K</p>
                        <span class="badge bg-warning text-dark">Rekomendasi</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Testimoni Singkat -->
        <div class="row mb-5" data-aos="fade-up">
            <div class="col-12">
                <h3 class="text-center mb-4">Apa Kata Wisatawan?</h3>
            </div>
            
            <div class="col-lg-4 mb-4">
                <div class="card bg-light border-0 h-100">
                    <div class="card-body p-4">
                        <div class="d-flex mb-3">
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                        </div>
                        <p class="fst-italic">"Pengalaman terbaik dalam hidup saya! Festival Lembah Baliem benar-benar spektakuler, budaya yang sangat autentik."</p>
                        <div class="d-flex align-items-center">
                            <img src="assets/img/avatars/testi-1.webp" class="rounded-circle me-3" width="50" height="50" alt="" onerror="this.src='https://via.placeholder.com/50x50'">
                            <div>
                                <h6 class="mb-0">Robert, Australia</h6>
                                <small class="text-muted">Travel Blogger</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 mb-4">
                <div class="card bg-light border-0 h-100">
                    <div class="card-body p-4">
                        <div class="d-flex mb-3">
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                        </div>
                        <p class="fst-italic">"Danau Habema luar biasa! Danau di atas awan dengan pemandangan sunrise yang tidak akan pernah saya lupakan."</p>
                        <div class="d-flex align-items-center">
                            <img src="assets/img/avatars/testi-2.webp" class="rounded-circle me-3" width="50" height="50" alt="" onerror="this.src='https://via.placeholder.com/50x50'">
                            <div>
                                <h6 class="mb-0">Dewi, Jakarta</h6>
                                <small class="text-muted">Fotografer</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 mb-4">
                <div class="card bg-light border-0 h-100">
                    <div class="card-body p-4">
                        <div class="d-flex mb-3">
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                            <i class="bi bi-star-fill text-warning"></i>
                        </div>
                        <p class="fst-italic">"Masyarakat lokal sangat ramah. Pasir Putih Aikima benar-benar keajaiban alam di tengah pegunungan."</p>
                        <div class="d-flex align-items-center">
                            <img src="assets/img/avatars/testi-3.webp" class="rounded-circle me-3" width="50" height="50" alt="" onerror="this.src='https://via.placeholder.com/50x50'">
                            <div>
                                <h6 class="mb-0">Tanaka, Jepang</h6>
                                <small class="text-muted">Antropolog</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- FAQ Singkat -->
        <div class="row mb-5" data-aos="fade-up">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0"><i class="bi bi-question-circle me-2"></i> Pertanyaan Umum Tentang Wamena</h5>
                    </div>
                    <div class="card-body">
                        <div class="accordion" id="faqWisata">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                        Bagaimana cara menuju Wamena?
                                    </button>
                                </h2>
                                <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqWisata">
                                    <div class="accordion-body">
                                        Terbang dari Bandara Sentani (Jayapura) ke Bandara Wamena. Maskapai: Trigana Air, Wings Air, Dimonin Air. Durasi 45 menit.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                        Kapan waktu terbaik berkunjung?
                                    </button>
                                </h2>
                                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqWisata">
                                    <div class="accordion-body">
                                        Mei-Oktober (musim kemarau). Festival Lembah Baliem setiap Agustus.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                        Apakah perlu guide lokal?
                                    </button>
                                </h2>
                                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqWisata">
                                    <div class="accordion-body">
                                        Sangat disarankan untuk pengalaman lebih mendalam dan menghormati adat setempat.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="row" data-aos="fade-up">
            <div class="col-12 text-center">
                <div class="bg-primary text-white p-5 rounded-3">
                    <h3>Siap Menjelajahi Keindahan Wamena?</h3>
                    <p class="lead">Rencanakan perjalanan Anda sekarang!</p>
                    <a href="" class="btn btn-light btn-lg me-2">
                        <i class="bi bi-compass"></i> Lihat Rekomendasi Wisata
                    </a>
                    <a href="#" class="btn btn-outline-light btn-lg">
                        <i class="bi bi-whatsapp"></i> Hubungi Guide
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Custom CSS -->
<style>
.hover-effect {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.hover-effect:hover {
    transform: translateY(-5px);
    box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
}
.card {
    border-radius: 12px;
    overflow: hidden;
}
.accordion-button:not(.collapsed) {
    background-color: #e7f1ff;
    color: #0d6efd;
}
</style>

@endsection