<?php

namespace App\Filament\Operator\Resources\Siswas\Pages;

use App\Filament\Operator\Resources\Siswas\SiswaResource;
use App\Models\Siswa;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditSiswa extends EditRecord
{
    protected static string $resource = SiswaResource::class;

    protected string $view = 'filament.halaman-resource';

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->before(function (DeleteAction $action, Siswa $record) {
                if ($record->kehadiran()->exists()) {
                    Notification::make()->danger()->title('Siswa punya riwayat kehadiran. Nonaktifkan akunnya saja.')->send();
                    $action->cancel();
                }
            }),
        ];
    }
}
