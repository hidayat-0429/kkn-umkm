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
    Schema::table('wisatas', function (Blueprint $table) {
        // Tambahkan kolom harga (bisa diisi angka saja)
        $table->integer('harga')->nullable()->after('deskripsi');
        // Tambahkan kolom lokasi (untuk link Google Maps atau alamat lengkap)
        $table->text('lokasi')->nullable()->after('harga');
    });
}

public function down()
{
    Schema::table('wisatas', function (Blueprint $table) {
        $table->dropColumn(['harga', 'lokasi']);
    });
}
};
