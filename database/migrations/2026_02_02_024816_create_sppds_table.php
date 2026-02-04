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
        Schema::create('sppds', function (Blueprint $table) {
            $table->id();
            // INI PENTING: Menghubungkan Surat ke Pegawai
        $table->foreignId('pegawai_id')->constrained('pegawais')->cascadeOnDelete();

        $table->string('nomor_surat');
        $table->string('tujuan'); // Dinas kemana?
        $table->text('maksud'); // Dalam rangka apa?
        $table->date('tanggal_berangkat');
        $table->date('tanggal_kembali');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sppds');
    }
};
