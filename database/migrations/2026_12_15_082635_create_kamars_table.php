<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kamars', function (Blueprint $table) {
            $table->id();
            $table->string('id_kamar')->unique();
            $table->string('gambar')->nullable();
            $table->string('tipe_kamar');
            $table->unsignedBigInteger('harga_per_malam');
            $table->text('fasilitas');
            $table->string('status')->default('Tersedia');
            $table->unsignedInteger('kapasitas_orang');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kamars');
    }
};