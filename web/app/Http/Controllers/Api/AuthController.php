<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Akun;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate(
            ['username' => 'required|string', 'password' => 'required|string'],
            ['username.required' => 'Username wajib diisi.', 'password.required' => 'Password wajib diisi.'],
        );
        $akun = Akun::where('username', $data['username'])->first();

        if (! $akun || $akun->status !== 'aktif' || $akun->peran === 'operator'
            || ! Hash::check($data['password'], $akun->password)) {
            return response()->json(['pesan' => 'Username atau password salah.'], 422);
        }

        return [
            'token' => $akun->createToken('hp', ['*'], now()->addDays(30))->plainTextToken,
            'peran' => $akun->peran,
        ];
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->noContent();
    }

    public function profil(Request $request)
    {
        $akun = $request->user();

        return [
            'nama' => $akun->getFilamentName(),
            'nomor' => $akun->guru?->nip ?? $akun->siswa?->nis ?? '-',
            'peran' => ucfirst($akun->peran),
            'kelas' => $akun->siswa?->kelas?->nama_kelas
                ?? $akun->guru?->kelasWali->pluck('nama_kelas')->join(', ') ?: '-',
        ];
    }
}
