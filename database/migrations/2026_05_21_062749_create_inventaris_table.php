<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('inventaris', function (Blueprint $table) {
            $table->id();
            $table-> string('kode_aset', 5)->unique();
            $table->string('nama_barang', 100);
            $table->enum('kategori', [
                'Mebel',
                'Elektronik',
                'Kendaraan',
            ]);
            $table->string('lokasi');
            $table->date('tanggal_diterima');
            $table->enum('kondisi', [
                'Baik',
                'Rusak ringan',
                'Rusak berat',
            ]);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventaris');
    }
};
