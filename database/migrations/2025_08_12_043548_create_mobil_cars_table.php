<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
    Schema::create('mobil_cars', function (Blueprint $table) {
    $table->id();
    $table->string('nama_mobil');
    $table->integer('harga_mobil');
    $table->integer('tahun_mobil');
    $table->string('warna_mobil');
    $table->string('km_mobil');
    $table->string('gambar_mobil')->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mobil_cars');
    }
};
