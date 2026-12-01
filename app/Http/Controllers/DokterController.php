<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use Illuminate\Http\Request;

class DokterController extends Controller
{
    public function index(Request $request)
    {
        $query = Dokter::query();

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('nama_dokter', 'like', "%{$search}%")
                  ->orWhere('nomor_sip', 'like', "%{$search}%")
                  ->orWhere('spesialisasi', 'like', "%{$search}%")
                  ->orWhere('kontak', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && in_array($request->status, ['Praktik', 'Cuti'])) {
            $query->where('status', $request->status);
        }

        if ($request->filled('kategori')) {
            if ($request->kategori === 'umum') {
                $query->where('spesialisasi', 'Dokter Umum');
            } elseif ($request->kategori === 'spesialis') {
                $query->where('spesialisasi', '!=', 'Dokter Umum');
            }
        }

        $dokters = $query->latest()->get();

        $stats = [
            'total' => Dokter::count(),
            'praktik' => Dokter::where('status', 'Praktik')->count(),
            'cuti' => Dokter::where('status', 'Cuti')->count(),
            'umum' => Dokter::where('spesialisasi', 'Dokter Umum')->count(),
            'spesialis' => Dokter::where('spesialisasi', '!=', 'Dokter Umum')->count(),
            'spesialisasi' => Dokter::distinct('spesialisasi')->count('spesialisasi'),
        ];

        return view('dokter.index', compact('dokters', 'stats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validateWithBag('tambahDokter', [
            'nama_dokter' => ['required', 'string', 'max:150'],
            'nomor_sip' => ['required', 'string', 'max:100', 'unique:dokters,nomor_sip'],
            'spesialisasi' => ['required', 'string', 'max:100'],
            'kontak' => ['required', 'string', 'max:25'],
            'status' => ['required', 'in:Praktik,Cuti'],
        ]);

        Dokter::create($validated);

        return redirect()->route('dokter.index')->with('success', 'Data dokter baru berhasil ditambahkan.');
    }

    public function update(Request $request, Dokter $dokter)
    {
        $validated = $request->validate([
            'nama_dokter' => ['required', 'string', 'max:150'],
            'nomor_sip' => ['required', 'string', 'max:100', 'unique:dokters,nomor_sip,' . $dokter->id],
            'spesialisasi' => ['required', 'string', 'max:100'],
            'kontak' => ['required', 'string', 'max:25'],
            'status' => ['required', 'in:Praktik,Cuti'],
        ]);

        $dokter->update($validated);

        return redirect()->route('dokter.index')->with('success', 'Data dokter berhasil diperbarui.');
    }

    public function destroy(Dokter $dokter)
    {
        $dokter->delete();

        return redirect()->route('dokter.index')->with('success', 'Data dokter berhasil dihapus.');
    }

    public function export()
    {
        $dokters = Dokter::orderBy('nama_dokter')->get();
        $filename = 'data-dokter-sip-' . now()->format('Ymd-His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($dokters) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, ['No', 'Nama Dokter', 'Nomor SIP', 'Spesialisasi', 'Kontak', 'Status'], ';');

            foreach ($dokters as $index => $dokter) {
                fputcsv($file, [
                    $index + 1,
                    $dokter->nama_dokter,
                    $dokter->nomor_sip,
                    $dokter->spesialisasi,
                    $dokter->kontak,
                    $dokter->status,
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function apiIndex()
    {
        return response()->json([
            'status' => 'success',
            'modul' => 'Modul B - Dokter & Medis',
            'total' => Dokter::count(),
            'data' => Dokter::latest()->get(),
        ], 200);
    }

    public function apiShow($id)
    {
        $dokter = Dokter::find($id);

        if (! $dokter) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data dokter tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $dokter,
        ], 200);
    }
}