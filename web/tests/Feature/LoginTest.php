<?php

namespace Tests\Feature;

use App\Models\{Akun, Guru, Kelas, Siswa};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Login web dan API (A2 dan A3). */
class LoginTest extends TestCase
{
    use RefreshDatabase;

    private Akun $akunGuru;
    private Akun $akunSiswa;

    protected function setUp(): void
    {
        parent::setUp();
        Akun::create(['username' => 'operator', 'password' => 'rahasia', 'peran' => 'operator']);
        $this->akunGuru = Akun::create(['username' => 'guru', 'password' => 'rahasia', 'peran' => 'guru']);
        $guru = Guru::create(['id_akun' => $this->akunGuru->id_akun, 'nama' => 'Guru Uji', 'nip' => '1987']);
        $kelas = Kelas::create(['id_guru' => $guru->id_guru, 'nama_kelas' => 'Kelas 1']);
        $this->akunSiswa = Akun::create(['username' => '1001', 'password' => 'rahasia', 'peran' => 'siswa']);
        Siswa::create([
            'id_akun' => $this->akunSiswa->id_akun, 'id_kelas' => $kelas->id_kelas,
            'nis' => '1001', 'nama' => 'Siswa Uji',
        ]);
    }

    private function web(string $username, string $password = 'rahasia')
    {
        return $this->from('/login')->post('/login', compact('username', 'password'));
    }

    private function api(string $username, string $password = 'rahasia')
    {
        return $this->postJson('/api/login', compact('username', 'password'));
    }

    public function test_web_operator_dan_guru_masuk_ke_panelnya_lalu_keluar(): void
    {
        foreach (['operator', 'guru'] as $peran) {
            $this->web($peran)->assertRedirect("/{$peran}");
            $this->assertAuthenticated();
            $this->get('/login')->assertRedirect("/{$peran}");

            $this->post('/keluar')->assertRedirect('/login');
            $this->assertGuest();
        }
    }

    public function test_web_menolak_password_salah_siswa_dan_akun_nonaktif(): void
    {
        $this->web('operator', 'salah')->assertRedirect('/login')->assertSessionHasErrors('username');
        $this->assertGuest();

        $this->web('1001')->assertRedirect('/login')->assertSessionHasErrors('username');
        $this->assertGuest();

        $this->akunGuru->update(['status' => 'nonaktif']);
        $this->web('guru')->assertRedirect('/login')->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_api_login_profil_lalu_logout(): void
    {
        $token = $this->api('guru')->assertOk()->assertJsonPath('peran', 'guru')->json('token');

        $this->withToken($token)->getJson('/api/profil')->assertOk()->assertExactJson([
            'nama' => 'Guru Uji', 'nomor' => '1987', 'peran' => 'Guru', 'kelas' => 'Kelas 1',
        ]);

        $this->withToken($token)->postJson('/api/logout')->assertNoContent();
        $this->app['auth']->forgetGuards();
        $this->withToken($token)->getJson('/api/profil')->assertUnauthorized();
    }

    public function test_api_profil_siswa_memuat_nis_dan_kelasnya(): void
    {
        $token = $this->api('1001')->assertOk()->assertJsonPath('peran', 'siswa')->json('token');

        $this->withToken($token)->getJson('/api/profil')->assertOk()->assertExactJson([
            'nama' => 'Siswa Uji', 'nomor' => '1001', 'peran' => 'Siswa', 'kelas' => 'Kelas 1',
        ]);
    }

    public function test_api_menolak_password_salah_operator_nonaktif_dan_isian_kosong(): void
    {
        $this->api('guru', 'salah')->assertStatus(422)->assertJsonPath('pesan', 'Username atau password salah.');
        $this->api('operator')->assertStatus(422);
        $this->postJson('/api/login', [])->assertStatus(422)->assertJsonValidationErrors(['username', 'password']);

        $this->akunSiswa->update(['status' => 'nonaktif']);
        $this->api('1001')->assertStatus(422);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_token_hp_berakhir_setelah_tiga_puluh_hari(): void
    {
        $token = $this->api('guru')->json('token');

        $this->travel(29)->days();
        $this->withToken($token)->getJson('/api/profil')->assertOk();

        $this->travel(2)->days();
        $this->app['auth']->forgetGuards();
        $this->withToken($token)->getJson('/api/profil')->assertUnauthorized();
    }
}
