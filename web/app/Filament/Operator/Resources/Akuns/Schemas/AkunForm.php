<?php

namespace App\Filament\Operator\Resources\Akuns\Schemas;

use Filament\Forms\Components\{Select, TextInput};
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AkunForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Akun')
                ->description('Atur kredensial masuk, peran, dan status keaktifan akun.')
                ->columns(['default' => 1, 'md' => 2])
                ->schema([
                    TextInput::make('username')->label('Username')->required()->maxLength(50)->unique(ignoreRecord: true),
                    TextInput::make('password')->label('Password')->password()
                        ->required(fn (string $operation) => $operation === 'create')
                        ->dehydrated(fn (?string $state) => filled($state))   // kosong = tidak diubah
                        ->helperText(fn (string $operation) => $operation === 'edit' ? 'Kosongkan jika tidak ingin mengubah password.' : null),
                    Select::make('peran')->label('Peran')->options(['operator' => 'Operator', 'guru' => 'Guru', 'siswa' => 'Siswa'])->required(),
                    Select::make('status')->label('Status')->options(['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'])->default('aktif')->required(),
                ]),
        ]);
    }
}
