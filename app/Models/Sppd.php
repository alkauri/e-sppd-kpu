<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sppd extends Model
{
    use HasFactory;

    // Izinkan semua kolom diisi secara massal
    protected $guarded = [];

    /**
     * Relasi ke Pelaksana Utama (Parent)
     * Satu surat dimiliki oleh satu pegawai utama.
     */
    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }

    /**
     * Relasi ke Daftar Pengikut (Children)
     * Satu surat bisa memiliki banyak pengikut.
     * Fungsi ini yang dipanggil oleh Repeater di Filament.
     */
    public function pengikuts()
    {
        return $this->hasMany(SppdPengikut::class);
    }
}