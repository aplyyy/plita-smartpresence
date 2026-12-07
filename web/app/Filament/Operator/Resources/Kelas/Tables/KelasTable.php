<?php

namespace App\Filament\Operator\Resources\Kelas\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class KelasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nama_kelas')->label('Nama Kelas')->searchable()->sortable(),
                TextColumn::make('waliKelas.nama')->label('Guru Kelas')->searchable()->sortable(),
            ])
            ->recordActions([EditAction::make()]);
    }
}
