<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PegawaiResource\Pages;
use App\Models\Pegawai;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Enums\FiltersLayout; // 👈 PENTING: Import Layout Filter

class PegawaiResource extends Resource
{
    protected static ?string $model = Pegawai::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    // Konfigurasi Search Global (Bisa cari NIP, Nama, Jabatan)
    protected static ?string $recordTitleAttribute = 'nama';

    public static function getGlobalSearchAttributes(): array
    {
        return ['nama', 'nip', 'jabatan'];
    }

    protected static ?string $navigationGroup = 'Master Data'; 
    protected static ?int $navigationSort = 1; 

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('nip')
                    ->label('NIP')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->numeric(),
                
                TextInput::make('nama')
                    ->label('Nama Lengkap')
                    ->required(),

                TextInput::make('jabatan')
                    ->label('Jabatan')
                    ->required(),

                TextInput::make('golongan')
                    ->label('Pangkat/Golongan')
                    ->placeholder('Contoh: Penata Muda (III/a)'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nip')
                    ->label('NIP')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                TextColumn::make('nama')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('jabatan')
                    ->searchable(),

                TextColumn::make('golongan')
                    ->badge()
                    ->color('gray'),
            ])
            ->filters([
                // 1. Filter Jabatan
                SelectFilter::make('jabatan')
                    ->label('Filter Jabatan')
                    ->options(fn () => Pegawai::distinct()->pluck('jabatan', 'jabatan')->toArray())
                    ->searchable(),

                // 2. Filter Golongan
                SelectFilter::make('golongan')
                    ->options([
                        'II/a' => 'II/a - Pengatur Muda',
                        'II/b' => 'II/b - Pengatur Muda Tk. I',
                        'II/c' => 'II/c - Pengatur',
                        'II/d' => 'II/d - Pengatur Tk. I',
                        'III/a' => 'III/a - Penata Muda',
                        'III/b' => 'III/b - Penata Muda Tk. I',
                        'III/c' => 'III/c - Penata',
                        'III/d' => 'III/d - Penata Tk. I',
                        'IV/a' => 'IV/a - Pembina',
                        'IV/b' => 'IV/b - Pembina Tk. I',
                        'IV/c' => 'IV/c - Pembina Utama Muda',
                    ]),
            ])
            // 👇 UI FILTER YANG LEBIH BAGUS 👇
            ->filtersLayout(FiltersLayout::AboveContent) // Taruh di atas tabel
            ->filtersFormColumns(2) // Bagi jadi 2 kolom sejajar
            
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
            'index' => Pages\ListPegawais::route('/'),
            'create' => Pages\CreatePegawai::route('/create'),
            'edit' => Pages\EditPegawai::route('/{record}/edit'),
        ];
    }
}