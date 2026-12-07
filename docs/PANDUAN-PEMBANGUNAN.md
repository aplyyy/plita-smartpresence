# Bangun PLITA bertahap, uji setiap langkah

PLITA dibangun sebagai **dua program dengan satu database**: server dan web (Laravel, bahasa PHP) untuk Operator dan Guru, serta **aplikasi HP (Flutter, bahasa Dart)** untuk Guru memindai QR dan Siswa melihat QR miliknya. Aplikasi HP tidak menyentuh database; ia mengirim dan mengambil data lewat API (pintu penghubung di server). Flutter dipakai karena proyek ini tugas Pemrograman Multiplatform. Bagian paling rawan adalah login, sambungan HP ke server, dan pengiriman pesan, jadi ketiganya perlu dicoba paling awal.

> Di repository ini folder `plita` pada panduan adalah `web/`, dan `plita_mobile` adalah `mobile/`. Proyek dasarnya **sudah dibuat**, jadi langkah "Buat proyek" tidak perlu diulang. Bila berbeda dengan `ACUAN.md`, ikuti `ACUAN.md`.

> **Penting: kode di panduan ini belum dijalankan.** Kode Flutter (folder `lib/`) sudah lolos `flutter analyze`, tetapi belum dicoba di HP; kode server belum diperiksa sama sekali. Semuanya disusun dari dokumentasi resmi dan pengetahuan umum Laravel/Filament. Akan ada galat yang harus diperbaiki. Coba di satu laptop dulu, kerjakan satu langkah, periksa hasilnya, baru lanjut. Yang paling mungkin perlu penyesuaian adalah kode Filament (resource, halaman, widget).

Alasan memilih teknologi, perbandingan gateway, biaya, dan urusan hukum data anak tidak diulang di sini. Lihat laporan riset teknologi (disimpan ketua). Perbedaan panduan ini dengan dokumen rancangan dan SRS dicatat di bagian akhir.

## Bahasa dan alat yang dipakai

| Bahasa atau alat | Dipakai untuk bagian | Gunanya |
|---|---|---|
| **Dart** | Aplikasi HP | Bahasa untuk menulis Flutter |
| **Flutter** | Aplikasi HP Guru dan Siswa | Tampilan dan logika di HP |
| mobile_scanner | Layar Scan | Membaca QR lewat kamera HP |
| qr_flutter | Layar QR Saya | Menampilkan QR siswa |
| http, flutter_secure_storage | Aplikasi HP | Memanggil API dan menyimpan token login |
| PHP 8.4 | Server | Aturan absen, login, kirim pesan |
| Laravel 13 | Kerangka server dan web | Alamat halaman, API, database, keamanan, jadwal |
| Laravel Sanctum | API | Memberi token login ke aplikasi HP |
| Filament 5 | Web Operator dan Guru | Formulir dan tabel cepat jadi |
| Blade, HTML, CSS | Login web, kartu | Tampilan halaman |
| SQL (lewat Eloquent dan migration) | Database | Menyimpan dan mengambil data |
| MySQL (laptop), MariaDB (hosting) | Database | Enam tabel PLITA |
| chillerlan/php-qrcode 5, barryvdh/laravel-dompdf | Kartu QR | Membuat gambar QR dan PDF |
| Wablas atau Fonnte | Notifikasi | Mengirim WhatsApp |
| Android Studio | Laptop | Android SDK dan emulator |
| Laragon, Composer, Node.js | Laptop | Menjalankan server dan memasang pustaka |
| VS Code, Git, GitHub | Kerja tim | Menulis dan menyatukan kode |
| cPanel, cron, mysqldump | Hosting | Memasang, menjadwalkan, mencadangkan |

### Urutan kerja dan pembagian tugas

| Tahap | Penanggung jawab | Selesai bila |
|---|---|---|
| 1. Pondasi (laptop, proyek, tabel, login web) | Anggota 1 | Operator dan Guru bisa masuk web |
| 2. Data dan kartu QR | Anggota 1 | Kartu data contoh bisa dicetak |
| 3. API, aplikasi Flutter, scan | Anggota 4 (API), 2 (Guru), 3 (Siswa) | Kartu terbaca di HP dan hadir tersimpan |
| 4. WhatsApp | Anggota 4 | Pesan sampai ke nomor uji |
| 5. Kehadiran, rekap, tampilan | Anggota 1 (web), 2 dan 3 (HP) | Semua use case bisa dicoba |
| 6. Uji, pasang, buat APK | Semua | APK bisa dipakai di HP guru |

## Tahap 1a: siapkan laptop dan proyek

### Pasang alat (semua anggota)

