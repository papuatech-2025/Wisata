<!-- ===================================================== -->
<!-- FOOTER - Style modern seperti gambar referensi -->
<!-- ===================================================== -->
<footer id="footer" class="footer" style="background-color: #f8f9fa; border-top: 1px solid rgba(0,0,0,0.08); padding: 60px 0 20px 0;">
    <div class="container">
        <div class="row gy-5">
            <!-- Kolom 1: Tentang Wisata -->
            <div class="col-lg-4 col-md-6">
                <div class="footer-about">
                    <h4 class="fw-bold mb-3" style="color: #1F4F2B;">WISATA WAMENA</h4>
                    <p class="text-muted" style="line-height: 1.7;">Sistem Informasi Wisata di Kabupaten Jayawijaya, Papua Pegunungan. Menyajikan keindahan Lembah Baliem dan budaya Suku Dani.</p>
                    <div class="footer-contact mt-4">
                        <p class="mb-1"><i class="bi bi-geo-alt-fill text-success me-2"></i> Kabupaten Jayawijaya, Wamena</p>
                        <p class="mb-1"><i class="bi bi-envelope-fill text-success me-2"></i> info@wisatawamena.id</p>
                        <p><i class="bi bi-telephone-fill text-success me-2"></i> +62 812 3456 7890</p>
                    </div>
                </div>
            </div>

            <!-- Kolom 2: PETA WAMENA (dengan link Google Maps aktif) -->
            <div class="col-lg-4 col-md-6">
                <div class="footer-links">
                    <h4 class="fw-bold mb-3" style="color: #1F4F2B;">PETA WAMENA</h4>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="https://www.google.com/maps/search/peta+wisata+wamena+papua/@-4.0571404,138.821215,14z?entry=ttu&g_ep=EgoyMDI2MDMyNC4wIKXMDSoASAFQAw%3D%3D" target="_blank" rel="noopener noreferrer" class="text-decoration-none text-muted hover-link"><i class="bi bi-map me-2"></i> Peta Interaktif Wamena</a></li>
                        <li class="mb-2"><a href="https://www.google.com/maps/search/peta+wisata+wamena+papua/@-4.0571404,138.821215,14z?entry=ttu&g_ep=EgoyMDI2MDMyNC4wIKXMDSoASAFQAw%3D%3D" target="_blank" rel="noopener noreferrer" class="text-decoration-none text-muted hover-link"><i class="bi bi-pin-map-fill me-2"></i> Titik Wisata Lembah Baliem</a></li>
                        <li class="mb-2"><a href="https://www.google.com/maps/search/peta+wisata+wamena+papua/@-4.0571404,138.821215,14z?entry=ttu&g_ep=EgoyMDI2MDMyNC4wIKXMDSoASAFQAw%3D%3D" target="_blank" rel="noopener noreferrer" class="text-decoration-none text-muted hover-link"><i class="bi bi-signpost-2 me-2"></i> Rute & Akses Jalan</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-muted hover-link"><i class="bi bi-building me-2"></i> Peta Akomodasi & Homestay</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-muted hover-link"><i class="bi bi-download me-2"></i> Unduh Peta PDF</a></li>
                    </ul>
                </div>
            </div>

            <!-- Kolom 3: Social Media -->
            <div class="col-lg-4 col-md-12">
                <h4 class="fw-bold mb-3" style="color: #1F4F2B;">Ikuti Kami</h4>
                <p class="text-muted mb-3">Dapatkan informasi terbaru tentang wisata Wamena</p>
                <div class="social-links d-flex gap-3">
                    <a href="#" class="d-flex align-items-center justify-content-center rounded-circle bg-white shadow-sm" style="width: 44px; height: 44px; transition: all 0.3s; border: 1px solid #e0e0e0;">
                        <i class="bi bi-facebook fs-5 text-primary"></i>
                    </a>
                    <a href="#" class="d-flex align-items-center justify-content-center rounded-circle bg-white shadow-sm" style="width: 44px; height: 44px; transition: all 0.3s; border: 1px solid #e0e0e0;">
                        <i class="bi bi-instagram fs-5 text-danger"></i>
                    </a>
                    <a href="#" class="d-flex align-items-center justify-content-center rounded-circle bg-white shadow-sm" style="width: 44px; height: 44px; transition: all 0.3s; border: 1px solid #e0e0e0;">
                        <i class="bi bi-twitter-x fs-5 text-dark"></i>
                    </a>
                    <a href="#" class="d-flex align-items-center justify-content-center rounded-circle bg-white shadow-sm" style="width: 44px; height: 44px; transition: all 0.3s; border: 1px solid #e0e0e0;">
                        <i class="bi bi-youtube fs-5 text-danger"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Copyright -->
        <div class="row mt-5 pt-3">
            <div class="col-12 text-center">
                <hr class="opacity-25">
                <p class="text-muted small mb-0">© {{ date('Y') }} Wisata Wamena - Lembah Baliem. All rights reserved.</p>
            </div>
        </div>
    </div>
</footer>

<style>
    .hover-link {
        transition: all 0.2s ease;
        display: inline-block;
    }
    .hover-link:hover {
        color: #2e7d32 !important;
        transform: translateX(5px);
    }
    .social-links a:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1) !important;
        border-color: #2e7d32 !important;
    }
</style>