<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('obat', function (Blueprint $table) {
            $table->id('id_obat');
            $table->string('nama_obat');
            $table->string('kategori_obat');
            $table->string('sediaan');
            $table->string('pabrikan');
            $table->integer('stok');
            $table->decimal('harga', 12, 2);
            $table->string('satuan')->nullable();
            $table->string('lokasi_rak')->nullable();
            $table->integer('batas_min')->nullable();
            $table->date('kedaluwarsa')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('obat');
    }
};