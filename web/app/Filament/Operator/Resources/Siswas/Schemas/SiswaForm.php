<?php

namespace App\Filament\Operator\Resources\Siswas\Schemas;

use App\Models\Siswa;
use Filament\Forms\Components\{Hidden, Select, TextInput, Toggle};
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class SiswaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Siswa & Notifikasi Orang Tua')
                ->description('Isi identitas siswa, kelas, nomor WhatsApp orang tua, serta akun login siswa.')
                ->columns(['default' => 1, 'md' => 2])
                ->schema([
                    TextInput::make('nis')->label('NIS')->required()->maxLength(20)->unique(ignoreRecord: true),
                    TextInput::make('nama')->label('Nama Siswa')->required()->maxLength(100),
                    Select::make('id_kelas')->label('Kelas')
                        ->relationship('kelas', 'nama_kelas')
                        ->searchable()
                        ->preload()
                        ->required(),
                    TextInput::make('no_wa_ortu')->label('No. WA Ortu')
                        ->maxLength(20)
                        ->regex('/^(08|628)\d{7,13}$/')
                        ->required(fn (Get $get) => (bool) $get('setuju_wa'))
                        ->helperText('Format: 08... atau 628...'),
                    Toggle::make('setuju_wa')
                        ->label('Orang tua setuju menerima WhatsApp')
                        ->live()
                        ->columnSpanFull(),
                    Select::make('id_akun')->label('Akun')
                        ->columnSpanFull()
                        ->relationship(
                            'akun',
                            'username',
                            fn (Builder $query, ?Siswa $record) => $query
                                ->where('peran', 'siswa')
                                ->where(fn (Builder $q) => $q
                                    ->whereDoesntHave('siswa')
                                    ->when($record?->id_akun, fn (Builder $q, int $idAkun) => $q->orWhere('id_akun', $idAkun))
                                ),
                        )
                        ->createOptionForm([
                            TextInput::make('username')->label('Username')->required()->maxLength(50)->unique('akun', 'username'),
                            TextInput::make('password')->label('Password')->password()->required(),
                            Hidden::make('peran')->default('siswa'),
                        ])
                        ->searchable()
                        ->preload()
                        ->required()
                        ->unique(ignoreRecord: true),
                ]),
        ]);
    }
}
