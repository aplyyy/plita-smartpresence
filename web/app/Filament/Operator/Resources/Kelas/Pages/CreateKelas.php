<?php

namespace App\Filament\Operator\Resources\Kelas\Pages;

use App\Filament\Operator\Resources\Kelas\KelasResource;
use Filament\Resources\Pages\CreateRecord;

class CreateKelas extends CreateRecord
{
    protected static string $resource = KelasResource::class;

    protected string $view = 'filament.halaman-resource';
}
