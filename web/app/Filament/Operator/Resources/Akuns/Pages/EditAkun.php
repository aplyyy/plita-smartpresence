<?php

namespace App\Filament\Operator\Resources\Akuns\Pages;

use App\Filament\Operator\Resources\Akuns\AkunResource;
use Filament\Resources\Pages\EditRecord;

class EditAkun extends EditRecord
{
    protected static string $resource = AkunResource::class;

    protected string $view = 'filament.halaman-resource';
}
