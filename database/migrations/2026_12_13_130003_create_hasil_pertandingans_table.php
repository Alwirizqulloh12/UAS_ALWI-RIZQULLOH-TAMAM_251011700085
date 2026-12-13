<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_pertandingans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_pertandingan_id')->unique()
                ->constrained('jadwal_pertandingans')->cascadeOnDelete();
            $table->foreignId('tim_a_id')->constrained('tims')->restrictOnDelete();
            $table->foreignId('tim_b_id')->constrained('tims')->restrictOnDelete();
            $table->unsignedInteger('skor_tim_a')->default(0);
            $table->unsignedInteger('skor_tim_b')->default(0);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_pertandingans');
    }
};
