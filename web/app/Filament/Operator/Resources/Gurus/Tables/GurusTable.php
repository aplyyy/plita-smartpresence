<?php

namespace App\Filament\Operator\Resources\Gurus\Tables;

use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GurusTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->striped()
            ->defaultSort('nama')
            ->searchPlaceholder('Cari NIP, nama guru, atau username...')
            ->columns([
                TextColumn::make('nip')
                    ->label('NIP')
                    ->placeholder('-')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nama')
                    ->label('Nama Guru')
                    ->weight(FontWeight::SemiBold)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('akun.username')
                    ->label('Username')
                    ->badge()
                    ->color('gray')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('kelasWali.nama_kelas')
                    ->label('Wali Kelas')
                    ->badge()
                    ->color('primary')
                    ->placeholder('-'),
            ])
            ->recordActions([
                EditAction::make()->label('Ubah'),
            ])
            ->emptyStateHeading('Belum ada data guru.');
    }
}
