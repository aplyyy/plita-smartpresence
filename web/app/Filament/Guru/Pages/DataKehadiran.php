<?php

namespace App\Filament\Guru\Pages;

use App\Models\{Kehadiran, Siswa};
use Filament\Actions\Action;
use Filament\Forms\Components\{Select, Textarea};
use Filament\Tables\Table;

class DataKehadiran extends \App\Filament\Operator\Pages\Pemantauan
{
    protected static string|\BackedEnum|null $navigationIcon = \Filament\Support\Icons\Heroicon::OutlinedClipboardDocumentCheck;
    protected static ?int $navigationSort = 5;
    protected static ?string $title = 'Data Kehadiran';
    protected static ?string $navigationLabel = 'Data Kehadiran';

    public function table(Table $table): Table
    {
        return parent::table($table)->recordActions([
            Action::make('ubahStatus')->label('Ubah status')
                ->schema([
                    Select::make('status')
                        ->options(['hadir' => 'Hadir', 'sakit' => 'Sakit', 'izin' => 'Izin', 'alpa' => 'Alpa'])
                        ->required()
                        ->validationMessages(['required' => 'Status belum dipilih.']),
                    Textarea::make('keterangan')->maxLength(255),
                ])
                ->action(function (Siswa $record, array $data) {
                    // periksa lagi di server: hanya siswa kelas sendiri, tidak untuk tanggal depan
                    abort_unless($this->siswaTerlihat()->whereKey($record->getKey())->exists(), 403);
                    abort_if($this->tanggal > today()->toDateString(), 422);

                    Kehadiran::updateOrCreate(
                        ['id_siswa' => $record->id_siswa, 'tanggal' => $this->tanggal],
                        $data + ['id_guru' => auth()->user()->guru->id_guru],
                    );
                }),
        ]);
    }
}