Laragon Full sudah berisi PHP, Composer, Node, npm, git, dan MySQL, jadi yang dipasang terpisah hanya editor ([unduhan Laragon](https://laragon.org/download)). Sejak versi 7 Laragon tidak lagi gratis; pemakaian non-komersial tanpa lisensi masih boleh, dengan jendela pengingat yang muncul berkala ([FAQ Laragon](https://laragon.org/docs/faq.html)).

1. Pasang Laragon Full, VS Code, Android Studio, dan [Flutter SDK](https://docs.flutter.dev/get-started/install), lalu buat akun GitHub. Di VS Code pasang ekstensi Flutter.
2. Di Laragon: **Menu > PHP > Version**, pilih 8.4. Pilih Node 24 atau lebih baru.
3. **Tools > Path > Add Laragon to Path**, lalu tutup dan buka lagi terminal.
4. Nyalakan ekstensi PHP lewat **Menu > PHP > Extensions**: `intl`, `mbstring`, `pdo_mysql`, `pdo_sqlite`, `gd`, `zip`, `curl`, `openssl`, `fileinfo`.
5. Tekan **Start All**, lalu periksa:

```powershell
php -v          # harus 8.4.x
php -m          # cek intl, mbstring, pdo_mysql, pdo_sqlite, gd
composer -V
node -v
git --version
flutter doctor  # bagian Flutter dan Android toolchain harus centang
```

Bila `flutter doctor` meminta persetujuan lisensi Android, jalankan `flutter doctor --android-licenses`, baca, lalu setujui sendiri.

Atur identitas git sekali saja. Isi nama dan email masing-masing.

```powershell
git config --global user.name "NAMA KAMU"
git config --global user.email "EMAIL_GITHUB_KAMU"
git config --global core.autocrlf true
git config --global init.defaultBranch main
```

### Buat proyek (hanya Anggota 1)

Tanda `~` dipakai karena PowerShell bisa menghilangkan tanda `^` ([panduan Filament](https://filamentphp.com/docs/5.x/introduction/installation)). Jangan memasang starter kit Laravel.

```powershell
cd C:\laragon\www
composer create-project "laravel/laravel:~13.0" plita
cd plita
composer require filament/filament:"~5.0"
php artisan filament:install --panels        # bila ditanya ID panel, ketik: operator
php artisan make:filament-panel guru
composer require barryvdh/laravel-dompdf:"~3.1" chillerlan/php-qrcode:"~5.0"
npm install
php artisan install:api          # memasang Sanctum dan routes/api.php; jawab "no" bila ditawari migrate
```

Bila yang terbentuk adalah `AdminPanelProvider.php`, hapus berkas itu dan barisnya di `bootstrap/providers.php`, lalu jalankan `php artisan make:filament-panel operator`. `chillerlan` sebenarnya sudah ikut terpasang bersama Filament, dan harus tetap di versi 5 ([composer.json Filament](https://raw.githubusercontent.com/filamentphp/filament/5.x/packages/panels/composer.json)). Paket `spatie/laravel-permission` **tidak dipasang**: peran cukup dibaca dari kolom `akun.peran`.

### Atur konfigurasi

Buat database kosong bernama `plita` lewat tombol **Database** di Laragon. Lalu ubah baris berikut di `.env`. Salin juga nama-nama kuncinya (tanpa isi rahasia) ke `.env.example`.

**Berkas: `.env`**

```ini
APP_NAME=PLITA
APP_URL=http://localhost:8000
APP_LOCALE=id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=plita
DB_USERNAME=root
DB_PASSWORD=

# log = pesan hanya ditulis ke storage/logs, tidak benar-benar dikirim
WA_DRIVER=log
FONNTE_TOKEN=
WABLAS_URL=https://wablas.com
WABLAS_TOKEN=
WABLAS_SECRET=
WA_WEBHOOK_KEY=

# jam paling awal scan Pulang diterima (tanyakan ke sekolah)
PLITA_JAM_PULANG=10:00
```

Zona waktu wajib diatur, karena tanggal dan jam absen bergantung padanya.

**Berkas: `config/app.php`** (cari baris `timezone`)

```php
'timezone' => 'Asia/Jakarta',
```

**Berkas: `config/plita.php`** (baru)

```php
<?php

return [
    'jam_pulang' => env('PLITA_JAM_PULANG', '10:00'),
];
```

## Tahap 1b: bangun database enam tabel

Laravel bawaan memakai tabel `users`, sedangkan PLITA memakai `akun`. Ikuti urutan ini:

1. Buka `database/migrations/0001_01_01_000000_create_users_table.php`. Hapus blok `users` dan `password_reset_tokens` (di `up()` dan `down()`). **Biarkan tabel `sessions`**, termasuk kolom `user_id`; kolom itu otomatis berisi `id_akun` ([sumber Laravel](https://raw.githubusercontent.com/laravel/framework/13.x/src/Illuminate/Session/DatabaseSessionHandler.php)).
2. Hapus `app/Models/User.php` dan `database/factories/UserFactory.php`.
3. Arahkan login ke model `Akun`.

**Berkas: `config/auth.php`** (hanya bagian ini)

```php
'providers' => [
    'users' => [
        'driver' => 'eloquent',
        'model' => App\Models\Akun::class,
    ],
],
```

### Migration

Migration adalah berkas yang membuat tabel. Aturan unik `(id_siswa, tanggal)` membuat satu siswa hanya punya satu baris per hari. Tabel `notifikasi` punya empat kolom tambahan (`id_pesan`, `percobaan`, `galat`, `dibuat_pada`) untuk kirim ulang dan laporan status dari gateway.

**Berkas: `database/migrations/2026_12_07_000001_create_plita_tables.php`**

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('akun', function (Blueprint $table) {
            $table->id('id_akun');
            $table->string('username', 50)->unique();
            $table->string('password');
            $table->enum('peran', ['operator', 'guru', 'siswa']);
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
        });

        Schema::create('guru', function (Blueprint $table) {
            $table->id('id_guru');
            $table->foreignId('id_akun')->unique()
                ->constrained('akun', 'id_akun')->restrictOnDelete();
            $table->string('nip', 30)->nullable()->unique();
            $table->string('nama', 100);
        });

        Schema::create('kelas', function (Blueprint $table) {
            $table->id('id_kelas');
            $table->foreignId('id_guru')
                ->constrained('guru', 'id_guru')->restrictOnDelete();
            $table->string('nama_kelas', 20)->unique();
        });

        Schema::create('siswa', function (Blueprint $table) {
            $table->id('id_siswa');
            $table->foreignId('id_akun')->unique()
                ->constrained('akun', 'id_akun')->restrictOnDelete();
            $table->foreignId('id_kelas')
                ->constrained('kelas', 'id_kelas')->restrictOnDelete();
            $table->string('nis', 20)->unique();
            $table->string('nama', 100);
            $table->string('no_wa_ortu', 20)->nullable();
            $table->boolean('setuju_wa')->default(false);
            $table->string('kode_qr', 64)->unique();
        });

        Schema::create('kehadiran', function (Blueprint $table) {
            $table->id('id_kehadiran');
            $table->foreignId('id_siswa')
                ->constrained('siswa', 'id_siswa')->restrictOnDelete();
            $table->foreignId('id_guru')->nullable()
                ->constrained('guru', 'id_guru')->nullOnDelete();
            $table->date('tanggal');
            $table->time('jam_datang')->nullable();
            $table->time('jam_pulang')->nullable();
            $table->enum('status', ['hadir', 'sakit', 'izin', 'alpa']);
            $table->string('keterangan')->nullable();

            $table->unique(['id_siswa', 'tanggal']);
            $table->index('tanggal');
        });

        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id('id_notifikasi');
            $table->foreignId('id_kehadiran')
                ->constrained('kehadiran', 'id_kehadiran')->cascadeOnDelete();
            $table->enum('jenis', ['datang', 'pulang']);
            $table->text('pesan');
            $table->dateTime('waktu_kirim')->nullable();
            $table->enum('status_kirim', ['menunggu', 'diproses', 'antre', 'terkirim', 'gagal'])
                ->default('menunggu');
            $table->string('id_pesan', 100)->nullable()->index();
            $table->unsignedTinyInteger('percobaan')->default(0);
            $table->string('galat')->nullable();
            $table->dateTime('dibuat_pada');

            $table->unique(['id_kehadiran', 'jenis']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
        Schema::dropIfExists('kehadiran');
        Schema::dropIfExists('siswa');
        Schema::dropIfExists('kelas');
        Schema::dropIfExists('guru');
        Schema::dropIfExists('akun');
    }
};
```

Arti `status_kirim`: `menunggu` (belum dikirim), `diproses` (sedang dikirim), `antre` (diterima gateway, belum tentu sampai), `terkirim` (gateway melaporkan terkirim), `gagal`.

### Enam model

Model adalah wakil tabel di PHP. Karena nama tabel dan kunci tidak mengikuti kebiasaan Laravel, setiap model dan relasinya harus menyebutkannya ([dokumentasi Eloquent](https://raw.githubusercontent.com/laravel/docs/13.x/eloquent.md)).

**Berkas: `app/Models/Akun.php`**

```php
<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasName;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

#[Table('akun', key: 'id_akun', timestamps: false)]
#[Fillable(['username', 'password', 'peran', 'status'])]
#[Hidden(['password'])]
class Akun extends Authenticatable implements FilamentUser, HasName
{
    use HasApiTokens;                    // token login aplikasi HP

    protected $rememberTokenName = '';   // tabel tidak punya remember_token
    protected $attributes = ['status' => 'aktif'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];  // password otomatis diacak
    }

    protected static function booted(): void
    {
        // akun dinonaktifkan atau ganti password: HP langsung keluar
        static::updated(function (Akun $akun) {
            if ($akun->wasChanged(['status', 'password', 'peran'])) {
                $akun->tokens()->delete();
            }
        });
    }

    public function guru(): HasOne
    {
        return $this->hasOne(Guru::class, 'id_akun', 'id_akun');
    }

    public function siswa(): HasOne
    {
        return $this->hasOne(Siswa::class, 'id_akun', 'id_akun');
    }

    public function canAccessPanel(Panel $panel): bool
    {
        // ID panel sama dengan nama peran: operator, guru
        return $this->status === 'aktif' && $panel->getId() === $this->peran;
    }

    public function getFilamentName(): string
    {
        return $this->guru?->nama ?? $this->siswa?->nama ?? $this->username;
    }

    public function beranda(): string
    {
        return match ($this->peran) {
            'operator' => '/operator',
            'guru' => '/guru',
            default => '/login',   // siswa memakai aplikasi HP
        };
    }
}
```

**Berkas: `app/Models/Guru.php`**

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('guru', key: 'id_guru', timestamps: false)]
#[Fillable(['id_akun', 'nip', 'nama'])]
class Guru extends Model
{
    public function akun(): BelongsTo
    {
        return $this->belongsTo(Akun::class, 'id_akun', 'id_akun');
    }

    public function kelasWali(): HasMany
    {
        return $this->hasMany(Kelas::class, 'id_guru', 'id_guru');
    }
}
```

**Berkas: `app/Models/Kelas.php`**

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('kelas', key: 'id_kelas', timestamps: false)]
#[Fillable(['id_guru', 'nama_kelas'])]
class Kelas extends Model
{
    public function waliKelas(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'id_guru', 'id_guru');
    }

    public function siswa(): HasMany
    {
        return $this->hasMany(Siswa::class, 'id_kelas', 'id_kelas');
    }
}
```

**Berkas: `app/Models/Siswa.php`**

```php
<?php

namespace App\Models;

use App\Services\QrService;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('siswa', key: 'id_siswa', timestamps: false)]
#[Fillable(['id_akun', 'id_kelas', 'nis', 'nama', 'no_wa_ortu', 'setuju_wa'])]
#[Hidden(['kode_qr'])]
class Siswa extends Model
{
    protected $attributes = ['setuju_wa' => false];

    protected function casts(): array
    {
        return ['setuju_wa' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::creating(function (Siswa $siswa) {
            $siswa->kode_qr ??= QrService::buatKode();   // QR dibuat otomatis
        });
    }

    public function akun(): BelongsTo
    {
        return $this->belongsTo(Akun::class, 'id_akun', 'id_akun');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }

    public function kehadiran(): HasMany
    {
        return $this->hasMany(Kehadiran::class, 'id_siswa', 'id_siswa');
    }
}
```

**Berkas: `app/Models/Kehadiran.php`**

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('kehadiran', key: 'id_kehadiran', timestamps: false)]
#[Fillable(['id_siswa', 'id_guru', 'tanggal', 'jam_datang', 'jam_pulang', 'status', 'keterangan'])]
class Kehadiran extends Model
{
    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'id_guru', 'id_guru');
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class, 'id_kehadiran', 'id_kehadiran');
    }
}
```

**Berkas: `app/Models/Notifikasi.php`**

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('notifikasi', key: 'id_notifikasi', timestamps: false)]
#[Fillable(['id_kehadiran', 'jenis', 'pesan', 'waktu_kirim', 'status_kirim', 'id_pesan', 'percobaan', 'galat'])]
class Notifikasi extends Model
{
    protected $attributes = ['status_kirim' => 'menunggu', 'percobaan' => 0];

    protected function casts(): array
    {
        return ['waktu_kirim' => 'datetime', 'dibuat_pada' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::creating(function (Notifikasi $n) {
            $n->dibuat_pada ??= now();
        });
    }

    public function kehadiran(): BelongsTo
    {
        return $this->belongsTo(Kehadiran::class, 'id_kehadiran', 'id_kehadiran');
    }
}
```

Model `Siswa` memanggil `QrService`, jadi buat berkas itu sekarang (isinya ada di Tahap 3, salin lebih dulu).

### Data contoh (siswa palsu)

Seeder mengisi 1 operator, 6 guru, 6 kelas, dan 60 siswa palsu. **Jangan pakai data siswa asli di laptop.** Jangan tambahkan `WithoutModelEvents`, karena `kode_qr` tidak akan terbentuk.

**Berkas: `database/seeders/DatabaseSeeder.php`**

```php
<?php

namespace Database\Seeders;

use App\Models\{Akun, Guru, Kehadiran, Kelas, Siswa};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            return;   // data palsu tidak boleh masuk server asli
        }

        $faker = fake('id_ID');
        $sandi = 'rahasia-lokal-123';   // hanya untuk laptop
        $nis = 1000;

        Akun::create(['username' => 'operator', 'password' => $sandi, 'peran' => 'operator']);

        foreach (range(1, 6) as $tingkat) {
            $akunGuru = Akun::create(['username' => "guru{$tingkat}", 'password' => $sandi, 'peran' => 'guru']);
            $guru = Guru::create(['id_akun' => $akunGuru->id_akun, 'nama' => $faker->name()]);
            $kelas = Kelas::create(['id_guru' => $guru->id_guru, 'nama_kelas' => "Kelas {$tingkat}"]);

            foreach (range(1, 10) as $i) {
                $nis++;
                $akun = Akun::create(['username' => (string) $nis, 'password' => $sandi, 'peran' => 'siswa']);
                $siswa = Siswa::create([
                    'id_akun' => $akun->id_akun,
                    'id_kelas' => $kelas->id_kelas,
                    'nis' => (string) $nis,
                    'nama' => $faker->name(),
                    'no_wa_ortu' => '62800' . $faker->numerify('#######'),
                    'setuju_wa' => $faker->boolean(80),
                ]);

                foreach (range(1, 7) as $mundur) {
                    $hari = today()->subDays($mundur);
                    if ($hari->isWeekend()) {
                        continue;
                    }
                    $status = $faker->randomElement(['hadir', 'hadir', 'hadir', 'hadir', 'sakit', 'izin', 'alpa']);
                    Kehadiran::create([
                        'id_siswa' => $siswa->id_siswa,
                        'id_guru' => $guru->id_guru,
                        'tanggal' => $hari->toDateString(),
                        'jam_datang' => $status === 'hadir' ? '06:50:00' : null,
                        'jam_pulang' => $status === 'hadir' ? '12:15:00' : null,
                        'status' => $status,
                    ]);
                }
            }
        }
    }
}
```

```powershell
php artisan migrate:fresh --seed    # MENGHAPUS semua tabel lalu membuat ulang, hanya di laptop
```

## Tahap 1c: login web untuk Operator dan Guru

Web memakai satu alamat `/login`; Siswa tidak masuk lewat web, melainkan lewat aplikasi HP. Cara paling mudah dipahami adalah halaman login buatan sendiri, lalu kedua panel Filament **tidak** diberi login. Pengguna yang belum masuk diarahkan ke `/login`, dan yang sudah masuk diarahkan sesuai `peran`. Tombol keluar Filament tetap berfungsi karena alamat logout panel selalu terdaftar ([rute Filament](https://raw.githubusercontent.com/filamentphp/filament/5.x/packages/panels/routes/web.php)).

```powershell
php artisan make:controller LoginController
php artisan make:controller Api/AuthController
php artisan make:controller Api/ScanController
php artisan make:controller Api/KehadiranController
php artisan make:controller Api/SiswaController
php artisan make:controller WebhookController --invokable   # wajib --invokable, kalau tidak rutenya galat
php artisan make:middleware CekPeran
php artisan make:middleware PanelAuthenticate
```

**Berkas: `app/Http/Controllers/LoginController.php`**

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function form()
    {
        return Auth::user()?->status === 'aktif'
            ? redirect(Auth::user()->beranda())
            : view('login');
    }

    public function masuk(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // akun nonaktif tidak bisa masuk
        if (! Auth::attempt($data + ['status' => 'aktif'])) {
            return back()->withErrors(['username' => 'Username atau password salah.'])
                ->onlyInput('username');
        }

        if (Auth::user()->peran === 'siswa') {
            Auth::logout();

            return back()->withErrors(['username' => 'Siswa masuk lewat aplikasi HP.']);
        }

        $request->session()->regenerate();

        return redirect(Auth::user()->beranda());
    }

    public function keluar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
```

**Berkas: `app/Http/Middleware/CekPeran.php`** (penjaga alamat API)

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CekPeran
{
    public function handle(Request $request, Closure $next, string $peran)
    {
        $akun = $request->user();
        abort_unless($akun && $akun->status === 'aktif' && $akun->peran === $peran, 403);

        return $next($request);
    }
}
```

**Berkas: `app/Http/Middleware/PanelAuthenticate.php`**

```php
<?php

namespace App\Http\Middleware;

class PanelAuthenticate extends \Filament\Http\Middleware\Authenticate
{
    protected function redirectTo($request): ?string
    {
        return route('login');
    }
}
```

Di kedua berkas panel, **hapus `->login()`**, ganti `->authMiddleware(...)`, dan pastikan folder temuannya sesuai desain (`Filament/Operator` dan `Filament/Guru`). Biarkan daftar `->middleware([...])` bawaan.

**Berkas: `app/Providers/Filament/OperatorPanelProvider.php`** (bagian yang diatur)

```php
use App\Http\Middleware\PanelAuthenticate;
use Filament\Support\Colors\Color;

// di dalam panel():
return $panel
    ->default()
    ->id('operator')
    ->path('operator')
    ->brandName('PLITA')
    ->colors(['primary' => Color::hex('#BB080B')])
    ->discoverResources(in: app_path('Filament/Operator/Resources'), for: 'App\\Filament\\Operator\\Resources')
    ->discoverPages(in: app_path('Filament/Operator/Pages'), for: 'App\\Filament\\Operator\\Pages')
    ->discoverWidgets(in: app_path('Filament/Operator/Widgets'), for: 'App\\Filament\\Operator\\Widgets')
    // ... ->pages([...]) dan ->middleware([...]) bawaan tetap ...
    ->authMiddleware([PanelAuthenticate::class]);
```

**Berkas: `app/Providers/Filament/GuruPanelProvider.php`** (bagian yang diatur)

```php
use App\Http\Middleware\PanelAuthenticate;
use Filament\Support\Colors\Color;

// di dalam panel():
return $panel
    ->id('guru')
    ->path('guru')
    ->brandName('PLITA')
    ->colors(['primary' => Color::hex('#BB080B')])
    ->discoverPages(in: app_path('Filament/Guru/Pages'), for: 'App\\Filament\\Guru\\Pages')
    // ... ->pages([...]) dan ->middleware([...]) bawaan tetap ...
    ->authMiddleware([PanelAuthenticate::class]);
```

Semua alamat halaman ditulis di satu berkas. Controller yang masih kosong diisi di tahap berikutnya.

**Berkas: `routes/web.php`**

```php
<?php

use App\Http\Controllers\{LoginController, WebhookController};
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');
Route::get('/login', [LoginController::class, 'form'])->name('login');
Route::post('/login', [LoginController::class, 'masuk'])->middleware('throttle:5,1');
Route::post('/keluar', [LoginController::class, 'keluar'])->middleware('auth');

Route::post('/webhook/whatsapp/{kunci}', WebhookController::class);
```

Kerangka tampilan halaman login:

**Berkas: `resources/views/layout.blade.php`**

```blade
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PLITA</title>
    <style>
        body { font-family: Arial, sans-serif; background: #F0EDE8; margin: 0; }
        header { background: #BB080B; color: #fff; padding: 12px; text-align: center; }
        main { max-width: 420px; margin: auto; padding: 16px; }
        input, button { width: 100%; box-sizing: border-box; padding: 12px; margin: 6px 0; font-size: 16px; }
        button { background: #BB080B; color: #fff; border: 0; border-radius: 6px; }
        nav a { margin-right: 12px; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        td, th { border: 1px solid #ccc; padding: 6px; font-size: 14px; }
        img.qr { width: 100%; background: #fff; }
    </style>
</head>
<body>
    <header>PLITA - SDN 3 Ciherang</header>
    <main>@yield('isi')</main>
</body>
</html>
```

**Berkas: `resources/views/login.blade.php`**

```blade
@extends('layout')
@section('isi')
<form method="POST" action="/login">
    @csrf
    <label>Username <input name="username" value="{{ old('username') }}" required autofocus></label>
    <label>Password <input name="password" type="password" required></label>
    @error('username') <p style="color:#BB080B">{{ $message }}</p> @enderror
    <button>Masuk</button>
</form>
@endsection
```

Jalankan lalu uji.

```powershell
npm run build
composer run dev          # buka http://localhost:8000/login
```

Tahap 1 lulus bila `operator` dan `guru1` mendarat di menunya, `1001` mendapat pesan agar memakai aplikasi HP, guru yang mengetik `/operator` ditolak (403), dan setelah keluar kembali ke `/login`.

### Satukan kode di GitHub

Anggota 1 membuat repositori **private** kosong, lalu mengundang tiga teman lewat **Settings > Collaborators** ([panduan GitHub](https://docs.github.com/en/repositories/managing-your-repositorys-settings-and-features/repository-access-and-collaboration/inviting-collaborators-to-a-personal-repository)). `.gitignore` bawaan sudah menahan `.env`, `vendor`, dan `node_modules`. Tambahkan `*.sql` dan `*.zip`.

```powershell
git init
git add .
git status                 # pastikan .env, vendor, node_modules TIDAK muncul
git commit -m "Pondasi PLITA"
git remote add origin https://github.com/AKUN/plita.git
git push -u origin main
```

Tiga anggota lain:

```powershell
cd C:\laragon\www
git clone https://github.com/AKUN/plita.git
cd plita
composer install
copy .env.example .env
php artisan key:generate
# buat database "plita", isi DB_* di .env
php artisan migrate --seed
npm install
npm run build
composer run dev
```

Kerja harian: satu fitur satu cabang, digabung lewat Pull Request setelah diperiksa teman. Paket GitHub gratis tampaknya tidak mengunci cabang pada repositori private ([paket GitHub](https://docs.github.com/en/get-started/learning-about-github/githubs-plans)), jadi "dilarang push langsung ke main" adalah aturan tim.

```powershell
git switch main; git pull
composer install; npm install; php artisan migrate
git switch -c fitur/scan
# ... menulis kode ...
git add .; git commit -m "Halaman scan"
git push -u origin fitur/scan
```

Jangan mengubah migration yang sudah dijalankan teman; buat migration baru. Token WhatsApp dan data siswa asli tidak boleh masuk Git. Bila terlanjur, ganti tokennya.

## Tahap 2: menu data untuk Operator

Filament bisa membuat halaman tambah, ubah, dan daftar langsung dari tabel ([resource Filament](https://filamentphp.com/docs/5.x/resources/overview)).

```powershell
php artisan make:filament-resource Akun --generate --panel=operator
php artisan make:filament-resource Guru --generate --panel=operator
php artisan make:filament-resource Kelas --generate --panel=operator
php artisan make:filament-resource Siswa --generate --panel=operator
```

Nama folder bisa terlihat aneh (misalnya `Siswas`) karena Filament memakai aturan jamak bahasa Inggris. Di tiap berkas `...Resource.php`, atur label menunya:

```php
protected static ?string $navigationLabel = 'Data Siswa';   // 'Akun', 'Data Guru', 'Data Kelas'
protected static ?string $modelLabel = 'siswa';
```

Lalu ganti isi formulir yang dihasilkan. Pada berkas di folder `Schemas/`, ubah bagian `use` dan isi `configure()`.

**Berkas: `app/Filament/Operator/Resources/Akuns/Schemas/AkunForm.php`**

```php
use Filament\Forms\Components\{Select, TextInput};

// di dalam configure(Schema $schema):
return $schema->components([
    TextInput::make('username')->required()->maxLength(50)->unique(ignoreRecord: true),
    TextInput::make('password')->password()
        ->required(fn (string $operation) => $operation === 'create')
        ->dehydrated(fn (?string $state) => filled($state)),   // kosong = tidak diubah
    Select::make('peran')->options(['operator' => 'Operator', 'guru' => 'Guru', 'siswa' => 'Siswa'])->required(),
    Select::make('status')->options(['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'])->default('aktif')->required(),
]);
```

**Berkas: `app/Filament/Operator/Resources/Gurus/Schemas/GuruForm.php`**

```php
use Filament\Forms\Components\{Hidden, Select, TextInput};

return $schema->components([
    TextInput::make('nip')->label('NIP')->maxLength(30)->unique(ignoreRecord: true),
    TextInput::make('nama')->required()->maxLength(100),
    Select::make('id_akun')->label('Akun')
        ->relationship('akun', 'username', fn ($query) => $query->where('peran', 'guru'))
        ->createOptionForm([
            TextInput::make('username')->required()->unique('akun', 'username'),
            TextInput::make('password')->password()->required(),
            Hidden::make('peran')->default('guru'),
        ])
        ->required()->unique(ignoreRecord: true),
]);
```

**Berkas: `app/Filament/Operator/Resources/Kelas/Schemas/KelasForm.php`**

```php
use Filament\Forms\Components\{Select, TextInput};

return $schema->components([
    TextInput::make('nama_kelas')->label('Nama Kelas')->required()->maxLength(20)->unique(ignoreRecord: true),
    Select::make('id_guru')->label('Guru Kelas')->relationship('waliKelas', 'nama')->required(),
]);
```

**Berkas: `app/Filament/Operator/Resources/Siswas/Schemas/SiswaForm.php`**

```php
use Filament\Forms\Components\{Hidden, Select, TextInput, Toggle};

return $schema->components([
    TextInput::make('nis')->label('NIS')->required()->maxLength(20)->unique(ignoreRecord: true),
    TextInput::make('nama')->label('Nama Siswa')->required()->maxLength(100),
    Select::make('id_kelas')->label('Kelas')->relationship('kelas', 'nama_kelas')->required(),
    TextInput::make('no_wa_ortu')->label('No. WA Ortu')->regex('/^(08|628)\d{7,13}$/'),
    Toggle::make('setuju_wa')->label('Orang tua setuju menerima WhatsApp'),
    Select::make('id_akun')->label('Akun')
        ->relationship('akun', 'username', fn ($query) => $query->where('peran', 'siswa'))
        ->createOptionForm([
            TextInput::make('username')->required()->unique('akun', 'username'),
            TextInput::make('password')->password()->required(),
            Hidden::make('peran')->default('siswa'),
        ])
        ->required()->unique(ignoreRecord: true),
]);
```

`kode_qr` sengaja tidak ada di formulir; ia terisi otomatis.

Aturan hapus perlu dirapikan. Akun hanya dinonaktifkan (UC-02), jadi hapus `DeleteAction` dan `DeleteBulkAction` pada resource Akun. Untuk guru, kelas, dan siswa, hapus juga `DeleteBulkAction` di berkas `Tables/`, lalu cegah penghapusan data yang masih dipakai agar tidak muncul galat database.

**Berkas: `app/Filament/Operator/Resources/Siswas/Pages/EditSiswa.php`**

```php
use App\Models\Siswa;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;

// di dalam class EditSiswa:
protected function getHeaderActions(): array
{
    return [
        DeleteAction::make()->before(function (DeleteAction $action, Siswa $record) {
            if ($record->kehadiran()->exists()) {
                Notification::make()->danger()
                    ->title('Siswa punya riwayat kehadiran. Nonaktifkan akunnya saja.')->send();
                $action->cancel();
            }
        }),
    ];
}
```

Pakai pola yang sama di `EditGuru` (periksa `$record->kelasWali()->exists()`) dan `EditKelas` (periksa `$record->siswa()->exists()`). Tahap 2 lulus bila operator bisa menambah akun, guru, kelas, dan siswa, serta NIS atau username ganda ditolak.

## Tahap 3: QR, kartu, dan scan

### Kode dan gambar QR

Isi QR adalah kode acak, bukan NIS atau nama. Gambarnya PNG karena membutuhkan ekstensi `gd` dan lebih aman untuk PDF ([pengaturan php-qrcode](https://php-qrcode.readthedocs.io/en/v5.0.x/Usage/Configuration-settings.html)).

**Berkas: `app/Services/QrService.php`**

```php
<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use chillerlan\QRCode\{QRCode, QROptions};
use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QROutputInterface;
use Illuminate\Support\Str;

class QrService
{
    public static function buatKode(): string
    {
        return 'PLT1.' . Str::upper(Str::random(26));
    }

    public static function gambar(string $kode): string
    {
        return (new QRCode(new QROptions([
            'outputType' => QROutputInterface::GDIMAGE_PNG,
            'eccLevel' => EccLevel::M,
            'scale' => 10,
        ])))->render($kode);   // "data:image/png;base64,..."
    }

    public static function kartuPdf($siswa)
    {
        return Pdf::loadView('pdf.kartu', ['siswa' => $siswa])->setPaper('a4');
    }
}
```

### Menu Cetak QR Code

Operator melihat daftar siswa, melihat contoh kartu, lalu mengunduh PDF per siswa atau per kelas.

**Berkas: `app/Filament/Operator/Pages/CetakQr.php`**

```php
<?php

namespace App\Filament\Operator\Pages;

use App\Models\{Kelas, Siswa};
use App\Services\QrService;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CetakQr extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $title = 'Cetak QR Code';
    protected static ?string $navigationLabel = 'Cetak QR Code';
    protected string $view = 'filament.tabel';

    public function table(Table $table): Table
    {
        return $table
            ->query(Siswa::query()->with('kelas'))
            ->columns([
                TextColumn::make('nis')->label('NIS'),
                TextColumn::make('nama')->searchable(),
                TextColumn::make('kelas.nama_kelas')->label('Kelas'),
            ])
            ->filters([
                SelectFilter::make('id_kelas')->label('Kelas')
                    ->options(fn () => Kelas::pluck('nama_kelas', 'id_kelas')),
            ])
            ->recordActions([
                Action::make('contoh')->label('Contoh kartu')
                    ->modalContent(fn (Siswa $record) => view('kartu-contoh', ['s' => $record]))
                    ->modalSubmitAction(false),
                Action::make('cetak')->label('Cetak')
                    ->action(fn (Siswa $record) => $this->unduh(collect([$record]))),
            ])
            ->headerActions([
                Action::make('cetakKelas')->label('Cetak satu kelas')
                    ->schema([
                        Select::make('id_kelas')->label('Kelas')
                            ->options(fn () => Kelas::pluck('nama_kelas', 'id_kelas'))->required(),
                    ])
                    ->action(fn (array $data) => $this->unduh(
                        Siswa::with('kelas')->where('id_kelas', $data['id_kelas'])->orderBy('nama')->get()
                    )),
            ]);
    }

    private function unduh($siswa)
    {
        if ($siswa->isEmpty()) {
            Notification::make()->warning()->title('Belum ada siswa yang dipilih.')->send();

            return null;
        }

        return response()->streamDownload(
            fn () => print(QrService::kartuPdf($siswa)->output()),
            'kartu-plita.pdf'
        );
    }
}
```

**Berkas: `resources/views/filament/tabel.blade.php`**

```blade
<x-filament-panels::page>
    {{ $this->table }}
</x-filament-panels::page>
```

**Berkas: `resources/views/kartu-contoh.blade.php`**

```blade
<div style="text-align:center">
    <img src="{{ \App\Services\QrService::gambar($s->kode_qr) }}" style="width:200px;margin:auto">
    <p><strong>{{ $s->nama }}</strong><br>{{ $s->kelas->nama_kelas }}</p>
</div>
```

**Berkas: `resources/views/pdf/kartu.blade.php`** (9 kartu per A4, pakai tabel karena dompdf lemah pada tata letak modern)

```blade
<style>
    @page { margin: 10mm; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
    table { border-collapse: collapse; }
    tr { page-break-inside: avoid; }
    td { width: 60mm; height: 88mm; border: 1px dashed #999; text-align: center; }
    img { width: 45mm; height: 45mm; }
</style>
<table>
    @foreach ($siswa->chunk(3) as $baris)
        <tr>
            @foreach ($baris as $s)
                <td>
                    <strong style="color:#BB080B">PLITA - SDN 3 Ciherang</strong><br>
                    <img src="{{ \App\Services\QrService::gambar($s->kode_qr) }}"><br>
                    <strong>{{ $s->nama }}</strong><br>{{ $s->kelas->nama_kelas }}
                </td>
            @endforeach
        </tr>
    @endforeach
</table>
```

Cetak dengan skala 100%, kertas doff, lalu **pindai satu lembar contoh dulu** sebelum mencetak semua. Kartu gantung sering terbalik, jadi sebaiknya QR ada di kedua sisi.

Untuk kartu hilang, tambahkan aksi "Ganti QR" pada `recordActions` di `CetakQr`. Kartu lama langsung tidak berlaku.

```php
Action::make('gantiQr')->label('Ganti QR')->requiresConfirmation()
    ->action(fn (Siswa $record) => $record->forceFill(['kode_qr' => QrService::buatKode()])->save()),
```

### Aturan datang dan pulang

Semua aturan ada di satu service. Kehadiran **disimpan dulu**, pesan dikirim sesudahnya. Pindaian ganda ditolak oleh aturan unik di database, bukan hanya dengan "cek dulu baru simpan", dan baris dikunci saat mencatat pulang ([transaksi Laravel](https://raw.githubusercontent.com/laravel/docs/13.x/database.md), [penguncian baris](https://raw.githubusercontent.com/laravel/docs/13.x/queries.md)). `KirimWa` dibuat di Tahap 4.

**Berkas: `app/Services/AbsensiService.php`**

```php
<?php

namespace App\Services;

use App\Jobs\KirimWa;
use App\Models\{Kehadiran, Notifikasi, Siswa};
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

class AbsensiService
{
    /** Mengembalikan ['kode' => kode HTTP, 'pesan' => teks untuk layar] */
    public function catat(string $kodeQr, string $jenis, int $idGuru): array
    {
        $siswa = Siswa::with(['akun', 'kelas'])->where('kode_qr', $kodeQr)->first();

        if (! $siswa || $siswa->akun->status !== 'aktif') {
            return $this->tolak('QR Code tidak dikenali.', 404);
        }

        return $jenis === 'datang'
            ? $this->catatDatang($siswa, $idGuru)
            : $this->catatPulang($siswa);
    }

    private function catatDatang(Siswa $siswa, int $idGuru): array
    {
        $kini = now();

        try {
            $notif = DB::transaction(function () use ($siswa, $idGuru, $kini) {
                $k = Kehadiran::create([
                    'id_siswa' => $siswa->id_siswa,
                    'id_guru' => $idGuru,
                    'tanggal' => $kini->toDateString(),
                    'jam_datang' => $kini->format('H:i:s'),
                    'status' => 'hadir',
                ]);

                return $this->buatNotifikasi($k, $siswa, 'datang', $kini);
            });
        } catch (UniqueConstraintViolationException) {
            return $this->tolak("{$siswa->nama} sudah absen hari ini.", 409);
        }

        return $this->berhasil($siswa, 'datang', $kini, $notif);
    }

    private function catatPulang(Siswa $siswa): array
    {
        $kini = now();

        if ($kini->format('H:i') < config('plita.jam_pulang')) {
            return $this->tolak('Belum jam pulang.', 422);
        }

        $hasil = DB::transaction(function () use ($siswa, $kini) {
            $k = Kehadiran::where('id_siswa', $siswa->id_siswa)
                ->where('tanggal', $kini->toDateString())
                ->lockForUpdate()          // pindaian kedua menunggu di sini
                ->first();

            if (! $k || $k->status !== 'hadir') {
                return "{$siswa->nama} belum tercatat datang.";
            }
            if ($k->jam_pulang) {
                return "{$siswa->nama} sudah absen pulang.";
            }

            $k->update(['jam_pulang' => $kini->format('H:i:s')]);

            return $this->buatNotifikasi($k, $siswa, 'pulang', $kini);
        }, 3);

        return is_string($hasil)
            ? $this->tolak($hasil, 409)
            : $this->berhasil($siswa, 'pulang', $kini, $hasil);
    }

    private function buatNotifikasi(Kehadiran $k, Siswa $siswa, string $jenis, $kini): ?Notifikasi
    {
        if (! $siswa->setuju_wa || blank($siswa->no_wa_ortu)) {
            return null;   // tanpa persetujuan, tanpa pesan
        }

        return $k->notifikasi()->create([
            'jenis' => $jenis,
            'pesan' => "PLITA SDN 3 Ciherang: {$siswa->nama} ({$siswa->kelas->nama_kelas}) "
                . "tercatat {$jenis} pada {$kini->format('d-m-Y H:i')}.",
        ]);
    }

    private function berhasil(Siswa $siswa, string $jenis, $kini, ?Notifikasi $notif): array
    {
        if ($notif) {
            // dikirim setelah jawaban diberikan ke HP guru
            KirimWa::dispatch($notif->id_notifikasi)->onConnection('deferred');
        }

        $wa = $notif ? 'Pesan WA diproses.' : 'Tanpa pesan WA.';

        return [
            'kode' => 200,
            'pesan' => "{$siswa->nama} - {$siswa->kelas->nama_kelas}\n"
                . ucfirst($jenis) . " {$kini->format('H:i')}. {$wa}",
        ];
    }

    private function tolak(string $pesan, int $kode): array
    {
        return compact('kode', 'pesan');
    }
}
```

**Berkas: `app/Http/Controllers/Api/ScanController.php`**

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AbsensiService;
use Illuminate\Http\Request;

class ScanController extends Controller
{
    public function simpan(Request $request, AbsensiService $absensi)
    {
        $data = $request->validate([
            'kode' => 'required|string|max:64',
            'jenis' => 'required|in:datang,pulang',
        ]);

        // id guru diambil dari token yang login, bukan dari kiriman HP
        $guru = $request->user()->guru;
        abort_unless($guru, 403, 'Akun ini belum terhubung ke data guru.');

        $hasil = $absensi->catat($data['kode'], $data['jenis'], $guru->id_guru);

        return response()->json(['pesan' => $hasil['pesan']], $hasil['kode']);
    }
}
```

## Tahap 3b: API untuk aplikasi HP

Aplikasi HP login sekali, menerima **token** (karcis masuk digital), lalu menyertakannya di setiap permintaan. Token dibuat oleh Laravel Sanctum ([dokumentasi](https://raw.githubusercontent.com/laravel/docs/13.x/sanctum.md)). Semua alamat di `routes/api.php` otomatis diawali `/api`.

**Berkas: `routes/api.php`** (ganti seluruh isinya)

```php
<?php

use App\Http\Controllers\Api\{AuthController, KehadiranController, ScanController, SiswaController};
use App\Http\Middleware\CekPeran;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profil', [AuthController::class, 'profil']);

    Route::middleware(CekPeran::class . ':guru')->group(function () {
        Route::post('/scan', [ScanController::class, 'simpan'])->middleware('throttle:120,1');
        Route::get('/kehadiran/hari-ini', [KehadiranController::class, 'hariIni']);
        Route::put('/kehadiran/{siswa}', [KehadiranController::class, 'ubah']);
    });

    Route::middleware(CekPeran::class . ':siswa')->prefix('siswa')->group(function () {
        Route::get('/qr', [SiswaController::class, 'qr']);
        Route::get('/riwayat', [SiswaController::class, 'riwayat']);
    });
});
```

**Berkas: `app/Http/Controllers/Api/AuthController.php`**

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Akun;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate(['username' => 'required|string', 'password' => 'required|string']);
        $akun = Akun::where('username', $data['username'])->first();

        if (! $akun || $akun->status !== 'aktif' || $akun->peran === 'operator'
            || ! Hash::check($data['password'], $akun->password)) {
            return response()->json(['pesan' => 'Username atau password salah.'], 422);
        }

        return [
            'token' => $akun->createToken('hp', ['*'], now()->addDays(30))->plainTextToken,
            'peran' => $akun->peran,
        ];
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->noContent();
    }

    public function profil(Request $request)
    {
        $akun = $request->user();

        return [
            'nama' => $akun->getFilamentName(),
            'nomor' => $akun->guru?->nip ?? $akun->siswa?->nis ?? '-',
            'peran' => ucfirst($akun->peran),
            'kelas' => $akun->siswa?->kelas?->nama_kelas
                ?? $akun->guru?->kelasWali->pluck('nama_kelas')->join(', ') ?: '-',
        ];
    }
}
```

**Berkas: `app/Http/Controllers/Api/KehadiranController.php`** (guru hanya melihat dan mengubah kelasnya sendiri)

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{Kehadiran, Siswa};
use Illuminate\Http\Request;

class KehadiranController extends Controller
{
    private function siswaKelas(Request $request)
    {
        $guru = $request->user()->guru;
        abort_unless($guru, 403);

        return Siswa::query()
            ->whereHas('akun', fn ($a) => $a->where('status', 'aktif'))
            ->whereHas('kelas', fn ($k) => $k->where('id_guru', $guru->id_guru));
    }

    public function hariIni(Request $request)
    {
        return $this->siswaKelas($request)
            ->with(['kehadiran' => fn ($k) => $k->where('tanggal', today()->toDateString())])
            ->orderBy('nama')->get()
            ->map(fn (Siswa $s) => [
                'id_siswa' => $s->id_siswa,
                'nama' => $s->nama,
                'status' => $s->kehadiran->first()?->status,
                'jam_datang' => $s->kehadiran->first()?->jam_datang,
                'jam_pulang' => $s->kehadiran->first()?->jam_pulang,
            ]);
    }

    public function ubah(Request $request, int $siswa)
    {
        $data = $request->validate([
            'status' => 'required|in:hadir,sakit,izin,alpa',
            'keterangan' => 'nullable|string|max:255',
        ], ['status.required' => 'Status belum dipilih.']);

        abort_unless($this->siswaKelas($request)->whereKey($siswa)->exists(), 403);

        Kehadiran::updateOrCreate(
            ['id_siswa' => $siswa, 'tanggal' => today()->toDateString()],
            $data + ['id_guru' => $request->user()->guru->id_guru],
        );

        return response()->noContent();
    }
}
```

**Berkas: `app/Http/Controllers/Api/SiswaController.php`** (nomor siswa diambil dari token, tidak pernah dari alamat)

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class SiswaController extends Controller
{
    private function saya(Request $request): Siswa
    {
        return $request->user()->siswa()->with('kelas')->firstOrFail();
    }

    public function qr(Request $request)
    {
        $s = $this->saya($request);

        return ['kode' => $s->kode_qr, 'nama' => $s->nama, 'kelas' => $s->kelas->nama_kelas];
    }

    public function riwayat(Request $request)
    {
        $request->validate(['bulan' => 'nullable|date_format:Y-m']);
        $awal = Carbon::parse(($request->query('bulan') ?: now()->format('Y-m')) . '-01');

        return $this->saya($request)->kehadiran()
            ->whereBetween('tanggal', [$awal->toDateString(), $awal->copy()->endOfMonth()->toDateString()])
            ->orderBy('tanggal')
            ->get(['tanggal', 'jam_datang', 'jam_pulang', 'status']);
    }
}
```

## Tahap 3c: aplikasi Flutter

### Buat proyek Flutter

Aplikasi HP disimpan di folder dan repositori GitHub terpisah dari server.

```powershell
cd C:\laragon\www
flutter create --org id.plita --platforms android plita_mobile
cd plita_mobile
flutter pub add mobile_scanner qr_flutter http flutter_secure_storage
```

Paketnya: [mobile_scanner](https://pub.dev/packages/mobile_scanner), [qr_flutter](https://pub.dev/packages/qr_flutter), [http](https://pub.dev/packages/http), [flutter_secure_storage](https://pub.dev/packages/flutter_secure_storage). Susunan folder `lib/`:

```
lib/
├── main.dart
├── core/config.dart
├── models/kehadiran.dart
├── services/api.dart
└── screens/
    ├── login/login_screen.dart
    ├── profil_screen.dart
    ├── guru/    beranda_guru.dart, scan_screen.dart, hari_ini_screen.dart
    └── siswa/   beranda_siswa.dart, qr_screen.dart, riwayat_screen.dart
```

**Berkas: `android/app/src/main/AndroidManifest.xml`** (tambahkan dua izin di atas `<application`, dan `android:allowBackup="false"` di dalam tag `<application`)

```xml
<uses-permission android:name="android.permission.INTERNET" />
<uses-permission android:name="android.permission.CAMERA" />
```

**Berkas: `android/app/src/debug/AndroidManifest.xml`** (tambahkan di dalam `<manifest>`; hanya untuk uji di laptop yang belum HTTPS)

```xml
<application android:usesCleartextTraffic="true" />
```

### Dasar: pengaturan, API, dan login

**Berkas: `lib/core/config.dart`**

```dart
import 'package:flutter/material.dart';

// 10.0.2.2 = laptop sendiri bila dilihat dari emulator Android.
const apiUrl = String.fromEnvironment('API_URL', defaultValue: 'http://10.0.2.2:8000/api');
const merah = Color(0xFFBB080B);
const krem = Color(0xFFF0EDE8);
```

**Berkas: `lib/services/api.dart`**

```dart
import 'dart:convert';

import 'package:flutter_secure_storage/flutter_secure_storage.dart';
import 'package:http/http.dart' as http;

import '../core/config.dart';

class GagalApi implements Exception {
  GagalApi(this.pesan);
  final String pesan;
  @override
  String toString() => pesan;
}

class Api {
  static const _simpanan = FlutterSecureStorage();
  static void Function()? saatSesiHabis;

  static Future<String?> peran() => _simpanan.read(key: 'peran');

  static Future<dynamic> _minta(String metode, String alamat, [Map<String, dynamic>? isi]) async {
    final token = await _simpanan.read(key: 'token');
    final permintaan = http.Request(metode, Uri.parse('$apiUrl$alamat'))
      ..headers.addAll({
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        if (token != null) 'Authorization': 'Bearer $token',
      });
    if (isi != null) permintaan.body = jsonEncode(isi);

    final http.Response jawab;
    try {
      jawab = await http.Response.fromStream(
        await permintaan.send().timeout(const Duration(seconds: 15)),
      );
    } catch (_) {
      throw GagalApi('Tidak bisa terhubung ke server. Periksa internet.');
    }

    if (jawab.statusCode == 401) {
      await _hapus();
      saatSesiHabis?.call();
      throw GagalApi('Sesi habis, silakan login lagi.');
    }

    dynamic data;
    try {
      data = jawab.body.isEmpty ? null : jsonDecode(jawab.body);
    } catch (_) {
      throw GagalApi('Server bermasalah (${jawab.statusCode}).');
    }
    if (jawab.statusCode >= 400) {
      throw GagalApi('${data?['pesan'] ?? data?['message'] ?? 'Gagal (${jawab.statusCode})'}');
    }
    return data;
  }

  static Future<String> login(String username, String password) async {
    final data = await _minta('POST', '/login', {'username': username, 'password': password});
    await _simpanan.write(key: 'token', value: data['token'] as String);
    await _simpanan.write(key: 'peran', value: data['peran'] as String);
    return data['peran'] as String;
  }

  static Future<void> logout() async {
    try {
      await _minta('POST', '/logout');
    } on GagalApi {
      // tanpa internet pun tetap keluar dari HP ini
    }
    await _hapus();
    saatSesiHabis?.call();
  }

  static Future<void> _hapus() async {
    await _simpanan.delete(key: 'token');
    await _simpanan.delete(key: 'peran');
  }

  static Future<dynamic> ambil(String alamat) => _minta('GET', alamat);

  static Future<String> scan(String kode, String jenis) async =>
      (await _minta('POST', '/scan', {'kode': kode, 'jenis': jenis}))['pesan'] as String;

  static Future<void> ubahStatus(int idSiswa, String status) async =>
      _minta('PUT', '/kehadiran/$idSiswa', {'status': status});
}
```

**Berkas: `lib/models/kehadiran.dart`**

```dart
class Kehadiran {
  Kehadiran.dariJson(Map<String, dynamic> j)
      : idSiswa = j['id_siswa'] as int?,
        nama = j['nama'] as String?,
        tanggal = j['tanggal'] as String?,
        status = j['status'] as String?,
        jamDatang = j['jam_datang'] as String?,
        jamPulang = j['jam_pulang'] as String?;

  final int? idSiswa;
  final String? nama, tanggal, status, jamDatang, jamPulang;

  String get jam => 'Datang ${jamDatang ?? '-'}  ·  Pulang ${jamPulang ?? '-'}';
}
```

**Berkas: `lib/main.dart`** (ganti seluruh isinya)

```dart
import 'package:flutter/material.dart';

import 'core/config.dart';
import 'screens/guru/beranda_guru.dart';
import 'screens/login/login_screen.dart';
import 'screens/siswa/beranda_siswa.dart';
import 'services/api.dart';

final navigator = GlobalKey<NavigatorState>();

Widget beranda(String? peran) => switch (peran) {
      'guru' => const BerandaGuru(),
      'siswa' => const BerandaSiswa(),
      _ => const LoginScreen(),
    };

Future<void> main() async {
  WidgetsFlutterBinding.ensureInitialized();
  Api.saatSesiHabis = () => navigator.currentState?.pushAndRemoveUntil(
        MaterialPageRoute(builder: (_) => const LoginScreen()),
        (_) => false,
      );
  final peran = await Api.peran();

  runApp(MaterialApp(
    title: 'PLITA',
    navigatorKey: navigator,
    debugShowCheckedModeBanner: false,
    theme: ThemeData(
      colorScheme: ColorScheme.fromSeed(seedColor: merah, primary: merah),
      scaffoldBackgroundColor: krem,
      appBarTheme: const AppBarTheme(backgroundColor: merah, foregroundColor: Colors.white),
    ),
    home: beranda(peran),
  ));
}
```

**Berkas: `lib/screens/login/login_screen.dart`**

```dart
import 'package:flutter/material.dart';

import '../../main.dart';
import '../../services/api.dart';

class LoginScreen extends StatefulWidget {
  const LoginScreen({super.key});

  @override
  State<LoginScreen> createState() => _LoginScreenState();
}

class _LoginScreenState extends State<LoginScreen> {
  final _username = TextEditingController();
  final _password = TextEditingController();
  bool _sibuk = false;
  String? _galat;

  Future<void> _masuk() async {
    setState(() {
      _sibuk = true;
      _galat = null;
    });
    try {
      final peran = await Api.login(_username.text.trim(), _password.text);
      if (!mounted) return;
      Navigator.pushReplacement(context, MaterialPageRoute(builder: (_) => beranda(peran)));
    } on GagalApi catch (e) {
      if (mounted) setState(() => _galat = e.pesan);
    } finally {
      if (mounted) setState(() => _sibuk = false);
    }
  }

  @override
  void dispose() {
    _username.dispose();
    _password.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('PLITA')),
      body: ListView(
        padding: const EdgeInsets.all(24),
        children: [
          TextField(controller: _username, decoration: const InputDecoration(labelText: 'Username')),
          TextField(
            controller: _password,
            obscureText: true,
            decoration: const InputDecoration(labelText: 'Password'),
          ),
          const SizedBox(height: 16),
          if (_galat != null) Text(_galat!, style: const TextStyle(color: Colors.red)),
          FilledButton(onPressed: _sibuk ? null : _masuk, child: Text(_sibuk ? 'Memeriksa...' : 'Masuk')),
        ],
      ),
    );
  }
}
```

**Berkas: `lib/screens/profil_screen.dart`** (dipakai Guru dan Siswa)

```dart
import 'package:flutter/material.dart';

import '../services/api.dart';

class ProfilScreen extends StatefulWidget {
  const ProfilScreen({super.key});

  @override
  State<ProfilScreen> createState() => _ProfilScreenState();
}

class _ProfilScreenState extends State<ProfilScreen> {
  late final Future<dynamic> _data = Api.ambil('/profil');

  @override
  Widget build(BuildContext context) {
    return FutureBuilder(
      future: _data,
      builder: (context, s) {
        if (s.hasError) return Center(child: Text('${s.error}'));
        if (!s.hasData) return const Center(child: CircularProgressIndicator());
        final d = s.data as Map<String, dynamic>;
        return ListView(
          padding: const EdgeInsets.all(16),
          children: [
            for (final (judul, isi) in [
              ('Nama', d['nama']),
              ('NIP atau NIS', d['nomor']),
              ('Peran', d['peran']),
              ('Kelas', d['kelas']),
            ])
              ListTile(title: Text(judul), subtitle: Text('$isi')),
            const SizedBox(height: 16),
            OutlinedButton(onPressed: Api.logout, child: const Text('Keluar')),
          ],
        );
      },
    );
  }
}
```

### Layar Guru

**Berkas: `lib/screens/guru/beranda_guru.dart`**

```dart
import 'package:flutter/material.dart';

import '../profil_screen.dart';
import 'hari_ini_screen.dart';
import 'scan_screen.dart';

class BerandaGuru extends StatefulWidget {
  const BerandaGuru({super.key});

  @override
  State<BerandaGuru> createState() => _BerandaGuruState();
}

class _BerandaGuruState extends State<BerandaGuru> {
  int _menu = 0;

  @override
  Widget build(BuildContext context) {
    // hanya layar aktif yang dibuat, jadi kamera mati saat pindah menu
    const layar = [ScanScreen(), HariIniScreen(), ProfilScreen()];
    return Scaffold(
      appBar: AppBar(title: const Text('PLITA - Guru')),
      body: layar[_menu],
      bottomNavigationBar: NavigationBar(
        selectedIndex: _menu,
        onDestinationSelected: (i) => setState(() => _menu = i),
        destinations: const [
          NavigationDestination(icon: Icon(Icons.qr_code_scanner), label: 'Scan'),
          NavigationDestination(icon: Icon(Icons.checklist), label: 'Hari ini'),
          NavigationDestination(icon: Icon(Icons.person), label: 'Profil'),
        ],
      ),
    );
  }
}
```

Layar scan: Guru memilih Datang atau Pulang, kamera menyala, kode yang sama diabaikan 8 detik, hasilnya tampil hijau atau merah disertai getar.

**Berkas: `lib/screens/guru/scan_screen.dart`**

```dart
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:mobile_scanner/mobile_scanner.dart';

import '../../services/api.dart';

class ScanScreen extends StatefulWidget {
  const ScanScreen({super.key});

  @override
  State<ScanScreen> createState() => _ScanScreenState();
}

class _ScanScreenState extends State<ScanScreen> {
  final _kamera = MobileScannerController(formats: const [BarcodeFormat.qrCode]);
  final _terakhir = <String, DateTime>{};
  String _jenis = 'datang';
  String _hasil = 'Arahkan kamera ke kartu siswa';
  Color _warna = Colors.white;
  bool _sibuk = false;

  Future<void> _terbaca(BarcodeCapture tangkapan) async {
    final kode = tangkapan.barcodes.firstOrNull?.rawValue;
    if (kode == null || _sibuk) return;

    final kunci = '$_jenis|$kode';
    final dulu = _terakhir[kunci];
    if (dulu != null && DateTime.now().difference(dulu).inSeconds < 8) return;
    _terakhir[kunci] = DateTime.now();

    _sibuk = true;
    try {
      _tampil(await Api.scan(kode, _jenis), true);
    } on GagalApi catch (e) {
      if (e.pesan.startsWith('Tidak bisa terhubung')) _terakhir.remove(kunci);
      _tampil(e.pesan, false);
    } finally {
      _sibuk = false;
    }
  }

  void _tampil(String pesan, bool berhasil) {
    if (!mounted) return;
    berhasil ? HapticFeedback.mediumImpact() : HapticFeedback.vibrate();
    setState(() {
      _hasil = pesan;
      _warna = berhasil ? Colors.green.shade100 : Colors.red.shade100;
    });
  }

  @override
  void dispose() {
    _kamera.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        Padding(
          padding: const EdgeInsets.all(12),
          child: SegmentedButton<String>(
            segments: const [
              ButtonSegment(value: 'datang', label: Text('Datang')),
              ButtonSegment(value: 'pulang', label: Text('Pulang')),
            ],
            selected: {_jenis},
            onSelectionChanged: (pilih) => setState(() => _jenis = pilih.first),
          ),
        ),
        Expanded(child: MobileScanner(controller: _kamera, onDetect: _terbaca)),
        Container(
          width: double.infinity,
          color: _warna,
          padding: const EdgeInsets.all(20),
          child: Text(_hasil, textAlign: TextAlign.center, style: const TextStyle(fontSize: 18)),
        ),
      ],
    );
  }
}
```

**Berkas: `lib/screens/guru/hari_ini_screen.dart`**

```dart
import 'package:flutter/material.dart';

import '../../models/kehadiran.dart';
import '../../services/api.dart';

class HariIniScreen extends StatefulWidget {
  const HariIniScreen({super.key});

  @override
  State<HariIniScreen> createState() => _HariIniScreenState();
}

class _HariIniScreenState extends State<HariIniScreen> {
  late Future<List<Kehadiran>> _data = _muat();

  Future<List<Kehadiran>> _muat() async => [
        for (final j in await Api.ambil('/kehadiran/hari-ini') as List)
          Kehadiran.dariJson(j as Map<String, dynamic>),
      ];

  Future<void> _ubah(Kehadiran k, String status) async {
    try {
      await Api.ubahStatus(k.idSiswa!, status);
      if (mounted) setState(() => _data = _muat());
    } on GagalApi catch (e) {
      if (mounted) ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.pesan)));
    }
  }

  @override
  Widget build(BuildContext context) {
    return FutureBuilder(
      future: _data,
      builder: (context, s) {
        if (s.hasError) return Center(child: Text('${s.error}'));
        if (!s.hasData) return const Center(child: CircularProgressIndicator());
        if (s.data!.isEmpty) return const Center(child: Text('Belum ada siswa di kelas Anda.'));
        return ListView(
          children: [
            for (final k in s.data!)
              ListTile(
                title: Text(k.nama ?? '-'),
                subtitle: Text('${k.status ?? 'belum absen'}  ·  ${k.jam}'),
                trailing: PopupMenuButton<String>(
                  onSelected: (status) => _ubah(k, status),
                  itemBuilder: (_) => [
                    for (final st in ['hadir', 'sakit', 'izin', 'alpa'])
                      PopupMenuItem(value: st, child: Text(st)),
                  ],
                ),
              ),
          ],
        );
      },
    );
  }
}
```

### Layar Siswa

**Berkas: `lib/screens/siswa/beranda_siswa.dart`**

```dart
import 'package:flutter/material.dart';

import '../profil_screen.dart';
import 'qr_screen.dart';
import 'riwayat_screen.dart';

class BerandaSiswa extends StatefulWidget {
  const BerandaSiswa({super.key});

  @override
  State<BerandaSiswa> createState() => _BerandaSiswaState();
}

class _BerandaSiswaState extends State<BerandaSiswa> {
  int _menu = 0;

  @override
  Widget build(BuildContext context) {
    const layar = [QrScreen(), RiwayatScreen(), ProfilScreen()];
    return Scaffold(
      appBar: AppBar(title: const Text('PLITA - Siswa')),
      body: layar[_menu],
      bottomNavigationBar: NavigationBar(
        selectedIndex: _menu,
        onDestinationSelected: (i) => setState(() => _menu = i),
        destinations: const [
          NavigationDestination(icon: Icon(Icons.qr_code), label: 'QR Saya'),
          NavigationDestination(icon: Icon(Icons.history), label: 'Riwayat'),
          NavigationDestination(icon: Icon(Icons.person), label: 'Profil'),
        ],
      ),
    );
  }
}
```

**Berkas: `lib/screens/siswa/qr_screen.dart`**

```dart
import 'package:flutter/material.dart';
import 'package:qr_flutter/qr_flutter.dart';

import '../../services/api.dart';

class QrScreen extends StatefulWidget {
  const QrScreen({super.key});

  @override
  State<QrScreen> createState() => _QrScreenState();
}

class _QrScreenState extends State<QrScreen> {
  late final Future<dynamic> _data = Api.ambil('/siswa/qr');

  @override
  Widget build(BuildContext context) {
    return FutureBuilder(
      future: _data,
      builder: (context, s) {
        if (s.hasError) return Center(child: Text('${s.error}'));
        if (!s.hasData) return const Center(child: CircularProgressIndicator());
        final d = s.data as Map<String, dynamic>;
        return Center(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              QrImageView(data: d['kode'] as String, size: 260, backgroundColor: Colors.white),
              const SizedBox(height: 16),
              Text('${d['nama']}', style: const TextStyle(fontSize: 20, fontWeight: FontWeight.bold)),
              Text('${d['kelas']}'),
            ],
          ),
        );
      },
    );
  }
}
```

**Berkas: `lib/screens/siswa/riwayat_screen.dart`**

```dart
import 'package:flutter/material.dart';

