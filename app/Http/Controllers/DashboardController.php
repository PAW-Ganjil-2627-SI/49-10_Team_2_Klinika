<?php

namespace App\Http\Controllers;

use App\Models\Dokter;

class DashboardController extends Controller
{
    public function index()
    {
        $totalDokter = Dokter::count();
        $dokterPraktik = Dokter::where('status', 'Praktik')->count();
        $dokterCuti = Dokter::where('status', 'Cuti')->count();
        $dokterUmum = Dokter::where('spesialisasi', 'Dokter Umum')->count();
        $dokterSpesialis = Dokter::where('spesialisasi', '!=', 'Dokter Umum')->count();
        $totalSpesialisasi = Dokter::distinct('spesialisasi')->count('spesialisasi');
        $dokterTerbaru = Dokter::latest()->take(5)->get();

        return view('dashboard', compact(
            'totalDokter',
            'dokterPraktik',
            'dokterCuti',
            'dokterUmum',
            'dokterSpesialis',
            'totalSpesialisasi',
            'dokterTerbaru'
        ));
    }
}