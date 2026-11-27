<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MutasiPegawaiResource\Pages;
use App\Models\MutasiPegawai;
use App\Models\Pegawai;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MutasiPegawaiResource extends Resource
{
    protected static ?string $model = MutasiPegawai::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrows-right-left';
    protected static ?string $navigationLabel = 'Mutasi / Pensiun / Wafat';
    protected static ?string $pluralModelLabel = 'Data Mutasi Pegawai RSUD Kota Baubau';
    protected static ?string $modelLabel = 'Mutasi Pegawai';
    protected static ?string $navigationGroup = 'Data Kepegawaian';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Detail Mutasi Pegawai')
                    ->columns(3)
                    ->schema([
                        Forms\Components\Select::make('pegawai_id')
                            ->label('Pilih dari Master Pegawai (Opsional)')
                            ->options(fn () => Pegawai::orderBy('nama')->get()->mapWithKeys(fn ($p) => [$p->id => "{$p->nama} ({$p->nip_baru})"])->toArray())
                            ->searchable()
                            ->live()
                            ->afterStateUpdated(function ($state, Forms\Set $set) {
                                $p = Pegawai::find($state);
                                if ($p) {
                                    $set('nama', $p->nama);
                                    $set('nip', $p->nip_baru);
                                    $set('jenis_kelamin', $p->jenis_kelamin);
                                }
                            }),
                        Forms\Components\TextInput::make('nama')
                            ->label('Nama Pegawai')
                            ->required()
                            ->maxLength(150),
                        Forms\Components\TextInput::make('nip')
                            ->label('NIP')
                            ->maxLength(40),
                        Forms\Components\Select::make('jenis_kelamin')
                            ->label('Jenis Kelamin')
                            ->options(['L' => 'L (Laki-laki)', 'P' => 'P (Perempuan)'])
                            ->default('L'),
                        Forms\Components\Select::make('jenis_mutasi')
                            ->label('Jenis Mutasi')
                            ->required()
                            ->options([
                                'Masuk' => 'Mutasi Masuk',
                                'Keluar' => 'Mutasi Keluar / Pindah',
                                'Pensiun' => 'Pensiun',
                                'Meninggal' => 'Meninggal Dunia',
                            ])
                            ->default('Masuk'),
                        Forms\Components\DatePicker::make('tanggal_mutasi')
                            ->label('Tanggal Mutasi / TMT')
                            ->displayFormat('d/m/Y'),
                        Forms\Components\TextInput::make('masuk_dari')
                            ->label('Masuk Dari (Jika Mutasi Masuk)')
                            ->placeholder('Contoh: Puskesmas Sorawolio')
                            ->maxLength(150),
                        Forms\Components\TextInput::make('keluar_ke')
                            ->label('Keluar Ke (Jika Pindah)')
                            ->placeholder('Contoh: Dinas Kesehatan')
                            ->maxLength(150),
                        Forms\Components\Textarea::make('keterangan')
                            ->label('Keterangan Lengkap')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('no_urut', 'asc')
            ->columns([
                Tables\Columns\TextColumn::make('no_urut')
                    ->label('No')
                    ->sortable()
                    ->width('55px'),
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Pegawai')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('nip')
                    ->label('NIP')
                    ->searchable()
                    ->fontFamily('mono'),
                Tables\Columns\TextColumn::make('jenis_kelamin')
                    ->label('JK')
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('jenis_mutasi')
                    ->label('Jenis Mutasi')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'Masuk' => 'success',
                        'Keluar' => 'info',
                        'Pensiun' => 'warning',
                        'Meninggal' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('masuk_dari')
                    ->label('Masuk Dari')
                    ->placeholder('-'),
                Tables\Columns\TextColumn::make('keluar_ke')
                    ->label('Keluar Ke')
                    ->placeholder('-'),
                Tables\Columns\TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->searchable()
                    ->wrap(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('jenis_mutasi')
                    ->label('Jenis Mutasi')
                    ->options([
                        'Masuk' => 'Masuk',
                        'Keluar' => 'Keluar / Pindah',
                        'Pensiun' => 'Pensiun',
                        'Meninggal' => 'Meninggal Dunia',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMutasiPegawais::route('/'),
            'create' => Pages\CreateMutasiPegawai::route('/create'),
            'edit' => Pages\EditMutasiPegawai::route('/{record}/edit'),
        ];
    }
}
