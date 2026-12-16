# Tugas: Riwayat Kehadiran Siswa

**Masukan**: [spec.md](spec.md), [plan.md](plan.md), [data-model.md](data-model.md), [contracts/riwayat-api.md](contracts/riwayat-api.md)

**Format**: `[ID] [P?] [Cerita] Deskripsi dengan lokasi berkas`
- **[P]**: bisa dikerjakan bersamaan (berkas berbeda)
- Tanda `[X]` hanya untuk yang sudah ada dan sudah dicoba. Fitur ini sudah dibuat sebelumnya,
  jadi sisa pekerjaannya terutama uji otomatis.

## Fase 1: Cerita 1 - Melihat kehadiran bulan ini (P1) MVP

**Tujuan**: Siswa melihat catatan bulan ini, atau pesan kosong.

- [X] T001 [US1] Alamat `GET /api/siswa/riwayat` mengembalikan catatan satu bulan urut tanggal di `web/app/Http/Controllers/Api/SiswaController.php`
- [X] T002 [US1] Layar Riwayat menampilkan daftar dan pesan "Belum ada data kehadiran." di `mobile/lib/screens/siswa/riwayat_screen.dart`
- [X] T003 [P] [US1] Tes: siswa dengan 3 catatan bulan ini mendapat 3 baris, urut dari terlama, di `web/tests/Feature/RiwayatTest.php`
- [X] T004 [P] [US1] Tes: siswa tanpa catatan mendapat `[]` di `web/tests/Feature/RiwayatTest.php`

**Titik periksa**: `php artisan test --filter=RiwayatTest` lulus (7 tes, sudah dicoba, termasuk dengan sengaja merusak kode untuk memastikan tesnya bisa gagal).

## Fase 2: Cerita 2 - Berpindah bulan (P2)

- [X] T005 [US2] Panah bulan di layar Riwayat memuat ulang data bulan baru di `mobile/lib/screens/siswa/riwayat_screen.dart`
- [X] T006 [P] [US2] Tes: `?bulan=2026-11` hanya mengembalikan catatan November di `web/tests/Feature/RiwayatTest.php`
- [X] T007 [P] [US2] Tes: `?bulan=salah` ditolak dengan kode 422 di `web/tests/Feature/RiwayatTest.php`

## Fase 3: Cerita 3 - Hanya data sendiri (P1)

- [X] T008 [US3] Server mengambil siswa dari akun login, bukan dari kiriman HP, di `web/app/Http/Controllers/Api/SiswaController.php`
- [X] T009 [P] [US3] Tes: dua siswa berbeda, masing-masing hanya melihat catatannya sendiri di `web/tests/Feature/RiwayatTest.php`
- [X] T010 [P] [US3] Tes: akun guru dan operator mendapat 403, tanpa login mendapat 401 di `web/tests/Feature/RiwayatTest.php`

## Fase 4: Penutup

- [X] T011 Jalankan seluruh tes server: `php artisan test` di `web/`
- [X] T012 [P] Jalankan `flutter analyze` di `mobile/`
- [ ] T013 Ikuti langkah di [quickstart.md](quickstart.md) pada emulator atau Chrome
- [ ] T014 Setelah T003 sampai T013 lulus, centang tugas Lingga yang terkait di `docs/tugas/lingga.md`

## Ketergantungan

- T003 sampai T010 berada di satu berkas, jadi dikerjakan berurutan walau bertanda [P] antarcerita.
- T011 sampai T013 menunggu semua tes selesai.
- T014 terakhir.

## Strategi

Selesaikan Fase 1 dulu dan periksa; lalu Fase 2 dan 3; terakhir Fase 4. Setelah semua beres,
jalankan `/speckit-converge` untuk memeriksa apakah kode sudah sesuai spesifikasi.
