<?php

namespace App\Filament\Operator\Resources\Siswas\Pages;

use App\Filament\Operator\Resources\Siswas\SiswaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSiswas extends ListRecords
{
    protected static string $resource = SiswaResource::class;

    protected string $view = 'filament.halaman-resource';

    protected ?string $subheading = 'Daftar siswa, kelas, nomor WhatsApp orang tua, dan status persetujuan notifikasi.';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Siswa'),
        ];
    }
}
