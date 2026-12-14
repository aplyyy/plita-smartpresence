<?php

namespace App\Filament\Operator\Resources\Siswas\Pages;

use App\Filament\Operator\Resources\Siswas\SiswaResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSiswa extends CreateRecord
{
    protected static string $resource = SiswaResource::class;

    protected string $view = 'filament.halaman-resource';
}
