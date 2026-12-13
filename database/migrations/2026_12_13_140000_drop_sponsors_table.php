<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('sponsors');
    }

    public function down(): void
    {
        // Modul sponsor sudah dihapus; tidak ada struktur yang dikembalikan.
    }
};
