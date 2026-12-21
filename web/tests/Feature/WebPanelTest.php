<?php

namespace Tests\Feature;

use App\Filament\Guru\Pages\DataKehadiran;
use App\Filament\Operator\Pages\{Pemantauan, Rekapitulasi};
use App\Filament\Operator\Resources\Akuns\Pages\{CreateAkun, EditAkun};
use App\Filament\Operator\Resources\Gurus\Pages\CreateGuru;
use App\Filament\Operator\Resources\Kelas\Pages\CreateKelas;
use App\Filament\Operator\Resources\Siswas\Pages\CreateSiswa;
use App\Models\{Akun, Guru, Kehadiran, Kelas, Siswa};
use Filament\Actions\DeleteAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class WebPanelTest extends TestCase
{
    use RefreshDatabase;

    private Akun $operator;
    private Akun $akunGuru1;
    private Akun $akunGuru2;
    private Guru $guru1;
    private Guru $guru2;
    private Kelas $kelas1;
    private Kelas $kelas2;
    private Siswa $siswa1;
    private Siswa $siswa2;

    protected function setUp(): void
    {
        parent::setUp();

        $this->operator = Akun::create([
            'username' => 'operator_uji',
            'password' => 'rahasia',
            'peran' => 'operator',
        ]);

        $this->akunGuru1 = Akun::create([
            'username' => 'guru1_uji',
            'password' => 'rahasia',
            'peran' => 'guru',
        ]);
        $this->guru1 = Guru::create([
            'id_akun' => $this->akunGuru1->id_akun,
            'nip' => '19880101',
            'nama' => 'Guru Satu',
        ]);
        $this->kelas1 = Kelas::create([
            'id_guru' => $this->guru1->id_guru,
            'nama_kelas' => 'Kelas 1',
        ]);

        $this->akunGuru2 = Akun::create([
            'username' => 'guru2_uji',
            'password' => 'rahasia',
            'peran' => 'guru',
        ]);
        $this->guru2 = Guru::create([
            'id_akun' => $this->akunGuru2->id_akun,
            'nip' => '19880202',
            'nama' => 'Guru Dua',
        ]);
        $this->kelas2 = Kelas::create([
            'id_guru' => $this->guru2->id_guru,
            'nama_kelas' => 'Kelas 2',
        ]);

        $akunSiswa1 = Akun::create([
            'username' => '1001',
            'password' => 'rahasia',
            'peran' => 'siswa',
        ]);
        $this->siswa1 = Siswa::create([
            'id_akun' => $akunSiswa1->id_akun,
            'id_kelas' => $this->kelas1->id_kelas,
            'nis' => '1001',
            'nama' => 'Siswa Satu',
            'no_wa_ortu' => '628123456789',
            'setuju_wa' => true,
        ]);

        $akunSiswa2 = Akun::create([
            'username' => '2001',
            'password' => 'rahasia',
            'peran' => 'siswa',
        ]);
        $this->siswa2 = Siswa::create([
            'id_akun' => $akunSiswa2->id_akun,
            'id_kelas' => $this->kelas2->id_kelas,
            'nis' => '2001',
            'nama' => 'Siswa Dua',
            'no_wa_ortu' => '628987654321',
            'setuju_wa' => false,
        ]);
    }

    public function test_tamu_diarahkan_ke_login_dan_peran_salah_ditolak(): void
    {
        $this->get('/operator')->assertRedirect('/login');
        $this->get('/guru')->assertRedirect('/login');

        // Guru dilarang membuka seluruh rute panel /operator
        $this->actingAs($this->akunGuru1);
        foreach ([
            '/operator',
            '/operator/akuns',
            '/operator/gurus',
            '/operator/kelas',
            '/operator/siswas',
            '/operator/pemantauan',
            '/operator/rekapitulasi',
            '/operator/profil',
        ] as $url) {
            $this->get($url)->assertForbidden();
        }

        // Operator tidak membuka panel /guru
        $this->actingAs($this->operator);
        foreach ([
            '/guru',
            '/guru/data-kehadiran',
            '/guru/pemantauan',
            '/guru/rekapitulasi',
            '/guru/profil',
        ] as $url) {
            $this->get($url)->assertForbidden();
        }

        // Siswa tidak boleh membuka panel web
        $this->actingAs($this->siswa1->akun);
        $this->get('/operator')->assertForbidden();
        $this->get('/guru')->assertForbidden();

        // Akun nonaktif ditolak
        $this->akunGuru1->update(['status' => 'nonaktif']);
        $this->actingAs($this->akunGuru1);
        $this->get('/guru')->assertForbidden();
    }

    public function test_operator_dan_guru_dapat_membuka_setiap_menu_serta_siap_mobile(): void
    {
        $this->get('/login')->assertOk()->assertSee('viewport', false);

        $this->actingAs($this->operator);
        Filament::setCurrentPanel('operator');
        foreach ([
            '/operator',
            '/operator/akuns',
            '/operator/akuns/create',
            "/operator/akuns/{$this->siswa1->id_akun}/edit",
            '/operator/gurus',
            '/operator/gurus/create',
            "/operator/gurus/{$this->guru1->id_guru}/edit",
            '/operator/kelas',
            '/operator/kelas/create',
            "/operator/kelas/{$this->kelas1->id_kelas}/edit",
            '/operator/siswas',
            '/operator/siswas/create',
            "/operator/siswas/{$this->siswa1->id_siswa}/edit",
            '/operator/pemantauan',
            '/operator/rekapitulasi',
            '/operator/profil',
        ] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('name="viewport"', false)
                ->assertSee('plita-merek', false);
        }

        // Halaman dengan komponen responsif mobile (gulir tabel & grid deret)
        $this->get('/operator')
            ->assertOk()
            ->assertSee('plita-gulung', false)
            ->assertSee('plita-deret', false);
        $this->get('/operator/profil')
            ->assertOk()
            ->assertSee($this->operator->username)
            ->assertSee('plita-gulung', false);

        // Bersihkan sesi agar AuthenticateSession tidak membawa hash operator ke user guru
        $this->flushSession();
        $this->actingAs($this->akunGuru1);
        Filament::setCurrentPanel('guru');
        foreach ([
            '/guru',
            '/guru/data-kehadiran',
            '/guru/pemantauan',
            '/guru/rekapitulasi',
            '/guru/profil',
        ] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('name="viewport"', false)
                ->assertSee('plita-merek', false);
        }

        $this->get('/guru/profil')
            ->assertOk()
            ->assertSee('Guru Satu')
            ->assertSee('19880101')
            ->assertSee('Kelas 1');
    }

    public function test_data_ganda_ditolak_saat_menambah_akun_guru_kelas_dan_siswa(): void
    {
        $this->actingAs($this->operator);
        Filament::setCurrentPanel('operator');

        // 1. Username ganda ditolak pada Akun
        Livewire::test(CreateAkun::class)
            ->fillForm([
                'username' => '1001',
                'password' => 'rahasia',
                'peran' => 'siswa',
                'status' => 'aktif',
            ])
            ->call('create')
            ->assertHasFormErrors(['username' => 'unique']);

        // 2. NIP ganda & akun guru ganda ditolak pada Guru
        $akunGuruBaru = Akun::create(['username' => 'guru_baru', 'password' => 'rahasia', 'peran' => 'guru']);
        Livewire::test(CreateGuru::class)
            ->fillForm([
                'nip' => '19880101',
                'nama' => 'Guru Ganda',
                'id_akun' => $akunGuruBaru->id_akun,
            ])
            ->call('create')
            ->assertHasFormErrors(['nip' => 'unique']);

        Livewire::test(CreateGuru::class)
            ->fillForm([
                'nip' => '19880909',
                'nama' => 'Guru Akun Ganda',
                'id_akun' => $this->akunGuru1->id_akun,
            ])
            ->call('create')
            ->assertHasFormErrors(['id_akun']);

        // 3. Nama kelas ganda ditolak pada Kelas
        Livewire::test(CreateKelas::class)
            ->fillForm([
                'nama_kelas' => 'Kelas 1',
                'id_guru' => $this->guru1->id_guru,
            ])
            ->call('create')
            ->assertHasFormErrors(['nama_kelas' => 'unique']);

        // 4. NIS ganda & akun siswa ganda ditolak pada Siswa + wajib No. WA jika setuju_wa aktif
        $akunSiswaBaru = Akun::create(['username' => '3001', 'password' => 'rahasia', 'peran' => 'siswa']);
        Livewire::test(CreateSiswa::class)
            ->fillForm([
                'nis' => '1001',
                'nama' => 'Siswa NIS Ganda',
                'id_kelas' => $this->kelas1->id_kelas,
                'no_wa_ortu' => '081234567890',
                'setuju_wa' => true,
                'id_akun' => $akunSiswaBaru->id_akun,
            ])
            ->call('create')
            ->assertHasFormErrors(['nis' => 'unique']);

        Livewire::test(CreateSiswa::class)
            ->fillForm([
                'nis' => '3001',
                'nama' => 'Siswa WA Kosong',
                'id_kelas' => $this->kelas1->id_kelas,
                'no_wa_ortu' => '',
                'setuju_wa' => true,
                'id_akun' => $akunSiswaBaru->id_akun,
            ])
            ->call('create')
            ->assertHasFormErrors(['no_wa_ortu' => 'required']);
    }

    public function test_edit_akun_tanpa_password_dan_proteksi_hapus_data_terpakai(): void
    {
        $this->actingAs($this->operator);
        Filament::setCurrentPanel('operator');

        Livewire::test(EditAkun::class, ['record' => $this->akunGuru1->getRouteKey()])
            ->fillForm([
                'username' => 'guru1_diubah',
                'password' => '',
                'peran' => 'guru',
                'status' => 'aktif',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->akunGuru1->refresh();
        $this->assertSame('guru1_diubah', $this->akunGuru1->username);
        $this->assertTrue(Hash::check('rahasia', $this->akunGuru1->password));

        // Guru yang masih menjadi wali kelas tidak boleh terhapus
        Livewire::test(\App\Filament\Operator\Resources\Gurus\Pages\EditGuru::class, ['record' => $this->guru1->getRouteKey()])
            ->callAction(DeleteAction::class);
        $this->assertDatabaseHas('guru', ['id_guru' => $this->guru1->id_guru]);

        // Kelas yang masih berisi siswa tidak boleh terhapus
        Livewire::test(\App\Filament\Operator\Resources\Kelas\Pages\EditKelas::class, ['record' => $this->kelas1->getRouteKey()])
            ->callAction(DeleteAction::class);
        $this->assertDatabaseHas('kelas', ['id_kelas' => $this->kelas1->id_kelas]);

        // Siswa yang punya riwayat kehadiran tidak boleh terhapus
        Kehadiran::create([
            'id_siswa' => $this->siswa1->id_siswa,
            'id_guru' => $this->guru1->id_guru,
            'tanggal' => today()->toDateString(),
            'status' => 'hadir',
        ]);
        Livewire::test(\App\Filament\Operator\Resources\Siswas\Pages\EditSiswa::class, ['record' => $this->siswa1->getRouteKey()])
            ->callAction(DeleteAction::class);
        $this->assertDatabaseHas('siswa', ['id_siswa' => $this->siswa1->id_siswa]);
    }

    public function test_rekapitulasi_guru_hanya_kelasnya_sendiri_sedangkan_operator_semua_kelas(): void
    {
        Kehadiran::create([
            'id_siswa' => $this->siswa1->id_siswa,
            'id_guru' => $this->guru1->id_guru,
            'tanggal' => today()->toDateString(),
            'status' => 'hadir',
        ]);
        Kehadiran::create([
            'id_siswa' => $this->siswa2->id_siswa,
            'id_guru' => $this->guru2->id_guru,
            'tanggal' => today()->toDateString(),
            'status' => 'sakit',
        ]);

        // Operator dapat melihat semua kelas (Kelas 1 dan Kelas 2)
        $this->actingAs($this->operator);
        Filament::setCurrentPanel('operator');

        Livewire::test(Rekapitulasi::class)
            ->assertOk()
            ->set('idKelas', $this->kelas2->id_kelas)
            ->call('tampilkan')
            ->assertHasNoErrors()
            ->assertSee('Siswa Dua')
            ->assertDontSee('Siswa Satu');

        // Guru 1 hanya melihat Kelas 1 dan tidak boleh melihat Kelas 2
        $this->actingAs($this->akunGuru1);
        Filament::setCurrentPanel('guru');

        $lw = Livewire::test(\App\Filament\Guru\Pages\Rekapitulasi::class)
            ->assertOk()
            ->assertSee('Siswa Satu')
            ->assertDontSee('Siswa Dua')
            ->assertDontSee('Kelas 2');

        $lw->set('idKelas', $this->kelas2->id_kelas)
            ->call('tampilkan')
            ->assertForbidden();

        // Uji langsung proteksi method baris() agar kelas lain tetap ditolak 403
        $page = new \App\Filament\Guru\Pages\Rekapitulasi();
        $page->mount();
        $page->idKelas = $this->kelas2->id_kelas;

        $this->expectException(HttpException::class);
        try {
            $page->baris();
        } catch (HttpException $e) {
            $this->assertSame(403, $e->getStatusCode());
            throw $e;
        }
    }

    public function test_pemantauan_dan_ubah_status_data_kehadiran_terisolasi_per_kelas(): void
    {
        // Guru 1 hanya melihat Siswa Satu di Pemantauan dan DataKehadiran
        $this->actingAs($this->akunGuru1);
        Filament::setCurrentPanel('guru');

        Livewire::test(\App\Filament\Guru\Pages\Pemantauan::class)
            ->assertCanSeeTableRecords([$this->siswa1])
            ->assertCanNotSeeTableRecords([$this->siswa2]);

        // Guru 1 bisa mengubah status siswa kelasnya sendiri (dan jam datang/pulang dikosongkan bila sakit)
        Kehadiran::create([
            'id_siswa' => $this->siswa1->id_siswa,
            'id_guru' => $this->guru1->id_guru,
            'tanggal' => today()->toDateString(),
            'jam_datang' => '06:55:00',
            'status' => 'hadir',
        ]);

        Livewire::test(DataKehadiran::class)
            ->callTableAction('ubahStatus', $this->siswa1, [
                'status' => 'sakit',
                'keterangan' => 'Demam',
            ])
            ->assertHasNoTableActionErrors();

        $kehadiran = Kehadiran::where('id_siswa', $this->siswa1->id_siswa)->firstOrFail();
        $this->assertSame('sakit', $kehadiran->status);
        $this->assertNull($kehadiran->jam_datang);
        $this->assertSame('Demam', $kehadiran->keterangan);

        // Guru 1 tidak bisa mengubah status pada tanggal depan (tombol dinonaktifkan & tidak ada baris tersimpan)
        $besok = today()->addDay()->toDateString();
        Livewire::test(DataKehadiran::class)
            ->set('tanggal', $besok)
            ->assertTableActionDisabled('ubahStatus', $this->siswa1);
        $this->assertDatabaseMissing('kehadiran', [
            'id_siswa' => $this->siswa1->id_siswa,
            'tanggal' => $besok,
        ]);

        // Guru 1 tidak melihat dan tidak bisa mengakses aksi ubah status siswa milik Guru 2
        Livewire::test(DataKehadiran::class)
            ->assertCanNotSeeTableRecords([$this->siswa2]);

        // Operator melihat seluruh siswa di Pemantauan
        $this->actingAs($this->operator);
        Filament::setCurrentPanel('operator');

        Livewire::test(Pemantauan::class)
            ->assertCanSeeTableRecords([$this->siswa1, $this->siswa2]);
    }
}
