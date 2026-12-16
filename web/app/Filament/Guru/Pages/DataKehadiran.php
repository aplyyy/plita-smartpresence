<?php

namespace App\Filament\Guru\Pages;

use App\Models\{Kehadiran, Siswa};
use Filament\Actions\Action;
use Filament\Forms\Components\{Select, Textarea};
use Filament\Notifications\Notification;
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
                ->disabled(fn () => ! $this->bolehUbahTanggal())
                ->fillForm(function (Siswa $record): array {
                    $kehadiran = $record->kehadiran->first()
                        ?? $record->kehadiran()->where('tanggal', $this->tanggal)->first();

                    return [
                        'status' => $kehadiran?->status,
                        'keterangan' => $kehadiran?->keterangan,
                    ];
                })
                ->schema([
                    Select::make('status')
                        ->label('Status Kehadiran')
                        ->options(['hadir' => 'Hadir', 'sakit' => 'Sakit', 'izin' => 'Izin', 'alpa' => 'Alpa'])
                        ->required()
                        ->validationMessages(['required' => 'Status belum dipilih.']),
                    Textarea::make('keterangan')
                        ->label('Keterangan')
                        ->placeholder('Catatan tambahan (opsional)')
                        ->maxLength(255),
                ])
                ->action(function (Siswa $record, array $data) {
                    $idGuru = auth()->user()?->guru?->id_guru;

                    // periksa lagi di server: hanya siswa kelas sendiri, tidak untuk tanggal depan
                    abort_unless($idGuru && $this->siswaTerlihat()->whereKey($record->getKey())->exists(), 403);
                    abort_if($this->tanggal > today()->toDateString(), 422);

                    Kehadiran::updateOrCreate(
                        ['id_siswa' => $record->id_siswa, 'tanggal' => $this->tanggal],
                        $data + ['id_guru' => $idGuru],
                    );

                    Notification::make()
                        ->success()
                        ->title("Kehadiran {$record->nama} berhasil disimpan.")
                        ->send();
                }),
        ]);
    }
}
