<?php

namespace Tests\Feature;

use App\Models\{Akun, Guru, Kehadiran, Kelas, Siswa};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class KehadiranTest extends TestCase
{
    use RefreshDatabase;

    private Akun $akunGuruA;
    private Guru $guruA;
    private Kelas $kelasA;
    private Siswa $siswaA1;
    private Siswa $siswaA2;
    private Siswa $siswaANonaktif;

    private Akun $akunGuruB;
    private Guru $guruB;
    private Siswa $siswaB1;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo(now()->setTime(8, 0));

        $this->akunGuruA = Akun::create(['username' => 'guru_a', 'password' => 'rahasia', 'peran' => 'guru']);
        $this->guruA = Guru::create(['id_akun' => $this->akunGuruA->id_akun, 'nama' => 'Guru A']);
        $this->kelasA = Kelas::create(['id_guru' => $this->guruA->id_guru, 'nama_kelas' => 'Kelas 1A']);

        $this->siswaA2 = $this->buatSiswa('s_a2', '1002', 'Zaki', $this->kelasA);
        $this->siswaA1 = $this->buatSiswa('s_a1', '1001', 'Ayu', $this->kelasA);
        $this->siswaANonaktif = $this->buatSiswa('s_a3', '1003', 'Budi Nonaktif', $this->kelasA, 'nonaktif');

        $this->akunGuruB = Akun::create(['username' => 'guru_b', 'password' => 'rahasia', 'peran' => 'guru']);
        $this->guruB = Guru::create(['id_akun' => $this->akunGuruB->id_akun, 'nama' => 'Guru B']);
        $kelasB = Kelas::create(['id_guru' => $this->guruB->id_guru, 'nama_kelas' => 'Kelas 1B']);
        $this->siswaB1 = $this->buatSiswa('s_b1', '2001', 'Citra', $kelasB);
    }

    private function buatSiswa(
        string $username,
        string $nis,
        string $nama,
        Kelas $kelas,
        string $statusAkun = 'aktif',
    ): Siswa {
        $akun = Akun::create([
            'username' => $username,
            'password' => 'rahasia',
            'peran' => 'siswa',
            'status' => $statusAkun,
        ]);

        return Siswa::create([
            'id_akun' => $akun->id_akun,
            'id_kelas' => $kelas->id_kelas,
            'nis' => $nis,
            'nama' => $nama,
        ]);
    }

    public function test_harus_login_untuk_mengakses_endpoint_kehadiran(): void
    {
        $this->getJson('/api/kehadiran/hari-ini')->assertStatus(401);

        $this->putJson("/api/kehadiran/{$this->siswaA1->id_siswa}", ['status' => 'hadir'])
            ->assertStatus(401);
    }

    public function test_selain_guru_dan_guru_tanpa_profil_ditolak_403(): void
    {
        Sanctum::actingAs($this->siswaA1->akun);
        $this->getJson('/api/kehadiran/hari-ini')->assertStatus(403);
        $this->putJson("/api/kehadiran/{$this->siswaA1->id_siswa}", ['status' => 'hadir'])
            ->assertStatus(403);

        $operator = Akun::create(['username' => 'op1', 'password' => 'rahasia', 'peran' => 'operator']);
        Sanctum::actingAs($operator);
        $this->getJson('/api/kehadiran/hari-ini')->assertStatus(403);

        $akunTanpaGuru = Akun::create(['username' => 'guru_kosong', 'password' => 'rahasia', 'peran' => 'guru']);
        Sanctum::actingAs($akunTanpaGuru);
        $this->getJson('/api/kehadiran/hari-ini')
            ->assertStatus(403)
            ->assertJsonStructure(['pesan']);
        $this->putJson("/api/kehadiran/{$this->siswaA1->id_siswa}", ['status' => 'hadir'])
            ->assertStatus(403)
            ->assertJsonStructure(['pesan']);
    }

    public function test_hari_ini_hanya_mengembalikan_siswa_aktif_di_kelasnya_urut_nama(): void
    {
        Kehadiran::create([
            'id_siswa' => $this->siswaA1->id_siswa,
            'id_guru' => $this->guruA->id_guru,
            'tanggal' => today()->toDateString(),
            'jam_datang' => '07:05:00',
            'jam_pulang' => null,
            'status' => 'hadir',
        ]);

        // Kehadiran kemarin tidak boleh terbaca sebagai kehadiran hari ini
        Kehadiran::create([
            'id_siswa' => $this->siswaA2->id_siswa,
            'id_guru' => $this->guruA->id_guru,
            'tanggal' => today()->subDay()->toDateString(),
            'jam_datang' => '07:00:00',
            'jam_pulang' => '12:00:00',
            'status' => 'hadir',
        ]);

        Sanctum::actingAs($this->akunGuruA);

        $response = $this->getJson('/api/kehadiran/hari-ini');

        $response->assertOk()
            ->assertExactJson([
                [
                    'id_siswa' => $this->siswaA1->id_siswa,
                    'nama' => 'Ayu',
                    'status' => 'hadir',
                    'jam_datang' => '07:05:00',
                    'jam_pulang' => null,
                ],
                [
                    'id_siswa' => $this->siswaA2->id_siswa,
                    'nama' => 'Zaki',
                    'status' => null,
                    'jam_datang' => null,
                    'jam_pulang' => null,
                ],
            ]);
    }

    public function test_guru_dapat_menyimpan_dan_memperbarui_status_siswa_kelasnya(): void
    {
        Sanctum::actingAs($this->akunGuruA);

        $this->putJson("/api/kehadiran/{$this->siswaA1->id_siswa}", [
            'status' => 'sakit',
            'keterangan' => 'Demam tinggi',
        ])->assertNoContent();

        $this->assertDatabaseHas('kehadiran', [
            'id_siswa' => $this->siswaA1->id_siswa,
            'id_guru' => $this->guruA->id_guru,
            'tanggal' => today()->toDateString(),
            'status' => 'sakit',
            'keterangan' => 'Demam tinggi',
        ]);

        // Update status tanpa keterangan: tetap 1 baris per siswa per hari
        $this->putJson("/api/kehadiran/{$this->siswaA1->id_siswa}", [
            'status' => 'izin',
        ])->assertNoContent();

        $this->assertDatabaseCount('kehadiran', 1);
        $this->assertDatabaseHas('kehadiran', [
            'id_siswa' => $this->siswaA1->id_siswa,
            'tanggal' => today()->toDateString(),
            'status' => 'izin',
        ]);

        // Pastikan seluruh status sesuai ACUAN (hadir, sakit, izin, alpa) diterima
        foreach (['hadir', 'sakit', 'izin', 'alpa'] as $status) {
            $this->putJson("/api/kehadiran/{$this->siswaA2->id_siswa}", [
                'status' => $status,
                'keterangan' => null,
            ])->assertNoContent();
        }

        $this->assertDatabaseHas('kehadiran', [
            'id_siswa' => $this->siswaA2->id_siswa,
            'tanggal' => today()->toDateString(),
            'status' => 'alpa',
            'keterangan' => null,
        ]);
    }

    public function test_ubah_tidak_menghapus_jam_scan_yang_sudah_ada(): void
    {
        Kehadiran::create([
            'id_siswa' => $this->siswaA1->id_siswa,
            'id_guru' => $this->guruB->id_guru, // guru lain boleh scan QR
            'tanggal' => today()->toDateString(),
            'jam_datang' => '06:55:00',
            'jam_pulang' => null,
            'status' => 'hadir',
        ]);

        Sanctum::actingAs($this->akunGuruA);

        $this->putJson("/api/kehadiran/{$this->siswaA1->id_siswa}", [
            'status' => 'izin',
            'keterangan' => 'Pulang lebih awal',
        ])->assertNoContent();

        $this->assertDatabaseHas('kehadiran', [
            'id_siswa' => $this->siswaA1->id_siswa,
            'id_guru' => $this->guruA->id_guru,
            'tanggal' => today()->toDateString(),
            'jam_datang' => '06:55:00',
            'status' => 'izin',
            'keterangan' => 'Pulang lebih awal',
        ]);
    }

    public function test_guru_kelas_lain_ditolak_403_saat_mengubah_kehadiran(): void
    {
        Sanctum::actingAs($this->akunGuruB);

        $this->putJson("/api/kehadiran/{$this->siswaA1->id_siswa}", [
            'status' => 'alpa',
        ])
            ->assertStatus(403)
            ->assertJsonStructure(['pesan']);

        $this->assertDatabaseCount('kehadiran', 0);
    }

    public function test_siswa_nonaktif_atau_tidak_dikenal_ditolak_403(): void
    {
        Sanctum::actingAs($this->akunGuruA);

        $this->putJson("/api/kehadiran/{$this->siswaANonaktif->id_siswa}", ['status' => 'alpa'])
            ->assertStatus(403)
            ->assertJsonStructure(['pesan']);

        $this->putJson('/api/kehadiran/999999', ['status' => 'alpa'])
            ->assertStatus(403)
            ->assertJsonStructure(['pesan']);

        $this->putJson('/api/kehadiran/bukan-angka', ['status' => 'alpa'])
            ->assertStatus(403)
            ->assertJsonStructure(['pesan']);
    }

    public function test_validasi_status_dan_keterangan_mengembalikan_422_dengan_pesan(): void
    {
        Sanctum::actingAs($this->akunGuruA);

        $this->putJson("/api/kehadiran/{$this->siswaA1->id_siswa}", [])
            ->assertStatus(422)
            ->assertJson(['pesan' => 'Status belum dipilih.']);

        // Status di luar acuan (misalnya "terlambat") harus ditolak
        $this->putJson("/api/kehadiran/{$this->siswaA1->id_siswa}", ['status' => 'terlambat'])
            ->assertStatus(422)
            ->assertJsonStructure(['pesan']);

        $this->putJson("/api/kehadiran/{$this->siswaA1->id_siswa}", [
            'status' => 'izin',
            'keterangan' => str_repeat('a', 256),
        ])
            ->assertStatus(422)
            ->assertJsonStructure(['pesan']);
    }
}
