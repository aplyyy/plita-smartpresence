<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AbsensiService;
use Illuminate\Http\Request;

class ScanController extends Controller
{
    public function simpan(Request $request, AbsensiService $absensi)
    {
        $data = $request->validate([
            'kode' => 'required|string|max:64',
            'jenis' => 'required|in:datang,pulang',
        ]);

        // id guru diambil dari token yang login, bukan dari kiriman HP
        $guru = $request->user()->guru;
        abort_unless($guru, 403, 'Akun ini belum terhubung ke data guru.');

        $hasil = $absensi->catat($data['kode'], $data['jenis'], $guru->id_guru);

        return response()->json(['pesan' => $hasil['pesan']], $hasil['kode']);
    }
}
