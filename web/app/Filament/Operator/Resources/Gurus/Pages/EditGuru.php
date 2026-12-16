<?php

namespace App\Filament\Operator\Resources\Gurus\Pages;

use App\Filament\Operator\Resources\Gurus\GuruResource;
use App\Models\Guru;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditGuru extends EditRecord
{
    protected static string $resource = GuruResource::class;

    protected string $view = 'filament.halaman-resource';

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->before(function (DeleteAction $action, Guru $record) {
                if ($record->kelasWali()->exists()) {
                    Notification::make()->danger()->title('Guru masih menjadi wali kelas.')->send();
                    $action->cancel();
                }
            }),
        ];
    }
}
