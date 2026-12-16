# Tugas Kania: bagian Guru di aplikasi HP

Branch: `kania`
Folder milikmu: `mobile/lib/screens/guru/` (kecuali `scan_screen.dart`),
`web/app/Http/Controllers/Api/KehadiranController.php`, `web/tests/Feature/KehadiranTest.php`,
serta berkas logo `web/public/logo.png` dan `mobile/assets/logo.png`.

Contoh kode ada di `docs/PANDUAN-PEMBANGUNAN.md`, Tahap 3b dan 3c.
K1 menunggu tugas A3 Apliy, layar HP menunggu A4.

## Urutan tugas

- [ ] **K1. API kehadiran** (Tahap 3b): daftar kehadiran hari ini dan ubah status.
      Selesai bila guru hanya bisa mengubah siswa kelasnya.
- [ ] **K2. Beranda Guru**: menu bawah Scan, Hari ini, Profil. Scan dibuat Apliy (A6) dan Profil dibuat
      Lingga (L4); sebelum ada, tampilkan layar kosong dulu.
- [ ] **K3. Kehadiran hari ini** (UC-08, UC-09): daftar kelas dan ubah status.
      Selesai bila status yang diubah tersimpan.
- [ ] **K4. Rapikan tampilan** seluruh layar Guru sesuai warna dan desain Figma, tanpa menambah menu.
- [ ] **K5. Logo PLITA.** Buat logonya (boleh di Figma), lalu ekspor menjadi **PNG persegi 1024 x 1024
      dengan latar transparan**, warna utama merah `#BB080B`. Logo harus tetap jelas saat kecil (30 px).
      Simpan berkas yang sama di dua tempat, dengan nama persis `logo.png`:
      - `web/public/logo.png` untuk web
      - `mobile/assets/logo.png` untuk aplikasi HP

      Tempatnya sudah disiapkan; tidak perlu mengubah kode. Logo otomatis muncul di:
      halaman masuk web, bilah samping panel, ikon tab browser, halaman masuk aplikasi, dan bilah atas
      aplikasi. Selama berkasnya belum ada, tampilan memakai tanda lama.
      Selesai bila logo terlihat rapi di kelima tempat itu (jalankan ulang `flutter run` setelah menaruh logo).
- [ ] **K6. Uji bagian Guru.**
      - Otomatis: buat `web/tests/Feature/KehadiranTest.php`. Minimal: guru hanya melihat siswa kelasnya
        di `GET /api/kehadiran/hari-ini`, guru tidak bisa mengubah siswa kelas lain (403), status dan
        keterangan yang diubah tersimpan, siswa dan operator ditolak. Contoh cara menulis tes ada di
        `web/tests/Feature/RiwayatTest.php`. Jalankan `php artisan test`.
      - Di HP asli: masuk sebagai guru, buka Hari ini, cari nama, pakai saringan, ubah status dengan
        keterangan, lalu pastikan perubahannya terlihat di web (menu Data Kehadiran).
      Selesai bila semua tes lulus dan semua langkah di HP berhasil.
