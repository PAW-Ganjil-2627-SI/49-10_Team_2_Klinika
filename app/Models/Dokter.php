<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokter extends Model
{
    protected $fillable = [
        'nama_dokter', 
        'nomor_sip', 
        'spesialisasi', 
        'kontak',
        'status',
    ];
}
