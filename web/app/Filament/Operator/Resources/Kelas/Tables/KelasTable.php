<?php

namespace App\Filament\Operator\Resources\Kelas\Tables;

use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class KelasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->striped()
            ->defaultSort('nama_kelas')
            ->searchPlaceholder('Cari nama kelas atau guru...')
            ->columns([
                TextColumn::make('nama_kelas')
                    ->label('Nama Kelas')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('waliKelas.nama')
                    ->label('Guru Kelas')
                    ->weight(FontWeight::SemiBold)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('siswa_count')
                    ->counts('siswa')
                    ->label('Jumlah Siswa')
                    ->badge()
                    ->color('gray')
                    ->suffix(' siswa')
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make()->label('Ubah'),
            ])
            ->emptyStateHeading('Belum ada data kelas.');
    }
}