import '../../models/kehadiran.dart';
import '../../services/api.dart';

class RiwayatScreen extends StatefulWidget {
  const RiwayatScreen({super.key});

  @override
  State<RiwayatScreen> createState() => _RiwayatScreenState();
}

class _RiwayatScreenState extends State<RiwayatScreen> {
  DateTime _bulan = DateTime(DateTime.now().year, DateTime.now().month);
  late Future<List<Kehadiran>> _data = _muat();

  String get _kunci => '${_bulan.year}-${_bulan.month.toString().padLeft(2, '0')}';

  Future<List<Kehadiran>> _muat() async => [
        for (final j in await Api.ambil('/siswa/riwayat?bulan=$_kunci') as List)
          Kehadiran.dariJson(j as Map<String, dynamic>),
      ];

  void _geser(int langkah) => setState(() {
        _bulan = DateTime(_bulan.year, _bulan.month + langkah);
        _data = _muat();
      });

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        Row(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            IconButton(onPressed: () => _geser(-1), icon: const Icon(Icons.chevron_left)),
            Text(_kunci),
            IconButton(onPressed: () => _geser(1), icon: const Icon(Icons.chevron_right)),
          ],
        ),
        Expanded(
          child: FutureBuilder(
            future: _data,
            builder: (context, s) {
              if (s.hasError) return Center(child: Text('${s.error}'));
              if (s.connectionState != ConnectionState.done) {
                return const Center(child: CircularProgressIndicator());
              }
              if (s.data!.isEmpty) return const Center(child: Text('Belum ada data kehadiran.'));
              return ListView(
                children: [
                  for (final k in s.data!)
                    ListTile(title: Text('${k.tanggal}  ·  ${k.status}'), subtitle: Text(k.jam)),
                ],
              );
            },
          ),
        ),
      ],
    );
  }
}
```

### Menjalankan di emulator dan HP

Jalankan server lebih dulu (`composer run dev` di folder `plita`), lalu di folder `plita_mobile`:

```powershell
flutter analyze        # cari kesalahan kode
flutter run            # emulator Android
```

Emulator memakai kamera buatan, jadi uji scan di **HP asli** (aktifkan Opsi Pengembang dan USB debugging). HP dan laptop harus satu Wi-Fi. Jalankan server dengan `php artisan serve --host=0.0.0.0`, lalu ganti `IP_LAPTOP` dengan alamat laptop (lihat `ipconfig`):

```powershell
flutter run --dart-define=API_URL=http://IP_LAPTOP:8000/api
```

Tahap 3 lulus bila `guru1` bisa memindai kartu cetak dan namanya muncul, scan kedua ditolak, dan `1001` melihat QR miliknya.

## Tahap 4: kirim WhatsApp

Alurnya: baris `notifikasi` disimpan, pekerjaan `KirimWa` dijalankan di antrean `deferred` (sesudah jawaban dikirim, tanpa program pekerja terpisah), dan pesan gagal dicoba ulang oleh penjadwal ([antrean Laravel](https://raw.githubusercontent.com/laravel/docs/13.x/queues.md)). Sambungan `deferred` sudah tersedia di [konfigurasi bawaan](https://raw.githubusercontent.com/laravel/laravel/13.x/config/queue.php). Selama `WA_DRIVER=log`, tidak ada pesan yang benar-benar terkirim.

**Berkas: `config/services.php`** (tambahkan di dalam array)

```php
'wa' => [
    'driver' => env('WA_DRIVER', 'log'),
    'webhook_key' => env('WA_WEBHOOK_KEY'),
],
'fonnte' => [
    'token' => env('FONNTE_TOKEN'),
],
'wablas' => [
    'url' => env('WABLAS_URL', 'https://wablas.com'),
    'token' => env('WABLAS_TOKEN'),
    'secret' => env('WABLAS_SECRET'),
],
```

Cara kirim mengikuti dokumentasi [Wablas](https://wablas.com/documentation/api) dan [Fonnte](https://docs.fonnte.com/api-send-message/). Akun Wablas bisa berada di subdomain wilayah, jadi cek `WABLAS_URL` di dasbor.

**Berkas: `app/Services/WhatsAppService.php`**

```php
<?php

