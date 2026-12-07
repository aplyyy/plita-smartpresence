<?php

namespace App\Filament\Operator\Resources\Gurus\Schemas;

use Filament\Forms\Components\{Hidden, Select, TextInput};
use Filament\Schemas\Schema;

class GuruForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('nip')->label('NIP')->maxLength(30)->unique(ignoreRecord: true),
            TextInput::make('nama')->required()->maxLength(100),
            Select::make('id_akun')->label('Akun')
                ->relationship('akun', 'username', fn ($query) => $query->where('peran', 'guru'))
                ->createOptionForm([
                    TextInput::make('username')->required()->unique('akun', 'username'),
                    TextInput::make('password')->password()->required(),
                    Hidden::make('peran')->default('guru'),
                ])
                ->required()->unique(ignoreRecord: true),
        ]);
    }
}
