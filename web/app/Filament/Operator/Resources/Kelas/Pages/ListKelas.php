<?php

namespace App\Filament\Operator\Resources\Kelas\Pages;

use App\Filament\Operator\Resources\Kelas\KelasResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKelas extends ListRecords
{
    protected static string $resource = KelasResource::class;

    protected string $view = 'filament.halaman-resource';

    protected ?string $subheading = 'Daftar kelas, guru wali kelas, dan jumlah siswa terdaftar.';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Kelas'),
        ];
    }
}
