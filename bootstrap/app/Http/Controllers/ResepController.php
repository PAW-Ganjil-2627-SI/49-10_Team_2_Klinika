<?php

namespace App\Http\Controllers;

use App\Models\Resep;
use App\Models\DetailResep;
use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ResepController extends Controller
{
    public function simpan(Request $request)
    {
        $request->validate([
            'nama_pasien' => 'required|string|max:150',
            'no_rm' => 'required|string|max:50',
            'nama_dokter' => 'required|string|max:150',
            'tanggal_resep' => 'required|date',
            'catatan' => 'nullable|string',
            'obat_id' => 'required|array|min:1',
            'obat_id.*' => 'required|integer|exists:obat,id_obat',
            'jumlah' => 'required|array',
            'jumlah.*' => 'required|integer|min:1',
            'aturan_pakai' => 'required|array',
            'aturan_pakai.*' => 'required|string|max:255',
        ]);

        DB::transaction(function () use ($request) {
            $resep = Resep::create([
                'no_resep' => 'RSP-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4)),
                'nama_pasien' => $request->nama_pasien,
                'no_rm' => $request->no_rm,
                'nama_dokter' => $request->nama_dokter,
                'tanggal_resep' => $request->tanggal_resep,
                'catatan' => $request->catatan,
                'status' => 'masuk',
            ]);

            foreach ($request->obat_id as $index => $idObat) {
                DetailResep::create([
                    'id_resep' => $resep->id_resep,
                    'id_obat' => $idObat,
                    'jumlah' => $request->jumlah[$index],
                    'aturan_pakai' => $request->aturan_pakai[$index],
                ]);
            }
        });

        return redirect()
            ->route('obat.daftar')
            ->with('success', 'Resep berhasil disimpan!');
    }
}
