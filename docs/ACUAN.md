# Acuan PLITA

Kalau kode, panduan, atau ide berbeda dengan dokumen ini, yang dipakai dokumen ini.
Yang boleh mengubahnya hanya ketua, setelah disepakati tim.

## Fitur utama (13 use case, tidak ditambah)

| Kode | Fitur | Operator | Guru | Siswa |
|---|---|---|---|---|
| UC-01 | Login | web | web, HP | HP |
| UC-02 | Kelola Akun | web | | |
| UC-03 | Kelola Data Guru | web | | |
| UC-04 | Kelola Data Siswa | web | | |
| UC-05 | Kelola Data Kelas | web | | |
| UC-06 | Cetak QR Code | web | | |
| UC-07 | Scan QR Absensi (datang dan pulang) | | HP | |
| UC-08 | Kelola Data Kehadiran | | web, HP | |
| UC-09 | Pemantauan Kehadiran | web | web, HP | |
| UC-10 | Rekapitulasi Absensi | web | web | |
| UC-11 | Lihat QR Code | | | HP |
| UC-12 | Lihat Riwayat Kehadiran | | | HP |
| UC-13 | Lihat Profil | web | web, HP | HP |

Setiap scan datang dan pulang mengirim WhatsApp ke orang tua yang **sudah memberi persetujuan**.

**Tidak dibuat:** pengajuan izin oleh siswa/orang tua, pengumuman, menu log WhatsApp, menu
pengaturan, status "terlambat", unduh rekap, akun orang tua.

## Platform aplikasi Flutter

Satu kode Flutter di `mobile/` harus bisa multiplatform: Android, iOS, web, Windows, macOS, dan Linux.
"HP" pada tabel di atas berarti aplikasi Flutter ini. Hak tiap peran tetap sama di semua platform.

- Scan kamera berjalan di Android, iOS, web, dan macOS. Di Windows dan Linux kamera belum didukung.
- Kode tidak boleh memakai `dart:io` atau paket yang hanya jalan di satu platform.

## Aturan absen

- Status hanya: `hadir`, `sakit`, `izin`, `alpa`.
- Satu siswa satu baris kehadiran per tanggal. Scan dua kali ditolak.
- Pulang hanya diterima bila sudah tercatat datang dan sudah jam pulang.
- Kehadiran disimpan dulu, WhatsApp dikirim sesudahnya. WA gagal tidak membatalkan absen.
- Alpa diisi guru secara manual (sementara).
- Semua guru boleh memindai semua siswa; ubah status dan rekap hanya kelasnya (sementara).
- Isi QR adalah kode acak, bukan NIS atau nama.

## Database

| Tabel | Kolom |
|---|---|
| `akun` | id_akun, username, password, peran (operator/guru/siswa), status (aktif/nonaktif) |
| `guru` | id_guru, id_akun, nip, nama |
| `kelas` | id_kelas, id_guru, nama_kelas |
| `siswa` | id_siswa, id_akun, id_kelas, nis, nama, no_wa_ortu, setuju_wa, kode_qr |
| `kehadiran` | id_kehadiran, id_siswa, id_guru, tanggal, jam_datang, jam_pulang, status, keterangan |
| `notifikasi` | id_notifikasi, id_kehadiran, jenis (datang/pulang), pesan, waktu_kirim, status_kirim, id_pesan, percobaan, galat, dibuat_pada |

## API (kontrak antara server dan aplikasi HP)

Semua memakai header `Accept: application/json`. Selain login, kirim `Authorization: Bearer <token>`.

| Alamat | Kirim | Terima bila berhasil | Siapa |
|---|---|---|---|
| `POST /api/login` | `username`, `password` | `{"token": "...", "peran": "guru"}` | Guru, Siswa |
| `POST /api/logout` | | kosong (204) | Guru, Siswa |
| `GET /api/profil` | | `{"nama", "nomor", "peran", "kelas"}` | Guru, Siswa |
| `POST /api/scan` | `kode`, `jenis` | `{"pesan": "..."}` | Guru |
| `GET /api/kehadiran/hari-ini` | | `[{"id_siswa", "nama", "status", "jam_datang", "jam_pulang"}]` | Guru |
| `PUT /api/kehadiran/{id_siswa}` | `status`, `keterangan` (boleh kosong) | kosong (204) | Guru |
| `GET /api/siswa/qr` | | `{"kode", "nama", "kelas"}` | Siswa |
| `GET /api/siswa/riwayat?bulan=2026-12` | | `[{"tanggal", "jam_datang", "jam_pulang", "status"}]` | Siswa |

Bila gagal, server mengirim `{"pesan": "..."}` dengan kode: 401 belum login, 403 bukan haknya,
404 QR tidak dikenali, 409 sudah absen, 422 isian salah atau belum jam pulang.

## Tampilan

Merah `#BB080B`, latar krem `#F0EDE8`. Teks aplikasi berbahasa Indonesia.
