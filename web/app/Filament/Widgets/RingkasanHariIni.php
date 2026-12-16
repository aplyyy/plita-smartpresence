<?php

namespace App\Filament\Widgets;

use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RingkasanHariIni extends StatsOverviewWidget
{
    use SiswaTerlihat;

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected int|array|null $columns = ['default' => 2, 'lg' => 4];

    protected function getStats(): array
    {
        $siswa = $this->siswaTerlihat()->count();
        $jumlah = $this->kehadiranTerlihat()->where('tanggal', today()->toDateString())
            ->pluck('status')->countBy();

        return [
            Stat::make('Jumlah siswa', $siswa)
                ->description('Akun aktif')->descriptionIcon(Heroicon::UserGroup)->color('primary'),
            Stat::make('Hadir hari ini', $jumlah->get('hadir', 0))
                ->description($siswa ? round($jumlah->get('hadir', 0) / $siswa * 100) . '% dari siswa' : '-')
                ->descriptionIcon(Heroicon::CheckCircle)->color('success'),
            Stat::make('Sakit dan izin', $jumlah->get('sakit', 0) + $jumlah->get('izin', 0))
                ->description('Alpa: ' . $jumlah->get('alpa', 0))
                ->descriptionIcon(Heroicon::DocumentText)->color('warning'),
            Stat::make('Belum absen', $siswa - $jumlah->sum())
                ->description('Hari ini')->descriptionIcon(Heroicon::Clock)->color('info'),
        ];
    }
}
