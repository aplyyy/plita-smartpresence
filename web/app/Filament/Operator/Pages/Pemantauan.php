<?php

namespace App\Filament\Operator\Pages;

use App\Filament\Operator\Widgets\SapaanOperator;
use App\Models\{Kehadiran, Kelas, Siswa};
use Filament\Pages\Page;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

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
        $this->resetTable();
    }

    protected function siswaTerlihat(): Builder
    {
        $query = Siswa::query()->whereHas('akun', fn ($a) => $a->where('status', 'aktif'));
        $akun = auth()->user();

        return $akun?->peran === 'guru'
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
            'Belum absen' => max(0, $ids->count() - $jumlah->sum()),
        ];
    }

    public function tanggalTampil(): string
    {
        return SapaanOperator::formatTanggalIndonesia(
            \Carbon\Carbon::parse($this->tanggal ?: today()->toDateString())
        );
    }

    public function bolehUbahTanggal(): bool
    {
        return $this->tanggal <= today()->toDateString();
    }

    public function table(Table $table): Table
    {
        return $table
            ->striped()
            ->searchPlaceholder('Cari NIS atau nama siswa...')
            ->filtersLayout(FiltersLayout::AboveContent)
            ->query(fn () => $this->siswaTerlihat()->with([
                'kelas',
                'kehadiran' => fn ($k) => $k->where('tanggal', $this->tanggal),
            ]))
            ->defaultSort('nama')
            ->columns([
                TextColumn::make('nis')->label('NIS')->searchable()->sortable(),
                TextColumn::make('nama')->label('Nama Siswa')->weight(FontWeight::SemiBold)->searchable()->sortable(),
                TextColumn::make('kelas.nama_kelas')->label('Kelas')->badge()->color('primary')->sortable(),
                TextColumn::make('status_hari')->label('Status')->badge()
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'hadir' => 'Hadir',
                        'sakit' => 'Sakit',
                        'izin' => 'Izin',
                        'alpa' => 'Alpa',
                        default => 'Belum absen',
                    })
                    ->color(fn (string $state) => match ($state) {
                        'hadir' => 'success',
                        'sakit', 'izin' => 'warning',
                        'alpa' => 'danger',
                        default => 'gray',
                    })
                    ->state(fn (Siswa $record) => $record->kehadiran->first()?->status ?? 'belum absen'),
                TextColumn::make('datang')->label('Jam Datang')
                    ->state(fn (Siswa $record) => $record->kehadiran->first()?->jam_datang)
                    ->placeholder('-'),
                TextColumn::make('pulang')->label('Jam Pulang')
                    ->state(fn (Siswa $record) => $record->kehadiran->first()?->jam_pulang)
                    ->placeholder('-'),
                TextColumn::make('keterangan')->label('Keterangan')
                    ->state(fn (Siswa $record) => $record->kehadiran->first()?->keterangan)
                    ->placeholder('-')
                    ->limit(40)
                    ->tooltip(fn (?string $state) => $state),
            ])
            ->filters([
                SelectFilter::make('id_kelas')->label('Kelas')
                    ->options(function () {
                        $akun = auth()->user();

                        return Kelas::query()
                            ->when($akun?->peran === 'guru', fn (Builder $q) => $q->where('id_guru', $akun->guru?->id_guru))
                            ->orderBy('nama_kelas')
                            ->pluck('nama_kelas', 'id_kelas');
                    }),
                SelectFilter::make('status_hari')->label('Status')
                    ->options([
                        'hadir' => 'Hadir',
                        'sakit' => 'Sakit',
                        'izin' => 'Izin',
                        'alpa' => 'Alpa',
                        'belum' => 'Belum absen',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        $status = $data['value'] ?? null;
                        if (blank($status)) {
                            return $query;
                        }

                        if ($status === 'belum') {
                            return $query->whereDoesntHave('kehadiran', fn ($k) => $k->where('tanggal', $this->tanggal));
                        }

                        return $query->whereHas('kehadiran', fn ($k) => $k
                            ->where('tanggal', $this->tanggal)
                            ->where('status', $status));
                    }),
            ])
            ->emptyStateHeading('Belum ada data kehadiran.');
    }
}
