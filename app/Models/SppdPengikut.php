<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SppdPengikut extends Model
{
    protected $guarded = [];

    // Pengikut itu adalah seorang Pegawai
    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }
}
