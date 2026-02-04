<?php

namespace App\Filament\Widgets;

use App\Models\Pegawai;
use App\Models\Sppd;
use App\Models\Anggaran;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        // 1. DATA OPERASIONAL
        $totalPegawai = Pegawai::count();
        $totalSurat = Sppd::count();

        // 2. DATA KEUANGAN
        // Hitung total uang yang sudah dipakai (Realisasi)
        $terpakai = Sppd::whereYear('tanggal_berangkat', date('Y'))
            ->sum(DB::raw('uang_harian + uang_transport + uang_penginapan'));
            
        // Ambil Pagu Anggaran Tahun Ini
        $anggaran = Anggaran::where('tahun', date('Y'))->first();
        $pagu = $anggaran ? $anggaran->total_pagu : 0;
        
        // Hitung Sisa & Persen
        $sisa = $pagu - $terpakai;
        $persen = $pagu > 0 ? ($terpakai / $pagu) * 100 : 0;

        // Logika Warna Warning
        $colorSisa = 'success';
        if ($persen >= 80) $colorSisa = 'warning';
        if ($persen >= 100) $colorSisa = 'danger';

        return [
            // --- BARIS 1: INFO UMUM ---
            
            Stat::make('Total Pegawai', $totalPegawai . ' Orang')
                ->description('Pegawai Aktif')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary')
                ->chart([7, 3, 4, 5, 6, 3, 5, 3]),

            Stat::make('Surat Dikeluarkan', $totalSurat . ' Surat')
                ->description('Total perjalanan dinas')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('info')
                ->chart([2, 5, 3, 7, 4, 8, 5]),
            
            // --- BARIS 2: INFO DUIT (URUTAN LOGIS) ---

            // 1. Modal Awal (Pagu)
            Stat::make('Total Pagu Anggaran', 'Rp ' . number_format($pagu, 0, ',', '.'))
                ->description('Tahun Anggaran ' . date('Y'))
                ->descriptionIcon('heroicon-m-wallet')
                ->color('gray'),

            // 2. Uang Terpakai (Realisasi)
            Stat::make('Realisasi (Terpakai)', 'Rp ' . number_format($terpakai, 0, ',', '.'))
                ->description('Serapan: ' . number_format($persen, 1) . '%')
                ->descriptionIcon('heroicon-m-chart-pie')
                ->color('warning'), // Kuning karena duit keluar

            // 3. Uang Sisa (Saldo)
            Stat::make('Sisa Anggaran', 'Rp ' . number_format($sisa, 0, ',', '.'))
                ->description($sisa < 0 ? 'OVER BUDGET!' : 'Dana Tersedia')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color($colorSisa), // Hijau kalau aman, Merah kalau habis
        ];
    }
}