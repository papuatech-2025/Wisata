<?php
// app/Models/Event.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $table = 'events';
    
    protected $fillable = [
        'nama',
        'slug',
        'deskripsi',
        'lokasi',
        'tanggal_mulai',
        'tanggal_selesai',
        'jam_mulai',
        'jam_selesai',
        'gambar',
        'galeri',
        'kontak',
        'harga',
        'informasi_tambahan',
        'status',
        'urutan'
    ];

    protected $casts = [
        'galeri' => 'array',
        'informasi_tambahan' => 'array',
        'status' => 'boolean',
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    // Scope untuk event yang akan datang
    public function scopeUpcoming($query)
    {
        return $query->where('tanggal_mulai', '>=', now())
                     ->orderBy('tanggal_mulai', 'asc');
    }

    // Scope untuk event yang sudah berlangsung
    public function scopePast($query)
    {
        return $query->where('tanggal_selesai', '<', now())
                     ->orderBy('tanggal_selesai', 'desc');
    }

    // Scope untuk event aktif
    public function scopeAktif($query)
    {
        return $query->where('status', true);
    }

    // Accessor untuk format tanggal
    public function getTanggalFormattedAttribute()
    {
        return $this->tanggal_mulai->format('d M Y') . ' - ' . $this->tanggal_selesai->format('d M Y');
    }

    // Accessor untuk status event
    public function getStatusEventAttribute()
    {
        if ($this->tanggal_selesai < now()) {
            return 'Selesai';
        } elseif ($this->tanggal_mulai <= now() && $this->tanggal_selesai >= now()) {
            return 'Berlangsung';
        } else {
            return 'Akan Datang';
        }
    }
}