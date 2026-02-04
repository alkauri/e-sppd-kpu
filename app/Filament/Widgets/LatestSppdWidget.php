<?php

namespace App\Filament\Widgets;

use App\Models\Sppd;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestSppdWidget extends BaseWidget
{
    protected static ?string $heading = 'Aktivitas Terbaru';
    
    protected static ?int $sort = 4; // Urutan Terakhir
    protected int | string | array $columnSpan = 'full'; // LEBAR PENUH (Gabung 2 kolom)

    public function table(Table $table): Table
    {
        return $table
            ->query(
                // Ambil 5 data terakhir
                Sppd::query()->latest()->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Waktu Dibuat')
                    ->since() // Format: "2 minutes ago"
                    ->color('gray')
                    ->icon('heroicon-m-clock'),
                
                Tables\Columns\TextColumn::make('nomor_surat')
                    ->label('No. Surat')
                    ->weight('bold')
                    ->searchable(),

                Tables\Columns\TextColumn::make('pegawai.nama')
                    ->label('Pegawai')
                    ->description(fn (Sppd $record): string => $record->pegawai->nip ?? '-'), // Tampilkan NIP kecil di bawah nama

                Tables\Columns\TextColumn::make('tujuan')
                    ->badge()
                    ->color('info'), // Warna Biru Muda
            ])
            ->paginated(false); // Matikan halaman 1,2,3 (biar simpel)
    }
}