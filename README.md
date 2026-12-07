# PLITA: Pemantauan Siswa Terpadu

Absensi siswa SDN 3 Ciherang dengan scan QR dan pesan WhatsApp ke orang tua.
Tugas Pemrograman Multiplatform: server dan web (Laravel), aplikasi HP (Flutter).

## Cara paling cepat mulai

1. Clone repository (langkah di bawah).
2. Buka folder `plita-smartpresence` di Claude Code atau asisten AI di VS Code.
3. Ketik: **"Halo, saya Kania, mau mengerjakan tugas"** (ganti dengan namamu).

Asisten akan membaca `CLAUDE.md`, pindah ke branch-mu, dan menunjukkan tugasmu.

## Pembagian tugas

| Nama | Branch | Bagian | Tugas |
|---|---|---|---|
| Apliy (ketua) | `apliy` | Inti: database, login, API, scan, kartu QR, WhatsApp, hosting | [lihat](docs/tugas/apliy.md) |
| Kania | `kania` | Guru di aplikasi HP: kehadiran, beranda, API-nya | [lihat](docs/tugas/kania.md) |
| Dikta | `dikta` | Web: data, pemantauan, rekap | [lihat](docs/tugas/dikta.md) |
| Lingga | `lingga` | Siswa di aplikasi HP: QR, riwayat, profil, API-nya | [lihat](docs/tugas/lingga.md) |

Urutan awal: database (A1) membuka jalan untuk Dikta; API login (A3) dan pondasi aplikasi HP (A4) membuka jalan untuk Kania dan Lingga.

Tugas di sini hanya pengembangan aplikasi. Dokumen (SRS, laporan, buku panduan) dibagi terpisah nanti.

Akun GitHub: Kania `kaniasalsa23-beep`, Dikta `diktanuranikirana516-dev`, Lingga `twelight03`.

## Alat yang dipasang

- Semua: [Git](https://git-scm.com/download/win), VS Code
- Server dan web (Apliy, Dikta): [Laragon](https://laragon.org/download), PHP 8.3 atau 8.4 dengan ekstensi `intl`, `gd`, `zip`
- Aplikasi HP (Kania, Lingga): [Flutter](https://docs.flutter.dev/get-started/install), Android Studio
- Kania dan Lingga juga perlu server di laptop untuk mencoba aplikasi, jadi pasang Laragon juga

## Clone (sekali saja)

Terima dulu undangan di https://github.com/notifications atau email dari GitHub. Lalu:

```powershell
git clone https://github.com/aplyyy/plita-smartpresence.git
```

```powershell
cd plita-smartpresence
```

```powershell
git config user.name "NAMAMU"
```

```powershell
git config user.email "EMAIL_GITHUB_KAMU"
```

Pindah ke branch-mu (ganti `kania` dengan namamu):

```powershell
git switch kania
```

## Menyiapkan web

Nyalakan Laragon, buat database kosong bernama `plita`, lalu:

```powershell
cd web
```

```powershell
composer install
```

```powershell
copy .env.example .env
```

```powershell
php artisan key:generate
```

```powershell
php artisan migrate
```

```powershell
npm install
```

```powershell
npm run build
```

```powershell
php artisan serve
```

## Menyiapkan aplikasi HP

```powershell
cd mobile
```

```powershell
flutter pub get
```

```powershell
flutter run
```

## Kerja harian dan push ke branch masing-masing

Sebelum mulai, ambil perubahan terbaru dari `main`:

```powershell
git switch kania
```

```powershell
git pull origin main
```

Setelah selesai satu tugas:

```powershell
git status
```

```powershell
git add .
```

```powershell
git commit -m "K1: API kehadiran"
```

```powershell
git push origin kania
```

Lalu buka `https://github.com/aplyyy/plita-smartpresence/compare/main...kania`, tekan **Create pull request**.
Ketua memeriksa lalu menggabungkan ke `main`.

## Aturan tim

- Jangan push ke `main` langsung dan jangan pakai `--force`.
- Hanya ubah folder bagianmu.
- Jangan commit `.env`, password, token, atau data siswa asli.
- Fitur mengikuti [docs/ACUAN.md](docs/ACUAN.md), tidak ditambah.

## Kalau macet

| Masalah | Coba |
|---|---|
| `Permission denied` saat push | Pastikan sudah menerima undangan dan login dengan akun GitHub-mu |
| Konflik saat `git pull origin main` | Jangan dipaksa, hubungi ketua atau minta bantuan asisten AI |
| `composer install` gagal soal `ext-zip` atau `ext-intl` | Aktifkan di Laragon: Menu > PHP > Extensions |

## Dokumen

- [Acuan fitur, database, dan API](docs/ACUAN.md)
- [Panduan pembangunan](docs/PANDUAN-PEMBANGUNAN.md)
- [Kerangka sistem](docs/KERANGKA-SISTEM-PLITA.pdf)
- [SRS bagian 2.5](docs/SRS-PLITA-2.5.docx) (dibuat sebelum ada aplikasi Flutter)
