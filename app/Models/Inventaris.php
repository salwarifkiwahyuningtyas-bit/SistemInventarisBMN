<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventaris extends Model
{
    use HasFactory;
    protected $fillable = [
        'kode_aset',
        'nama_barang',
        'kategori',
        'lokasi',
        'tanggal_diterima',
        'kondisi'
    ];
}