namespace App\Services;

use Illuminate\Support\Facades\{Http, Log};
use RuntimeException;

class WhatsAppService
{
    /** Mengembalikan id pesan dari gateway, atau melempar galat bila ditolak. */
    public function kirim(string $nomor, string $pesan, string $ref): ?string
    {
        $nomor = preg_replace('/^0/', '62', preg_replace('/\D/', '', $nomor));

        return match (config('services.wa.driver')) {
            'wablas' => $this->wablas($nomor, $pesan, $ref),
            'fonnte' => $this->fonnte($nomor, $pesan),
            default => $this->tiruan($nomor, $pesan, $ref),
        };
    }

    private function wablas(string $nomor, string $pesan, string $ref): ?string
    {
        $r = Http::timeout(10)
            ->withHeaders(['Authorization' => config('services.wablas.token') . '.' . config('services.wablas.secret')])
            ->post(config('services.wablas.url') . '/api/v2/send-message', [
                'data' => [['phone' => $nomor, 'message' => $pesan, 'ref_id' => $ref]],
            ]);

        if (! $r->successful() || ! $r->json('status')) {
            throw new RuntimeException($r->json('message') ?? 'HTTP ' . $r->status());
        }

        return $r->json('data.messages.0.id');
    }

    private function fonnte(string $nomor, string $pesan): ?string
    {
        $r = Http::timeout(10)
            ->withHeaders(['Authorization' => config('services.fonnte.token')])
            ->asForm()
            ->post('https://api.fonnte.com/send', ['target' => $nomor, 'message' => $pesan]);

        if (! $r->successful() || ! ($r->json('status') ?? $r->json('Status'))) {
            throw new RuntimeException($r->json('reason') ?? 'HTTP ' . $r->status());
        }

        return (string) $r->json('id.0');
    }

