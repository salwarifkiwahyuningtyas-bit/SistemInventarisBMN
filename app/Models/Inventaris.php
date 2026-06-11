<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventaris extends Model
{
    public function ruangan()
{
    return $this->belongsTo(Ruangan::class);
}
    use HasFactory;
    protected $fillable = [
        'kode_aset',
        'nama_barang',
        'kategori',
        'ruangan_id',
        'tanggal_diterima',
        'kondisi',
        'foto_aset'
    ];

    
}
