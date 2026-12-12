<?php

namespace App\Filament\Operator\Resources\Siswas\Tables;

use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\{IconColumn, TextColumn};
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SiswasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->striped()
            ->defaultSort('nama')
            ->searchPlaceholder('Cari NIS, nama siswa, atau no. WA...')
            ->filtersLayout(FiltersLayout::AboveContent)
            ->columns([
                TextColumn::make('nis')
                    ->label('NIS')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nama')
                    ->label('Nama Siswa')
                    ->weight(FontWeight::SemiBold)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('kelas.nama_kelas')
                    ->label('Kelas')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('no_wa_ortu')
                    ->label('No. WA Ortu')
                    ->placeholder('-')
                    ->searchable()
                    ->sortable(),
                IconColumn::make('setuju_wa')
                    ->label('Setuju WA')
                    ->boolean()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('id_kelas')
                    ->label('Kelas')
                    ->relationship('kelas', 'nama_kelas'),
                SelectFilter::make('setuju_wa')
                    ->label('Persetujuan WA')
                    ->options(['1' => 'Setuju', '0' => 'Tidak setuju']),
            ])
            ->recordActions([
                EditAction::make()->label('Ubah'),
            ])
            ->emptyStateHeading('Belum ada data siswa.');
    }
}
