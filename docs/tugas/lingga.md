# Tugas Lingga: bagian Siswa di aplikasi HP

Branch: `lingga`
Folder milikmu: `mobile/lib/screens/siswa/`, `mobile/lib/screens/profil_screen.dart`, dan
`web/app/Http/Controllers/Api/SiswaController.php`, `web/tests/Feature/RiwayatTest.php`,
`web/tests/Feature/SiswaQrTest.php`.

Contoh kode ada di `docs/PANDUAN-PEMBANGUNAN.md`, Tahap 3b dan 3c.
L1 menunggu tugas A3 Apliy, layar HP menunggu A4.

## Urutan tugas

- [x] **L1. API Siswa** (Tahap 3b): QR milik sendiri dan riwayat per bulan.
      Selesai bila siswa tidak bisa melihat data siswa lain.
- [x] **L2. Beranda Siswa dan layar QR Saya** (UC-11).
- [x] **L3. Riwayat Kehadiran** (UC-12).
- [x] **L4. Profil** (UC-13), dipakai juga oleh Guru.
- [x] **L5. Rapikan tampilan** seluruh layar Siswa sesuai warna dan desain Figma, tanpa menambah menu.
- [ ] **L6. Uji bagian Siswa.**
      - Otomatis: tes riwayat sudah ada di `web/tests/Feature/RiwayatTest.php`; pelajari lalu buat
        `web/tests/Feature/SiswaQrTest.php`. Minimal: siswa mendapat kode QR miliknya sendiri, guru dan
        operator ditolak, kode QR berubah setelah operator menekan Ganti QR. Jalankan `php artisan test`.
      - Di HP asli: masuk sebagai siswa, tunjukkan QR Saya ke HP guru lalu pastikan "Hari ini" berubah
        menjadi hadir, buka Riwayat dan ganti bulan, tarik layar untuk memuat ulang, lalu Keluar.
        Coba juga saat internet dimatikan: harus muncul pesan dan tombol Coba lagi.
      Selesai bila semua tes lulus dan semua langkah di HP berhasil.
