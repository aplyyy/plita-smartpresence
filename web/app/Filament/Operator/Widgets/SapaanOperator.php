<?php

namespace App\Filament\Operator\Widgets;

use App\Filament\Operator\Pages\Pemantauan;
use App\Filament\Operator\Pages\Rekapitulasi;
use Filament\Widgets\Widget;

class SapaanOperator extends Widget
{
    protected static ?int $sort = -3;

    protected static ?bool $isLazyLoaded = false;

    protected int|string|array $columnSpan = 1;

    protected string $view = 'filament.widgets.banner-sapaan';

    public function judul(): string
    {
        return 'Panel Operator';
    }

    public function subjudul(): string
    {
        return 'Kelola data guru, kelas, siswa, akun, dan pemantauan harian.';
    }

    public function tanggalHariIni(): string
    {
        return self::formatTanggalIndonesia();
    }

    public function aksi(): array
    {
        return [
            ['label' => 'Pemantauan', 'url' => Pemantauan::getUrl()],
            ['label' => 'Rekapitulasi', 'url' => Rekapitulasi::getUrl()],
        ];
    }

    public static function formatTanggalIndonesia(?\Carbon\Carbon $kini = null): string
    {
        $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $bulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $kini ??= now();

        return $hari[$kini->dayOfWeek] . ', ' . $kini->day . ' ' . $bulan[$kini->month] . ' ' . $kini->year;
    }
}
