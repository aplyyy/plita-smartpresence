<?php

namespace App\Filament\Operator\Resources\Gurus\Schemas;

use App\Models\Guru;
use Filament\Forms\Components\{Hidden, Select, TextInput};
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class GuruForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('nip')->label('NIP')->maxLength(30)->unique(ignoreRecord: true),
            TextInput::make('nama')->label('Nama Guru')->required()->maxLength(100),
            Select::make('id_akun')->label('Akun')
                ->relationship(
                    'akun',
                    'username',
                    fn (Builder $query, ?Guru $record) => $query
                        ->where('peran', 'guru')
                        ->where(fn (Builder $q) => $q
                            ->whereDoesntHave('guru')
                            ->when($record?->id_akun, fn (Builder $q, int $idAkun) => $q->orWhere('id_akun', $idAkun))
                        ),
                )
                ->createOptionForm([
                    TextInput::make('username')->required()->maxLength(50)->unique('akun', 'username'),
                    TextInput::make('password')->password()->required(),
                    Hidden::make('peran')->default('guru'),
                ])
                ->searchable()
                ->preload()
                ->required()
                ->unique(ignoreRecord: true),
        ]);
    }
}
