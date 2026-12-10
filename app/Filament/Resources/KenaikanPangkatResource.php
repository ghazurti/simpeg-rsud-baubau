<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KenaikanPangkatResource\Pages;
use App\Models\KenaikanPangkat;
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

class KenaikanPangkatResource extends Resource
{
    protected static ?string $model = KenaikanPangkat::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-trending-up';
    protected static ?string $navigationLabel = 'Kenaikan Pangkat';
    protected static ?string $pluralModelLabel = 'Kenaikan Pangkat (KP) PNS';
    protected static ?string $modelLabel = 'Kenaikan Pangkat';
    protected static ?string $navigationGroup = 'Data Kepegawaian';
    protected static ?int $navigationSort = 4;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('pegawai:id,nama,nip_baru,jabatan_nama,penempatan,gol_ruang,pangkat');
    }

    public static function getNavigationBadge(): ?string
    {
        $perlu = KenaikanPangkat::summaryCounts()['perlu_perhatian'];

        return $perlu > 0 ? (string) $perlu : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return KenaikanPangkat::summaryCounts()['lewat'] > 0 ? 'danger' : 'warning';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        $c = KenaikanPangkat::summaryCounts();

        return "Lewat jatuh tempo: {$c['lewat']} | Segera (<= " . KenaikanPangkat::WARNING_MONTHS . " bln): {$c['segera']}";
    }

    public static function form(Form $form): Form
    {
        $golOptions = MasterGolongan::orderBy('kode', 'asc')
            ->get()
            ->mapWithKeys(fn (MasterGolongan $g) => [$g->gol_ruang => "{$g->gol_ruang} - {$g->pangkat}"])
            ->toArray();

        return $form
            ->schema([
                Forms\Components\Section::make('Data Pegawai & Usulan Kenaikan Pangkat')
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
                            ->afterStateUpdated(function ($state, Forms\Set $set, Forms\Get $get) {
                                $p = Pegawai::find($state);
                                if (! $p) {
                                    return;
                                }
                                $set('gol_ruang_lama', $p->gol_ruang);
                                $set('pangkat_lama', $p->pangkat);
                                if ($p->tmt_golongan) {
                                    $tmt = $p->tmt_golongan instanceof Carbon ? $p->tmt_golongan->copy() : Carbon::parse($p->tmt_golongan);
                                    $set('tmt_golongan_lama', $tmt->toDateString());
                                    $years = KenaikanPangkat::yearsForJenis($get('jenis_kp'));
                                    $nextTmt = $tmt->copy()->addYears($years);
                                    $set('tmt_kp_berikutnya', $nextTmt->toDateString());
                                    $set('periode_kp', KenaikanPangkat::formatPeriode($nextTmt));
                                }
                                $next = KenaikanPangkat::nextGolongan($p->gol_ruang);
                                if ($next) {
                                    $set('gol_ruang_baru', $next->gol_ruang);
                                    $set('pangkat_baru', $next->pangkat);
                                }
                            }),
                        Forms\Components\Select::make('jenis_kp')
                            ->label('Jenis Kenaikan Pangkat')
                            ->options(KenaikanPangkat::JENIS_OPTIONS)
                            ->default('Reguler')
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, Forms\Set $set, Forms\Get $get) {
                                $tmtLama = $get('tmt_golongan_lama');
                                if ($tmtLama) {
                                    $years = KenaikanPangkat::yearsForJenis($state);
                                    $next = Carbon::parse($tmtLama)->addYears($years);
                                    $set('tmt_kp_berikutnya', $next->toDateString());
                                    $set('periode_kp', KenaikanPangkat::formatPeriode($next));
                                }
                            }),
                        Forms\Components\Select::make('gol_ruang_lama')
                            ->label('Golongan Lama')
                            ->options($golOptions)
                            ->searchable()
                            ->live()
                            ->afterStateUpdated(function ($state, Forms\Set $set) {
                                $m = MasterGolongan::where('gol_ruang', $state)->first();
                                if ($m) {
                                    $set('pangkat_lama', $m->pangkat);
                                }
                            }),
                        Forms\Components\TextInput::make('pangkat_lama')
                            ->label('Pangkat Lama')
                            ->maxLength(100),
                        Forms\Components\DatePicker::make('tmt_golongan_lama')
                            ->label('TMT Golongan Lama')
                            ->displayFormat('d/m/Y')
                            ->live()
                            ->afterStateUpdated(function ($state, Forms\Set $set, Forms\Get $get) {
                                if ($state) {
                                    $years = KenaikanPangkat::yearsForJenis($get('jenis_kp'));
                                    $next = Carbon::parse($state)->addYears($years);
                                    $set('tmt_kp_berikutnya', $next->toDateString());
                                    $set('periode_kp', KenaikanPangkat::formatPeriode($next));
                                }
                            }),
                        Forms\Components\DatePicker::make('tmt_kp_berikutnya')
                            ->label('TMT Kenaikan Pangkat (Jatuh Tempo)')
                            ->displayFormat('d/m/Y')
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, Forms\Set $set) {
                                if ($state) {
                                    $set('periode_kp', KenaikanPangkat::formatPeriode(Carbon::parse($state)));
                                }
                            })
                            ->helperText('Otomatis +4 tahun untuk Reguler, atau +3 tahun untuk Fungsional/Pilihan.'),
                        Forms\Components\Select::make('gol_ruang_baru')
                            ->label('Golongan Usulan / Baru')
                            ->options($golOptions)
                            ->searchable()
                            ->live()
                            ->afterStateUpdated(function ($state, Forms\Set $set) {
                                $m = MasterGolongan::where('gol_ruang', $state)->first();
                                if ($m) {
                                    $set('pangkat_baru', $m->pangkat);
                                }
                            }),
                        Forms\Components\TextInput::make('pangkat_baru')
                            ->label('Pangkat Usulan / Baru')
                            ->maxLength(100),
                        Forms\Components\TextInput::make('periode_kp')
                            ->label('Periode KP')
                            ->placeholder('Contoh: April 2027')
                            ->maxLength(40),
                        Forms\Components\Select::make('status')
                            ->label('Status Proses')
                            ->options(KenaikanPangkat::STATUS_OPTIONS)
                            ->default('Terjadwal')
                            ->required()
                            ->helperText('Jika diubah ke "SK Terbit", golongan & TMT golongan di data induk pegawai otomatis diperbarui.'),
                    ]),
                Forms\Components\Section::make('Dokumen SK & Catatan')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('nomor_sk')
                            ->label('Nomor SK Kenaikan Pangkat')
                            ->maxLength(120),
                        Forms\Components\DatePicker::make('tanggal_sk')
                            ->label('Tanggal SK')
                            ->displayFormat('d/m/Y'),
                        Forms\Components\FileUpload::make('file_sk_pdf')
                            ->label('Arsip Scan SK (PDF)')
                            ->acceptedFileTypes(['application/pdf'])
                            ->disk('public')
                            ->directory('kp-sk-pdf')
                            ->maxSize(10240)
                            ->openable()
                            ->downloadable()
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('keterangan')
                            ->label('Keterangan / Catatan Berkas')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('tmt_kp_berikutnya', 'asc')
            ->columns([
                Tables\Columns\TextColumn::make('pegawai.nama')
                    ->label('Nama Pegawai')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn (KenaikanPangkat $record): string => trim(
                        ($record->pegawai?->nip_baru ?: '-') .
                        ($record->pegawai?->penempatan ? ' • ' . $record->pegawai->penempatan : '')
                    )),
                Tables\Columns\TextColumn::make('gol_ruang_lama')
                    ->label('Gol. Lama -> Baru')
                    ->formatStateUsing(fn (KenaikanPangkat $record): string => ($record->gol_ruang_lama ?: '-') . ' -> ' . ($record->gol_ruang_baru ?: '-'))
                    ->description(fn (KenaikanPangkat $record): ?string => $record->pangkat_baru),
                Tables\Columns\TextColumn::make('jenis_kp')
                    ->label('Jenis KP')
                    ->badge()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('tmt_kp_berikutnya')
                    ->label('Jatuh Tempo / TMT')
                    ->date('d/m/Y')
                    ->sortable()
                    ->description(fn (KenaikanPangkat $record): string => $record->sisa_waktu_label),
                Tables\Columns\TextColumn::make('status_jadwal')
                    ->label('Jadwal')
                    ->badge()
                    ->color(fn (string $state): string => match (true) {
                        $state === 'Lewat Jatuh Tempo' => 'danger',
                        str_starts_with($state, 'Segera') => 'warning',
                        $state === 'SK Terbit' => 'success',
                        default => 'info',
                    }),
                Tables\Columns\TextColumn::make('status')
                    ->label('Tahap')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'SK Terbit' => 'success',
                        'Proses BKPSDM' => 'info',
                        'Diusulkan' => 'warning',
                        'Ditunda' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\IconColumn::make('file_sk_pdf')
                    ->label('SK PDF')
                    ->boolean()
                    ->trueIcon('heroicon-o-document-text')
                    ->falseIcon('heroicon-o-minus')
                    ->trueColor('success')
                    ->falseColor('gray'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Tahap Proses')
                    ->options(KenaikanPangkat::STATUS_OPTIONS),
                Tables\Filters\SelectFilter::make('jenis_kp')
                    ->label('Jenis KP')
                    ->options(KenaikanPangkat::JENIS_OPTIONS),
            ])
            ->actions([
                Tables\Actions\Action::make('cetak_usulan')
                    ->label('Cetak')
                    ->icon('heroicon-o-printer')
                    ->color('gray')
                    ->url(fn (KenaikanPangkat $record): string => route('simpeg.cetak.kp.single', $record))
                    ->openUrlInNewTab(),
                Tables\Actions\Action::make('lihat_sk')
                    ->label('SK')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('success')
                    ->visible(fn (KenaikanPangkat $record): bool => filled($record->file_sk_pdf))
                    ->url(fn (KenaikanPangkat $record): string => Storage::disk('public')->url($record->file_sk_pdf))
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
            'index' => Pages\ListKenaikanPangkats::route('/'),
            'create' => Pages\CreateKenaikanPangkat::route('/create'),
            'edit' => Pages\EditKenaikanPangkat::route('/{record}/edit'),
        ];
    }
}
