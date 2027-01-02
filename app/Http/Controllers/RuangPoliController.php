<?php

namespace App\Http\Controllers;

use App\Models\RuangPoli;
use Illuminate\Http\Request;

class RuangPoliController extends Controller
{
    public function index()
    {
        $ruang = RuangPoli::latest()->get();
        return view('ruang_poli.index', compact('ruang'));
    }

    public function create()
    {
        return view('ruang_poli.form', ['ruang' => new RuangPoli()]);
    }

    public function store(Request $request)
    {
        RuangPoli::create($this->validated($request));
        return redirect()->route('ruang-poli.index')->with('success', 'Data ruangan berhasil ditambahkan.');
    }

    public function edit(RuangPoli $ruang_poli)
    {
        return view('ruang_poli.form', ['ruang' => $ruang_poli]);
    }

    public function update(Request $request, RuangPoli $ruang_poli)
    {
        $ruang_poli->update($this->validated($request, $ruang_poli->id));
        return redirect()->route('ruang-poli.index')->with('success', 'Data ruangan berhasil diperbarui.');
    }

    public function destroy(RuangPoli $ruang_poli)
    {
        $ruang_poli->delete();
        return redirect()->route('ruang-poli.index')->with('success', 'Data ruangan berhasil dihapus.');
    }

    private function validated(Request $request, $id = null): array
    {
        return $request->validate([
            'kode_ruangan'    => 'required|string|max:20|unique:ruang_poli,kode_ruangan,' . $id,
            'nama_ruangan'    => 'required|string|max:100',
            'jenis_poli'      => 'required|in:Poli Umum,Poli Gigi',
            'gedung'          => 'required|string|max:100',
            'lantai'          => 'required|integer|min:1|max:50',
            'inventaris_alat' => 'nullable|string',
            'status'          => 'required|in:Aktif,Perbaikan,Nonaktif',
        ]);
    }
}