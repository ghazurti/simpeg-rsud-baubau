<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SipPegawaiResource\Pages;
use App\Models\Pegawai;
use App\Models\SipPegawai;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

class SipPegawaiResource extends Resource
{
    protected static ?string $model = SipPegawai::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-check';
    protected static ?string $navigationLabel = 'SIP Pegawai';
    protected static ?string $pluralModelLabel = 'Data SIP Pegawai RSUD Kota Baubau';
    protected static ?string $modelLabel = 'SIP Pegawai';
    protected static ?string $navigationGroup = 'Data Kepegawaian';
    protected static ?int $navigationSort = 3;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('pegawai:id,nama,penempatan');
    }

    public static function getNavigationBadge(): ?string
    {
        $perlu = SipPegawai::summaryCounts()['perlu_perhatian'];

        return $perlu > 0 ? (string) $perlu : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return SipPegawai::summaryCounts()['kedaluwarsa'] > 0 ? 'danger' : 'warning';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        $counts = SipPegawai::summaryCounts();
        $months = SipPegawai::WARNING_MONTHS;

        return "Kedaluwarsa: {$counts['kedaluwarsa']} | Peringatan <= {$months} bulan: {$counts['peringatan']}";
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Detail Surat Izin Praktik (SIP)')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('pegawai_id')
                            ->label('Tautkan ke Master Pegawai (Opsional)')
                            ->searchable()
                            ->getSearchResultsUsing(fn (string $search): array => Pegawai::query()
                                ->where('nama', 'like', "%{$search}%")
                                ->orderBy('nama')
                                ->limit(30)
                                ->get(['id', 'nama', 'penempatan'])
                                ->mapWithKeys(fn ($p) => [$p->id => "{$p->nama}" . ($p->penempatan ? " ({$p->penempatan})" : '')])
                                ->toArray())
                            ->getOptionLabelUsing(function ($value): ?string {
                                $p = Pegawai::find($value, ['id', 'nama', 'penempatan']);

                                return $p ? "{$p->nama}" . ($p->penempatan ? " ({$p->penempatan})" : '') : null;
                            })
                            ->live()
                            ->afterStateUpdated(function ($state, Forms\Set $set) {
                                $p = Pegawai::find($state);
                                if ($p) {
                                    $set('nama', $p->nama);
                                }
                            }),
                        Forms\Components\TextInput::make('nama')
                            ->label('Nama Pegawai')
                            ->required()
                            ->maxLength(180),
                        Forms\Components\TextInput::make('nomor_sip')
                            ->label('Nomor SIP')
                            ->maxLength(120),
                        Forms\Components\TextInput::make('no_urut')
                            ->label('No Urut')
                            ->numeric(),
                        Forms\Components\DatePicker::make('tanggal_mulai')
                            ->label('Tanggal Mulai Berlaku')
                            ->displayFormat('d/m/Y'),
                        Forms\Components\DatePicker::make('tanggal_berakhir')
                            ->label('Tanggal Berakhir SIP')
                            ->displayFormat('d/m/Y')
                            ->helperText('Sistem otomatis memberi peringatan ' . SipPegawai::WARNING_MONTHS . ' bulan sebelum tanggal berakhir.'),
                        Forms\Components\Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->rows(2)
                            ->columnSpanFull(),
                        Forms\Components\FileUpload::make('file_pdf')
                            ->label('Dokumen SIP (PDF)')
                            ->acceptedFileTypes(['application/pdf'])
                            ->disk('public')
                            ->directory('sip-pdf')
                            ->maxSize(10240)
                            ->openable()
                            ->downloadable()
                            ->helperText('Format PDF, maksimal 10 MB.')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('tanggal_berakhir', 'asc')
            ->columns([
                Tables\Columns\TextColumn::make('no_urut')
                    ->label('No')
                    ->sortable()
                    ->width('55px'),
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Pegawai')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn (SipPegawai $record): ?string => $record->pegawai?->penempatan ?: ($record->pegawai ? 'Terkait Master Pegawai' : null)),
                Tables\Columns\TextColumn::make('nomor_sip')
                    ->label('Nomor SIP')
                    ->searchable()
                    ->fontFamily('mono')
                    ->placeholder('-'),
                Tables\Columns\TextColumn::make('tanggal_mulai')
                    ->label('Mulai Berlaku')
                    ->date('d/m/Y')
                    ->sortable()
                    ->placeholder('-'),
                Tables\Columns\TextColumn::make('tanggal_berakhir')
                    ->label('Berakhir')
                    ->date('d/m/Y')
                    ->sortable()
                    ->placeholder('-'),
                Tables\Columns\TextColumn::make('status_sip')
                    ->label('Status SIP')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Kedaluwarsa' => 'danger',
                        SipPegawai::warningStatusLabel() => 'warning',
                        'Aktif' => 'success',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('sisa_masa_label')
                    ->label('Sisa Masa')
                    ->color(fn (SipPegawai $record): string => match ($record->status_sip) {
                        'Kedaluwarsa' => 'danger',
                        SipPegawai::warningStatusLabel() => 'warning',
                        default => 'gray',
                    })
                    ->weight(fn (SipPegawai $record): string => in_array($record->status_sip, ['Kedaluwarsa', SipPegawai::warningStatusLabel()], true) ? 'bold' : 'normal'),
                Tables\Columns\TextColumn::make('file_pdf')
                    ->label('Dokumen')
                    ->badge()
                    ->state(fn (SipPegawai $record): string => $record->file_pdf ? 'PDF' : 'Belum')
                    ->color(fn (string $state): string => $state === 'PDF' ? 'info' : 'gray')
                    ->icon(fn (string $state): ?string => $state === 'PDF' ? 'heroicon-o-document-text' : null)
                    ->url(fn (SipPegawai $record): ?string => $record->file_pdf ? Storage::disk('public')->url($record->file_pdf) : null, shouldOpenInNewTab: true),
                Tables\Columns\TextColumn::make('keterangan')
                    ->label('Ket')
                    ->limit(35)
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Filter Status SIP')
                    ->options([
                        'peringatan' => 'Peringatan <= ' . SipPegawai::WARNING_MONTHS . ' Bulan',
                        'kedaluwarsa' => 'Kedaluwarsa',
                        'aktif' => 'Aktif (> ' . SipPegawai::WARNING_MONTHS . ' Bulan)',
                        'kosong' => 'Belum Ada Tanggal',
                    ])
                    ->query(function ($query, array $data) {
                        return match ($data['value'] ?? null) {
                            'peringatan' => $query->peringatan(),
                            'kedaluwarsa' => $query->kedaluwarsa(),
                            'aktif' => $query->aktifAman(),
                            'kosong' => $query->tanpaTanggal(),
                            default => $query,
                        };
                    }),
                Tables\Filters\TernaryFilter::make('file_pdf')
                    ->label('Dokumen PDF')
                    ->placeholder('Semua')
                    ->trueLabel('Sudah Upload PDF')
                    ->falseLabel('Belum Upload PDF')
                    ->queries(
                        true: fn (Builder $query) => $query->whereNotNull('file_pdf')->where('file_pdf', '!=', ''),
                        false: fn (Builder $query) => $query->where(fn (Builder $q) => $q->whereNull('file_pdf')->orWhere('file_pdf', '')),
                    ),
            ])
            ->actions([
                Tables\Actions\Action::make('upload_pdf')
                    ->label(fn (SipPegawai $record): string => $record->file_pdf ? 'Ganti PDF' : 'Upload PDF')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->color(fn (SipPegawai $record): string => $record->file_pdf ? 'gray' : 'info')
                    ->form([
                        Forms\Components\FileUpload::make('file_pdf')
                            ->label('Dokumen SIP (PDF)')
                            ->acceptedFileTypes(['application/pdf'])
                            ->disk('public')
                            ->directory('sip-pdf')
                            ->maxSize(10240)
                            ->openable()
                            ->downloadable()
                            ->required()
                            ->default(fn (SipPegawai $record): ?string => $record->file_pdf),
                    ])
                    ->action(function (SipPegawai $record, array $data): void {
                        $old = $record->file_pdf;
                        $new = $data['file_pdf'] ?? null;
                        $record->update(['file_pdf' => $new]);

                        if ($old && $old !== $new && Storage::disk('public')->exists($old)) {
                            Storage::disk('public')->delete($old);
                        }

                        Notification::make()
                            ->title('Dokumen PDF SIP tersimpan')
                            ->success()
                            ->send();
                    }),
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
            'index' => Pages\ListSipPegawais::route('/'),
            'create' => Pages\CreateSipPegawai::route('/create'),
            'edit' => Pages\EditSipPegawai::route('/{record}/edit'),
        ];
    }
}
