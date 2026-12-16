<?php

namespace Tests\Feature;

use App\Models\{Akun, Guru, Kehadiran, Kelas, Siswa};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/** UC-12: siswa melihat riwayat kehadirannya sendiri per bulan. Lihat specs/001-riwayat-kehadiran. */
class RiwayatTest extends TestCase
{
    use RefreshDatabase;

    private Akun $akunGuru;
    private Guru $guru;
    private Kelas $kelas;
    private Siswa $ani;
    private Siswa $budi;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(now()->setDate(2026, 12, 15)->setTime(10, 0));

        $this->akunGuru = Akun::create(['username' => 'g', 'password' => 'rahasia', 'peran' => 'guru']);
        $this->guru = Guru::create(['id_akun' => $this->akunGuru->id_akun, 'nama' => 'Guru Uji']);
        $this->kelas = Kelas::create(['id_guru' => $this->guru->id_guru, 'nama_kelas' => 'Kelas 1']);
        $this->ani = $this->buatSiswa('ani', '1', 'Ani');
        $this->budi = $this->buatSiswa('budi', '2', 'Budi');
    }

    private function buatSiswa(string $username, string $nis, string $nama): Siswa
    {
        $akun = Akun::create(['username' => $username, 'password' => 'rahasia', 'peran' => 'siswa']);

        return Siswa::create([
            'id_akun' => $akun->id_akun, 'id_kelas' => $this->kelas->id_kelas, 'nis' => $nis,
            'nama' => $nama, 'no_wa_ortu' => '628000000000', 'setuju_wa' => false,
        ]);
    }

    private function catat(Siswa $siswa, string $tanggal, string $status = 'hadir'): void
    {
        Kehadiran::create([
            'id_siswa' => $siswa->id_siswa, 'id_guru' => $this->guru->id_guru, 'tanggal' => $tanggal,
            'jam_datang' => $status === 'hadir' ? '06:50:00' : null,
            'jam_pulang' => $status === 'hadir' ? '12:15:00' : null,
            'status' => $status,
        ]);
    }

    private function riwayat(Siswa $siswa, string $alamat = '/api/siswa/riwayat')
    {
        Sanctum::actingAs($siswa->akun);

        return $this->getJson($alamat);
    }

    private function tanggalDari($respons): array
    {
        return array_map(fn ($baris) => substr($baris['tanggal'], 0, 10), $respons->json());
    }

    // ---- Cerita 1: kehadiran bulan ini ----

    public function test_bulan_ini_tampil_urut_dari_terlama(): void
    {
        // sengaja dicatat tidak berurutan
        $this->catat($this->ani, '2026-12-03');
        $this->catat($this->ani, '2026-12-01');
        $this->catat($this->ani, '2026-12-02', 'sakit');

        $respons = $this->riwayat($this->ani)->assertOk()->assertJsonCount(3);

        $this->assertSame(['2026-12-01', '2026-12-02', '2026-12-03'], $this->tanggalDari($respons));
        $respons->assertJsonStructure([['tanggal', 'jam_datang', 'jam_pulang', 'status']]);
        $this->assertSame('sakit', $respons->json('1.status'));
        $this->assertNull($respons->json('1.jam_datang'));
    }

    public function test_bulan_tanpa_catatan_mengembalikan_daftar_kosong(): void
    {
        $this->riwayat($this->ani)->assertOk()->assertExactJson([]);
    }

    // ---- Cerita 2: berpindah bulan ----

    public function test_bulan_lain_hanya_memuat_catatan_bulan_itu(): void
    {
        $this->catat($this->ani, '2026-11-30');
        $this->catat($this->ani, '2026-12-01');
        $this->catat($this->ani, '2027-01-01');

        $respons = $this->riwayat($this->ani, '/api/siswa/riwayat?bulan=2026-11')->assertOk();

        $this->assertSame(['2026-11-30'], $this->tanggalDari($respons));
    }

    public function test_format_bulan_salah_ditolak(): void
    {
        $this->riwayat($this->ani, '/api/siswa/riwayat?bulan=salah')->assertStatus(422);
        $this->riwayat($this->ani, '/api/siswa/riwayat?bulan=2026-13')->assertStatus(422);
    }

    // ---- Cerita 3: hanya data sendiri ----

    public function test_siswa_hanya_melihat_catatannya_sendiri(): void
    {
        $this->catat($this->ani, '2026-12-01');
        $this->catat($this->budi, '2026-12-02');
        $this->catat($this->budi, '2026-12-03');

        $this->assertSame(['2026-12-01'], $this->tanggalDari($this->riwayat($this->ani)));
        $this->assertSame(['2026-12-02', '2026-12-03'], $this->tanggalDari($this->riwayat($this->budi)));
    }

    public function test_hanya_siswa_yang_boleh_membuka_riwayat(): void
    {
        $this->getJson('/api/siswa/riwayat')->assertStatus(401);

        Sanctum::actingAs($this->akunGuru);
        $this->getJson('/api/siswa/riwayat')->assertStatus(403);

        $operator = Akun::create(['username' => 'op', 'password' => 'rahasia', 'peran' => 'operator']);
        Sanctum::actingAs($operator);
        $this->getJson('/api/siswa/riwayat')->assertStatus(403);
    }

    public function test_akun_nonaktif_ditolak(): void
    {
        $this->ani->akun->update(['status' => 'nonaktif']);

        $this->riwayat($this->ani->fresh())->assertStatus(403);
    }
}
