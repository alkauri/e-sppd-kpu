<?php

namespace App\Filament\Widgets;

use App\Models\Sppd;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class SppdChart extends ChartWidget
{
    protected static ?string $heading = 'Statistik Perjalanan Dinas (2026)';
    
    protected static ?int $sort = 2; // Urutan ke-2 (Setelah Kartu Statistik)
    protected int | string | array $columnSpan = 1; // Pakai setengah layar
    protected static ?string $maxHeight = '300px'; // Tinggi dikunci biar rapi

    protected function getData(): array
    {
        // Hitung jumlah surat per bulan di tahun ini
        $data = Sppd::select(DB::raw('COUNT(*) as count'), DB::raw('MONTH(tanggal_berangkat) as month'))
            ->whereYear('tanggal_berangkat', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month')
            ->toArray();

        // Siapkan array 12 bulan (Default 0 jika kosong)
        $monthlyCounts = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthlyCounts[] = $data[$i] ?? 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Surat',
                    'data' => $monthlyCounts,
                    'borderColor' => '#6366f1', // Warna Indigo
                    'backgroundColor' => 'rgba(99, 102, 241, 0.1)', // Arsiran tipis
                    'fill' => true,
                    'tension' => 0.4, // Garis melengkung smooth
                ],
            ],
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}