<?php

namespace App\Filament\Operator\Pages;

use App\Models\{Kelas, Siswa};
use App\Services\QrService;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CetakQr extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string|\BackedEnum|null $navigationIcon = \Filament\Support\Icons\Heroicon::OutlinedQrCode;
    protected static ?int $navigationSort = 5;
    protected static ?string $title = 'Cetak QR Code';
    protected static ?string $navigationLabel = 'Cetak QR Code';
    protected string $view = 'filament.tabel';

    public function table(Table $table): Table
    {
        return $table
            ->query(Siswa::query()->with('kelas'))
            ->columns([
                TextColumn::make('nis')->label('NIS'),
                TextColumn::make('nama')->searchable(),
                TextColumn::make('kelas.nama_kelas')->label('Kelas'),
            ])
            ->filters([
                SelectFilter::make('id_kelas')->label('Kelas')
                    ->options(fn () => Kelas::pluck('nama_kelas', 'id_kelas')),
            ])
            ->recordActions([
                Action::make('contoh')->label('Contoh kartu')
                    ->modalContent(fn (Siswa $record) => view('kartu-contoh', ['s' => $record]))
                    ->modalSubmitAction(false),
                Action::make('cetak')->label('Cetak')
                    ->action(fn (Siswa $record) => $this->unduh(collect([$record]))),
                Action::make('gantiQr')->label('Ganti QR')->requiresConfirmation()
                    ->action(fn (Siswa $record) => $record->forceFill(['kode_qr' => QrService::buatKode()])->save()),
            ])
            ->headerActions([
                Action::make('cetakKelas')->label('Cetak satu kelas')
                    ->schema([
                        Select::make('id_kelas')->label('Kelas')
                            ->options(fn () => Kelas::pluck('nama_kelas', 'id_kelas'))->required(),
                    ])
                    ->action(fn (array $data) => $this->unduh(
                        Siswa::with('kelas')->where('id_kelas', $data['id_kelas'])->orderBy('nama')->get()
                    )),
            ]);
    }

    private function unduh($siswa)
    {
        if ($siswa->isEmpty()) {
            Notification::make()->warning()->title('Belum ada siswa yang dipilih.')->send();

            return null;
        }

        return response()->streamDownload(
            fn () => print(QrService::kartuPdf($siswa)->output()),
            'kartu-plita.pdf'
        );
    }
}
