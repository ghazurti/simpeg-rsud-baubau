<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KenaikanGajiBerkalaResource\Pages;
use App\Models\KenaikanGajiBerkala;
use App\Models\MasterGolongan;
use App\Models\Pegawai;
use Carbon\Carbon;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

class KenaikanGajiBerkalaResource extends Resource
{
    protected static ?string $model = KenaikanGajiBerkala::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $navigationLabel = 'Kenaikan Gaji Berkala (KGB)';
    protected static ?string $pluralModelLabel = 'Kenaikan Gaji Berkala (KGB) PNS';
    protected static ?string $modelLabel = 'KGB';
    protected static ?string $navigationGroup = 'Data Kepegawaian';
    protected static ?int $navigationSort = 5;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('pegawai:id,nama,nip_baru,jabatan_nama,penempatan,gol_ruang,pangkat');
    }

    public static function getNavigationBadge(): ?string
    {
        $perlu = KenaikanGajiBerkala::summaryCounts()['perlu_perhatian'];

        return $perlu > 0 ? (string) $perlu : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return KenaikanGajiBerkala::summaryCounts()['lewat'] > 0 ? 'danger' : 'warning';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        $c = KenaikanGajiBerkala::summaryCounts();

        return "Lewat jatuh tempo: {$c['lewat']} | Segera (<= " . KenaikanGajiBerkala::WARNING_MONTHS . " bln): {$c['segera']}";
    }

    public static function form(Form $form): Form
    {
        $golOptions = MasterGolongan::orderBy('kode', 'asc')
            ->get()
            ->mapWithKeys(fn (MasterGolongan $g) => [$g->gol_ruang => "{$g->gol_ruang} - {$g->pangkat}"])
            ->toArray();

        return $form
            ->schema([
                Forms\Components\Section::make('Data Pegawai & Jadwal KGB')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('pegawai_id')
                            ->label('Pegawai (PNS)')
                            ->required()
                            ->searchable()
                            ->getSearchResultsUsing(fn (string $search): array => Pegawai::query()
                                ->where('status_kepegawaian', 'PNS')
                                ->where(function (Builder $q) use ($search) {
                                    $q->where('nama', 'like', "%{$search}%")
                                        ->orWhere('nip_baru', 'like', "%{$search}%");
                                })
                                ->orderBy('nama')
                                ->limit(30)
                                ->get(['id', 'nama', 'nip_baru', 'gol_ruang'])
                                ->mapWithKeys(fn ($p) => [$p->id => "{$p->nama}" . ($p->nip_baru ? " ({$p->nip_baru})" : '') . ($p->gol_ruang ? " [{$p->gol_ruang}]" : '')])
                                ->toArray())
                            ->getOptionLabelUsing(function ($value): ?string {
                                $p = Pegawai::find($value, ['id', 'nama', 'nip_baru', 'gol_ruang']);

                                return $p ? "{$p->nama}" . ($p->nip_baru ? " ({$p->nip_baru})" : '') . ($p->gol_ruang ? " [{$p->gol_ruang}]" : '') : null;
                            })
                            ->live()
                            ->afterStateUpdated(function ($state, Forms\Set $set) {
                                $p = Pegawai::find($state);
                                if (! $p) {
                                    return;
                                }
                                $set('gol_ruang', $p->gol_ruang);
                                $set('pangkat', $p->pangkat);
                                $mkThn = (int) ($p->mk_tahun ?? 0);
                                $mkBln = (int) ($p->mk_bulan ?? 0);
                                $set('mk_lama_tahun', $mkThn);
                                $set('mk_lama_bulan', $mkBln);
                                $set('mk_baru_tahun', $mkThn + 2);
                                $set('mk_baru_bulan', $mkBln);

                                if ($p->tmt_golongan) {
                                    $tmt = $p->tmt_golongan instanceof Carbon ? $p->tmt_golongan->copy() : Carbon::parse($p->tmt_golongan);
                                    $set('tmt_kgb_lama', $tmt->toDateString());
                                    $tmtBaru = $tmt->copy()->addYears(2);
                                    $set('tmt_kgb_baru', $tmtBaru->toDateString());
                                    $set('tmt_kgb_berikutnya', $tmtBaru->copy()->addYears(2)->toDateString());
                                }
                            }),
                        Forms\Components\Select::make('status')
                            ->label('Status KGB')
                            ->options(KenaikanGajiBerkala::STATUS_OPTIONS)
                            ->default('Terjadwal')
                            ->required()
                            ->helperText('Jika diubah ke "Diterbitkan", masa kerja golongan di data induk pegawai otomatis diperbarui.'),
                        Forms\Components\Select::make('gol_ruang')
                            ->label('Golongan / Ruang')
                            ->options($golOptions)
                            ->searchable()
                            ->live()
                            ->afterStateUpdated(function ($state, Forms\Set $set) {
                                $m = MasterGolongan::where('gol_ruang', $state)->first();
                                if ($m) {
                                    $set('pangkat', $m->pangkat);
                                }
                            }),
                        Forms\Components\TextInput::make('pangkat')
                            ->label('Pangkat')
                            ->maxLength(100),
                        Forms\Components\DatePicker::make('tmt_kgb_lama')
                            ->label('TMT KGB / Golongan Sebelumnya')
                            ->displayFormat('d/m/Y')
                            ->live()
                            ->afterStateUpdated(function ($state, Forms\Set $set) {
                                if ($state) {
                                    $baru = Carbon::parse($state)->addYears(2);
                                    $set('tmt_kgb_baru', $baru->toDateString());
                                    $set('tmt_kgb_berikutnya', $baru->copy()->addYears(2)->toDateString());
                                }
                            }),
                        Forms\Components\DatePicker::make('tmt_kgb_baru')
                            ->label('TMT KGB Baru (Jatuh Tempo)')
                            ->displayFormat('d/m/Y')
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, Forms\Set $set) {
                                if ($state) {
                                    $set('tmt_kgb_berikutnya', Carbon::parse($state)->addYears(2)->toDateString());
                                }
                            }),
                        Forms\Components\DatePicker::make('tmt_kgb_berikutnya')
                            ->label('Jadwal KGB Berikutnya (+2 Tahun)')
                            ->displayFormat('d/m/Y'),
                        Forms\Components\TextInput::make('dasar_sk_lama')
                            ->label('Dasar SK Lama (No. & Tgl SK Terakhir)')
                            ->placeholder('Contoh: SK No. 822.3/120/2024 tanggal 01-04-2024')
                            ->maxLength(200),
                    ]),
                Forms\Components\Section::make('Rincian Masa Kerja & Gaji Pokok')
                    ->columns(4)
                    ->schema([
                        Forms\Components\TextInput::make('mk_lama_tahun')
                            ->label('MK Lama (Thn)')
                            ->numeric()
                            ->default(0),
                        Forms\Components\TextInput::make('mk_lama_bulan')
                            ->label('MK Lama (Bln)')
                            ->numeric()
                            ->default(0),
                        Forms\Components\TextInput::make('mk_baru_tahun')
                            ->label('MK Baru (Thn)')
                            ->numeric()
                            ->default(0),
                        Forms\Components\TextInput::make('mk_baru_bulan')
                            ->label('MK Baru (Bln)')
                            ->numeric()
                            ->default(0),
                        Forms\Components\TextInput::make('gaji_pokok_lama')
                            ->label('Gaji Pokok Lama (Rp)')
                            ->numeric()
                            ->prefix('Rp')
                            ->columnSpan(2),
                        Forms\Components\TextInput::make('gaji_pokok_baru')
                            ->label('Gaji Pokok Baru (Rp)')
                            ->numeric()
                            ->prefix('Rp')
                            ->columnSpan(2),
                    ]),
                Forms\Components\Section::make('Surat Pemberitahuan KGB & Arsip PDF')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('nomor_surat')
                            ->label('Nomor Surat KGB')
                            ->placeholder('Contoh: 822.3/001/RSUD-BB/2026')
                            ->maxLength(120),
                        Forms\Components\DatePicker::make('tanggal_surat')
                            ->label('Tanggal Surat')
                            ->displayFormat('d/m/Y'),
                        Forms\Components\FileUpload::make('file_sk_pdf')
                            ->label('Arsip Scan Surat KGB (PDF)')
                            ->acceptedFileTypes(['application/pdf'])
                            ->disk('public')
                            ->directory('kgb-sk-pdf')
                            ->maxSize(10240)
                            ->openable()
                            ->downloadable()
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('tmt_kgb_baru', 'asc')
            ->columns([
                Tables\Columns\TextColumn::make('pegawai.nama')
                    ->label('Nama Pegawai')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn (KenaikanGajiBerkala $record): string => trim(
                        ($record->pegawai?->nip_baru ?: '-') .
                        ($record->pegawai?->penempatan ? ' • ' . $record->pegawai->penempatan : '')
                    )),
                Tables\Columns\TextColumn::make('gol_ruang')
                    ->label('Gol / MK')
                    ->formatStateUsing(fn (KenaikanGajiBerkala $record): string => ($record->gol_ruang ?: '-') . " ({$record->mk_baru_tahun} th {$record->mk_baru_bulan} bl)")
                    ->description(fn (KenaikanGajiBerkala $record): ?string => $record->pangkat),
                Tables\Columns\TextColumn::make('gaji_pokok_baru')
                    ->label('Gaji Baru')
                    ->formatStateUsing(fn ($state): string => $state ? 'Rp ' . number_format((int) $state, 0, ',', '.') : '-')
                    ->description(fn (KenaikanGajiBerkala $record): ?string => $record->gaji_pokok_lama ? 'Lama: Rp ' . number_format((int) $record->gaji_pokok_lama, 0, ',', '.') : null),
                Tables\Columns\TextColumn::make('tmt_kgb_baru')
                    ->label('Jatuh Tempo / TMT')
                    ->date('d/m/Y')
                    ->sortable()
                    ->description(fn (KenaikanGajiBerkala $record): string => $record->sisa_waktu_label),
                Tables\Columns\TextColumn::make('status_jadwal')
                    ->label('Jadwal')
                    ->badge()
                    ->color(fn (string $state): string => match (true) {
                        $state === 'Lewat Jatuh Tempo' => 'danger',
                        str_starts_with($state, 'Segera') => 'warning',
                        $state === 'Diterbitkan' => 'success',
                        default => 'info',
                    }),
                Tables\Columns\TextColumn::make('status')
                    ->label('Tahap')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Diterbitkan' => 'success',
                        'Diproses' => 'warning',
                        'Ditunda' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\IconColumn::make('file_sk_pdf')
                    ->label('PDF')
                    ->boolean()
                    ->trueIcon('heroicon-o-document-text')
                    ->falseIcon('heroicon-o-minus')
                    ->trueColor('success')
                    ->falseColor('gray'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Tahap Proses')
                    ->options(KenaikanGajiBerkala::STATUS_OPTIONS),
            ])
            ->actions([
                Tables\Actions\Action::make('cetak_kgb')
                    ->label('Cetak Surat')
                    ->icon('heroicon-o-printer')
                    ->color('gray')
                    ->url(fn (KenaikanGajiBerkala $record): string => route('simpeg.cetak.kgb.single', $record))
                    ->openUrlInNewTab(),
                Tables\Actions\Action::make('lihat_sk')
                    ->label('SK')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('success')
                    ->visible(fn (KenaikanGajiBerkala $record): bool => filled($record->file_sk_pdf))
                    ->url(fn (KenaikanGajiBerkala $record): string => Storage::disk('public')->url($record->file_sk_pdf))
                    ->openUrlInNewTab(),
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
            'index' => Pages\ListKenaikanGajiBerkalas::route('/'),
            'create' => Pages\CreateKenaikanGajiBerkala::route('/create'),
            'edit' => Pages\EditKenaikanGajiBerkala::route('/{record}/edit'),
        ];
    }
}
