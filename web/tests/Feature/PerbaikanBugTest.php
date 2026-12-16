<?php

namespace Tests\Feature;

use App\Filament\Widgets\RingkasanHariIni;
use App\Models\{Akun, Guru, Kehadiran, Kelas, Notifikasi, Siswa};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/** Menjaga empat bug yang pernah ditemukan agar tidak muncul lagi. */
class PerbaikanBugTest extends TestCase
{
    use RefreshDatabase;

    private Akun $akunGuru;
    private Guru $guru;
    private Kelas $kelas;

    protected function setUp(): void
    {
        parent::setUp();
        $this->akunGuru = Akun::create(['username' => 'g', 'password' => 'rahasia', 'peran' => 'guru']);
        $this->guru = Guru::create(['id_akun' => $this->akunGuru->id_akun, 'nama' => 'Guru Uji']);
        $this->kelas = Kelas::create(['id_guru' => $this->guru->id_guru, 'nama_kelas' => 'Kelas 1']);
    }

    private function siswa(string $username, string $nis = null): Siswa
    {
        $akun = Akun::create(['username' => $username, 'password' => 'rahasia', 'peran' => 'siswa']);

        return Siswa::create([
            'id_akun' => $akun->id_akun, 'id_kelas' => $this->kelas->id_kelas, 'nis' => $nis ?? $username,
            'nama' => 'Siswa ' . $username, 'no_wa_ortu' => '628000000001', 'setuju_wa' => true,
        ]);
    }

    private function hariIni(Siswa $s, array $isi = []): Kehadiran
    {
        return Kehadiran::create($isi + [
            'id_siswa' => $s->id_siswa, 'id_guru' => $this->guru->id_guru, 'tanggal' => today()->toDateString(),
            'jam_datang' => '06:50:00', 'jam_pulang' => '12:00:00', 'status' => 'hadir',
        ]);
    }

    // ---- 1. batas login ----

    public function test_banyak_siswa_di_satu_wifi_bisa_login_bersamaan(): void
    {
        foreach (range(1, 20) as $i) {
            $this->siswa("s$i");
            $this->postJson('/api/login', ['username' => "s$i", 'password' => 'rahasia'])->assertOk();
        }
    }

    public function test_menebak_password_satu_akun_tetap_dibatasi(): void
    {
        $this->siswa('s1');
        foreach (range(1, 5) as $i) {
            $this->postJson('/api/login', ['username' => 's1', 'password' => 'salah'])->assertStatus(422);
        }

        $this->postJson('/api/login', ['username' => 's1', 'password' => 'salah'])->assertStatus(429);
    }

    public function test_batas_per_alamat_ip_tetap_ada(): void
    {
        $kode = [];
        foreach (range(1, 125) as $i) {
            $kode[] = $this->postJson('/api/login', ['username' => "asing$i", 'password' => 'x'])->status();
        }

        $this->assertContains(429, $kode);
        $this->assertSame(120, count(array_filter($kode, fn ($k) => $k === 422)));
    }

    // ---- 2. ubah status ----

    public function test_ubah_ke_sakit_mengosongkan_jam(): void
    {
        $s = $this->siswa('s1');
        $this->hariIni($s);

        Sanctum::actingAs($this->akunGuru);
        $this->putJson("/api/kehadiran/{$s->id_siswa}", ['status' => 'sakit'])->assertNoContent();

        $k = Kehadiran::first();
        $this->assertSame('sakit', $k->status);
        $this->assertNull($k->jam_datang);
        $this->assertNull($k->jam_pulang);
    }

    public function test_ubah_ke_hadir_menjaga_jam_yang_ada(): void
    {
        $s = $this->siswa('s1');
        $this->hariIni($s, ['status' => 'izin', 'jam_datang' => null, 'jam_pulang' => null]);
        $this->hariIni($this->siswa('s2'));

        Sanctum::actingAs($this->akunGuru);
        $this->putJson('/api/kehadiran/' . Siswa::where('nis', 's2')->first()->id_siswa, ['status' => 'hadir'])->assertNoContent();
        $this->putJson("/api/kehadiran/{$s->id_siswa}", ['status' => 'hadir'])->assertNoContent();

        $this->assertSame('06:50:00', Kehadiran::where('id_siswa', Siswa::where('nis', 's2')->first()->id_siswa)->first()->jam_datang);
        $this->assertNull(Kehadiran::where('id_siswa', $s->id_siswa)->first()->jam_datang);
    }

    public function test_ubah_status_siswa_tanpa_catatan_membuat_catatan_baru(): void
    {
        $s = $this->siswa('s1');

        Sanctum::actingAs($this->akunGuru);
        $this->putJson("/api/kehadiran/{$s->id_siswa}", ['status' => 'alpa'])->assertNoContent();

        $this->assertSame('alpa', Kehadiran::where('id_siswa', $s->id_siswa)->first()->status);
    }

    // ---- 3. pesan WA macet ----

    public function test_pesan_macet_diproses_diulang(): void
    {
        $k = $this->hariIni($this->siswa('s1'));
        $n = $k->notifikasi()->create(['jenis' => 'datang', 'pesan' => 'x']);
        $n->update(['status_kirim' => 'diproses']);
        Notifikasi::whereKey($n->id_notifikasi)->update(['dibuat_pada' => now()->subMinutes(30)]);

        Artisan::call('wa:ulang');

        $n = $n->fresh();
        $this->assertContains($n->status_kirim, ['antre', 'terkirim']);   // sudah dikirim ulang (WA tiruan)
        $this->assertSame(1, $n->percobaan);
    }

    public function test_pesan_yang_baru_diproses_tidak_diganggu(): void
    {
        $k = $this->hariIni($this->siswa('s1'));
        $n = $k->notifikasi()->create(['jenis' => 'datang', 'pesan' => 'x']);
        $n->update(['status_kirim' => 'diproses']);

        Artisan::call('wa:ulang');

        $this->assertSame('diproses', $n->fresh()->status_kirim);
        $this->assertSame(0, $n->fresh()->percobaan);
    }

    // ---- 4. angka dasbor ----

    public function test_dasbor_tidak_menghitung_siswa_nonaktif(): void
    {
        $this->siswa('a');                                  // aktif, belum absen
        $nonaktif = $this->siswa('n');
        $nonaktif->akun->update(['status' => 'nonaktif']);
        $this->hariIni($nonaktif);                          // punya catatan hari ini

        $this->actingAs(Akun::create(['username' => 'op', 'password' => 'rahasia', 'peran' => 'operator']));
        $w = new RingkasanHariIni();
        $m = new \ReflectionMethod($w, 'getStats');
        $nilai = [];
        foreach ($m->invoke($w) as $stat) {
            $nilai[$stat->getLabel()] = $stat->getValue();
        }

        $this->assertSame(1, $nilai['Jumlah siswa']);
        $this->assertSame(0, $nilai['Hadir hari ini']);
        $this->assertSame(1, $nilai['Belum absen']);
    }
}
