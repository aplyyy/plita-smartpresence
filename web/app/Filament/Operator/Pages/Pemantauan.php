<?php

namespace App\Filament\Operator\Pages;

use App\Models\{Kehadiran, Kelas, Siswa};
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class Pemantauan extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string|\BackedEnum|null $navigationIcon = \Filament\Support\Icons\Heroicon::OutlinedEye;
    protected static ?int $navigationSort = 6;
    protected static ?string $title = 'Pemantauan Kehadiran';
    protected static ?string $navigationLabel = 'Pemantauan';
    protected string $view = 'filament.pemantauan';

    public string $tanggal = '';

    public function mount(): void
    {
        $this->tanggal = today()->toDateString();
    }

    public function updatedTanggal(): void
    {
        $this->tanggal = $this->tanggal ?: today()->toDateString();
    }

    protected function siswaTerlihat()
    {
        $query = Siswa::query()->whereHas('akun', fn ($a) => $a->where('status', 'aktif'));
        $akun = auth()->user();

        return $akun->peran === 'guru'
            ? $query->whereHas('kelas', fn ($k) => $k->where('id_guru', $akun->guru?->id_guru))
            : $query;
    }

    public function ringkasan(): array
    {
        $ids = $this->siswaTerlihat()->pluck('id_siswa');
        $jumlah = Kehadiran::whereIn('id_siswa', $ids)
            ->where('tanggal', $this->tanggal)->pluck('status')->countBy();

        return [
            'Hadir' => $jumlah->get('hadir', 0),
            'Sakit dan izin' => $jumlah->get('sakit', 0) + $jumlah->get('izin', 0),
            'Alpa' => $jumlah->get('alpa', 0),
            'Belum absen' => $ids->count() - $jumlah->sum(),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => $this->siswaTerlihat()->with([
                'kelas',
                'kehadiran' => fn ($k) => $k->where('tanggal', $this->tanggal),
            ]))
            ->columns([
                TextColumn::make('nama')->searchable(),
                TextColumn::make('kelas.nama_kelas')->label('Kelas'),
                TextColumn::make('status_hari')->label('Status')->badge()
                    ->color(fn (string $state) => match ($state) {
                        'hadir' => 'success',
                        'sakit', 'izin' => 'warning',
                        'alpa' => 'danger',
                        default => 'gray',
                    })
                    ->state(fn (Siswa $record) => $record->kehadiran->first()?->status ?? 'belum absen'),
                TextColumn::make('datang')
                    ->state(fn (Siswa $record) => $record->kehadiran->first()?->jam_datang),
                TextColumn::make('pulang')
                    ->state(fn (Siswa $record) => $record->kehadiran->first()?->jam_pulang),
            ])
            ->filters([
                SelectFilter::make('id_kelas')->label('Kelas')
                    ->options(fn () => Kelas::pluck('nama_kelas', 'id_kelas')),
            ])
            ->emptyStateHeading('Belum ada data kehadiran.');
    }
}
