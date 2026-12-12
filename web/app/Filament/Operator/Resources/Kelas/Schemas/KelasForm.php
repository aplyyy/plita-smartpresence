<?php

namespace App\Filament\Operator\Resources\Kelas\Schemas;

use Filament\Forms\Components\{Select, TextInput};
use Filament\Schemas\Schema;

class KelasForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('nama_kelas')->label('Nama Kelas')->required()->maxLength(20)->unique(ignoreRecord: true),
            Select::make('id_guru')->label('Guru Kelas')
                ->relationship('waliKelas', 'nama')
                ->searchable()
                ->preload()
                ->required(),
        ]);
    }
}