    private function tiruan(string $nomor, string $pesan, string $ref): string
    {
        Log::info('WA tiruan', compact('nomor', 'pesan'));

        return 'uji-' . $ref;
    }
}
```

```powershell
php artisan make:job KirimWa
```

**Berkas: `app/Jobs/KirimWa.php`**

```php
<?php

namespace App\Jobs;

use App\Models\Notifikasi;
use App\Services\WhatsAppService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Str;

class KirimWa implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $idNotifikasi) {}

    public function handle(WhatsAppService $wa): void
    {
        // "pesan" baris ini dulu supaya tidak dikirim dua kali
        $dapat = Notifikasi::whereKey($this->idNotifikasi)
            ->whereIn('status_kirim', ['menunggu', 'gagal'])
            ->update(['status_kirim' => 'diproses']);

        if (! $dapat) {
            return;
        }

        $n = Notifikasi::with('kehadiran.siswa')->find($this->idNotifikasi);

        try {
            $id = $wa->kirim($n->kehadiran->siswa->no_wa_ortu, $n->pesan, (string) $n->id_notifikasi);
            $n->update([
                'status_kirim' => 'antre',
                'id_pesan' => $id,
                'waktu_kirim' => now(),
                'percobaan' => $n->percobaan + 1,
                'galat' => null,
            ]);
        } catch (\Throwable $e) {
            $n->update([
                'status_kirim' => 'gagal',
                'percobaan' => $n->percobaan + 1,
                'galat' => Str::limit($e->getMessage(), 200),
            ]);
        }
    }
}
```

Kirim ulang dibatasi tiga kali dan hanya untuk pesan hari ini, supaya orang tua tidak menerima kabar "datang" yang sudah basi.

**Berkas: `routes/console.php`** (tambahkan)

```php
use App\Jobs\KirimWa;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('wa:ulang', function () {
    Notifikasi::where('percobaan', '<', 3)
        ->where('dibuat_pada', '>=', today())
        ->where(fn ($q) => $q->where('status_kirim', 'gagal')
            ->orWhere(fn ($q) => $q->where('status_kirim', 'menunggu')
                ->where('dibuat_pada', '<', now()->subMinutes(5))))
        ->limit(20)
        ->pluck('id_notifikasi')
        ->each(fn ($id) => KirimWa::dispatchSync($id));
});

