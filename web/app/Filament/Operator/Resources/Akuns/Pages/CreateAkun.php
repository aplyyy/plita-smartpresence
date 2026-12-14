<?php

namespace App\Filament\Operator\Resources\Akuns\Pages;

use App\Filament\Operator\Resources\Akuns\AkunResource;
use Filament\Resources\Pages\CreateRecord;

class CreateAkun extends CreateRecord
{
    protected static string $resource = AkunResource::class;

    protected string $view = 'filament.halaman-resource';
}
