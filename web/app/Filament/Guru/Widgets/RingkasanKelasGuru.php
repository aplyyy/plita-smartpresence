<?php

namespace App\Filament\Guru\Widgets;

use App\Filament\Guru\Pages\DataKehadiran;
use App\Models\{Kehadiran, Siswa};
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RingkasanKelasGuru extends StatsOverviewWidget
{
    protected static ?int $sort = -2;

    protected static ?bool $isLazyLoaded = false;

    protected function getStats(): array
    {
        $idGuru = auth()->user()?->guru?->id_guru;
        $ids = Siswa::query()
            ->whereHas('akun', fn ($a) => $a->where('status', 'aktif'))
            ->whereHas('kelas', fn ($k) => $k->where('id_guru', $idGuru))
            ->pluck('id_siswa');

        $jumlah = Kehadiran::whereIn('id_siswa', $ids)
            ->where('tanggal', today()->toDateString())
            ->pluck('status')
            ->countBy();

        $total = $ids->count();
        $hadir = $jumlah->get('hadir', 0);
        $sakit = $jumlah->get('sakit', 0);
        $izin = $jumlah->get('izin', 0);
        $alpa = $jumlah->get('alpa', 0);
        $belumAbsen = max(0, $total - $jumlah->sum());
        $persen = $total > 0 ? round(($hadir / $total) * 100) : 0;

        return [
            Stat::make('Total Siswa', $total)
                ->description('Siswa aktif di kelas Anda')
                ->descriptionColor('primary')
                ->icon(Heroicon::OutlinedUsers)
                ->color('primary')
                ->url(DataKehadiran::getUrl())
                ->extraAttributes([
                    'style' => 'border-top: 3px solid #bb080b; box-shadow: 0 4px 14px rgba(31, 26, 23, 0.04);',
                ]),
            Stat::make('Hadir', $hadir)
                ->description("{$persen}% hadir hari ini")
                ->descriptionColor('success')
                ->icon(Heroicon::OutlinedCheckCircle)
                ->color('success')
                ->url(DataKehadiran::getUrl())
                ->extraAttributes([
                    'style' => 'border-top: 3px solid #15803d; box-shadow: 0 4px 14px rgba(31, 26, 23, 0.04);',
                ]),
            Stat::make('Izin / Sakit', $sakit + $izin)
                ->description("Sakit: {$sakit} • Izin: {$izin}")
                ->descriptionColor('warning')
                ->icon(Heroicon::OutlinedDocumentText)
                ->color('warning')
                ->url(DataKehadiran::getUrl())
                ->extraAttributes([
                    'style' => 'border-top: 3px solid #b45309; box-shadow: 0 4px 14px rgba(31, 26, 23, 0.04);',
                ]),
            Stat::make('Alpa & Belum Absen', $alpa + $belumAbsen)
                ->description("Alpa: {$alpa} • Belum absen: {$belumAbsen}")
                ->descriptionColor($alpa > 0 ? 'danger' : 'gray')
                ->icon(Heroicon::OutlinedClock)
                ->color($alpa > 0 ? 'danger' : 'gray')
                ->url(DataKehadiran::getUrl())
                ->extraAttributes([
                    'style' => 'border-top: 3px solid #991b1b; box-shadow: 0 4px 14px rgba(31, 26, 23, 0.04);',
                ]),
        ];
    }
}
