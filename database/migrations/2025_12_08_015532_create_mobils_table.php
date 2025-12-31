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
    Schema::create('mobils', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->string('slug')->unique();
        $table->string('gambar')->nullable();

        $table->integer('kapasitas')->nullable();
        $table->string('transmisi')->nullable();
        $table->string('bahan_bakar')->nullable();

        $table->text('deskripsi')->nullable();

        // Harga
        $table->integer('harga_lepas')->nullable();
        $table->integer('harga_supir')->nullable();
        $table->integer('harga_trip')->nullable();

        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mobils');
    }
};
