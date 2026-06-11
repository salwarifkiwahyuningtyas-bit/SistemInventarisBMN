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
        Schema::table('inventaris', function (Blueprint $table) {
                $table->dropColumn('lokasi');

        $table->foreignId('ruangan_id')
              ->nullable()
              ->constrained('ruangans')
              ->onDelete('cascade')
              ->after('kategori');

        $table->string('foto_aset')
              ->nullable()
              ->after('ruangan_id');
   
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inventaris', function (Blueprint $table) {
            //
        });
    }
};