Schedule::command('wa:ulang')->everyFiveMinutes()->withoutOverlapping();
```

Di laptop, jalankan penjadwal dengan `php artisan schedule:work` di terminal terpisah.

### Menerima status dari gateway (webhook)

Gateway memanggil balik aplikasi untuk melaporkan status. Wablas dan Fonnte tidak mendokumentasikan tanda tangan keamanan, jadi alamatnya diberi kunci rahasia: isi `WA_WEBHOOK_KEY` dengan teks acak panjang, lalu daftarkan `https://DOMAIN/webhook/whatsapp/KUNCI` di dasbor gateway ([webhook Fonnte](https://docs.fonnte.com/webhook-update-message-status/)).

**Berkas: `app/Http/Controllers/WebhookController.php`**

```php
<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    public function __invoke(Request $request, string $kunci)
    {
        $benar = (string) config('services.wa.webhook_key');
        abort_unless($benar !== '' && hash_equals($benar, $kunci), 404);

        $status = strtolower((string) ($request->input('status') ?: $request->input('state')));
        $ubah = match (true) {
            in_array($status, ['sent', 'delivered', 'received', 'read']) => ['status_kirim' => 'terkirim'],
            in_array($status, ['cancel', 'reject', 'rejected']) => ['status_kirim' => 'gagal', 'percobaan' => 3],
            default => null,
        };

        if ($ubah && $request->filled('id')) {
            Notifikasi::where('id_pesan', (string) $request->input('id'))
                ->where('status_kirim', 'antre')
                ->update($ubah);
        }

        return response()->noContent();
    }
}
```

