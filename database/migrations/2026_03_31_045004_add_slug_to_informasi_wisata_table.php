<?php
// database/migrations/[timestamp]_add_slug_to_informasi_wisata_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\Models\InformasiWisata;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('informasi_wisata', function (Blueprint $table) {
            $table->string('slug')->unique()->nullable()->after('nama');
        });

        // Isi slug untuk data yang sudah ada
        $informasi = InformasiWisata::all();
        foreach ($informasi as $item) {
            $item->slug = Str::slug($item->nama) . '-' . $item->id;
            $item->save();
        }

        Schema::table('informasi_wisata', function (Blueprint $table) {
            $table->string('slug')->unique()->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('informasi_wisata', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};