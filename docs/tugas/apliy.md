# Tugas Apliy (ketua): server

Branch: `apliy`
Folder milikmu: `web/` kecuali `web/app/Filament/` dan tampilan milik Dikta.
Termasuk `web/app/Providers/Filament/`, `web/database/`, `web/routes/`, `web/tests/`.

Contoh kode ada di `docs/PANDUAN-PEMBANGUNAN.md`.

## Urutan tugas

- [ ] **A1. Database** (Tahap 1b): config, migration enam tabel, enam model, `QrService`, data contoh.
      Selesai bila `php artisan migrate:fresh --seed` berhasil. **Gabungkan ke main secepatnya**, Dikta menunggu ini.
- [ ] **A2. Login web** (Tahap 1c): `/login`, penjaga peran, pengaturan dua panel.
      Selesai bila operator dan guru masuk ke menunya.
- [ ] **A3. API login dan profil** (Tahap 3b). Kania dan Lingga menunggu ini.
- [ ] **A4. API scan, kehadiran, QR, riwayat** (Tahap 3 dan 3b): `AbsensiService`.
- [ ] **A5. WhatsApp** (Tahap 4): mulai dengan `WA_DRIVER=log`, baru nomor asli.
- [ ] **A6. Uji otomatis** (Tahap 6a).
- [ ] **A7. Pasang di hosting** (Tahap 6b).

## Tugas sebagai ketua

- Memeriksa dan menggabungkan Pull Request ke `main`.
- Menanyakan ke sekolah dan dosen hal yang belum diputuskan.
