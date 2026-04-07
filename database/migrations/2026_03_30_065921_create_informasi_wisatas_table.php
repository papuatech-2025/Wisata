<?php
// database/migrations/[timestamp]_create_informasi_wisata_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('informasi_wisata', function (Blueprint $table) {
            $table->id();
            $table->string('tipe'); // transportasi, akomodasi, kuliner, profil
            $table->string('nama');
            $table->string('slug')->unique();
            $table->text('deskripsi');
            $table->string('lokasi')->nullable();
            $table->string('kontak')->nullable();
            $table->string('harga')->nullable();
            $table->string('jam_operasional')->nullable();
            $table->string('gambar')->nullable();
            $table->json('fasilitas')->nullable();
            $table->json('informasi_tambahan')->nullable();
            $table->boolean('status')->default(true);
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('informasi_wisata');
    }
};