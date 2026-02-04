<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AnggaranResource\Pages;
use App\Models\Anggaran;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

// Import Komponen Form & Tabel
use Filament\Forms\Components\Card;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;

class AnggaranResource extends Resource
{
    protected static ?string $model = Anggaran::class;

    // Ganti Ikon jadi Gambar Uang biar keren
    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    
    // Ganti Label Menu
    protected static ?string $navigationLabel = 'Pagu Anggaran';
    protected static ?string $navigationGroup = 'Pengaturan'; // Masukin ke grup Pengaturan
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Card::make()
                    ->schema([
                        // Input Tahun (Wajib Unik)
                        TextInput::make('tahun')
                            ->label('Tahun Anggaran')
                            ->required()
                            ->numeric()
                            ->default(date('Y')) // Default tahun sekarang
                            ->unique(ignoreRecord: true) // Gak boleh ada 2 data tahun 2026
                            ->placeholder('Contoh: 2026'),

                        // Input Jumlah Uang
                        TextInput::make('total_pagu')
                            ->label('Total Pagu (Jatah Uang Setahun)')
                            ->required()
                            ->numeric() // Hanya boleh angka
                            ->prefix('Rp') // Ada tulisan Rp di depan
                            ->placeholder('Contoh: 500000000'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tahun')
                    ->label('Tahun')
                    ->sortable()
                    ->searchable()
                    ->badge() // Biar tahunnya dikotakin warna
                    ->color('info'),

                TextColumn::make('total_pagu')
                    ->label('Total Pagu Anggaran')
                    ->money('IDR') // Otomatis format Rp 100.000.000
                    ->sortable()
                    ->weight('bold'), // Huruf tebal

                TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true), // Default sembunyi
            ])
            ->defaultSort('tahun', 'desc') // Urutkan tahun terbaru di atas
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAnggarans::route('/'),
            'create' => Pages\CreateAnggaran::route('/create'),
            'edit' => Pages\EditAnggaran::route('/{record}/edit'),
        ];
    }
}