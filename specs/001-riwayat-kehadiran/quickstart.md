# Panduan Cepat Pengujian: Riwayat Kehadiran

## Prasyarat
- Data palsu terisi: `php artisan migrate:fresh --seed` di `web/` (khusus laptop, bukan server asli).
- Server jalan: `php artisan serve`.

## Uji otomatis
```powershell
cd web
php artisan test --filter=RiwayatTest
```
Hasil yang diharapkan: semua lulus.

## Uji manual di aplikasi
1. Jalankan aplikasi Flutter, login sebagai siswa (username `1001`).
2. Buka menu **Riwayat**: daftar bulan ini tampil.
3. Tekan panah bulan sebelumnya: daftar berganti.
4. Pindah ke bulan tanpa data: tampil "Belum ada data kehadiran."
5. Login sebagai siswa lain: yang tampil hanya data siswa itu.

Kontrak lengkap: [contracts/riwayat-api.md](contracts/riwayat-api.md).
