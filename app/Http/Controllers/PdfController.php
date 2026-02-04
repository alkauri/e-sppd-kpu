<?php

namespace App\Http\Controllers;

use App\Models\Sppd;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon; // Import Carbon buat hitung tanggal

class PdfController extends Controller
{
    /**
     * Cetak Surat Perintah Perjalanan Dinas (SPPD)
     */
    public function cetak($id)
    {
        // 1. Cari data surat berdasarkan ID
        $sppd = Sppd::with(['pegawai', 'pengikuts.pegawai'])->find($id);

        if (!$sppd) {
            abort(404, 'Surat tidak ditemukan');
        }

        // 2. Load View Surat
        $pdf = Pdf::loadView('surat_sppd', ['data' => $sppd]);
        
        // 3. Set Ukuran Kertas (Legal/F4 biasanya buat dinas, tapi A4 aman)
        $pdf->setPaper('a4', 'portrait');

        // 4. Tampilkan PDF
        return $pdf->stream('Surat_Tugas_' . $sppd->nomor_surat . '.pdf');
    }

    /**
     * Cetak Kwitansi Pembayaran
     */
    public function kwitansi($id)
    {
        $sppd = Sppd::with('pegawai')->find($id);

        if (!$sppd) {
            abort(404, 'Surat tidak ditemukan');
        }

        // --- LOGIKA HITUNG-HITUNGAN DUIT ---

        // 1. Hitung Durasi Perjalanan (Berapa Hari?)
        $berangkat = Carbon::parse($sppd->tanggal_berangkat);
        $kembali = Carbon::parse($sppd->tanggal_kembali);
        
        // Ditambah 1 karena: Tgl 2 s/d 4 itu hitungannya 3 hari (2,3,4).
        // Kalau cuma selisih (diff) hasilnya 2. Makanya harus +1.
        $lama_hari = $berangkat->diffInDays($kembali) + 1;

        // 2. Hitung Total Uang Saku
        // (Uang Harian x Jumlah Hari)
        $total_uang_harian = $sppd->uang_harian * $lama_hari;

        // 3. Hitung Grand Total (Semua Biaya)
        $total_biaya = $total_uang_harian + $sppd->uang_transport + $sppd->uang_penginapan;

        // --- AKHIR HITUNGAN ---

        // Load View Kwitansi & Kirim Hasil Hitungan
        $pdf = Pdf::loadView('kwitansi_sppd', [
            'data' => $sppd,
            'hari' => $lama_hari,
            'total_harian' => $total_uang_harian, // Subtotal uang saku
            'total' => $total_biaya // Total yang harus dibayar
        ]);
        
        $pdf->setPaper('a4', 'portrait'); // Kwitansi biasanya setengah halaman (A5), tapi A4 aman.

        return $pdf->stream('Kwitansi_' . $sppd->nomor_surat . '.pdf');
    }
}