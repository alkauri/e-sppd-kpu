<?php

namespace App\Filament\Widgets;

use App\Models\Sppd;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class TujuanChart extends ChartWidget
{
    protected static ?string $heading = 'Top 5 Kota Tujuan';
    
    protected static ?int $sort = 3; // Urutan ke-3 (Sebelah SppdChart)
    protected int | string | array $columnSpan = 1; // Pakai setengah layar
    protected static ?string $maxHeight = '300px'; // Tinggi disamakan biar simetris

    protected function getData(): array
    {
        // Ambil 5 kota paling sering dikunjungi
        $data = Sppd::select('tujuan', DB::raw('count(*) as total'))
            ->groupBy('tujuan')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Kunjungan',
                    'data' => $data->pluck('total'),
                    'backgroundColor' => [
                        '#3b82f6', // Biru
                        '#ef4444', // Merah
                        '#eab308', // Kuning
                        '#22c55e', // Hijau
                        '#a855f7', // Ungu
                    ],
                    'hoverOffset' => 4,
                ],
            ],
            'labels' => $data->pluck('tujuan'),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}