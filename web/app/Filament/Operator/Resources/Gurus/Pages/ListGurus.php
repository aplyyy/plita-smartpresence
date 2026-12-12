<?php

namespace App\Filament\Operator\Resources\Gurus\Pages;

use App\Filament\Operator\Resources\Gurus\GuruResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGurus extends ListRecords
{
    protected static string $resource = GuruResource::class;

    protected string $view = 'filament.halaman-resource';

    protected ?string $subheading = 'Daftar data guru beserta akun login dan kelas perwaliannya.';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Guru'),
        ];
    }
}
