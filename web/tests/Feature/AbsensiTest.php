<?php

namespace Tests\Feature;

use App\Jobs\KirimWa;
use App\Models\{Akun, Guru, Kelas, Notifikasi, Siswa};
use App\Services\WhatsAppService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\{Http, Queue};
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AbsensiTest extends TestCase
{
    use RefreshDatabase;

    private Akun $guru;
    private Siswa $siswa;

    protected function setUp(): void
    {
        parent::setUp();
        Queue::fake();
        $this->travelTo(now()->setTime(7, 0));

        $this->guru = Akun::create(['username' => 'g', 'password' => 'rahasia', 'peran' => 'guru']);
        $guru = Guru::create(['id_akun' => $this->guru->id_akun, 'nama' => 'Guru Uji']);
        $kelas = Kelas::create(['id_guru' => $guru->id_guru, 'nama_kelas' => 'Kelas 1']);
        $akun = Akun::create(['username' => 's', 'password' => 'rahasia', 'peran' => 'siswa']);
        $this->siswa = Siswa::create([
            'id_akun' => $akun->id_akun, 'id_kelas' => $kelas->id_kelas, 'nis' => '1',
            'nama' => 'Siswa Uji', 'no_wa_ortu' => '628000000000', 'setuju_wa' => true,
        ]);
    }

    private function scan(string $jenis, ?string $kode = null)
    {
        Sanctum::actingAs($this->guru);

        return $this->postJson('/api/scan', ['kode' => $kode ?? $this->siswa->kode_qr, 'jenis' => $jenis]);
    }

    public function test_datang_hanya_tercatat_sekali(): void
    {
        $this->scan('datang')->assertOk();
        $this->scan('datang')->assertStatus(409);

        $this->assertDatabaseCount('kehadiran', 1);
        Queue::assertPushed(KirimWa::class, 1);
    }

    public function test_tanpa_persetujuan_tidak_ada_pesan(): void
    {
        $this->siswa->update(['setuju_wa' => false]);

        $this->scan('datang')->assertOk();

        $this->assertDatabaseCount('notifikasi', 0);
    }

    public function test_pulang_ditolak_sebelum_jamnya_lalu_diterima(): void
    {
        $this->scan('datang');
        $this->scan('pulang')->assertStatus(422);

        $this->travelTo(now()->setTime(12, 0));
        $this->scan('pulang')->assertOk();
    }

    public function test_kode_asing_dan_siswa_ditolak(): void
    {
        $this->scan('datang', 'SALAH')->assertStatus(404);

        Sanctum::actingAs($this->siswa->akun);
        $this->postJson('/api/scan', ['kode' => $this->siswa->kode_qr, 'jenis' => 'datang'])
            ->assertStatus(403);
    }

    public function test_pesan_ditandai_gagal(): void
    {
        $this->scan('datang');
        config(['services.wa.driver' => 'fonnte']);
        Http::preventStrayRequests();
        Http::fake(['api.fonnte.com/*' => Http::response(['status' => false, 'reason' => 'token invalid'])]);

        $n = Notifikasi::first();
        (new KirimWa($n->id_notifikasi))->handle(app(WhatsAppService::class));

        $this->assertSame('gagal', $n->fresh()->status_kirim);
    }
}
