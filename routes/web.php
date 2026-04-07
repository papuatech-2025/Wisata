<?php
// routes/web.php

use App\Http\Controllers\EventController;
use App\Http\Controllers\InformasiController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\RekomendasiController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Auth;

// ========== IMPORT MODEL UNTUK BERANDA ==========
use App\Models\Wisata;
use App\Models\Event;
use App\Models\InformasiWisata;
// =================================================

// ========== IMPORT CONTROLLER UNTUK FITUR BARU ==========
use App\Http\Controllers\Admin\WisataController as AdminWisataController;
// ========== BARU: TAMBAHKAN INI ==========
use App\Http\Controllers\Admin\InformasiWisataController as AdminInformasiWisataController;
// ========================================================

/*
|--------------------------------
| PUBLIC ROUTES - Bisa diakses semua orang
|--------------------------------
*/

// ========== HALAMAN BERANDA (DENGAN DATA DARI DATABASE) ==========
Route::get('/', function () {
    // Ambil 3 wisata dengan rating tertinggi
    $wisataPopuler = Wisata::aktif()->orderBy('rating', 'desc')->limit(3)->get();
    
    // Ambil 3 event yang akan datang
    $events = Event::aktif()->upcoming()->orderBy('tanggal_mulai', 'asc')->limit(3)->get();
    
    // Ambil profil wisata untuk peta
    $profil = InformasiWisata::tipe('profil')->aktif()->first();
    
    return view('branda', compact('wisataPopuler', 'events', 'profil'));
})->name('branda');
// ================================================================

// Halaman Informasi Wisata (Public)
Route::get('/informasi', [InformasiController::class, 'informasi'])->name('informasi');
Route::get('/event', [EventController::class, 'event'])->name('event');
Route::get('/rekomendasi', [RekomendasiController::class, 'rekomendasi'])->name('rekomendasi');
// ========== ROUTE UNTUK 3 SUB MENU INFORMASI ==========
Route::get('/informasi/transportasi', [InformasiController::class, 'transportasi'])->name('informasi.transportasi');
Route::get('/informasi/akomodasi', [InformasiController::class, 'akomodasi'])->name('informasi.akomodasi');
Route::get('/informasi/kuliner', [InformasiController::class, 'kuliner'])->name('informasi.kuliner');
// ========== ROUTE BARU: HALAMAN DETAIL WISATA (PUBLIC) ==========
// Route ini untuk melihat detail wisata berdasarkan slug
Route::get('/wisata/{slug}', [RekomendasiController::class, 'detail'])->name('wisata.detail');
// ================================================================
// ========== ROUTE DETAIL AKOMODASI ==========
Route::get('/akomodasi/{id}', [InformasiController::class, 'detailAkomodasi'])->name('akomodasi.detail');

// ========== ROUTE BARU: HALAMAN DETAIL EVENT (PUBLIC) ==========
// Route ini untuk melihat detail event berdasarkan slug
Route::get('/event/{slug}', [EventController::class, 'detail'])->name('event.detail');
// ================================================================

Route::get('/review', [ReviewController::class, 'review'])->name('review');
Route::get('/profile', [ProfileController::class, 'profile'])->name('profile');



/*
|--------------------------------
| AUTH ROUTES - Login, Register, Logout
|--------------------------------
*/

// Login Routes
Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/actionlogin', [LoginController::class, 'actionlogin'])->name('actionlogin');
Route::post('/logout', [LoginController::class, 'actionlogout'])->name('logout');

// Register Routes
Route::get('/register', [RegisterController::class, 'register'])->name('register');
Route::post('/actionregister', [RegisterController::class, 'actionregister'])->name('actionregister');

/*
|--------------------------------
| DEBUG ROUTES - Untuk testing (HAPUS setelah selesai debug)
|--------------------------------
*/
Route::get('/debug-session', function() {
    return [
        'auth_check' => Auth::check(),
        'user' => Auth::user(),
        'session_id' => session()->getId(),
        'session_all' => session()->all(),
        'is_admin_route' => request()->is('admin/*')
    ];
});

Route::get('/debug-login', function() {
    return [
        'session_status' => session_status(),
        'session_id' => session()->getId(),
        'session_data' => session()->all(),
        'auth_check' => Auth::check(),
        'auth_user' => Auth::user(),
        'has_user_model' => class_exists('App\Models\User'),
    ];
});

/*
|--------------------------------
| ADMIN ROUTES - Hanya bisa diakses jika SUDAH LOGIN
|--------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard Admin
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    
    // ========== ROUTE BARU: CRUD WISATA UNTUK ADMIN ==========
    Route::resource('wisata', AdminWisataController::class);
    // ==========================================================
    
    // ========== BARU: TAMBAHKAN ROUTE INFORMASI WISATA DI SINI ==========
    // CRUD untuk Informasi Wisata (Transportasi, Akomodasi, Kuliner, Profil)
    Route::resource('informasi', AdminInformasiWisataController::class);
    
    // Route untuk update urutan (AJAX)
    Route::post('/informasi/update-urutan', [AdminInformasiWisataController::class, 'updateUrutan'])
        ->name('informasi.update-urutan');
    // ========== END ROUTE INFORMASI WISATA ==========
    
    // ========== BARU: ROUTE EVENT & FESTIVAL UNTUK ADMIN ==========
    // CRUD untuk Event & Festival
    Route::resource('event', AdminEventController::class);
    // ==============================================================
    
});

// ALTERNATIF: Jika ingin tetap menggunakan route manual (tanpa middleware group)
// Bisa gunakan ini, tapi TIDAK DIREKOMENDASIKAN karena kurang aman
/*
Route::get('/admin/dashboard', function () {
    if (Auth::check()) {
        return view('admin.dashboard');
    }
    return redirect('/login')->with('error', 'Silakan login terlebih dahulu!');
})->name('admin.dashboard');
*/