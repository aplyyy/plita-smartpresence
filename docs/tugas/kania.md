# Tugas Kania: aplikasi HP, pondasi dan layar Guru

Branch: `kania`
Folder milikmu: `mobile/` kecuali `mobile/lib/screens/siswa/` dan `mobile/lib/screens/profil_screen.dart`.

Contoh kode ada di `docs/PANDUAN-PEMBANGUNAN.md`, Tahap 3c.

## Urutan tugas

- [ ] **K1. Pondasi**: `core/config.dart`, `models/kehadiran.dart`, `services/api.dart`, izin kamera dan internet di AndroidManifest.
      Selesai bila `flutter analyze` bersih. **Gabungkan ke main secepatnya**, Lingga menunggu ini.
- [ ] **K2. Login**: `main.dart` dan `screens/login/`. Sementara `beranda()` boleh menampilkan layar kosong untuk Siswa.
      Selesai bila `guru1` bisa masuk (menunggu API login dari Apliy).
- [ ] **K3. Layar Scan** (UC-07): beranda Guru, pilih Datang/Pulang, kamera membaca QR.
      Selesai bila kartu terbaca di HP asli dan hasilnya tampil.
- [ ] **K4. Kehadiran hari ini** (UC-08, UC-09): daftar kelas dan ubah status.
- [ ] **K5. Rapikan tampilan Guru** sesuai warna dan desain Figma, tanpa menambah menu.
- [ ] **K6. Buat APK** (Tahap 6b) dan coba di HP lain.

Menu Profil Guru memakai `profil_screen.dart` buatan Lingga.
