<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class SiswaController extends Controller
{
    private function saya(Request $request): Siswa
    {
        // id siswa selalu diambil dari token akun yang login, bukan dari parameter request
        $siswa = $request->user()->siswa;
        abort_unless($siswa, 403, 'Akun ini belum terhubung ke data siswa.');

        return $siswa;
    }

    public function qr(Request $request)
    {
        $s = $this->saya($request)->load('kelas');

        return [
            'kode' => $s->kode_qr,
            'nama' => $s->nama,
            'kelas' => $s->kelas?->nama_kelas ?? '-',
        ];
    }

    public function riwayat(Request $request)
    {
        $data = $request->validate(
            ['bulan' => 'nullable|date_format:Y-m'],
            ['bulan.date_format' => 'Format bulan harus YYYY-MM, misalnya 2026-12.'],
        );

        $bulan = $data['bulan'] ?? now()->format('Y-m');
        $awal = Carbon::parse($bulan . '-01');

        return $this->saya($request)->kehadiran()
            ->whereBetween('tanggal', [$awal->toDateString(), $awal->copy()->endOfMonth()->toDateString()])
            ->orderBy('tanggal')
            ->get(['tanggal', 'jam_datang', 'jam_pulang', 'status']);
    }
}
