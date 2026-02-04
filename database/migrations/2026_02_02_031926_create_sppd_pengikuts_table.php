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
        Schema::create('sppd_pengikuts', function (Blueprint $table) {
            $table->id();
            // 1. Link ke Suratnya (Induk)
        $table->foreignId('sppd_id')->constrained('sppds')->cascadeOnDelete();
        
        // 2. Link ke Orangnya (Siapa yang ikut?)
        $table->foreignId('pegawai_id')->constrained('pegawais');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sppd_pengikuts');
    }
};
