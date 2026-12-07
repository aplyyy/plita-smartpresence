<?php

namespace App\Filament\Operator\Resources\Siswas\Schemas;

use Filament\Forms\Components\{Hidden, Select, TextInput, Toggle};
use Filament\Schemas\Schema;

class SiswaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('nis')->label('NIS')->required()->maxLength(20)->unique(ignoreRecord: true),
            TextInput::make('nama')->label('Nama Siswa')->required()->maxLength(100),
            Select::make('id_kelas')->label('Kelas')->relationship('kelas', 'nama_kelas')->required(),
            TextInput::make('no_wa_ortu')->label('No. WA Ortu')->regex('/^(08|628)\d{7,13}$/'),
            Toggle::make('setuju_wa')->label('Orang tua setuju menerima WhatsApp'),
            Select::make('id_akun')->label('Akun')
                ->relationship('akun', 'username', fn ($query) => $query->where('peran', 'siswa'))
                ->createOptionForm([
                    TextInput::make('username')->required()->unique('akun', 'username'),
                    TextInput::make('password')->password()->required(),
                    Hidden::make('peran')->default('siswa'),
                ])
                ->required()->unique(ignoreRecord: true),
        ]);
    }
}
