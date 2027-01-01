
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DokterController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\ResepController;
use App\Http\Controllers\PatientController;
use App\models\Patient;
use App\models\Obat;
use App\Http\Controllers\RuangPoliController;


Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/lupa-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/lupa-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

//modul a
Route::delete('/patients/reset', [PatientController::class, 'reset'])
    ->name('patients.reset');
Route::resource('patients', PatientController::class)
    ->except(['create', 'show']);

// Akses Dashboard, Modul B (Dokter), & Modul C (Farmasi/Obat)
Route::middleware(['auth', 'role:admin,staff'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dokter', [DokterController::class, 'index'])->name('dokter.index');
    Route::get('/dokter/export', [DokterController::class, 'export'])->name('dokter.export');

    // Rute Modul C (Farmasi & Obat)
    Route::get('/daftarObat', [ObatController::class, 'daftar'])->name('obat.daftar');
    Route::get('/tambahObat', [ObatController::class, 'tambah'])->name('obat.tambah');
    Route::post('/simpanObat', [ObatController::class, 'simpan'])->name('obat.simpan');
    Route::get('/editObat/{id}', [ObatController::class, 'edit'])->name('obat.edit');
    Route::put('/updateObat/{id}', [ObatController::class, 'update'])->name('obat.update');
    Route::delete('/hapusObat/{id}', [ObatController::class, 'hapus'])->name('obat.hapus');
    Route::post('/simpanResep', [ResepController::class, 'simpan'])->name('resep.simpan');
});

// Akses Ubah Data Master Dokter (Khusus Admin)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::post('/dokter', [DokterController::class, 'store'])->name('dokter.store');
    Route::put('/dokter/{dokter}', [DokterController::class, 'update'])->name('dokter.update');
    Route::delete('/dokter/{dokter}', [DokterController::class, 'destroy'])->name('dokter.destroy');
});

Route::get('/api/patients', function () { 
    return \App\Models\patient::all(); 
});

Route::get('/api/obat', function () {
    return \App\Models\Obat::all();
});

Route::middleware('auth')->group(function () {
    Route::resource('ruang-poli', RuangPoliController::class)->except('show');
});