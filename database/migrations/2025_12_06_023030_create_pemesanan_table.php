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
        Schema::create('pemesanan', function (Blueprint $table) {
    $table->id();
    $table->string('nama');
    $table->string('wa');
    $table->date('tanggal_berangkat');
     $table->date('tujuan');
    $table->string('rute');
    $table->integer('jumlah_penumpang');
    $table->string('mobil');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemesanan');
    }
};
