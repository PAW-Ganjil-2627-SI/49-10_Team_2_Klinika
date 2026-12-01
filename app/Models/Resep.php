<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    protected $table = 'resep';

    protected $primaryKey = 'id_resep';

    protected $fillable = [
        'no_resep',
        'nama_pasien',
        'no_rm',
        'nama_dokter',
        'tanggal_resep',
        'catatan',
        'status',
    ];

    public function detail()
    {
        return $this->hasMany(DetailResep::class, 'id_resep', 'id_resep');
    }
}
