<?php

namespace App\Filament\Operator\Resources\Akuns\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AkunsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('username')->label('Username')->searchable()->sortable(),
                TextColumn::make('peran')->label('Peran')->badge(),
                TextColumn::make('status')->label('Status')->badge(),
            ])
            ->recordActions([EditAction::make()]);
    }
}
