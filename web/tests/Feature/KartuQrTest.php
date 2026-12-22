<?php

namespace Tests\Feature;

use App\Filament\Operator\Pages\CetakQr;
use App\Models\{Akun, Guru, Kelas, Siswa};
use App\Services\QrService;
use chillerlan\QRCode\QRCode;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/** Cetak kartu QR (A7). Ganti QR sudah diuji di SiswaQrTest. */
class KartuQrTest extends TestCase
{
    use RefreshDatabase;

    private Kelas $kelas;
    private Kelas $kelasKosong;

    protected function setUp(): void
    {
        parent::setUp();
        $akun = Akun::create(['username' => 'g', 'password' => 'rahasia', 'peran' => 'guru']);
        $guru = Guru::create(['id_akun' => $akun->id_akun, 'nama' => 'Guru Uji']);
        $this->kelas = Kelas::create(['id_guru' => $guru->id_guru, 'nama_kelas' => 'Kelas 1']);
        $this->kelasKosong = Kelas::create(['id_guru' => $guru->id_guru, 'nama_kelas' => 'Kelas 2']);

        $operator = Akun::create(['username' => 'op', 'password' => 'rahasia', 'peran' => 'operator']);
        Filament::setCurrentPanel('operator');
        $this->actingAs($operator);
    }

    private function siswa(string $nis): Siswa
    {
        $akun = Akun::create(['username' => $nis, 'password' => 'rahasia', 'peran' => 'siswa']);

        return Siswa::create([
            'id_akun' => $akun->id_akun, 'id_kelas' => $this->kelas->id_kelas, 'nis' => $nis, 'nama' => "Siswa {$nis}",
        ]);
    }

    public function test_kode_qr_unik_dan_gambarnya_terbaca_kembali_sama(): void
    {
        $a = $this->siswa('1');
        $b = $this->siswa('2');
        $this->assertNotSame($a->kode_qr, $b->kode_qr);

        $png = base64_decode(explode(',', QrService::gambar($a->kode_qr), 2)[1]);

        $this->assertSame($a->kode_qr, (string) (new QRCode)->readFromBlob($png));
    }

    public function test_kartu_memuat_nama_kelas_dan_qr_setiap_siswa(): void
    {
        $siswa = collect(range(1, 4))->map(fn ($i) => $this->siswa((string) $i)->load('kelas'));

        $html = view('pdf.kartu', ['siswa' => $siswa])->render();

        foreach ($siswa as $s) {
            $this->assertStringContainsString($s->nama, $html);
            $this->assertStringContainsString(QrService::gambar($s->kode_qr), $html);
        }
        $this->assertSame(4, substr_count($html, 'Kelas 1'));
        $this->assertStringStartsWith('%PDF', QrService::kartuPdf($siswa)->output());
    }

    public function test_operator_mengunduh_kartu_per_siswa_dan_per_kelas(): void
    {
        $s = $this->siswa('1');

        Livewire::test(CetakQr::class)
            ->callTableAction('cetak', $s)
            ->assertFileDownloaded('kartu-plita.pdf');

        Livewire::test(CetakQr::class)
            ->callTableAction('cetakKelas', data: ['id_kelas' => $this->kelas->id_kelas])
            ->assertFileDownloaded('kartu-plita.pdf');
    }

    public function test_kelas_tanpa_siswa_tidak_membuat_berkas(): void
    {
        Livewire::test(CetakQr::class)
            ->callTableAction('cetakKelas', data: ['id_kelas' => $this->kelasKosong->id_kelas])
            ->assertNoFileDownloaded()
            ->assertNotified('Belum ada siswa yang dipilih.');
    }
}
