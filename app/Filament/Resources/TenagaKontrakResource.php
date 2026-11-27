<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TenagaKontrakResource\Pages;
use App\Models\Pegawai;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TenagaKontrakResource extends Resource
{
    protected static ?string $model = Pegawai::class;

    protected static ?string $slug = 'tenaga-kontrak';

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Tenaga Kontrak';

    protected static ?string $pluralModelLabel = 'Data Tenaga Kontrak RSUD Kota Baubau';

    protected static ?string $modelLabel = 'Tenaga Kontrak';

    protected static ?string $navigationGroup = 'Data Kepegawaian';

    protected static ?int $navigationSort = 3;

    public const KATEGORI_OPTIONS = [
        'Tenaga Kesehatan' => 'A. Tenaga Kesehatan',
        'Tenaga IT' => 'B. Tenaga Informasi & Teknologi',
        'Tenaga Keamanan' => 'C. Tenaga Keamanan',
        'Sopir / Pengemudi Ambulance' => 'D. Tenaga Sopir / Pengemudi Ambulance',
        'Pengelola Instalasi Air' => 'E. Tenaga Sumber Daya Air / Instalasi Air',
        'Teknisi Mekanik & Listrik' => 'F. Tenaga Teknisi, Mekanik & Listrik',
        'Tenaga Pelayanan Umum' => 'G. Tenaga Pelayanan Umum',
        'Pelayanan Umum Lainnya' => 'H. Tenaga Pelayanan Umum Lainnya',
        'Tenaga Kebersihan' => 'I. Tenaga Kebersihan',
        'Tenaga Juru Masak' => 'J. Tenaga Juru Masak',
        'Tenaga Laundry / Tukang Cuci' => 'K. Tenaga Laundry / Tukang Cuci',
    ];

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('status_kepegawaian', 'Kontrak');
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getEloquentQuery()->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Data Tenaga Kontrak (SK Direktur)')
                    ->columns(3)
                    ->schema([
                        Forms\Components\Hidden::make('status_kepegawaian')
                            ->default('Kontrak'),
                        Forms\Components\TextInput::make('no_urut_dbase')
                            ->label('No. Urut SK')
                            ->numeric()
                            ->default(fn () => (int) Pegawai::where('status_kepegawaian', 'Kontrak')->max('no_urut_dbase') + 1),
                        Forms\Components\TextInput::make('nama')
                            ->label('Nama Lengkap & Gelar')
                            ->required()
                            ->maxLength(150)
                            ->columnSpan(2),
                        Forms\Components\Select::make('jabatan_jenis')
                            ->label('Kategori Tenaga (SK)')
                            ->options(self::KATEGORI_OPTIONS)
                            ->searchable()
                            ->required(),
                        Forms\Components\TextInput::make('jabatan_nama')
                            ->label('Kedudukan Dalam SK')
                            ->maxLength(150)
                            ->columnSpan(2),
                        Forms\Components\Select::make('pendidikan_tk')
                            ->label('Tingkat Pendidikan')
                            ->options([
                                'S-2' => 'S-2 / Spesialis',
                                'S-1' => 'S-1 / Profesi',
                                'D-IV' => 'D-IV',
                                'D-III' => 'D-III',
                                'D-I' => 'D-I',
                                'SLTA' => 'SLTA / SMA / SMK',
                                'SLTP' => 'SLTP / SMP',
                                'SD' => 'SD',
                            ])
                            ->searchable(),
                        Forms\Components\TextInput::make('pendidikan_nama')
                            ->label('Pendidikan / Jurusan')
                            ->maxLength(150)
                            ->columnSpan(2),
                        Forms\Components\TextInput::make('penempatan')
                            ->label('Ruangan / Penempatan')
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
                        Forms\Components\TextInput::make('no_telp')
                            ->label('No. HP / Telp')
                            ->maxLength(40),
                        Forms\Components\TextInput::make('catatan_mutasi')
                            ->label('Keterangan (KET)')
                            ->maxLength(255)
                            ->columnSpan(2),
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
                Tables\Columns\TextColumn::make('jabatan_jenis')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn (?string $state): string => $state === 'Tenaga Kesehatan' ? 'success' : 'warning')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('pendidikan_nama')
                    ->label('Pendidikan')
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('jabatan_nama')
                    ->label('Kedudukan Dalam SK')
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('penempatan')
                    ->label('Ruangan')
                    ->searchable()
                    ->sortable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('catatan_mutasi')
                    ->label('Ket')
                    ->placeholder('-')
                    ->badge()
                    ->color('info')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('status_aktif')
                    ->label('Status')
                    ->badge()
                    ->color(fn (?string $state): string => $state === 'Aktif' ? 'success' : 'gray')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('jabatan_jenis')
                    ->label('Kategori Tenaga')
                    ->options(self::KATEGORI_OPTIONS),
                Tables\Filters\SelectFilter::make('penempatan')
                    ->label('Ruangan')
                    ->searchable()
                    ->options(fn () => Pegawai::where('status_kepegawaian', 'Kontrak')
                        ->whereNotNull('penempatan')
                        ->distinct()
                        ->orderBy('penempatan')
                        ->pluck('penempatan', 'penempatan')
                        ->toArray()),
                Tables\Filters\SelectFilter::make('pendidikan_tk')
                    ->label('Tingkat Pendidikan')
                    ->options(fn () => Pegawai::where('status_kepegawaian', 'Kontrak')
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
            'index' => Pages\ListTenagaKontraks::route('/'),
            'create' => Pages\CreateTenagaKontrak::route('/create'),
            'edit' => Pages\EditTenagaKontrak::route('/{record}/edit'),
        ];
    }
}
