<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MasterGolonganResource\Pages;
use App\Models\MasterGolongan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MasterGolonganResource extends Resource
{
    protected static ?string $model = MasterGolongan::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';
    protected static ?string $navigationLabel = 'Referensi Golongan (D-BASE)';
    protected static ?string $pluralModelLabel = 'Referensi Golongan & Pangkat';
    protected static ?string $navigationGroup = 'Referensi Master';
    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('gol_ruang')
                    ->label('Golongan / Ruang')
                    ->required()
                    ->maxLength(10),
                Forms\Components\TextInput::make('pangkat')
                    ->label('Nama Pangkat')
                    ->required()
                    ->maxLength(100),
                Forms\Components\TextInput::make('kode')
                    ->label('Kode Rekonsiliasi')
                    ->numeric()
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('kode', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('kode')
                    ->label('Kode')
                    ->sortable()
                    ->badge()
                    ->color('success'),
                Tables\Columns\TextColumn::make('gol_ruang')
                    ->label('Gol. Ruang')
                    ->weight('bold')
                    ->searchable(),
                Tables\Columns\TextColumn::make('pangkat')
                    ->label('Pangkat')
                    ->searchable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageMasterGolongans::route('/'),
        ];
    }
}
