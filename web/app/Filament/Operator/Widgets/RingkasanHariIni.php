<?php

namespace App\Filament\Operator\Widgets;

use App\Filament\Operator\Pages\Pemantauan;
use App\Filament\Operator\Resources\Siswas\SiswaResource;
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
                ->description("Siswa aktif di {$jumlahKelas} kelas")
                ->descriptionColor('primary')
                ->icon(Heroicon::OutlinedUsers)
                ->color('primary')
                ->url(SiswaResource::getUrl())
                ->extraAttributes([
                    'style' => 'border-top: 3px solid #bb080b; box-shadow: 0 4px 14px rgba(31, 26, 23, 0.04);',
                ]),
            Stat::make('Hadir Hari Ini', $hadir)
                ->description("{$persen}% hadir pada " . today()->format('d-m-Y'))
                ->descriptionColor('success')
                ->icon(Heroicon::OutlinedCheckCircle)
                ->color('success')
                ->url(Pemantauan::getUrl())
                ->extraAttributes([
                    'style' => 'border-top: 3px solid #15803d; box-shadow: 0 4px 14px rgba(31, 26, 23, 0.04);',
                ]),
            Stat::make('Belum Absen', $belumAbsen)
                ->description('Belum tercatat kehadiran hari ini')
                ->descriptionColor('warning')
                ->icon(Heroicon::OutlinedClock)
                ->color('warning')
                ->url(Pemantauan::getUrl())
                ->extraAttributes([
                    'style' => 'border-top: 3px solid #b45309; box-shadow: 0 4px 14px rgba(31, 26, 23, 0.04);',
                ]),
        ];
    }
}
