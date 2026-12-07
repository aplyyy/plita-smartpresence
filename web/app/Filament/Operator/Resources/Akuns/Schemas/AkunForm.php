<?php

namespace App\Filament\Operator\Resources\Akuns\Schemas;

use Filament\Forms\Components\{Select, TextInput};
use Filament\Schemas\Schema;

class AkunForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('username')->required()->maxLength(50)->unique(ignoreRecord: true),
            TextInput::make('password')->password()
                ->required(fn (string $operation) => $operation === 'create')
                ->dehydrated(fn (?string $state) => filled($state)),   // kosong = tidak diubah
            Select::make('peran')->options(['operator' => 'Operator', 'guru' => 'Guru', 'siswa' => 'Siswa'])->required(),
            Select::make('status')->options(['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'])->default('aktif')->required(),
        ]);
    }
}
