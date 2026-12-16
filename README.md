<div align="center">

# PLITA

### Pemantauan Siswa Terpadu

Absensi siswa sekolah dasar dengan **scan QR** dan **notifikasi WhatsApp** ke orang tua.<br>
Dikembangkan untuk SDN 3 Ciherang.

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Filament](https://img.shields.io/badge/Filament-5-FDAE4B?style=for-the-badge&logo=filament&logoColor=black)
![Flutter](https://img.shields.io/badge/Flutter-3-02569B?style=for-the-badge&logo=flutter&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL%20%2F%20MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Status](https://img.shields.io/badge/status-dalam%20pengembangan-BB080B?style=for-the-badge)

[Fitur](#-fitur) · [Arsitektur](#-arsitektur) · [Mulai](#-mulai-cepat) · [Alur kerja](#-alur-kerja-git) · [Tim](#-tim) · [Dokumen](#-dokumen)

</div>

---

## 📌 Tentang proyek

Absensi manual membuat orang tua tidak tahu apakah anaknya sudah sampai di sekolah, dan rekap bulanan
memakan waktu. Dengan PLITA, setiap siswa memakai kartu QR di lanyard. Guru memindainya saat datang dan
pulang, kehadiran langsung tersimpan, dan orang tua yang sudah setuju menerima pesan WhatsApp.

Proyek ini dikerjakan untuk mata kuliah **Pemrograman Multiplatform**.

## ✨ Fitur

| 🧑‍💼 Operator (web) | 👩‍🏫 Guru (HP dan web) | 🧒 Siswa (HP) |
|---|---|---|
| Kelola akun, guru, siswa, kelas | Scan QR datang dan pulang | QR pribadi |
| Cetak kartu QR | Ubah status kehadiran | Riwayat kehadiran |
| Pemantauan seluruh sekolah | Pemantauan kelas | Profil |
| Rekapitulasi absensi | Rekapitulasi kelas | |

Daftar lengkap 13 use case dan batasannya ada di [docs/ACUAN.md](docs/ACUAN.md).

## 🏗 Arsitektur

```mermaid
flowchart LR
    O["🧑‍💼 Operator<br/>browser"] --> W
    G["👩‍🏫 Guru<br/>aplikasi Flutter"] --> A
    S["🧒 Siswa<br/>aplikasi Flutter"] --> A
    subgraph Server["Server Laravel"]
        W["Web Filament"] --> L["Aturan absensi"]
        A["REST API + Sanctum"] --> L
    end
    L --> D[("MySQL / MariaDB")]
    L --> WA["Gateway WhatsApp"] --> P["📱 Orang tua"]
```

| Lapisan | Teknologi |
|---|---|
| Aplikasi multiplatform | Flutter (Dart): Android, iOS, web, Windows, macOS, Linux |
| Server dan API | PHP 8.3+, Laravel 13, Sanctum |
| Web admin | Filament 5 |
| Database | MySQL (lokal), MariaDB (hosting) |
| Kartu QR | `chillerlan/php-qrcode`, `laravel-dompdf` |
| Notifikasi | Gateway WhatsApp (Wablas atau Fonnte) |

```text
plita-smartpresence/
├── web/          Server, API, dan web admin (Laravel)
├── mobile/       Aplikasi Guru dan Siswa (Flutter, multiplatform)
├── docs/         Acuan, panduan, dan daftar tugas
└── CLAUDE.md     Aturan untuk asisten AI
```

## 🚦 Status pengembangan

| Bagian | Status |
|---|---|
| Struktur proyek web dan mobile | ✅ Selesai |
| Database, model, data contoh | ✅ Selesai |
| Login web dan API | ✅ Versi awal |
| Web admin dan layar aplikasi | ✅ Versi awal |
| Kartu QR | ✅ Versi awal |
| Scan QR lewat kamera | 🧪 Perlu dicoba di HP asli |
| Notifikasi WhatsApp | 🧪 Masih tiruan (belum terkirim) |
| Hosting dan APK | ⏳ Belum |

Rincian per orang ada di [docs/tugas](docs/tugas).

## 🚀 Mulai cepat

> **Anggota tim:** setelah clone, buka folder di Claude Code atau asisten AI di VS Code lalu ketik
> **"Halo, saya Kania, mau mengerjakan tugas"** (ganti namamu). Asisten akan pindah ke branch-mu dan
> menunjukkan tugas berikutnya.

### Prasyarat

| Untuk | Pasang |
|---|---|
| Semua anggota | [Git](https://git-scm.com/download/win), VS Code |
| Server dan web | [Laragon](https://laragon.org/download) (PHP 8.3 atau 8.4 dengan `intl`, `gd`, `zip`), Node.js |
| Aplikasi HP | [Flutter](https://docs.flutter.dev/get-started/install), Android Studio |

Yang mengerjakan aplikasi HP juga perlu Laragon, karena aplikasi mengambil data dari server di laptop.

### 1. Clone

Terima dulu undangan di [notifikasi GitHub](https://github.com/notifications), lalu:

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

### 2. Jalankan server

Buka Laragon dan klik **Start All** supaya MySQL menyala. Database `plita` tidak perlu dibuat sendiri.

```powershell
cd web
```

```powershell
composer siapkan
```

Perintah itu memasang paket, membuat `.env`, membuat database `plita` beserta tabelnya, lalu mengisi data
contoh. Aman dijalankan lagi: data yang sudah ada tidak dihapus. Jalankan lagi setiap habis `git pull`
supaya tabel baru ikut dibuat.

```powershell
php artisan serve
```

Buka http://127.0.0.1:8000. Data contoh berisi akun `operator`, `guru1` sampai `guru6`, dan siswa `1001`
sampai `1060`. Password untuk uji lokal ada di `web/database/seeders/DatabaseSeeder.php`.

Mau mengosongkan database dan mengisi ulang data contoh dari awal? Jalankan `composer ulang-data`.
Ini menghapus semua isi database `plita` di laptopmu.

| Galat | Penyebab |
|---|---|
| `No connection could be made` atau `actively refused` | MySQL belum menyala: klik **Start All** di Laragon |
| `requires ext-zip` atau `ext-intl` | Ekstensi PHP belum dinyalakan: **Menu > PHP > Extensions** di Laragon |

### 3. Jalankan aplikasi HP

Buka terminal baru di folder proyek:

```powershell
cd mobile
```

```powershell
flutter pub get
```

Emulator atau HP Android:

```powershell
flutter run
```

Web (Chrome):

```powershell
flutter run -d chrome
```

Windows (perlu Visual Studio dengan "Desktop development with C++"):

```powershell
flutter run -d windows
```

iOS dan macOS hanya bisa dibangun dari Mac.

## 🌿 Alur kerja Git

```mermaid
flowchart LR
    M["main"] -->|git pull origin main| B["branch sendiri"]
    B -->|commit dan push| R["Pull Request"]
    R -->|diperiksa ketua| M
```

**Sebelum mulai bekerja:**

```powershell
git switch kania
```

```powershell
git pull origin main
```

**Setelah satu tugas selesai:**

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

Lalu buat Pull Request di `https://github.com/aplyyy/plita-smartpresence/compare/main...kania`.

### Aturan tim

- 🚫 Jangan push langsung ke `main`, dan jangan pakai `--force`.
- 📁 Hanya ubah folder bagianmu.
- 🔒 Jangan commit `.env`, password, token, atau data siswa asli.
- 📋 Fitur mengikuti [docs/ACUAN.md](docs/ACUAN.md), tidak ditambah.
- ✅ Sebelum commit: `php artisan test` (web) atau `flutter analyze` (mobile).

<details>
<summary><b>🛠 Kalau macet</b></summary>

| Masalah | Coba |
|---|---|
| `Permission denied` saat push | Pastikan sudah menerima undangan dan login dengan akun GitHub-mu |
| Konflik saat `git pull origin main` | Jangan dipaksa, hubungi ketua atau minta bantuan asisten AI |
| `composer install` gagal soal `ext-zip` atau `ext-intl` | Aktifkan di Laragon: Menu > PHP > Extensions |
| `Unknown database 'plita'` | Buat dulu database `plita` lewat tombol Database di Laragon |

</details>

## 👥 Tim

| Anggota | GitHub | Branch | Tanggung jawab | Tugas |
|---|---|---|---|---|
| **Apliy** (ketua) | [@aplyyy](https://github.com/aplyyy) | `apliy` | Inti: database, login, API, scan, kartu QR, WhatsApp, hosting | [lihat](docs/tugas/apliy.md) |
| **Kania** | [@kaniasalsa23-beep](https://github.com/kaniasalsa23-beep) | `kania` | Guru di aplikasi HP: kehadiran, beranda, API-nya | [lihat](docs/tugas/kania.md) |
| **Dikta** | [@diktanuranikirana516-dev](https://github.com/diktanuranikirana516-dev) | `dikta` | Web: data, pemantauan, rekap | [lihat](docs/tugas/dikta.md) |
| **Lingga** | [@twelight03](https://github.com/twelight03) | `lingga` | Siswa di aplikasi HP: QR, riwayat, profil, API-nya | [lihat](docs/tugas/lingga.md) |

Urutan awal: database (A1) membuka jalan untuk Dikta; API login (A3) dan pondasi aplikasi HP (A4) membuka
jalan untuk Kania dan Lingga. Tugas saat ini hanya pengembangan aplikasi; dokumen dibagi terpisah nanti.

## 📚 Dokumen

| Dokumen | Isi |
|---|---|
| [Acuan](docs/ACUAN.md) | Fitur, aturan absen, database, kontrak API |
| [Panduan pembangunan](docs/PANDUAN-PEMBANGUNAN.md) | Contoh kode per tahap |
| [Kerangka sistem](docs/KERANGKA-SISTEM-PLITA.pdf) | Arsitektur dan alur |
| [SRS bagian 2.5](docs/SRS-PLITA-2.5.docx) | Use case, diagram, mockup (dibuat sebelum ada aplikasi Flutter) |

---

<div align="center">

**Universitas Kuningan** · 2026

</div>
