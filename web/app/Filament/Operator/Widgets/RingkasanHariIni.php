<?php

namespace App\Filament\Operator\Widgets;

use App\Models\{Kehadiran, Kelas, Siswa};
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RingkasanHariIni extends StatsOverviewWidget
{
    protected static ?int $sort = -2;

    protected static ?bool $isLazyLoaded = false;

    protected function getStats(): array
    {
        $siswa = Siswa::whereHas('akun', fn ($q) => $q->where('status', 'aktif'))->count();
        $jumlahKelas = Kelas::count();
        $hariIni = Kehadiran::where('tanggal', today()->toDateString());
        $hadir = (clone $hariIni)->where('status', 'hadir')->count();
        $belumAbsen = max(0, $siswa - $hariIni->count());
        $persen = $siswa > 0 ? round(($hadir / $siswa) * 100) : 0;

        return [
            Stat::make('Jumlah Siswa', $siswa)
                ->description("Siswa terdaftar & aktif ({$jumlahKelas} kelas)")
                ->icon(Heroicon::OutlinedUsers)
                ->color('primary'),
            Stat::make('Hadir Hari Ini', $hadir)
                ->description("{$persen}% hadir pada " . today()->format('d-m-Y'))
                ->icon(Heroicon::OutlinedCheckCircle)
                ->color('success'),
            Stat::make('Belum Absen', $belumAbsen)
                ->description('Belum tercatat kehadiran hari ini')
                ->icon(Heroicon::OutlinedClock)
                ->color('warning'),
        ];
    }
}
