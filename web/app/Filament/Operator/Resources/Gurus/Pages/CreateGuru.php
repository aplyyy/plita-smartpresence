<?php

namespace App\Filament\Operator\Resources\Gurus\Pages;

use App\Filament\Operator\Resources\Gurus\GuruResource;
use Filament\Resources\Pages\CreateRecord;

class CreateGuru extends CreateRecord
{
    protected static string $resource = GuruResource::class;

    protected string $view = 'filament.halaman-resource';
}
