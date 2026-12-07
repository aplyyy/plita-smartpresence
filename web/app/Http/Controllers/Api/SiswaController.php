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
        return $request->user()->siswa()->with('kelas')->firstOrFail();
    }

    public function qr(Request $request)
    {
        $s = $this->saya($request);

        return ['kode' => $s->kode_qr, 'nama' => $s->nama, 'kelas' => $s->kelas->nama_kelas];
    }

    public function riwayat(Request $request)
    {
        $request->validate(['bulan' => 'nullable|date_format:Y-m']);
        $awal = Carbon::parse(($request->query('bulan') ?: now()->format('Y-m')) . '-01');

        return $this->saya($request)->kehadiran()
            ->whereBetween('tanggal', [$awal->toDateString(), $awal->copy()->endOfMonth()->toDateString()])
            ->orderBy('tanggal')
            ->get(['tanggal', 'jam_datang', 'jam_pulang', 'status']);
    }
}
