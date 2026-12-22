<?php

namespace Tests\Feature;

use App\Jobs\KirimWa;
use App\Models\{Akun, Guru, Kehadiran, Kelas, Notifikasi, Siswa};
use App\Services\WhatsAppService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\{Artisan, Http, Queue};
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/** Pesan WhatsApp ke orang tua (A8). Tidak ada pesan asli yang terkirim dari tes ini. */
class WhatsAppTest extends TestCase
{
    use RefreshDatabase;

    private Akun $akunGuru;
    private Siswa $siswa;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        $this->travelTo(now()->setTime(12, 0));

        $this->akunGuru = Akun::create(['username' => 'g', 'password' => 'rahasia', 'peran' => 'guru']);
        $guru = Guru::create(['id_akun' => $this->akunGuru->id_akun, 'nama' => 'Guru Uji']);
        $kelas = Kelas::create(['id_guru' => $guru->id_guru, 'nama_kelas' => 'Kelas 1']);
        $akun = Akun::create(['username' => 's', 'password' => 'rahasia', 'peran' => 'siswa']);
        $this->siswa = Siswa::create([
            'id_akun' => $akun->id_akun, 'id_kelas' => $kelas->id_kelas, 'nis' => '1',
            'nama' => 'Siswa Uji', 'no_wa_ortu' => '0800-0000-0001', 'setuju_wa' => true,
        ]);
    }

    private function pesan(array $isi = []): Notifikasi
    {
        $k = Kehadiran::firstOrCreate(
            ['id_siswa' => $this->siswa->id_siswa, 'tanggal' => today()->toDateString()],
            ['id_guru' => $this->akunGuru->guru->id_guru, 'jam_datang' => '07:00:00', 'status' => 'hadir'],
        );

        return $k->notifikasi()->create($isi + ['jenis' => 'datang', 'pesan' => 'Pesan uji']);
    }

    private function kirim(Notifikasi $n): Notifikasi
    {
        (new KirimWa($n->id_notifikasi))->handle(app(WhatsAppService::class));

        return $n->fresh();
    }

    public function test_tes_selalu_memakai_pengiriman_tiruan(): void
    {
        $this->assertSame('log', config('services.wa.driver'));
    }

    public function test_scan_datang_dan_pulang_membuat_dua_pesan_yang_benar(): void
    {
        Queue::fake();
        Sanctum::actingAs($this->akunGuru);
        $waktu = now()->format('d-m-Y H:i');

        foreach (['datang', 'pulang'] as $jenis) {
            $this->postJson('/api/scan', ['kode' => $this->siswa->kode_qr, 'jenis' => $jenis])->assertOk();
            $this->assertDatabaseHas('notifikasi', [
                'jenis' => $jenis,
                'pesan' => "PLITA SDN 3 Ciherang: Siswa Uji (Kelas 1) tercatat {$jenis} pada {$waktu}.",
            ]);
        }

        Queue::assertPushed(KirimWa::class, 2);
    }

    public function test_fonnte_menerima_nomor_62_dan_pesan_tidak_dikirim_dua_kali(): void
    {
        config(['services.wa.driver' => 'fonnte', 'services.fonnte.token' => 'token-uji']);
        Http::fake(['api.fonnte.com/*' => Http::response(['status' => true, 'id' => ['777']])]);

        $n = $this->kirim($this->pesan());
        $this->assertSame(['antre', '777', 1], [$n->status_kirim, $n->id_pesan, $n->percobaan]);

        $this->kirim($n);
        Http::assertSentCount(1);
        Http::assertSent(fn (Request $r) => $r['target'] === '6280000000001'
            && $r['message'] === 'Pesan uji' && $r->hasHeader('Authorization', 'token-uji'));
    }

    public function test_wablas_menerima_nomor_62_dan_menyimpan_id_pesan(): void
    {
        config([
            'services.wa.driver' => 'wablas', 'services.wablas.url' => 'https://wablas.test',
            'services.wablas.token' => 'token', 'services.wablas.secret' => 'kunci',
        ]);
        Http::fake(['wablas.test/*' => Http::response(['status' => true, 'data' => ['messages' => [['id' => 'abc']]]])]);

        $this->assertSame('abc', $this->kirim($this->pesan())->id_pesan);
        Http::assertSent(fn (Request $r) => $r['data'][0]['phone'] === '6280000000001'
            && $r->hasHeader('Authorization', 'token.kunci'));
    }

    public function test_pesan_gagal_diulang_paling_banyak_tiga_kali(): void
    {
        config(['services.wa.driver' => 'fonnte']);
        Http::fake(['api.fonnte.com/*' => Http::response(['status' => false, 'reason' => 'perangkat terputus'])]);

        $n = $this->kirim($this->pesan());
        $this->assertSame(['gagal', 'perangkat terputus'], [$n->status_kirim, $n->galat]);

        foreach (range(1, 4) as $i) {
            Artisan::call('wa:ulang');
        }

        $this->assertSame(3, $n->fresh()->percobaan);
        Http::assertSentCount(3);
    }

    public function test_laporan_gateway_mengubah_status_dan_kunci_salah_ditolak(): void
    {
        config(['services.wa.webhook_key' => 'kunci-uji']);
        $sampai = $this->pesan(['status_kirim' => 'antre', 'id_pesan' => '1']);
        $ditolak = $this->pesan(['jenis' => 'pulang', 'status_kirim' => 'antre', 'id_pesan' => '2']);

        $this->post('/webhook/whatsapp/salah', ['id' => '1', 'status' => 'sent'])->assertNotFound();
        $this->assertSame('antre', $sampai->fresh()->status_kirim);

        $this->post('/webhook/whatsapp/kunci-uji', ['id' => '1', 'status' => 'sent'])->assertNoContent();
        $this->post('/webhook/whatsapp/kunci-uji', ['id' => '2', 'status' => 'reject'])->assertNoContent();

        $this->assertSame('terkirim', $sampai->fresh()->status_kirim);
        $this->assertSame('gagal', $ditolak->fresh()->status_kirim);

        config(['services.wa.webhook_key' => null]);
        $this->post('/webhook/whatsapp/kunci-uji', ['id' => '1', 'status' => 'sent'])->assertNotFound();
    }
}
