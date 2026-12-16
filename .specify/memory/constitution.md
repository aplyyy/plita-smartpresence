# Konstitusi PLITA

PLITA (Pemantauan Siswa Terpadu) adalah absensi siswa SDN 3 Ciherang dengan scan QR dan
pesan WhatsApp ke orang tua. Proyek tugas mata kuliah Pemrograman Multiplatform, dikerjakan
4 orang. Aturan ini diambil dari `CLAUDE.md` dan `docs/ACUAN.md`. Bila ada yang berbeda,
`docs/ACUAN.md` yang menang.

## Prinsip Utama

### I. Fitur hanya 13 use case di acuan
Fitur, menu, status, dan tabel hanya yang ada di `docs/ACUAN.md` (UC-01 sampai UC-13).
Permintaan di luar itu ditolak sampai tim sepakat dan Apliy menuliskannya lebih dulu di
`docs/ACUAN.md`. Spesifikasi (`/speckit-specify`) tidak boleh menambah fitur baru.

### II. Teknologi tetap
Laravel 13, Filament 5, Sanctum, MySQL/MariaDB, dan Flutter. Mengganti atau menambah paket
besar butuh kesepakatan tim. Aplikasi HP harus Flutter dan jalan di banyak platform.

### III. Nama harus persis acuan
Nama tabel, kolom, dan alamat API sama persis dengan `docs/ACUAN.md`.

### IV. Bagian milik orang lain tidak diubah
Hanya ubah folder milik orang yang sedang mengerjakan (lihat `docs/tugas/<nama>.md`).
Butuh perubahan di bagian orang lain: tulis permintaannya, jangan diubah sendiri.

### V. Data palsu dan rahasia aman
Dilarang commit `.env`, password, token, berkas database, atau data siswa asli. Gunakan data
palsu. Pesan WhatsApp hanya untuk orang tua yang sudah setuju.

### VI. Dicoba sebelum dicentang
Tugas baru dicentang setelah benar-benar dicoba. Sebelum commit: bagian `web/` jalankan
`php artisan test`, bagian `mobile/` jalankan `flutter analyze`. Pastikan `.env`, `vendor/`,
`node_modules/`, dan `build/` tidak ikut.

## Batasan Git

- Dilarang `git push` ke `main`, dilarang `git push --force`, dilarang menghapus branch.
- Setiap orang bekerja di branch miliknya (`apliy`, `kania`, `dikta`, `lingga`) dan
  memasukkan perubahan lewat Pull Request.
- Pembuatan branch otomatis oleh ekstensi `git` Spec Kit tidak dipakai, supaya tidak
  bentrok dengan branch per orang.

## Cara Kerja

- Satu tugas dalam satu waktu, dijelaskan singkat supaya yang mengerjakan paham.
- Jawaban dan dokumen memakai bahasa Indonesia yang sederhana.
- Tugas saat ini hanya pengembangan aplikasi. SRS, laporan, dan buku panduan dikerjakan
  setelah ketua membaginya.

## Tata Kelola

Konstitusi ini mengikuti `CLAUDE.md` dan `docs/ACUAN.md`. Perubahan aturan diputuskan tim dan
dicatat oleh Apliy sebagai ketua. Setiap Pull Request memeriksa kepatuhan pada aturan di atas.

**Versi**: 1.0.0 | **Disahkan**: 2026-12-10 | **Terakhir diubah**: 2026-12-10
