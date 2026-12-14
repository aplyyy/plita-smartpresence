<?php

namespace App\Filament\Operator\Resources\Kelas\Pages;

use App\Filament\Operator\Resources\Kelas\KelasResource;
use App\Models\Kelas;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditKelas extends EditRecord
{
    protected static string $resource = KelasResource::class;

    protected string $view = 'filament.halaman-resource';

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->before(function (DeleteAction $action, Kelas $record) {
                if ($record->siswa()->exists()) {
                    Notification::make()->danger()->title('Kelas masih berisi siswa.')->send();
                    $action->cancel();
                }
            }),
        ];
    }
}
