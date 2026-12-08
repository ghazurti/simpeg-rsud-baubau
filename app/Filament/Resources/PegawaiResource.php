<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PegawaiResource\Pages;
use App\Models\MasterGolongan;
use App\Models\Pegawai;
use App\Services\PnsMonthlyExcelExporter;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PegawaiResource extends Resource
{
    protected static ?string $model = Pegawai::class;

    protected static ?string $navigationIcon = 'heroicon-o-identification';
    protected static ?string $navigationLabel = 'Master Pegawai PNS';
    protected static ?string $pluralModelLabel = 'Data Pegawai PNS BLUD RSUD Kota Baubau';
    protected static ?string $modelLabel = 'Pegawai PNS';
    protected static ?string $navigationGroup = 'Data Kepegawaian';
    protected static ?int $navigationSort = 1;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('status_kepegawaian', 'PNS');
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getEloquentQuery()->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'success';
    }

    public static function form(Form $form): Form
    {
        $golOptions = MasterGolongan::orderByDesc('kode')
            ->get()
            ->mapWithKeys(fn ($g) => [$g->gol_ruang => "{$g->gol_ruang} - {$g->pangkat} (Kode {$g->kode})"])
            ->toArray();

        return $form
            ->schema([
                Forms\Components\Section::make('1. Identitas Utama Pegawai')
                    ->columns(4)
                    ->schema([
                        Forms\Components\TextInput::make('no_urut_dbase')
                            ->label('No. Urut DBASE')
                            ->numeric()
                            ->default(fn () => (int) Pegawai::max('no_urut_dbase') + 1),
                        Forms\Components\TextInput::make('nama')
                            ->label('Nama Lengkap & Gelar')
                            ->required()
                            ->maxLength(150)
                            ->columnSpan(2),
                        Forms\Components\Select::make('jenis_kelamin')
                            ->label('Jenis Kelamin')
                            ->options(['L' => 'L (Laki-laki)', 'P' => 'P (Perempuan)'])
                            ->default('L'),
                        Forms\Components\TextInput::make('nip_baru')
                            ->label('NIP Baru')
                            ->maxLength(35),
                        Forms\Components\TextInput::make('nip_lama')
                            ->label('NIP Lama')
                            ->maxLength(35),
                        Forms\Components\TextInput::make('nik')
                            ->label('NIK Kependudukan')
                            ->maxLength(30),
                        Forms\Components\TextInput::make('npwp')
                            ->label('NPWP')
                            ->maxLength(40),
                        Forms\Components\TextInput::make('tempat_lahir')
                            ->label('Tempat Lahir')
                            ->maxLength(100),
                        Forms\Components\DatePicker::make('tanggal_lahir')
                            ->label('Tanggal Lahir')
                            ->displayFormat('d/m/Y'),
                        Forms\Components\Select::make('agama')
                            ->label('Agama')
                            ->options([
                                'Islam' => 'Islam',
                                'Kristen' => 'Kristen',
                                'Katolik' => 'Katolik',
                                'Hindu' => 'Hindu',
                                'Buddha' => 'Buddha',
                            ])
                            ->searchable(),
                        Forms\Components\TextInput::make('no_telp')
                            ->label('No. Telp / HP')
                            ->maxLength(40),
                    ]),

                Forms\Components\Section::make('2. Kepangkatan, Masa Kerja & Jabatan')
                    ->columns(4)
                    ->schema([
                        Forms\Components\Select::make('gol_ruang')
                            ->label('Gol. Ruang')
                            ->options($golOptions)
                            ->searchable()
                            ->live()
                            ->afterStateUpdated(function ($state, Forms\Set $set) {
                                $g = MasterGolongan::where('gol_ruang', $state)->first();
                                if ($g) {
                                    $set('pangkat', $g->pangkat);
                                    $set('kode_golongan', $g->kode);
                                }
                            }),
                        Forms\Components\TextInput::make('pangkat')
                            ->label('Nama Pangkat')
                            ->maxLength(80),
                        Forms\Components\Hidden::make('kode_golongan'),
                        Forms\Components\DatePicker::make('tmt_golongan')
                            ->label('TMT Golongan')
                            ->displayFormat('d/m/Y'),
                        Forms\Components\TextInput::make('mk_tahun')
                            ->label('Masa Kerja (Tahun)')
                            ->numeric()
                            ->default(0),
                        Forms\Components\TextInput::make('mk_bulan')
                            ->label('Masa Kerja (Bulan)')
                            ->numeric()
                            ->default(0),
                        Forms\Components\TextInput::make('jabatan_nama')
                            ->label('Nama Jabatan')
                            ->maxLength(150)
                            ->columnSpan(2),
                        Forms\Components\Select::make('jabatan_jenis')
                            ->label('Jenis Jabatan (Rekonsiliasi)')
                            ->options([
                                'Fungsional' => 'Fungsional',
                                'Struktural' => 'Struktural',
                                'Non Fungsional' => 'Non Fungsional',
                            ])
                            ->default('Fungsional'),
                        Forms\Components\TextInput::make('penempatan')
                            ->label('Unit / Bagian / Penempatan')
                            ->maxLength(150)
                            ->columnSpan(2),
                        Forms\Components\TextInput::make('eselon')
                            ->label('Eselon (Jika Struktural)')
                            ->maxLength(20),
                        Forms\Components\TextInput::make('kode_eselon')
                            ->label('Kode Eselon (31/32/41)')
                            ->maxLength(20),
                        Forms\Components\DatePicker::make('tmt_cpns')
                            ->label('TMT CPNS')
                            ->displayFormat('d/m/Y'),
                        Forms\Components\DatePicker::make('tmt_pns')
                            ->label('TMT PNS')
                            ->displayFormat('d/m/Y'),
                    ]),

                Forms\Components\Section::make('3. Pendidikan, Diklat & Nomor Kartu')
                    ->columns(4)
                    ->schema([
                        Forms\Components\Select::make('pendidikan_tk')
                            ->label('Tingkat Pendidikan')
                            ->options([
                                'S-2' => 'S-2',
                                'S-1' => 'S-1',
                                'D-IV' => 'D-IV',
                                'D-III' => 'D-III',
                                'D-I' => 'D-I',
                                'SLTA' => 'SLTA / SPK / SMA',
                                'SLTP' => 'SLTP',
                                'SD' => 'SD',
                            ])
                            ->searchable(),
                        Forms\Components\TextInput::make('pendidikan_nama')
                            ->label('Jurusan / Program Studi')
                            ->maxLength(150)
                            ->columnSpan(2),
                        Forms\Components\TextInput::make('pendidikan_lulus_tahun')
                            ->label('Tahun Lulus')
                            ->maxLength(20),
                        Forms\Components\TextInput::make('no_karpeg')
                            ->label('No. Karpeg')
                            ->maxLength(50),
                        Forms\Components\TextInput::make('no_karsu_karsi')
                            ->label('No. Karsu / Karsi')
                            ->maxLength(50),
                        Forms\Components\Select::make('sumpah_pns')
                            ->label('Sumpah PNS')
                            ->options(['Sudah' => 'Sudah', 'Belum' => 'Belum'])
                            ->default('Sudah'),
                        Forms\Components\Select::make('status_aktif')
                            ->label('Status Pegawai')
                            ->options([
                                'Aktif' => 'Aktif',
                                'Pindah' => 'Pindah / Keluar',
                                'Pensiun' => 'Pensiun',
                                'Meninggal' => 'Meninggal Dunia',
                            ])
                            ->default('Aktif')
                            ->live(),
                        Forms\Components\DatePicker::make('tanggal_masuk_rs')
                            ->label('Tanggal Masuk / Efektif di RS')
                            ->displayFormat('d/m/Y')
                            ->default(fn (string $operation) => $operation === 'create' ? now()->toDateString() : null)
                            ->helperText('Dipakai sebagai batas laporan bulanan: pegawai baru bulan Desember tidak ikut muncul di laporan November.'),
                        Forms\Components\DatePicker::make('tanggal_nonaktif')
                            ->label('Tanggal Pindah / Pensiun / Nonaktif')
                            ->displayFormat('d/m/Y')
                            ->helperText('Isi jika pegawai pindah/pensiun/meninggal agar bulan sebelumnya tetap mencatat pegawai ini aktif.'),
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
                    ->label('Nama / TTL')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn (Pegawai $r) => ($r->tempat_lahir ?: '-') . ', ' . ($r->tanggal_lahir ? $r->tanggal_lahir->format('d/m/Y') : ($r->tanggal_lahir_raw ?: '-'))),
                Tables\Columns\TextColumn::make('nip_baru')
                    ->label('NIP / NIK / Karpeg')
                    ->searchable()
                    ->copyable()
                    ->fontFamily('mono')
                    ->description(fn (Pegawai $r) => 'NIK: ' . ($r->nik ?: '-') . ($r->no_karpeg ? ' • Karpeg: ' . $r->no_karpeg : '')),
                Tables\Columns\TextColumn::make('gol_ruang')
                    ->label('Gol / Pangkat')
                    ->badge()
                    ->color('success')
                    ->sortable()
                    ->description(fn (Pegawai $r) => ($r->pangkat ?: '-') . ' (TMT: ' . ($r->tmt_golongan ? $r->tmt_golongan->format('d/m/Y') : ($r->tmt_golongan_raw ?: '-')) . ')'),
                Tables\Columns\TextColumn::make('jabatan_nama')
                    ->label('Jabatan')
                    ->searchable()
                    ->wrap()
                    ->description(fn (Pegawai $r) => ($r->jabatan_jenis ?: 'Non Fungsional') . ($r->eselon && $r->eselon !== '-' ? ' • Eselon ' . $r->eselon : '')),
                Tables\Columns\TextColumn::make('jabatan_jenis')
                    ->label('Jenis')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'Struktural' => 'info',
                        'Fungsional' => 'success',
                        default => 'warning',
                    })
                    ->toggleable(),
                Tables\Columns\TextColumn::make('mk_tahun')
                    ->label('Masa Kerja')
                    ->sortable()
                    ->formatStateUsing(fn (Pegawai $r) => "{$r->mk_tahun} Thn {$r->mk_bulan} Bln"),
                Tables\Columns\TextColumn::make('pendidikan_tk')
                    ->label('Pendidikan')
                    ->badge()
                    ->color('primary')
                    ->sortable()
                    ->description(fn (Pegawai $r) => ($r->pendidikan_nama ?: '-') . ($r->pendidikan_lulus_tahun ? " ({$r->pendidikan_lulus_tahun})" : '')),
                Tables\Columns\TextColumn::make('penempatan')
                    ->label('Penempatan / Bagian')
                    ->searchable()
                    ->sortable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('no_telp')
                    ->label('No. HP')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('status_aktif')
                    ->label('Status')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'Aktif' => 'success',
                        'Pensiun' => 'warning',
                        'Meninggal' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                Tables\Filters\Filter::make('periode_bulan')
                    ->label('Periode Laporan Bulanan')
                    ->form([
                        Forms\Components\Select::make('bulan')
                            ->label('Bulan')
                            ->options(PnsMonthlyExcelExporter::BULAN_LABELS)
                            ->placeholder('Semua Periode'),
                        Forms\Components\Select::make('tahun')
                            ->label('Tahun')
                            ->options(fn () => array_combine(
                                $years = range((int) now()->year + 1, 2024),
                                $years
                            ))
                            ->default((int) now()->year),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        if (empty($data['bulan']) || empty($data['tahun'])) {
                            return $query;
                        }

                        return $query->periodeBulan((int) $data['tahun'], (int) $data['bulan']);
                    })
                    ->indicateUsing(function (array $data): ?string {
                        if (empty($data['bulan']) || empty($data['tahun'])) {
                            return null;
                        }
                        $bulanNama = PnsMonthlyExcelExporter::BULAN_LABELS[(int) $data['bulan']] ?? $data['bulan'];

                        return "Periode: {$bulanNama} {$data['tahun']}";
                    }),
                Tables\Filters\SelectFilter::make('gol_ruang')
                    ->label('Golongan / Ruang')
                    ->options(fn () => MasterGolongan::orderByDesc('kode')->pluck('gol_ruang', 'gol_ruang')->toArray()),
                Tables\Filters\SelectFilter::make('jabatan_jenis')
                    ->label('Jenis Jabatan')
                    ->options([
                        'Struktural' => 'Struktural',
                        'Fungsional' => 'Fungsional',
                        'Non Fungsional' => 'Non Fungsional',
                    ]),
                Tables\Filters\SelectFilter::make('pendidikan_tk')
                    ->label('Tingkat Pendidikan')
                    ->options(fn () => Pegawai::whereNotNull('pendidikan_tk')->distinct()->pluck('pendidikan_tk', 'pendidikan_tk')->toArray()),
                Tables\Filters\SelectFilter::make('penempatan')
                    ->label('Unit / Bagian Penempatan')
                    ->searchable()
                    ->options(fn () => Pegawai::whereNotNull('penempatan')->distinct()->orderBy('penempatan')->pluck('penempatan', 'penempatan')->toArray()),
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
            'index' => Pages\ListPegawais::route('/'),
            'create' => Pages\CreatePegawai::route('/create'),
            'edit' => Pages\EditPegawai::route('/{record}/edit'),
        ];
    }
}
