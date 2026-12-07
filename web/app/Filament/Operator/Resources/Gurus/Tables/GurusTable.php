<?php

namespace App\Filament\Operator\Resources\Gurus\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GurusTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nip')->label('NIP')->searchable()->sortable(),
                TextColumn::make('nama')->label('Nama Guru')->searchable()->sortable(),
                TextColumn::make('akun.username')->label('Username')->searchable()->sortable(),
            ])
            ->recordActions([EditAction::make()]);
    }
}
