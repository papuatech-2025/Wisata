<?php
// app/Http/Controllers/HomeController.php

namespace App\Http\Controllers;

use App\Models\Wisata;
use App\Models\Event;
use App\Models\InformasiWisata;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $wisataPopuler = Wisata::aktif()->orderBy('rating', 'desc')->limit(3)->get();
        $events = Event::aktif()->orderBy('tanggal_mulai', 'asc')->limit(3)->get();
        $profil = InformasiWisata::tipe('profil')->aktif()->first();
        
        return view('branda', compact('wisataPopuler', 'events', 'profil'));
    }
}