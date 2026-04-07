<?php
// app/Http/Controllers/InformasiController.php

namespace App\Http\Controllers;

use App\Models\Wisata;
use App\Models\InformasiWisata;
use Illuminate\Http\Request;

class InformasiController extends Controller
{
    // ========== METHOD UNTUK HALAMAN INFORMASI UTAMA ==========
    public function informasi()
    {
        $totalWisata = Wisata::aktif()->count();
        $totalEvent = 12;
        $totalReview = Wisata::sum('total_review');
        $rataRating = Wisata::avg('rating');
        
        $transportasi = InformasiWisata::tipe('transportasi')->aktif()->orderBy('urutan')->get();
        $akomodasi = InformasiWisata::tipe('akomodasi')->aktif()->orderBy('urutan')->get();
        $kuliner = InformasiWisata::tipe('kuliner')->aktif()->orderBy('urutan')->get();
        $profil = InformasiWisata::tipe('profil')->aktif()->orderBy('urutan')->first();
        
        $wisataPopuler = Wisata::aktif()->orderBy('rating', 'desc')->limit(6)->get();

        return view('informasi', compact(
            'totalWisata',
            'totalEvent',
            'totalReview',
            'rataRating',
            'transportasi',
            'akomodasi',
            'kuliner',
            'profil',
            'wisataPopuler'
        ));
    }

    // ========== 3 SUB MENU ==========
    public function transportasi()
    {
        $data = InformasiWisata::tipe('transportasi')->aktif()->orderBy('urutan')->get();
        $title = 'Transportasi di Wamena';
        $icon = 'bi-bus-front';
        $bgColor = 'primary';
        return view('informasi-transportasi', compact('data', 'title', 'icon', 'bgColor'));
    }

    public function akomodasi()
    {
        $data = InformasiWisata::tipe('akomodasi')->aktif()->orderBy('urutan')->get();
        $title = 'Tempat Penginapan di Wamena';
        $icon = 'bi-house-door';
        $bgColor = 'success';
        return view('informasi-akomodasi', compact('data', 'title', 'icon', 'bgColor'));
    }

    public function kuliner()
    {
        $data = InformasiWisata::tipe('kuliner')->aktif()->orderBy('urutan')->get();
        $title = 'Kuliner Khas Wamena';
        $icon = 'bi-cup-hot';
        $bgColor = 'warning';
        return view('informasi-kuliner', compact('data', 'title', 'icon', 'bgColor'));
    }

    // ========== DETAIL AKOMODASI ==========
     public function detailAkomodasi($id)
    {
        // Ambil data akomodasi berdasarkan ID
        $akomodasi = InformasiWisata::where('id', $id)
            ->where('tipe', 'akomodasi')
            ->firstOrFail();
        
        // Ambil akomodasi lain yang direkomendasikan
        $akomodasiLain = InformasiWisata::tipe('akomodasi')
            ->aktif()
            ->where('id', '!=', $akomodasi->id)
            ->orderBy('urutan')
            ->limit(3)
            ->get();
        
        return view('detail-akomodasi', compact('akomodasi', 'akomodasiLain'));
    }
}