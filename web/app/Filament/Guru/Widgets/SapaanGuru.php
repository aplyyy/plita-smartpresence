<?php

namespace App\Filament\Guru\Widgets;

use App\Filament\Guru\Pages\DataKehadiran;
use App\Filament\Guru\Pages\Pemantauan;
use App\Filament\Operator\Widgets\SapaanOperator;
use Filament\Widgets\Widget;

class SapaanGuru extends Widget
{
    protected static ?int $sort = -3;

    protected static ?bool $isLazyLoaded = false;

    protected int|string|array $columnSpan = 1;

    protected string $view = 'filament.widgets.banner-sapaan';

    public function judul(): string
    {
        return 'Panel Guru';
    }

    public function subjudul(): string
    {
        $akun = auth()->user();
        $kelas = $akun?->guru?->kelasWali->pluck('nama_kelas')->join(', ');

        return $kelas
            ? "Wali Kelas {$kelas}"
            : 'Belum ditugaskan sebagai wali kelas';
    }

    public function tanggalHariIni(): string
    {
        return SapaanOperator::formatTanggalIndonesia();
    }

    public function aksi(): array
    {
        return [
            ['label' => 'Menu Data Kehadiran', 'url' => DataKehadiran::getUrl()],
            ['label' => 'Pemantauan', 'url' => Pemantauan::getUrl()],
        ];
    }
}
