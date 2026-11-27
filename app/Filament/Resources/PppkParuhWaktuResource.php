<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PppkParuhWaktuResource\Pages;
use App\Models\Pegawai;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PppkParuhWaktuResource extends Resource
{
    protected static ?string $model = Pegawai::class;

    protected static ?string $slug = 'pppk-paruh-waktu';

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationLabel = 'PPPK Paruh Waktu';

    protected static ?string $pluralModelLabel = 'Data PPPK Paruh Waktu RSUD Kota Baubau';

    protected static ?string $modelLabel = 'PPPK Paruh Waktu';

    protected static ?string $navigationGroup = 'Data Kepegawaian';

    protected static ?int $navigationSort = 2;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('status_kepegawaian', 'PPPK Paruh Waktu');
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getEloquentQuery()->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'info';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Data PPPK Paruh Waktu')
                    ->columns(3)
                    ->schema([
                        Forms\Components\Hidden::make('status_kepegawaian')
                            ->default('PPPK Paruh Waktu'),
                        Forms\Components\TextInput::make('no_urut_dbase')
                            ->label('No. Urut')
                            ->numeric()
                            ->default(fn () => (int) Pegawai::where('status_kepegawaian', 'PPPK Paruh Waktu')->max('no_urut_dbase') + 1),
                        Forms\Components\TextInput::make('nama')
                            ->label('Nama Lengkap & Gelar')
                            ->required()
                            ->maxLength(150)
                            ->columnSpan(2),
                        Forms\Components\TextInput::make('nip_baru')
                            ->label('Nomor Induk PPPK')
                            ->maxLength(35),
                        Forms\Components\Select::make('jenis_kelamin')
                            ->label('Jenis Kelamin')
                            ->options(['L' => 'Laki-laki', 'P' => 'Perempuan']),
                        Forms\Components\TextInput::make('no_telp')
                            ->label('No. HP / Telp')
                            ->maxLength(40),
                        Forms\Components\Select::make('pendidikan_tk')
                            ->label('Tingkat Pendidikan')
                            ->options([
                                'S-2' => 'S-2',
                                'S-1' => 'S-1 / Profesi',
                                'D-IV' => 'D-IV',
                                'D-III' => 'D-III',
                                'D-I' => 'D-I',
                                'SLTA' => 'SLTA / SMA / SMK',
                                'SLTP' => 'SLTP / SMP',
                                'SD' => 'SD',
                            ])
                            ->searchable(),
                        Forms\Components\TextInput::make('pendidikan_lengkap')
                            ->label('Pendidikan Lengkap (Jurusan & Tahun)')
                            ->maxLength(180)
                            ->columnSpan(2),
                        Forms\Components\TextInput::make('jabatan_nama')
                            ->label('Jabatan')
                            ->maxLength(150)
                            ->columnSpan(2),
                        Forms\Components\Select::make('jabatan_jenis')
                            ->label('Kelompok Jabatan')
                            ->options([
                                'Fungsional' => 'Fungsional',
                                'Operasional' => 'Operasional',
                            ])
                            ->default('Fungsional'),
                        Forms\Components\TextInput::make('penempatan')
                            ->label('Ruangan / Unit Penempatan')
                            ->maxLength(150)
                            ->columnSpan(2),
                        Forms\Components\Select::make('status_aktif')
                            ->label('Status Aktif')
                            ->options([
                                'Aktif' => 'Aktif',
                                'Pindah' => 'Pindah / Keluar',
                                'Berhenti' => 'Berhenti',
                            ])
                            ->default('Aktif'),
                        Forms\Components\TextInput::make('catatan_mutasi')
                            ->label('Keterangan')
                            ->maxLength(255)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('no_urut_dbase', 'asc')
            ->columns([
                Tables\Columns\TextColumn::make('no_urut_dbase')
                    ->label('No')
                    ->sortable()
                    ->width('55px'),
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('nip_baru')
                    ->label('Nomor Induk PPPK')
                    ->searchable()
                    ->copyable()
                    ->fontFamily('mono'),
                Tables\Columns\TextColumn::make('pendidikan_lengkap')
                    ->label('Pendidikan')
                    ->searchable()
                    ->wrap()
                    ->description(fn (Pegawai $r) => $r->pendidikan_tk ? "Tingkat: {$r->pendidikan_tk}" : null),
                Tables\Columns\TextColumn::make('jabatan_nama')
                    ->label('Jabatan')
                    ->searchable()
                    ->sortable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('penempatan')
                    ->label('Ruangan')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info')
                    ->wrap(),
                Tables\Columns\TextColumn::make('status_aktif')
                    ->label('Status')
                    ->badge()
                    ->color(fn (?string $state): string => $state === 'Aktif' ? 'success' : 'gray'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('penempatan')
                    ->label('Ruangan')
                    ->searchable()
                    ->options(fn () => Pegawai::where('status_kepegawaian', 'PPPK Paruh Waktu')
                        ->whereNotNull('penempatan')
                        ->distinct()
                        ->orderBy('penempatan')
                        ->pluck('penempatan', 'penempatan')
                        ->toArray()),
                Tables\Filters\SelectFilter::make('jabatan_nama')
                    ->label('Jabatan')
                    ->searchable()
                    ->options(fn () => Pegawai::where('status_kepegawaian', 'PPPK Paruh Waktu')
                        ->whereNotNull('jabatan_nama')
                        ->distinct()
                        ->orderBy('jabatan_nama')
                        ->pluck('jabatan_nama', 'jabatan_nama')
                        ->toArray()),
                Tables\Filters\SelectFilter::make('pendidikan_tk')
                    ->label('Tingkat Pendidikan')
                    ->options(fn () => Pegawai::where('status_kepegawaian', 'PPPK Paruh Waktu')
                        ->whereNotNull('pendidikan_tk')
                        ->distinct()
                        ->orderBy('pendidikan_tk')
                        ->pluck('pendidikan_tk', 'pendidikan_tk')
                        ->toArray()),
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPppkParuhWaktus::route('/'),
            'create' => Pages\CreatePppkParuhWaktu::route('/create'),
            'edit' => Pages\EditPppkParuhWaktu::route('/{record}/edit'),
        ];
    }
}
