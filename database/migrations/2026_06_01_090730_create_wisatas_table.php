<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('wisatas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_wisata');
            $table->string('kategori'); // Contoh: Edukasi, Alam, Kuliner
            $table->text('deskripsi');
            $table->text('alamat')->nullable(); // <-- Tambahan baru (nullable agar boleh kosong sementara)
            $table->string('jam_buka')->nullable(); // Contoh: '08:00 - 17:00'
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wisatas');
    }
};