Webhook datang dari server lain tanpa token CSRF, jadi alamatnya dikecualikan.

**Berkas: `bootstrap/app.php`** (di dalam `withMiddleware`)

```php
$middleware->preventRequestForgery(except: ['webhook/whatsapp/*']);
```

Daftar nilai status Fonnte tidak terdokumentasi. Saat uji coba, catat sementara isi kiriman dengan `\Log::info($request->all())`, sesuaikan daftarnya, lalu hapus baris itu karena berisi nomor telepon.

Setelah mode `log` berjalan, ganti `WA_DRIVER` ke `wablas` atau `fonnte` dan **uji hanya ke nomor anggota tim**. Jangan sambungkan gateway asli ke database berisi nomor palsu, karena nomor palsu bisa saja milik orang lain. Pengaturan jeda kirim dan risiko blokir dibahas di laporan sebelumnya. Baris yang tertahan di `diproses` (server mati saat mengirim) periksa lewat phpMyAdmin; jangan kirim ulang otomatis karena bisa ganda.

## Tahap 5: web untuk koreksi, pemantauan, rekap, dan profil

### Pemantauan dan Data Kehadiran

Daftarnya berisi **siswa**, bukan baris kehadiran, supaya yang belum scan tetap terlihat. Operator melihat semua kelas; guru hanya kelasnya. Cara memasang tabel Filament di halaman mengikuti [dokumentasi tabel](https://filamentphp.com/docs/5.x/components/table).

**Berkas: `app/Filament/Operator/Pages/Pemantauan.php`**

```php
<?php

namespace App\Filament\Operator\Pages;

use App\Models\{Kehadiran, Kelas, Siswa};
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class Pemantauan extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $title = 'Pemantauan Kehadiran';
    protected static ?string $navigationLabel = 'Pemantauan';
    protected string $view = 'filament.pemantauan';

    public string $tanggal = '';

    public function mount(): void
    {
        $this->tanggal = today()->toDateString();
    }

    public function updatedTanggal(): void
    {
        $this->tanggal = $this->tanggal ?: today()->toDateString();
    }

    protected function siswaTerlihat()
    {
        $query = Siswa::query()->whereHas('akun', fn ($a) => $a->where('status', 'aktif'));
        $akun = auth()->user();

        return $akun->peran === 'guru'
            ? $query->whereHas('kelas', fn ($k) => $k->where('id_guru', $akun->guru?->id_guru))
            : $query;
    }

    public function ringkasan(): array
    {
        $ids = $this->siswaTerlihat()->pluck('id_siswa');
        $jumlah = Kehadiran::whereIn('id_siswa', $ids)
            ->where('tanggal', $this->tanggal)->pluck('status')->countBy();

        return [
            'Hadir' => $jumlah->get('hadir', 0),
            'Sakit dan izin' => $jumlah->get('sakit', 0) + $jumlah->get('izin', 0),
            'Alpa' => $jumlah->get('alpa', 0),
            'Belum absen' => $ids->count() - $jumlah->sum(),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn () => $this->siswaTerlihat()->with([
                'kelas',
                'kehadiran' => fn ($k) => $k->where('tanggal', $this->tanggal),
            ]))
            ->columns([
                TextColumn::make('nama')->searchable(),
                TextColumn::make('kelas.nama_kelas')->label('Kelas'),
                TextColumn::make('status_hari')->label('Status')->badge()
                    ->state(fn (Siswa $record) => $record->kehadiran->first()?->status ?? 'belum absen'),
                TextColumn::make('datang')
                    ->state(fn (Siswa $record) => $record->kehadiran->first()?->jam_datang),
                TextColumn::make('pulang')
                    ->state(fn (Siswa $record) => $record->kehadiran->first()?->jam_pulang),
            ])
            ->filters([
                SelectFilter::make('id_kelas')->label('Kelas')
                    ->options(fn () => Kelas::pluck('nama_kelas', 'id_kelas')),
            ])
            ->emptyStateHeading('Belum ada data kehadiran.');
    }
}
```

**Berkas: `resources/views/filament/pemantauan.blade.php`**

```blade
<x-filament-panels::page>
    <label>Tanggal <input type="date" wire:model.live="tanggal"></label>

    <div style="display:flex; gap:12px; flex-wrap:wrap">
        @foreach ($this->ringkasan() as $nama => $jumlah)
            <x-filament::section>{{ $nama }}: <strong>{{ $jumlah }}</strong></x-filament::section>
        @endforeach
    </div>

    {{ $this->table }}
</x-filament-panels::page>
```

Halaman guru tinggal mewarisi halaman operator, jadi tidak perlu menulis ulang.

**Berkas: `app/Filament/Guru/Pages/Pemantauan.php`**

```php
<?php

namespace App\Filament\Guru\Pages;

class Pemantauan extends \App\Filament\Operator\Pages\Pemantauan {}
```

Data Kehadiran (UC-08) adalah daftar yang sama ditambah tombol ubah status. Siswa yang tidak scan diisi guru secara manual.

**Berkas: `app/Filament/Guru/Pages/DataKehadiran.php`**

```php
<?php

namespace App\Filament\Guru\Pages;

use App\Models\{Kehadiran, Siswa};
use Filament\Actions\Action;
use Filament\Forms\Components\{Select, Textarea};
use Filament\Tables\Table;

class DataKehadiran extends \App\Filament\Operator\Pages\Pemantauan
{
    protected static ?string $title = 'Data Kehadiran';
    protected static ?string $navigationLabel = 'Data Kehadiran';

    public function table(Table $table): Table
    {
        return parent::table($table)->recordActions([
            Action::make('ubahStatus')->label('Ubah status')
                ->schema([
                    Select::make('status')
                        ->options(['hadir' => 'Hadir', 'sakit' => 'Sakit', 'izin' => 'Izin', 'alpa' => 'Alpa'])
                        ->required()
                        ->validationMessages(['required' => 'Status belum dipilih.']),
                    Textarea::make('keterangan')->maxLength(255),
                ])
                ->action(function (Siswa $record, array $data) {
                    // periksa lagi di server: hanya siswa kelas sendiri, tidak untuk tanggal depan
                    abort_unless($this->siswaTerlihat()->whereKey($record->getKey())->exists(), 403);
                    abort_if($this->tanggal > today()->toDateString(), 422);

                    Kehadiran::updateOrCreate(
                        ['id_siswa' => $record->id_siswa, 'tanggal' => $this->tanggal],
                        $data + ['id_guru' => auth()->user()->guru->id_guru],
                    );
                }),
        ]);
    }
}
```

### Rekapitulasi

Operator atau guru memilih kelas dan periode. Pilihan kelas diperiksa ulang di server, jadi guru tidak bisa mengintip kelas lain.

**Berkas: `app/Filament/Operator/Pages/Rekapitulasi.php`**

```php
<?php

namespace App\Filament\Operator\Pages;

use App\Models\{Kelas, Siswa};
use Filament\Pages\Page;

class Rekapitulasi extends Page
{
    protected static ?string $title = 'Rekapitulasi Absensi';
    protected static ?string $navigationLabel = 'Rekapitulasi';
    protected string $view = 'filament.rekapitulasi';

    public ?int $idKelas = null;
    public string $dari = '';
    public string $sampai = '';
    public bool $tampil = false;

    public function mount(): void
    {
        $this->dari = today()->startOfMonth()->toDateString();
        $this->sampai = today()->toDateString();
    }

    public function daftarKelas()
    {
        $query = Kelas::orderBy('nama_kelas');
        if (auth()->user()->peran === 'guru') {
            $query->where('id_guru', auth()->user()->guru?->id_guru);
        }

        return $query->pluck('nama_kelas', 'id_kelas');
    }

    public function tampilkan(): void
    {
        $this->validate([
            'idKelas' => 'required',
            'dari' => 'required|date',
            'sampai' => 'required|date|after_or_equal:dari',
        ]);
        $this->tampil = true;
    }

    public function baris()
    {
        abort_unless($this->daftarKelas()->has($this->idKelas), 403);

        $hitung = fn (string $status) => fn ($q) => $q
            ->where('status', $status)
            ->whereBetween('tanggal', [$this->dari, $this->sampai]);

        return Siswa::where('id_kelas', $this->idKelas)->orderBy('nama')->withCount([
            'kehadiran as hadir' => $hitung('hadir'),
            'kehadiran as sakit' => $hitung('sakit'),
            'kehadiran as izin' => $hitung('izin'),
            'kehadiran as alpa' => $hitung('alpa'),
        ])->get();
    }
}
```

**Berkas: `resources/views/filament/rekapitulasi.blade.php`**

```blade
<x-filament-panels::page>
    <form wire:submit="tampilkan" style="display:flex; gap:12px; flex-wrap:wrap">
        <select wire:model="idKelas">
            <option value="">Pilih kelas</option>
            @foreach ($this->daftarKelas() as $id => $nama)
                <option value="{{ $id }}">{{ $nama }}</option>
            @endforeach
        </select>
        <input type="date" wire:model="dari">
        <input type="date" wire:model="sampai">
        <x-filament::button type="submit">Tampilkan</x-filament::button>
    </form>

    @if ($tampil && $idKelas)
        @php($baris = $this->baris())
        @if ($baris->sum(fn ($s) => $s->hadir + $s->sakit + $s->izin + $s->alpa) === 0)
            <p>Tidak ada data pada periode itu.</p>
        @else
            <table style="width:100%; text-align:left">
                <tr><th>NIS</th><th>Nama</th><th>Hadir</th><th>Sakit</th><th>Izin</th><th>Alpa</th></tr>
                @foreach ($baris as $s)
                    <tr>
                        <td>{{ $s->nis }}</td><td>{{ $s->nama }}</td><td>{{ $s->hadir }}</td>
                        <td>{{ $s->sakit }}</td><td>{{ $s->izin }}</td><td>{{ $s->alpa }}</td>
                    </tr>
                @endforeach
            </table>
        @endif
    @endif
</x-filament-panels::page>
```

**Berkas: `app/Filament/Guru/Pages/Rekapitulasi.php`**

```php
<?php

namespace App\Filament\Guru\Pages;

class Rekapitulasi extends \App\Filament\Operator\Pages\Rekapitulasi {}
```

### Beranda Operator dan Profil

Beranda menampilkan tiga angka sesuai mockup.

**Berkas: `app/Filament/Operator/Widgets/RingkasanHariIni.php`**

```php
<?php

namespace App\Filament\Operator\Widgets;

use App\Models\{Kehadiran, Siswa};
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RingkasanHariIni extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $siswa = Siswa::whereHas('akun', fn ($q) => $q->where('status', 'aktif'))->count();
        $hariIni = Kehadiran::where('tanggal', today()->toDateString());

        return [
            Stat::make('Jumlah siswa', $siswa),
            Stat::make('Hadir hari ini', (clone $hariIni)->where('status', 'hadir')->count()),
            Stat::make('Belum absen', $siswa - $hariIni->count()),
        ];
    }
}
```

Isi profil web ditulis sekali untuk Operator dan Guru (UC-13). Siswa melihat profilnya di aplikasi HP.

**Berkas: `resources/views/isi-profil.blade.php`**

```blade
@php($akun = auth()->user())
<p>Nama: <strong>{{ $akun->getFilamentName() }}</strong></p>
<p>NIP atau NIS: {{ $akun->guru?->nip ?? $akun->siswa?->nis ?? '-' }}</p>
<p>Peran: {{ ucfirst($akun->peran) }}</p>
<p>Kelas: {{ $akun->siswa?->kelas?->nama_kelas ?? $akun->guru?->kelasWali->pluck('nama_kelas')->join(', ') ?: '-' }}</p>
```

**Berkas: `app/Filament/Operator/Pages/Profil.php`**

```php
<?php

namespace App\Filament\Operator\Pages;

use Filament\Pages\Page;

class Profil extends Page
{
    protected static ?string $title = 'Profil';
    protected string $view = 'filament.profil';
}
```

**Berkas: `resources/views/filament/profil.blade.php`**

```blade
<x-filament-panels::page>
    @include('isi-profil')
</x-filament-panels::page>
```

**Berkas: `app/Filament/Guru/Pages/Profil.php`**

```php
<?php

namespace App\Filament\Guru\Pages;

class Profil extends \App\Filament\Operator\Pages\Profil {}
```

Halaman Siswa tidak dibuat di web karena sudah ada di aplikasi Flutter (Tahap 3c). Filament memakai gaya bawaan, jadi contoh di atas memakai `style` langsung. Tahap 5 lulus bila ketiga belas use case bisa dicoba di web atau di HP.

## Tahap 6a: uji

Uji otomatis diutamakan untuk aturan yang berbahaya bila salah: pindaian ganda, persetujuan, hak akses, dan pesan gagal. Hapus dulu `tests/Feature/ExampleTest.php` karena halaman `/` sekarang mengalihkan. `Queue::fake()` dan `Http::fake()` mencegah pesan sungguhan terkirim.

**Berkas: `tests/Feature/AbsensiTest.php`**

```php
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
```

```powershell
php artisan test
```

Uji otomatis bawaan memakai database sementara SQLite, yang tidak mengunci baris seperti MySQL. Uji pindaian bersamaan dengan dua HP di server.

Untuk BAB IV SRS, pakai format di aturan SRS dari dosen: uji black box dengan data valid dan tidak valid. Kolom Pengamatan **diisi hanya setelah diuji sungguhan**.

| Data Masukan | Yang Diharapkan | Pengamatan | Kesimpulan |
|---|---|---|---|
| UC-01: username dan password benar | Masuk ke menu sesuai peran | | [ ] diterima [ ] ditolak |
| UC-01: password salah atau akun nonaktif | "Username atau password salah." | | [ ] diterima [ ] ditolak |
| UC-04: data siswa lengkap | Tersimpan dan punya QR | | [ ] diterima [ ] ditolak |
| UC-04: NIS yang sudah ada | Ditolak | | [ ] diterima [ ] ditolak |
| UC-07: kartu asli, mode Datang | Nama tampil, jam tersimpan | | [ ] diterima [ ] ditolak |
| UC-07: kartu sama dipindai lagi, atau QR asing | Ditolak dengan pesan | | [ ] diterima [ ] ditolak |
| UC-08: pilih status lalu Simpan | Data berubah | | [ ] diterima [ ] ditolak |
| UC-08: Simpan tanpa status | "Status belum dipilih." | | [ ] diterima [ ] ditolak |
| UC-10: periode berisi data | Rekap tiap siswa tampil | | [ ] diterima [ ] ditolak |
| UC-10: periode kosong | "Tidak ada data pada periode itu." | | [ ] diterima [ ] ditolak |

Uji manual yang tidak tergantikan: kamera dan getar aplikasi di beberapa HP Android; kartu hasil cetak di bawah cahaya pagi; satu pesan WhatsApp asli ke nomor tim; internet putus saat memindai; dan guru mencoba membuka alamat milik operator.

## Tahap 6b: pasang di hosting

Hanya folder `public/` yang boleh terbuka ke internet, mode debug harus mati, dan folder `storage` serta `bootstrap/cache` harus bisa ditulisi ([panduan deploy Laravel](https://raw.githubusercontent.com/laravel/docs/13.x/deployment.md)). Sebelum membeli, pastikan hosting punya PHP 8.4 dengan `intl` dan `gd`, SSH, Composer, cron, dan SSL.

1. Di cPanel, pilih PHP 8.4 lewat [MultiPHP Manager](https://docs.cpanel.net/cpanel/software/multiphp-manager-for-cpanel/), buat database beserta penggunanya, dan nyalakan SSL.
2. Taruh kode di `/home/USER/plita` (bukan di `public_html`), lewat `git clone` atau unggah zip lalu hapus zipnya.
3. Arahkan *document root* subdomain ke `/home/USER/plita/public`. Bila tidak bisa, salin isi `public` (termasuk `.htaccess`) ke `public_html` dan ubah jalur `../` di `index.php` menjadi `../plita/`; cara ini mengharuskan folder `build`, `css`, `js`, dan `fonts` disalin ulang tiap pembaruan.
4. Di laptop jalankan `npm run build`, lalu unggah folder `public/build` (folder ini tidak ikut Git, dan hosting murah sering tidak punya Node). Jangan unggah `public/hot`.
5. Buat `.env` di server.

**Berkas: `/home/USER/plita/.env`**

```ini
APP_NAME=PLITA
APP_ENV=production
APP_DEBUG=false
APP_URL=https://DOMAIN
APP_LOCALE=id
APP_KEY=
DB_CONNECTION=mariadb
DB_HOST=localhost
DB_DATABASE=cpuser_plita
DB_USERNAME=cpuser_plita
DB_PASSWORD=
SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
WA_DRIVER=log
WA_WEBHOOK_KEY=
PLITA_JAM_PULANG=10:00
# tambahkan WABLAS_* atau FONNTE_TOKEN saat sudah siap
```

Pakai `DB_CONNECTION=mysql` bila server ternyata MySQL.

6. Pemasangan pertama lewat SSH:

```bash
cd ~/plita
composer install --no-dev --optimize-autoloader
php artisan key:generate          # HANYA pertama kali; cadangkan APP_KEY
php artisan migrate --force       # tanpa --seed
php artisan optimize
php artisan filament:optimize
php artisan tinker
```

Di dalam tinker, buat operator pertama dengan password kuat buatan sendiri:

```php
App\Models\Akun::create(['username' => 'operator', 'password' => 'GANTI_SANDI_KUAT', 'peran' => 'operator']);
```

7. Pasang satu cron di cPanel untuk penjadwal ([penjadwal Laravel](https://raw.githubusercontent.com/laravel/docs/13.x/scheduling.md)). Jalur PHP berbeda antarhosting, jadi cek dulu dengan `which php` dan `php -v`.

```
* * * * * cd /home/USER/plita && /opt/cpanel/ea-php84/root/usr/bin/php artisan schedule:run >> /dev/null 2>&1
```

Bila hosting hanya mengizinkan cron tiap 5 menit, ganti bintang pertama dengan `*/5`. Paket yang lebih murah bisa lebih lambat lagi, sehingga kirim ulang ikut tertunda (lihat laporan sebelumnya). Tidak perlu pekerja antrean, karena PLITA memakai `deferred` dan tidak memakai impor/ekspor Filament. Pastikan di server bahwa layar guru memang tidak menunggu WhatsApp; hal ini bergantung pada pengaturan PHP hosting.

8. Cadangkan database tiap malam. Simpan password di berkas khusus, bukan di perintah ([panduan mysqldump](https://dev.mysql.com/doc/refman/8.4/en/mysqldump.html)).

**Berkas: `~/.my.cnf`** (lalu `chmod 600 ~/.my.cnf`)

```ini
[client]
user=cpuser_plita
password=ISI_PASSWORD
```

**Berkas: `~/backup-plita.sh`**

```bash
#!/bin/bash
set -euo pipefail
umask 077
DIR="$HOME/backups"
mkdir -p "$DIR"
FILE="$DIR/plita-$(date +%F).sql.gz"
mysqldump --defaults-extra-file="$HOME/.my.cnf" --single-transaction --no-tablespaces cpuser_plita | gzip > "$FILE.tmp"
mv "$FILE.tmp" "$FILE"
find "$DIR" -name 'plita-*.sql.gz' -mtime +14 -delete
```

```
30 1 * * * /bin/bash $HOME/backup-plita.sh
```

Di MariaDB alatnya bisa bernama `mariadb-dump`. Unduh salinan ke tempat lain secara berkala dan coba pulihkan ke database percobaan.

9. Pembaruan berikutnya: cadangkan dulu, lalu

```bash
php artisan down
git pull
composer install --no-dev --optimize-autoloader
# unggah public/build yang baru
php artisan migrate --force
php artisan optimize
php artisan filament:optimize
php artisan up
```

### Buat berkas APK

Setelah server di hosting jalan dengan HTTPS, buat berkas pemasang aplikasi:

```powershell
flutter build apk --release --dart-define=API_URL=https://DOMAIN/api
```

Hasilnya di `build/app/outputs/flutter-apk/app-release.apk`. Pasang di HP guru untuk uji coba. APK ini masih ditandatangani kunci percobaan; untuk dibagikan resmi atau masuk Play Store, buat kunci sendiri mengikuti [panduan rilis Android](https://docs.flutter.dev/deployment/android) dan jangan simpan kunci itu di GitHub. Aturan verifikasi pengembang Android ada di laporan sebelumnya. Versi iPhone memerlukan komputer Mac.

### Bila macet

| Gejala | Periksa |
|---|---|
| Galat 500 | Baca `storage/logs/laravel.log`; cek versi PHP, jalur, izin folder |
| 403 setelah login | Nilai `peran` dan `status` akun; ID panel harus `operator` dan `guru` |
| Menu tidak muncul | Jalur `discover...` di panel provider; jalankan `php artisan optimize:clear` |
| Perubahan `.env` tidak berpengaruh | `php artisan optimize:clear` |
| Kamera HP tidak menyala | Izin kamera di pengaturan HP; izin `CAMERA` di AndroidManifest |
| Aplikasi tidak bisa terhubung | Nilai `API_URL`; satu Wi-Fi; izin `INTERNET`; firewall laptop |
| Jalan di laptop, galat di server | Huruf besar-kecil nama berkas (Linux membedakannya) |
| Gambar QR gagal | Ekstensi `gd` aktif |

## Yang berbeda dari dokumen rancangan dan SRS

Perbarui `rancangan/sumber/buat_kerangka.py`, class diagram, dan SRS sesuai tabel ini, atau ubah kodenya bila tim tidak setuju.

| Hal | Di dokumen | Di panduan ini |
|---|---|---|
| Hak akses (Kerangka bagian 2) | spatie/laravel-permission | Tidak dipakai; cukup `akun.peran` dan ID panel |
| Kolom `notifikasi` (database, class diagram) | 6 atribut | Ditambah `id_pesan`, `percobaan`, `galat`, `dibuat_pada` |
| `waktu_kirim` (class diagram) | `time` | `datetime` |
| `status_kirim` | "terkirim atau gagal" | `menunggu`, `diproses`, `antre`, `terkirim`, `gagal` |
| `akun.status`, `nip` | Nilai tidak disebut | `aktif`/`nonaktif`; `nip` boleh kosong |
| Alamat webhook | `/webhook/whatsapp` | `/webhook/whatsapp/{kunci}` |
| Database | "MariaDB atau MySQL" | MySQL di laptop (bawaan Laragon), MariaDB di hosting; uji migration di server sejak awal |
| Folder server (Kerangka bagian 6) | Models, Filament, Controllers, Services | Ditambah `app/Jobs`, `app/Http/Middleware`, `app/Providers/Filament`, `config/plita.php` |
| Operasi class diagram | Melekat pada kelas | Tersebar: `catatDatang/catatPulang` di AbsensiService, `buatKode` di QrService, `kirim` di WhatsAppService, tambah/ubah/hapus oleh Filament |
| Menu Profil | Kerangka hanya mencantumkannya untuk Siswa | Ada untuk ketiga peran, sesuai SRS UC-13 dan mockup |
| Aplikasi HP | SRS dan proposal menyebut web saja | Guru dan Siswa memakai aplikasi Flutter; perbarui SRS |
| Pesan gagal UC-07 | Dua pesan | Ditambah "belum tercatat datang" dan "belum jam pulang" |
| Hasil UC-07 dan activity diagram | Orang tua selalu menerima pesan | Hanya bila `setuju_wa` dan ada nomor, sesuai alur Kerangka |
| Cetak QR | "Mencetak kartu" | Unduh PDF lalu cetak; ada tambahan tombol "Ganti QR" |
| Mockup Beranda Operator | Ada daftar absensi terbaru | Belum dibuat; hanya tiga angka |
| Menu Utama Siswa | Ringkasan hari ini dan tombol | Langsung ke QR dengan menu bawah |
| Mockup dan sequence diagram | Digambar untuk web | Layar scan dan siswa sekarang di aplikasi HP |

Tiga hal yang masih "perlu diputuskan" di Kerangka diberi jawaban sementara: **alpa diisi guru secara manual** (rekap hanya menghitung alpa yang sudah diisi), **semua guru boleh memindai semua siswa** tetapi koreksi dan rekap hanya kelasnya, dan **gateway bisa ditukar** lewat `WA_DRIVER`. Minta persetujuan sekolah untuk ketiganya, juga untuk jam pulang paling awal (kelas bawah mungkin pulang lebih cepat). Riwayat kelas per tahun ajaran belum ada, sehingga memindahkan siswa ke kelas baru ikut memindahkan rekap lamanya. Menu pengajuan izin, pengumuman, log WhatsApp, dan pengaturan sengaja tidak dibuat karena belum disepakati. Tanyakan ke dosen apakah web boleh memakai Laravel atau harus ikut Flutter.

## Penutup

Kerjakan panduan ini sebagai percobaan berurutan, bukan salin-tempel sekaligus. Tiga bukti kecil sebaiknya sudah ada sebelum menulis fitur lain: tiga peran bisa login, satu kartu cetak terbaca oleh aplikasi Flutter di HP asli, dan satu pesan sampai ke nomor tim. Ketiganya menyentuh bagian yang paling bergantung pada hal di luar kode (perilaku Filament, hosting, dan gateway). Setiap kali ada kode yang harus diubah agar jalan, perbarui juga panduan ini dan catat bedanya, sehingga BAB III SRS (tangkapan layar dan cara pakai) bisa ditulis dari aplikasi yang benar-benar berjalan.
