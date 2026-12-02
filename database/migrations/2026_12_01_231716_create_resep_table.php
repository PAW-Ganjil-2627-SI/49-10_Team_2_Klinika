<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resep', function (Blueprint $table) {
            $table->id('id_resep');
            $table->string('no_resep')->unique();
            $table->string('nama_pasien', 150);
            $table->string('no_rm', 50);
            $table->string('nama_dokter', 150);
            $table->date('tanggal_resep');
            $table->text('catatan')->nullable();
            $table->string('status', 50)->default('masuk');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resep');
    }
};