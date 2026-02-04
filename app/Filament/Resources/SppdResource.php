<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SppdResource\Pages;
use App\Models\Sppd;
use App\Models\Pegawai;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;

// Import Komponen Form
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Get;
use Filament\Forms\Set;

// Import Actions
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ReplicateAction;
use Filament\Tables\Actions\ActionGroup;

// Import Filter & Layout
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;
use Filament\Tables\Enums\FiltersLayout; // 👈 PENTING: Import Layout Filter

class SppdResource extends Resource
{
    protected static ?string $model = Sppd::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    // Global Search Configuration
    protected static ?string $recordTitleAttribute = 'nomor_surat';

    public static function getGlobalSearchAttributes(): array
    {
        return ['nomor_surat', 'tujuan', 'pegawai.nama'];
    }

    public static function getGlobalSearchResultTitle(Model $record): string | HtmlString
    {
        return $record->nomor_surat . ' — ' . $record->tujuan; 
    }

    protected static ?string $navigationLabel = 'Surat Perintah (SPPD)';
    protected static ?string $navigationGroup = 'Surat Menyurat'; 
    protected static ?int $navigationSort = 2; 

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Data Pelaksana Utama')
                    ->schema([
                        Select::make('pegawai_id')
                            ->label('Nama Pegawai')
                            ->relationship('pegawai', 'nama')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (Get $get, Set $set, ?string $state) {
                                $pegawai = Pegawai::find($state);
                                if ($pegawai) {
                                    $set('nip_preview', $pegawai->nip);
                                    $set('jabatan_preview', $pegawai->jabatan);
                                }
                            }),

                        TextInput::make('nip_preview')->label('NIP')->disabled()->dehydrated(false),
                        TextInput::make('jabatan_preview')->label('Jabatan')->disabled()->dehydrated(false),
                    ])->columns(3),

                Section::make('Detail Perjalanan')
                    ->schema([
                        TextInput::make('nomor_surat')->required()->placeholder('Contoh: 094/SPPD/KPU/2026'),
                        TextInput::make('tujuan')->label('Kota Tujuan')->required(),
                        DatePicker::make('tanggal_berangkat')->required(),
                        DatePicker::make('tanggal_kembali')->required(),
                        RichEditor::make('maksud')->label('Maksud Perjalanan')->columnSpanFull(),
                    ])->columns(2),

                Section::make('Estimasi Biaya')
                    ->collapsible()
                    ->schema([
                        TextInput::make('uang_harian')->prefix('Rp')->numeric()->default(0),
                        TextInput::make('uang_transport')->prefix('Rp')->numeric()->default(0),
                        TextInput::make('uang_penginapan')->prefix('Rp')->numeric()->default(0),
                    ])->columns(3),

                Section::make('Daftar Pengikut')
                    ->schema([
                        Repeater::make('pengikuts')
                            ->relationship()
                            ->schema([
                                Select::make('pegawai_id')
                                    ->label('Pilih Pegawai')
                                    ->options(Pegawai::all()->pluck('nama', 'id'))
                                    ->searchable()
                                    ->required()
                                    ->disableOptionsWhenSelectedInSiblingRepeaterItems(),
                            ])
                            ->addActionLabel('Tambah Pengikut')
                            ->columns(2)
                            ->grid(2),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nomor_surat')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                
                Tables\Columns\TextColumn::make('pegawai.nama')
                    ->label('Pelaksana')
                    ->searchable()
                    ->sortable()
                    ->description(fn (Sppd $record): string => $record->tujuan),

                Tables\Columns\TextColumn::make('tujuan')
                    ->label('Tujuan')
                    ->searchable()
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('tanggal_berangkat')
                    ->date('d M Y')
                    ->label('Berangkat')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            
            // 👇 SETUP FILTER CANGGIH 👇
            ->filters([
                Filter::make('periode')
                    ->label('Rentang Tanggal')
                    ->form([
                        Forms\Components\DatePicker::make('dari_tanggal')->label('Dari Tanggal'),
                        Forms\Components\DatePicker::make('sampai_tanggal')->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['dari_tanggal'], fn (Builder $query, $date) => $query->whereDate('tanggal_berangkat', '>=', $date))
                            ->when($data['sampai_tanggal'], fn (Builder $query, $date) => $query->whereDate('tanggal_berangkat', '<=', $date));
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['dari_tanggal'] ?? null) $indicators[] = 'Dari: ' . Carbon::parse($data['dari_tanggal'])->format('d M Y');
                        if ($data['sampai_tanggal'] ?? null) $indicators[] = 'Sampai: ' . Carbon::parse($data['sampai_tanggal'])->format('d M Y');
                        return $indicators;
                    }),

                SelectFilter::make('tujuan')
                    ->label('Kota Tujuan')
                    ->multiple()
                    ->options(fn () => Sppd::distinct()->pluck('tujuan', 'tujuan')->toArray())
                    ->searchable(),

                SelectFilter::make('pegawai_id')
                    ->label('Pegawai')
                    ->relationship('pegawai', 'nama')
                    ->searchable()
                    ->preload(),
            ])
            // 👇 LAYOUT FILTER DI ATAS TABEL 👇
            ->filtersLayout(FiltersLayout::AboveContent) 
            ->filtersFormColumns(3) // 3 Kolom Sejajar
            
            ->actions([
                ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    
                    Action::make('cetak')
                        ->label('Cetak Surat')
                        ->icon('heroicon-o-printer')
                        ->url(fn (Sppd $record) => route('cetak_sppd', $record))
                        ->openUrlInNewTab(),

                    Action::make('kwitansi')
                        ->label('Cetak Kwitansi')
                        ->icon('heroicon-o-currency-dollar')
                        ->url(fn (Sppd $record) => route('cetak_kwitansi', $record))
                        ->openUrlInNewTab(),

                    ReplicateAction::make()
                        ->label('Duplikat')
                        ->form([TextInput::make('nomor_surat')->required()->label('Nomor Baru')])
                        ->beforeReplicaSaved(fn (Sppd $replica, array $data) => $replica->nomor_surat = $data['nomor_surat']),
                    
                    Tables\Actions\DeleteAction::make(),
                ]),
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
            'index' => Pages\ListSppds::route('/'),
            'create' => Pages\CreateSppd::route('/create'),
            'edit' => Pages\EditSppd::route('/{record}/edit'),
        ];
    }
}