<?php

namespace App\Filament\Widgets;

use App\Models\{Kehadiran, Siswa};
use Illuminate\Database\Eloquent\Builder;

/** Operator melihat seluruh sekolah, Guru hanya kelasnya. */
trait SiswaTerlihat
{
    protected function siswaTerlihat(): Builder
    {
        $query = Siswa::query()->whereHas('akun', fn ($a) => $a->where('status', 'aktif'));
        $akun = auth()->user();

        return $akun->peran === 'guru'
            ? $query->whereHas('kelas', fn ($k) => $k->where('id_guru', $akun->guru?->id_guru))
            : $query;
    }

    protected function kehadiranTerlihat(): Builder
    {
        return Kehadiran::query()->whereIn('id_siswa', $this->siswaTerlihat()->select('id_siswa'));
    }
}
