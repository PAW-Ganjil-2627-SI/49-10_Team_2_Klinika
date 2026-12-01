
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\ResepController;

Route::get('/', function () {
    return redirect()->route('obat.daftar');
});

Route::get('/tes-koneks', function () {
    try {
        DB::connection()->getPdo();
        return "DB berhasil connect!";
    } catch (\Exception $e) {
        return "DB gagal connect: " . $e->getMessage();
    }
})->withoutMiddleware('web');


Route::get('/daftarObat', [ObatController::class, 'daftar'])->name('obat.daftar');
Route::get('/tambahObat', [ObatController::class, 'tambah'])->name('obat.tambah');
Route::post('/simpanObat', [ObatController::class, 'simpan'])->name('obat.simpan');
Route::get('/editObat/{id}', [ObatController::class, 'edit'])->name('obat.edit');
Route::put('/updateObat/{id}', [ObatController::class, 'update'])->name('obat.update');
Route::delete('/hapusObat/{id}', [ObatController::class, 'hapus'])->name('obat.hapus');

Route::post('/simpanResep', [ResepController::class, 'simpan'])->name('resep.simpan');
