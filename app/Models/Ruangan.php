<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ruangan extends Model
{
    protected $fillable = [
        'nama_ruangan',
        'gedung',
        'penanggung_jawab'
    ];

    public function inventaris()
    {
        return $this->hasMany(Inventaris::class);
    }
}