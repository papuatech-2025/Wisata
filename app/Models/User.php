<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Nama tabel
    protected $table = 'users';

    // Primary key adalah 'id', BUKAN 'id_user'!
    protected $primaryKey = 'id';  // ✅ PERBAIKAN: ganti dari 'id_user' ke 'id'

    // Auto increment
    public $incrementing = true;
    protected $keyType = 'int';

    /**
     * Kolom yang boleh diisi
     */
    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
        'verify_key',
    ];

    /**
     * Kolom yang disembunyikan
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting tipe data
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}