# Rencana Implementasi: Riwayat Kehadiran Siswa

**Folder fitur**: `specs/001-riwayat-kehadiran` | **Tanggal**: 2026-12-10 | **Spesifikasi**: [spec.md](spec.md)

**Catatan**: Fitur ini (UC-12) sudah ada di aplikasi. Rencana ini mencatat bagaimana ia dibuat
dan apa yang masih kurang, yaitu uji otomatis.

## Ringkasan

Siswa melihat kehadirannya per bulan di aplikasi HP. Server memberi daftar catatan lewat satu
alamat API yang dibatasi untuk siswa yang sedang login. Aplikasi menampilkannya sebagai daftar
dengan tombol ganti bulan.

## Konteks Teknis

**Bahasa/Versi**: PHP 8.3 (server), Dart (Flutter 3.47)

**Dependensi Utama**: Laravel 13, Sanctum (login HP), paket `http` di Flutter

**Penyimpanan**: MySQL, tabel `kehadiran` dan `siswa` (sesuai `docs/ACUAN.md`)

**Pengujian**: PHPUnit di `web/tests/Feature`, `flutter analyze` untuk `mobile/`

**Platform Target**: Android, iOS, web, dan desktop lewat Flutter (kamera hanya untuk scan, tidak dipakai di fitur ini)

**Jenis Proyek**: Aplikasi HP + API server

**Target Kinerja**: Daftar satu bulan tampil kurang dari 5 detik (SC-001)

**Batasan**: Hanya data milik siswa yang login; alamat API dan nama kolom tidak boleh diubah

**Skala**: Sekitar 209 siswa, paling banyak sekitar 23 catatan per siswa per bulan

## Pemeriksaan Konstitusi

| Prinsip | Hasil |
|---|---|
| I. Hanya 13 use case | Lulus: fitur ini UC-12 |
| II. Teknologi tetap | Lulus: tanpa paket baru |
| III. Nama persis acuan | Lulus: `GET /api/siswa/riwayat?bulan=YYYY-MM` dan kolom `tanggal, jam_datang, jam_pulang, status` |
| IV. Bagian orang lain | Lulus: siswa di `mobile/` (Lingga) dan API siswa; tes ditambahkan di `web/tests` |
| V. Data palsu | Lulus: tes memakai data buatan sendiri |
| VI. Dicoba sebelum dicentang | Perlu: belum ada tes otomatis untuk alamat ini (lihat tasks) |

Setelah desain: tetap lulus, tidak ada pelanggaran.

## Struktur Proyek

### Dokumentasi fitur

```text
specs/001-riwayat-kehadiran/
├── spec.md
├── plan.md
├── research.md
├── data-model.md
├── quickstart.md
├── contracts/riwayat-api.md
├── checklists/requirements.md
└── tasks.md
```

### Kode sumber (yang sudah ada dan yang akan ditambah)

```text
web/
├── app/Http/Controllers/Api/SiswaController.php   # riwayat(): sudah ada
├── routes/api.php                                  # GET /siswa/riwayat: sudah ada
├── app/Http/Middleware/CekPeran.php                # batasi untuk peran siswa: sudah ada
└── tests/Feature/RiwayatTest.php                   # BARU: uji fitur ini

mobile/
└── lib/screens/siswa/riwayat_screen.dart           # layar riwayat: sudah ada
```

**Keputusan Struktur**: Tidak ada folder baru selain berkas tes. Semua kode mengikuti letak yang
sudah ada di `CLAUDE.md`.

## Pelacakan Kompleksitas

Tidak ada pelanggaran konstitusi yang perlu dibenarkan.
