# Tugas Apliy (ketua): bagian inti sistem

Branch: `apliy`
Folder milikmu:
- `web/` kecuali folder milik Dikta (`web/app/Filament/` selain `CetakQr.php`, dan `web/resources/views/filament/`).
  Termasuk `web/app/Providers/Filament/`, `web/app/Filament/Operator/Pages/CetakQr.php`,
  `web/resources/views/pdf/`, `web/resources/views/kartu-contoh.blade.php`.
- `mobile/` bagian inti: `lib/core/`, `lib/services/`, `lib/models/`, `lib/main.dart`, `lib/screens/login/`,
  `lib/screens/guru/scan_screen.dart`, folder `android/`, `pubspec.yaml`.
- Kecuali berkas logo `web/public/logo.png` dan `mobile/assets/logo.png` (Kania), serta berkas tes milik
  anggota lain di `web/tests/Feature/` (lihat daftar tugas masing-masing).
- Kecuali `Api/KehadiranController.php` (Kania) dan `Api/SiswaController.php` (Lingga).

Contoh kode ada di `docs/PANDUAN-PEMBANGUNAN.md`.

## Urutan tugas

- [x] **A1. Database** (Tahap 1b): config, migration enam tabel, enam model, `QrService`, data contoh.
      Selesai bila `php artisan migrate:fresh --seed` berhasil. **Gabungkan ke main secepatnya**, Dikta menunggu ini.
- [ ] **A2. Login web** (Tahap 1c): `/login`, penjaga peran, pengaturan dua panel.
      Selesai bila operator dan guru masuk ke menunya.
- [ ] **A3. API login dan profil** (Tahap 3b), tulis juga seluruh `routes/api.php` dan buat berkas kosong
      `KehadiranController` dan `Api/SiswaController`. **Gabungkan ke main secepatnya**, Kania dan Lingga menunggu ini.
- [ ] **A4. Pondasi aplikasi HP dan login** (Tahap 3c): `core`, `models`, `services/api.dart`, `main.dart`, izin Android.
      Buat juga berkas sementara `beranda_guru.dart` dan `beranda_siswa.dart` yang nanti diisi Kania dan Lingga.
      **Gabungkan ke main secepatnya**, Kania dan Lingga menunggu ini.
- [ ] **A5. API scan** (Tahap 3): `AbsensiService` dan `Api/ScanController`.
- [x] **A6. Layar Scan di HP** (UC-07). Selesai bila kartu terbaca di HP asli dan hadir tersimpan.
- [ ] **A7. Cetak kartu QR** (UC-06, Tahap 3): PDF per siswa dan per kelas, tombol Ganti QR.
      Cetak satu lembar contoh dan coba pindai.
- [ ] **A8. WhatsApp** (Tahap 4): mulai dengan `WA_DRIVER=log`, baru nomor asli.
- [ ] **A9. Uji otomatis bagian inti** (Tahap 6a): login web dan API, scan datang dan pulang, kartu QR,
      WhatsApp. Tes bagian lain dibuat pemiliknya: Kania (K6), Dikta (D6), Lingga (L6).
- [ ] **A10. Pasang di hosting dan buat APK** (Tahap 6b).
- [ ] **A11. Uji bersama** setelah A10, dengan seluruh anggota dan data palsu di server hosting:
      operator membuat kelas dan siswa, mencetak kartu, guru memindai datang dan pulang di HP asli,
      orang tua (nomor anggota tim) menerima WhatsApp, siswa melihat riwayatnya, guru dan operator
      membuka rekapitulasi. Catat setiap masalah dan siapa yang memperbaikinya.

## Tugas sebagai ketua

- Memeriksa dan menggabungkan Pull Request ke `main`. Sebelum menggabungkan, jalankan
  `php artisan test` dan `flutter analyze`; tolak bila ada yang gagal.
- Menanyakan ke sekolah dan dosen hal yang belum diputuskan.
