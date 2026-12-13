<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tims', function (Blueprint $table) {
            $table->id();
            $table->string('nama_tim')->unique();
            $table->string('kategori_game');
            $table->string('kota');
            $table->string('manajer');
            $table->unsignedSmallInteger('tahun_berdiri');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tims');
    }
};
