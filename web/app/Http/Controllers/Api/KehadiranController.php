<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{Guru, Kehadiran, Siswa};
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class KehadiranController extends Controller
{
    private function siswaKelas(Guru $guru): Builder
    {
        return Siswa::query()
            ->whereHas('akun', fn ($a) => $a->where('status', 'aktif'))
            ->whereHas('kelas', fn ($k) => $k->where('id_guru', $guru->id_guru));
    }

    public function hariIni(Request $request): JsonResponse
    {
        $guru = $request->user()->guru;
        if (! $guru) {
            return response()->json(['pesan' => 'Akun ini belum terhubung ke data guru.'], 403);
        }

        $daftar = $this->siswaKelas($guru)
            ->with(['kehadiran' => fn ($k) => $k->where('tanggal', today()->toDateString())])
            ->orderBy('nama')
            ->get()
            ->map(fn (Siswa $s) => [
                'id_siswa' => $s->id_siswa,
                'nama' => $s->nama,
                'status' => $s->kehadiran->first()?->status,
                'jam_datang' => $s->kehadiran->first()?->jam_datang,
                'jam_pulang' => $s->kehadiran->first()?->jam_pulang,
            ])
            ->values();

        return response()->json($daftar);
    }

    public function ubah(Request $request, int|string $siswa): JsonResponse|Response
    {
        $guru = $request->user()->guru;
        if (! $guru) {
            return response()->json(['pesan' => 'Akun ini belum terhubung ke data guru.'], 403);
        }

        if (! ctype_digit((string) $siswa) || (int) $siswa <= 0) {
            return response()->json(['pesan' => 'Anda tidak berhak mengubah kehadiran siswa ini.'], 403);
        }

        $idSiswa = (int) $siswa;
        if (! $this->siswaKelas($guru)->whereKey($idSiswa)->exists()) {
            return response()->json(['pesan' => 'Anda tidak berhak mengubah kehadiran siswa ini.'], 403);
        }

        $validator = Validator::make(
            $request->all(),
            [
                'status' => 'required|in:hadir,sakit,izin,alpa',
                'keterangan' => 'nullable|string|max:255',
            ],
            [
                'status.required' => 'Status belum dipilih.',
                'status.in' => 'Status harus hadir, sakit, izin, atau alpa.',
                'keterangan.string' => 'Keterangan harus berupa teks.',
                'keterangan.max' => 'Keterangan maksimal 255 karakter.',
            ],
        );

        if ($validator->fails()) {
            return response()->json(['pesan' => $validator->errors()->first()], 422);
        }

        // aturan jam sama dengan web: selain hadir, jam datang dan pulang dikosongkan
        Kehadiran::ubahStatus($idSiswa, today()->toDateString(), $validator->validated(), $guru->id_guru);

        return response()->noContent();
    }
}
