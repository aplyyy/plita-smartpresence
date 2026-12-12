<?php

namespace App\Filament\Operator\Resources\Akuns\Tables;

use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AkunsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->striped()
            ->defaultSort('username')
            ->searchPlaceholder('Cari username...')
            ->filtersLayout(FiltersLayout::AboveContent)
            ->columns([
                TextColumn::make('username')
                    ->label('Username')
                    ->weight(FontWeight::SemiBold)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('peran')
                    ->label('Peran')
                    ->badge()
                    ->sortable()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->color(fn (string $state): string => match ($state) {
                        'operator' => 'danger',
                        'guru' => 'warning',
                        'siswa' => 'info',
                        default => 'gray',
                    }),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->color(fn (string $state): string => match ($state) {
                        'aktif' => 'success',
                        'nonaktif' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                SelectFilter::make('peran')
                    ->label('Peran')
                    ->options(['operator' => 'Operator', 'guru' => 'Guru', 'siswa' => 'Siswa']),
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif']),
            ])
            ->recordActions([
                EditAction::make()->label('Ubah'),
            ])
            ->emptyStateHeading('Belum ada data akun.');
    }
}
