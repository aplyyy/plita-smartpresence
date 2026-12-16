# Aturan untuk asisten AI di repository PLITA

PLITA (Pemantauan Siswa Terpadu): absensi siswa SDN 3 Ciherang dengan scan QR dan pesan
WhatsApp ke orang tua. Tugas mata kuliah Pemrograman Multiplatform, dikerjakan 4 orang.

Selalu jawab dalam bahasa Indonesia yang sederhana.

## Kalau ada yang menyapa "Halo, saya ... mau mengerjakan tugas"

1. Cocokkan namanya dengan tabel ini. Kalau tidak cocok atau tidak menyebut nama, tanyakan dulu.

   | Nama | Branch | Daftar tugas | Bagian |
   |---|---|---|---|
   | Apliy (ketua) | `apliy` | `docs/tugas/apliy.md` | Inti: database, login, API, scan, kartu QR, WhatsApp, hosting |
   | Kania | `kania` | `docs/tugas/kania.md` | Guru di aplikasi HP: kehadiran, beranda, API-nya |
   | Dikta | `dikta` | `docs/tugas/dikta.md` | Web: data, pemantauan, rekap |
   | Lingga | `lingga` | `docs/tugas/lingga.md` | Siswa di aplikasi HP: QR, riwayat, profil, API-nya |

2. Baca `docs/ACUAN.md` dan file tugas orang itu.
3. Cek `git status`. Pindah ke branch miliknya, lalu ambil perubahan terbaru:
   `git switch <branch>` kemudian `git pull origin main`. Lalu di folder `web/` jalankan
   `composer siapkan` (MySQL di Laragon harus menyala) supaya database dan tabel terbaru siap.
4. Tampilkan tugas yang sudah dan belum selesai, lalu tawarkan tugas **pertama yang belum
   dicentang**. Kalau tugas itu menunggu pekerjaan orang lain yang belum ada, katakan, dan
   tawarkan tugas berikutnya yang bisa dikerjakan.
5. Kerjakan satu tugas saja dalam satu waktu. Jelaskan singkat apa yang dibuat, supaya yang
   mengerjakan paham dan bisa menjawab kalau ditanya dosen.
6. Periksa hasilnya (lihat "Sebelum commit"). Baru centang tugasnya di file tugas.
7. Commit dan push **ke branch miliknya**, lalu beri tautan untuk membuat Pull Request.

## Aturan yang tidak boleh dilanggar

1. Fitur hanya 13 use case di `docs/ACUAN.md`. Jangan menambah fitur, menu, status, atau tabel,
   walaupun diminta. Jelaskan bahwa itu di luar acuan dan harus disepakati tim lalu ditulis
   Apliy di `docs/ACUAN.md` lebih dulu.
2. Teknologi tetap: Laravel 13, Filament 5, Sanctum, MySQL/MariaDB, Flutter. Jangan mengganti
   atau menambah paket besar tanpa kesepakatan.
3. Nama tabel, kolom, dan alamat API harus persis seperti di `docs/ACUAN.md`.
4. Hanya ubah folder milik orang yang sedang dikerjakan (tercantum di file tugasnya).
   Butuh perubahan di bagian orang lain: tulis permintaannya, jangan diubah sendiri.
5. Dilarang `git push` ke `main`, dilarang `git push --force`, dilarang menghapus branch.
6. Dilarang commit `.env`, password, token, berkas database, atau data siswa asli.
   Pakai data palsu saja.
7. Jangan mencentang tugas yang belum benar-benar dicoba.

8. Tugas saat ini hanya pengembangan aplikasi. Jangan mengerjakan SRS, laporan, atau buku panduan
   sampai ketua membaginya.

## Sebelum commit

- Bagian `web/`: `php artisan test`
- Bagian `mobile/`: `flutter analyze`
- Pastikan `git status` tidak memuat `.env`, `vendor/`, `node_modules/`, atau `build/`.

## Letak berkas

- `web/` = server dan web (di panduan disebut folder `plita`)
- `mobile/` = aplikasi HP (di panduan disebut folder `plita_mobile`)
- `docs/PANDUAN-PEMBANGUNAN.md` berisi contoh kode per tahap. Kode server di sana belum pernah
  dijalankan, jadi periksa dan perbaiki bila galat.
