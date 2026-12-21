# Tugas Dikta: web Operator dan Guru

Branch: `dikta`
Folder milikmu: `web/app/Filament/` (kecuali `CetakQr.php`), `web/resources/views/filament/`,
`web/resources/views/isi-profil.blade.php`, `web/tests/Feature/WebPanelTest.php`.

Contoh kode ada di `docs/PANDUAN-PEMBANGUNAN.md`. Mulai setelah tugas A1 Apliy masuk ke `main`.

## Urutan tugas

- [x] **D1. Data Guru dan Kelas** (UC-03, UC-05, Tahap 2).
- [x] **D2. Data Siswa dan Akun** (UC-02, UC-04): nomor dan persetujuan orang tua.
      Selesai bila NIS atau username ganda ditolak.
- [x] **D3. Pemantauan dan Data Kehadiran** (UC-08, UC-09, Tahap 5).
- [x] **D4. Rekapitulasi** (UC-10): guru hanya melihat kelasnya.
- [x] **D5. Beranda dan Profil** (UC-13).
- [x] **D6. Uji web Operator dan Guru.**
      - Otomatis: buat `web/tests/Feature/WebPanelTest.php`. Minimal: NIS ganda dan username ganda
        ditolak saat menambah data, guru hanya bisa membuka rekapitulasi kelasnya (kelas lain ditolak),
        guru tidak bisa membuka panel `/operator`, operator dan guru bisa membuka setiap halaman menunya.
        Contoh cara menulis tes ada di `web/tests/Feature/PerbaikanBugTest.php`. Jalankan `php artisan test`.
      - Di browser: masuk sebagai operator lalu sebagai guru, buka setiap menu, tambah dan ubah satu data
        palsu, coba cari dan saring, lalu buka juga dari browser HP (layar sempit).
      Selesai bila semua tes lulus dan tidak ada halaman yang galat atau berantakan.
