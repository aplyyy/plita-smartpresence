<?php

namespace App\Filament\Operator\Resources\Siswas\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\{IconColumn, TextColumn};
use Filament\Tables\Filters\SelectFilter;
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
                IconColumn::make('setuju_wa')->label('Setuju WA')->boolean()->sortable(),
            ])
            ->filters([
                SelectFilter::make('id_kelas')->label('Kelas')
                    ->relationship('kelas', 'nama_kelas'),
            ])
            ->recordActions([EditAction::make()]);
    }
}
