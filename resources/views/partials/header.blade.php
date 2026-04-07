<header id="header" class="header sticky-top">

<div class="topbar d-flex align-items-center dark-background">
<div class="container d-flex justify-content-center justify-content-md-between">

<div class="contact-info d-flex align-items-center">
<i class="bi bi-envelope">
<a href="mailto:contact@example.com">contact@example.com</a>
</i>
<i class="bi bi-phone ms-4">
<span>+1 5589 55488 55</span>
</i>
</div>

<div class="social-links d-none d-md-flex align-items-center">
<a href="#"><i class="bi bi-twitter-x"></i></a>
<a href="#"><i class="bi bi-facebook"></i></a>
<a href="#"><i class="bi bi-instagram"></i></a>
<a href="#"><i class="bi bi-linkedin"></i></a>
</div>

</div>
</div>

<div class="branding d-flex align-items-center">

<div class="container position-relative d-flex align-items-center justify-content-between">

<a href="/" class="logo d-flex align-items-center">
<img src="{{ asset('assets/img/logo.jpg') }}" alt="">
<h1 class="sitename">W.Lembah Balim</h1>
</a>

<nav id="navmenu" class="navmenu">
<ul>
<li><a href="{{ route('branda') }}">Beranda</a></li>

<!-- Dropdown Informasi Wisata - 3 submenu -->
<li class="dropdown">
    <a href="#" class="dropdown-toggle">
        Informasi Wisata <i class="bi bi-chevron-down"></i>
    </a>
    <ul class="dropdown-menu">
        <li><a href="{{ route('informasi.transportasi') }}"><i class="bi bi-bus-front me-2"></i> Transportasi</a></li>
        <li><a href="{{ route('informasi.akomodasi') }}"><i class="bi bi-house-door me-2"></i> Tempat Penginapan</a></li>
        <li><a href="{{ route('informasi.kuliner') }}"><i class="bi bi-cup-hot me-2"></i> Kuliner Khas</a></li>
    </ul>
</li>

<li><a href="{{ route('rekomendasi') }}">Rekomendasi Wisata</a></li>
<li><a href="{{ route('event') }}">Event & Festival Wisata</a></li>
<li><a href="#">Contact</a></li>
</ul>
<i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
</nav>

</div>
</div>

</header>

<style>
/* Dropdown Styling */
.navmenu .dropdown {
    position: relative;
}

.navmenu .dropdown > a {
    display: flex;
    align-items: center;
    gap: 5px;
}

.navmenu .dropdown > a i {
    font-size: 12px;
    transition: transform 0.3s ease;
}

.navmenu .dropdown:hover > a i {
    transform: rotate(180deg);
}

.navmenu .dropdown-menu {
    position: absolute;
    top: 100%;
    left: 0;
    min-width: 220px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    padding: 10px 0;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    z-index: 1000;
    margin-top: 10px;
    border: none;
}

.navmenu .dropdown:hover .dropdown-menu {
    opacity: 1;
    visibility: visible;
    margin-top: 5px;
}

.navmenu .dropdown-menu li {
    list-style: none;
}

.navmenu .dropdown-menu a {
    display: flex;
    align-items: center;
    padding: 10px 20px;
    color: #333;
    font-size: 14px;
    transition: all 0.3s ease;
    white-space: nowrap;
}

.navmenu .dropdown-menu a i {
    width: 25px;
    font-size: 16px;
}

.navmenu .dropdown-menu a:hover {
    background: linear-gradient(135deg, #E8F5E9, #C8E6C9);
    color: #2E7D32;
    padding-left: 25px;
}

/* Mobile Responsive */
@media (max-width: 1199px) {
    .navmenu .dropdown-menu {
        position: static;
        box-shadow: none;
        padding-left: 20px;
        opacity: 1;
        visibility: visible;
        display: none;
        margin-top: 0;
    }
    
    .navmenu .dropdown.active .dropdown-menu {
        display: block;
    }
    
    .navmenu .dropdown > a i {
        transform: none;
    }
}
</style>

<script>
// Mobile dropdown toggle
document.addEventListener('DOMContentLoaded', function() {
    var dropdowns = document.querySelectorAll('.navmenu .dropdown > a');
    dropdowns.forEach(function(dropdown) {
        dropdown.addEventListener('click', function(e) {
            if (window.innerWidth <= 1199) {
                e.preventDefault();
                var parent = this.parentElement;
                parent.classList.toggle('active');
            }
        });
    });
});
</script>