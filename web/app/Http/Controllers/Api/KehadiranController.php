<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{Kehadiran, Siswa};
use Illuminate\Http\Request;

class KehadiranController extends Controller
{
    private function siswaKelas(Request $request)
    {
        $guru = $request->user()->guru;
        abort_unless($guru, 403);

        return Siswa::query()
            ->whereHas('akun', fn ($a) => $a->where('status', 'aktif'))
            ->whereHas('kelas', fn ($k) => $k->where('id_guru', $guru->id_guru));
    }

    public function hariIni(Request $request)
    {
        return $this->siswaKelas($request)
            ->with(['kehadiran' => fn ($k) => $k->where('tanggal', today()->toDateString())])
            ->orderBy('nama')->get()
            ->map(fn (Siswa $s) => [
                'id_siswa' => $s->id_siswa,
                'nama' => $s->nama,
                'status' => $s->kehadiran->first()?->status,
                'jam_datang' => $s->kehadiran->first()?->jam_datang,
                'jam_pulang' => $s->kehadiran->first()?->jam_pulang,
            ]);
    }

    public function ubah(Request $request, int $siswa)
    {
        $data = $request->validate([
            'status' => 'required|in:hadir,sakit,izin,alpa',
            'keterangan' => 'nullable|string|max:255',
        ], ['status.required' => 'Status belum dipilih.']);

        abort_unless($this->siswaKelas($request)->whereKey($siswa)->exists(), 403);

        Kehadiran::updateOrCreate(
            ['id_siswa' => $siswa, 'tanggal' => today()->toDateString()],
            $data + ['id_guru' => $request->user()->guru->id_guru],
        );

        return response()->noContent();
    }
}
