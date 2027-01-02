<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RuangPoli extends Model
{
    protected $table = 'ruang_poli';

    protected $fillable = [
        'kode_ruangan', 'nama_ruangan', 'jenis_poli',
        'gedung', 'lantai', 'inventaris_alat', 'status',
    ];
}