# Model Data: Riwayat Kehadiran Siswa

Tidak ada tabel atau kolom baru. Nama mengikuti `docs/ACUAN.md`.

## Siswa (`siswa`)
- Dipakai untuk mengenali pemilik akun yang sedang login (`akun.siswa`).
- Hubungan: satu siswa punya banyak kehadiran.

## Kehadiran (`kehadiran`)
| Kolom | Arti | Aturan |
|---|---|---|
| `id_siswa` | Pemilik catatan | Wajib; hanya catatan milik siswa login yang boleh keluar |
| `tanggal` | Tanggal catatan | Satu catatan per siswa per tanggal |
| `status` | `hadir`, `sakit`, `izin`, `alpa` | Wajib |
| `jam_datang` | Jam datang | Boleh kosong (mis. sakit/izin) |
| `jam_pulang` | Jam pulang | Boleh kosong (belum pulang) |

## Aturan penyaringan
- Hanya baris dengan `tanggal` di dalam bulan yang diminta.
- Urut `tanggal` dari terlama ke terbaru.
