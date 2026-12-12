<?php

namespace App\Filament\Operator\Resources\Akuns\Pages;

use App\Filament\Operator\Resources\Akuns\AkunResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAkuns extends ListRecords
{
    protected static string $resource = AkunResource::class;

    protected string $view = 'filament.halaman-resource';

    protected ?string $subheading = 'Kelola akun login Operator, Guru, dan Siswa serta status aktif/nonaktifnya.';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Akun'),
        ];
    }
}
