# Kontrak API: Riwayat Kehadiran

## `GET /api/siswa/riwayat?bulan=YYYY-MM`

- **Siapa**: siswa yang sedang login (token Sanctum). Peran lain mendapat 403.
- **Parameter**: `bulan` (opsional), format `YYYY-MM`. Kosong berarti bulan berjalan.

**Berhasil (200)**
```json
[
  {"tanggal": "2026-12-01", "jam_datang": "06:50:00", "jam_pulang": "12:15:00", "status": "hadir"},
  {"tanggal": "2026-12-02", "jam_datang": null, "jam_pulang": null, "status": "sakit"}
]
```
Bulan tanpa catatan menghasilkan `[]`.

**Gagal**
| Kode | Penyebab |
|---|---|
| 401 | Belum login atau token habis |
| 403 | Akun bukan siswa |
| 422 | Format `bulan` salah |
