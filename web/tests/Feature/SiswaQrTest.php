<?php

namespace Tests\Feature;

use App\Filament\Operator\Pages\CetakQr;
use App\Models\{Akun, Guru, Kelas, Siswa};
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use Livewire\Livewire;
use Tests\TestCase;

/** UC-11: siswa melihat kode QR miliknya sendiri dan QR berubah saat diganti operator. */
class SiswaQrTest extends TestCase
{
    use RefreshDatabase;

    private Akun $akunGuru;
    private Akun $akunOperator;
    private Kelas $kelas;
    private Siswa $ani;
    private Siswa $budi;

    protected function setUp(): void
    {
        parent::setUp();
        Queue::fake();

        $this->akunOperator = Akun::create(['username' => 'op', 'password' => 'rahasia', 'peran' => 'operator']);
        $this->akunGuru = Akun::create(['username' => 'g', 'password' => 'rahasia', 'peran' => 'guru']);
        $guru = Guru::create(['id_akun' => $this->akunGuru->id_akun, 'nama' => 'Guru Uji']);
        $this->kelas = Kelas::create(['id_guru' => $guru->id_guru, 'nama_kelas' => 'Kelas 1']);
        $this->ani = $this->buatSiswa('ani', '1001', 'Ani');
        $this->budi = $this->buatSiswa('budi', '1002', 'Budi');
    }

    private function buatSiswa(string $username, string $nis, string $nama): Siswa
    {
        $akun = Akun::create(['username' => $username, 'password' => 'rahasia', 'peran' => 'siswa']);

        return Siswa::create([
            'id_akun' => $akun->id_akun,
            'id_kelas' => $this->kelas->id_kelas,
            'nis' => $nis,
            'nama' => $nama,
            'no_wa_ortu' => '628000000000',
            'setuju_wa' => false,
        ]);
    }

    private function qr(Siswa $siswa, string $alamat = '/api/siswa/qr')
    {
        Sanctum::actingAs($siswa->akun);

        return $this->getJson($alamat);
    }

    public function test_siswa_mendapat_kode_qr_miliknya_sendiri(): void
    {
        $this->qr($this->ani)
            ->assertOk()
            ->assertExactJson([
                'kode' => $this->ani->kode_qr,
                'nama' => 'Ani',
                'kelas' => 'Kelas 1',
            ]);

        $this->qr($this->budi)
            ->assertOk()
            ->assertExactJson([
                'kode' => $this->budi->kode_qr,
                'nama' => 'Budi',
                'kelas' => 'Kelas 1',
            ]);

        $this->assertNotSame($this->ani->kode_qr, $this->budi->kode_qr);

        // Mengirim parameter id_siswa milik orang lain tetap hanya mengembalikan QR sendiri
        $this->qr($this->ani, "/api/siswa/qr?id_siswa={$this->budi->id_siswa}")
            ->assertOk()
            ->assertJsonPath('kode', $this->ani->kode_qr)
            ->assertJsonPath('nama', 'Ani');
    }

    public function test_hanya_siswa_aktif_yang_boleh_membuka_qr(): void
    {
        $this->getJson('/api/siswa/qr')->assertStatus(401);

        Sanctum::actingAs($this->akunGuru);
        $this->getJson('/api/siswa/qr')->assertStatus(403);

        Sanctum::actingAs($this->akunOperator);
        $this->getJson('/api/siswa/qr')->assertStatus(403);

        $akunTanpaSiswa = Akun::create(['username' => 'kosong', 'password' => 'rahasia', 'peran' => 'siswa']);
        Sanctum::actingAs($akunTanpaSiswa);
        $this->getJson('/api/siswa/qr')->assertStatus(403);

        $this->ani->akun->update(['status' => 'nonaktif']);
        $this->qr($this->ani->fresh())->assertStatus(403);
    }

    public function test_kode_qr_berubah_setelah_operator_menekan_ganti_qr(): void
    {
        $kodeLama = $this->ani->kode_qr;
        $kodeBudi = $this->budi->kode_qr;

        Filament::setCurrentPanel(Filament::getPanel('operator'));

        Livewire::actingAs($this->akunOperator)
            ->test(CetakQr::class)
            ->callTableAction('gantiQr', $this->ani);

        $kodeBaru = $this->ani->fresh()->kode_qr;

        $this->assertNotEmpty($kodeBaru);
        $this->assertNotSame($kodeLama, $kodeBaru);
        $this->assertSame($kodeBudi, $this->budi->fresh()->kode_qr);

        $this->qr($this->ani->fresh())
            ->assertOk()
            ->assertJsonPath('kode', $kodeBaru);

        // Kode QR lama tidak lagi berlaku untuk absen, sedangkan kode baru diterima
        Sanctum::actingAs($this->akunGuru);
        $this->postJson('/api/scan', ['kode' => $kodeLama, 'jenis' => 'datang'])->assertStatus(404);
        $this->postJson('/api/scan', ['kode' => $kodeBaru, 'jenis' => 'datang'])->assertOk();
    }
}
