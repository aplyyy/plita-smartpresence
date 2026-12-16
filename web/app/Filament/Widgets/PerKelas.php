<?php

namespace App\Filament\Widgets;

use App\Models\{Kehadiran, Kelas};
use Filament\Widgets\Widget;

/** Tabel dan batang persentase hadir hari ini per kelas. Guru hanya melihat kelasnya. */
class PerKelas extends Widget
{
    protected static ?int $sort = 3;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.per-kelas';

    public function baris(): array
    {
        $akun = auth()->user();
        $kelas = Kelas::query()
            ->when($akun->peran === 'guru', fn ($q) => $q->where('id_guru', $akun->guru?->id_guru))
            ->with(['siswa' => fn ($s) => $s->whereHas('akun', fn ($a) => $a->where('status', 'aktif'))])
            ->orderBy('nama_kelas')->get();

        return $kelas->map(function (Kelas $k) {
            $jumlah = Kehadiran::whereIn('id_siswa', $k->siswa->pluck('id_siswa'))
                ->where('tanggal', today()->toDateString())->pluck('status')->countBy();
            $siswa = $k->siswa->count();
            $hadir = $jumlah->get('hadir', 0);

            return [
                'kelas' => $k->nama_kelas,
                'siswa' => $siswa,
                'hadir' => $hadir,
                'izin' => $jumlah->get('sakit', 0) + $jumlah->get('izin', 0),
                'belum' => $siswa - $jumlah->sum(),
                'persen' => $siswa ? (int) round($hadir / $siswa * 100) : 0,
            ];
        })->all();
    }
}
