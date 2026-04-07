<?php
// app/Models/InformasiWisata.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InformasiWisata extends Model
{
    use HasFactory;

    protected $table = 'informasi_wisata';
    
    protected $fillable = [
        'tipe',
        'nama',
        'slug',
        'deskripsi',
        'lokasi',
        'kontak',
        'harga',
        'jam_operasional',
        'gambar',
        'fasilitas',
        'informasi_tambahan',
        'status',
        'urutan'
    ];

    protected $casts = [
        'fasilitas' => 'array',
        'informasi_tambahan' => 'array',
        'status' => 'boolean'
    ];

    // Scope berdasarkan tipe
    public function scopeTipe($query, $tipe)
    {
        return $query->where('tipe', $tipe);
    }

    // Scope untuk yang aktif
    public function scopeAktif($query)
    {
        return $query->where('status', true);
    }

    // Accessor untuk format tipe
    public function getTipeLabelAttribute()
    {
        $labels = [
            'transportasi' => 'Transportasi',
            'akomodasi' => 'Akomodasi',
            'kuliner' => 'Kuliner',
            'profil' => 'Profil Wisata'
        ];
        return $labels[$this->tipe] ?? ucfirst($this->tipe);
    }

    
}