<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemains', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tim_id')->constrained('tims')->restrictOnDelete();
            $table->string('nama_lengkap');
            $table->string('nickname')->unique();
            $table->string('posisi', 50);
            $table->date('tanggal_lahir');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemains');
    }
};
