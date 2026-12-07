<?php

namespace App\Filament\Operator\Widgets;

use App\Models\{Kehadiran, Siswa};
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RingkasanHariIni extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $siswa = Siswa::whereHas('akun', fn ($q) => $q->where('status', 'aktif'))->count();
        $hariIni = Kehadiran::where('tanggal', today()->toDateString());

        return [
            Stat::make('Jumlah siswa', $siswa),
            Stat::make('Hadir hari ini', (clone $hariIni)->where('status', 'hadir')->count()),
            Stat::make('Belum absen', $siswa - $hariIni->count()),
        ];
    }
}
