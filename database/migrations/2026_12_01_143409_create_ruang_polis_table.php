<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ruang_poli', function (Blueprint $table) {
            $table->id();
            $table->string('kode_ruangan')->unique();
            $table->string('nama_ruangan');
            $table->enum('jenis_poli', ['Poli Umum', 'Poli Gigi']);
            $table->string('gedung');
            $table->unsignedTinyInteger('lantai')->default(1);
            $table->text('inventaris_alat')->nullable();
            $table->enum('status', ['Aktif', 'Perbaikan', 'Nonaktif'])->default('Aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ruang_poli');
    }
};