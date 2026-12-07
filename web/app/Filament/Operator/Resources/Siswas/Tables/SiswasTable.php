<?php

namespace App\Filament\Operator\Resources\Siswas\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SiswasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nis')->label('NIS')->searchable()->sortable(),
                TextColumn::make('nama')->label('Nama Siswa')->searchable()->sortable(),
                TextColumn::make('kelas.nama_kelas')->label('Kelas')->searchable()->sortable(),
                TextColumn::make('no_wa_ortu')->label('No. WA Ortu')->searchable()->sortable(),
            ])
            ->recordActions([EditAction::make()]);
    }
}
