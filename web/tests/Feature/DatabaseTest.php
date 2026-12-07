<?php

namespace Tests\Feature;

use App\Models\{Akun, Guru, Kehadiran, Kelas, Siswa};
use App\Services\QrService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_data_contoh_terisi_dan_relasinya_jalan(): void
    {
        $this->seed();

        $this->assertDatabaseCount('akun', 67);   // 1 operator, 6 guru, 60 siswa
        $this->assertDatabaseCount('kelas', 6);
        $this->assertSame(60, Siswa::distinct()->count('kode_qr'));

        $siswa = Akun::where('username', '1001')->first()->siswa;
        $this->assertSame('Kelas 1', $siswa->kelas->nama_kelas);
        $this->assertSame('guru1', $siswa->kelas->waliKelas->akun->username);
    }

    public function test_password_diacak_dan_qr_dibuat_otomatis(): void
    {
        $siswa = $this->siswaBaru();

        $this->assertTrue(Hash::check('rahasia', $siswa->akun->password));
        $this->assertNotSame('rahasia', $siswa->akun->password);
        $this->assertMatchesRegularExpression('/^PLT1\.[A-Z0-9]{26}$/', $siswa->kode_qr);
        $this->assertStringStartsWith('data:image/png;base64,', QrService::gambar($siswa->kode_qr));
        $this->assertArrayNotHasKey('kode_qr', $siswa->toArray());
    }

    public function test_satu_siswa_satu_baris_per_tanggal(): void
    {
        $data = ['id_siswa' => $this->siswaBaru()->id_siswa, 'tanggal' => '2026-12-07', 'status' => 'hadir'];
        Kehadiran::create($data);

        $this->expectException(UniqueConstraintViolationException::class);
        Kehadiran::create($data);
    }

    public function test_akun_dinonaktifkan_kehilangan_token(): void
    {
        $akun = $this->siswaBaru()->akun;
        $akun->createToken('hp');

        $akun->update(['status' => 'nonaktif']);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    private function siswaBaru(): Siswa
    {
        $akunGuru = Akun::create(['username' => 'g', 'password' => 'rahasia', 'peran' => 'guru']);
        $guru = Guru::create(['id_akun' => $akunGuru->id_akun, 'nama' => 'Guru Uji']);
        $kelas = Kelas::create(['id_guru' => $guru->id_guru, 'nama_kelas' => 'Kelas Uji']);
        $akun = Akun::create(['username' => 's', 'password' => 'rahasia', 'peran' => 'siswa']);

        return Siswa::create([
            'id_akun' => $akun->id_akun, 'id_kelas' => $kelas->id_kelas,
            'nis' => '1', 'nama' => 'Siswa Uji',
        ]);
    }
}
