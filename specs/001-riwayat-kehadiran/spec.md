# Spesifikasi Fitur: Riwayat Kehadiran Siswa

**Folder fitur**: `specs/001-riwayat-kehadiran`

**Dibuat**: 2026-12-10

**Status**: Draf (percobaan Spec Kit)

**Masukan**: "Siswa bisa melihat riwayat kehadirannya per bulan di aplikasi HP." (UC-12 di `docs/ACUAN.md`)

## Skenario Pengguna dan Pengujian *(wajib)*

### Cerita 1 - Melihat kehadiran bulan ini (Prioritas: P1)

Siswa membuka menu Riwayat dan langsung melihat daftar kehadirannya bulan berjalan: tanggal,
status (hadir, sakit, izin, alpa), jam datang, dan jam pulang.

**Kenapa prioritas ini**: Inilah inti fitur. Siswa dan orang tua bisa mengecek sendiri tanpa
bertanya ke guru.

**Uji mandiri**: Login sebagai siswa yang punya data bulan ini, buka Riwayat. Daftar harus
sama dengan data yang dicatat guru.

**Skenario penerimaan**:

1. **Diberikan** siswa yang sudah punya catatan kehadiran bulan ini, **Ketika** membuka Riwayat,
   **Maka** semua catatan bulan ini tampil, diurutkan dari tanggal terlama ke terbaru.
2. **Diberikan** siswa yang belum punya catatan bulan ini, **Ketika** membuka Riwayat,
   **Maka** tampil pesan "Belum ada data kehadiran." dan bukan layar kosong.

---

### Cerita 2 - Berpindah ke bulan lain (Prioritas: P2)

Siswa menggeser bulan ke belakang atau ke depan untuk melihat kehadiran bulan lain.

**Kenapa prioritas ini**: Berguna untuk mengecek bulan lalu, tapi fitur tetap berguna tanpa ini.

**Uji mandiri**: Tekan panah bulan sebelumnya. Daftar harus berganti ke bulan itu.

**Skenario penerimaan**:

1. **Diberikan** Riwayat bulan Desember, **Ketika** siswa menekan bulan sebelumnya, **Maka**
   data November tampil dan nama bulan ikut berganti.
2. **Diberikan** bulan yang tidak punya catatan, **Ketika** siswa berpindah ke bulan itu,
   **Maka** tampil pesan data kosong.

---

### Cerita 3 - Hanya melihat data sendiri (Prioritas: P1)

Siswa hanya bisa melihat kehadirannya sendiri, bukan milik siswa lain.

**Kenapa prioritas ini**: Menyangkut privasi anak.

**Uji mandiri**: Login sebagai dua siswa berbeda. Masing-masing hanya melihat datanya.

**Skenario penerimaan**:

1. **Diberikan** dua siswa dengan catatan berbeda, **Ketika** masing-masing membuka Riwayat,
   **Maka** tiap siswa hanya melihat catatannya sendiri.

---

### Kasus Tepi

- Sesi login habis saat Riwayat dibuka: siswa diarahkan ke halaman login dengan pesan yang jelas.
- Tidak ada koneksi internet: tampil pesan bahwa server tidak bisa dihubungi, bukan layar kosong.
- Hari libur atau hari tanpa absen: tidak muncul sebagai baris, karena tidak ada catatan.
- Catatan yang diubah guru setelahnya: siswa melihat status terbaru saat membuka ulang Riwayat.

## Kebutuhan *(wajib)*

### Kebutuhan Fungsional

- **FR-001**: Sistem HARUS menampilkan catatan kehadiran siswa yang sedang login untuk satu bulan.
- **FR-002**: Setiap catatan HARUS menampilkan tanggal, status (hadir, sakit, izin, atau alpa),
  jam datang, dan jam pulang bila ada.
- **FR-003**: Siswa HARUS bisa berpindah ke bulan sebelumnya dan bulan berikutnya.
- **FR-004**: Sistem HARUS menampilkan pesan yang jelas bila bulan itu tidak punya catatan.
- **FR-005**: Sistem HARUS hanya menampilkan catatan milik siswa yang sedang login.
- **FR-006**: Bulan yang tampil pertama kali HARUS bulan berjalan.

### Entitas Utama

- **Siswa**: Pemilik akun yang melihat riwayatnya; terhubung ke satu kelas.
- **Kehadiran**: Catatan satu siswa pada satu tanggal, berisi status, jam datang, dan jam pulang.

## Kriteria Keberhasilan *(wajib)*

### Hasil yang Terukur

- **SC-001**: Siswa melihat kehadiran bulan ini dalam waktu kurang dari 5 detik setelah membuka menu Riwayat.
- **SC-002**: 100% catatan yang tampil sama dengan catatan yang disimpan guru.
- **SC-003**: Siswa berpindah ke bulan lain dalam satu kali ketuk.
- **SC-004**: Tidak ada satu pun siswa yang bisa melihat catatan siswa lain.

## Asumsi

- Pengguna adalah siswa yang sudah punya akun dan kartu QR dari sekolah.
- Fitur ini hanya ada di aplikasi HP, sesuai UC-12; versi web tidak termasuk.
- Rekap per kelas dan unduh rekap bukan bagian fitur ini (itu UC-10).
- Data kehadiran dicatat oleh guru lewat scan atau ubah status (UC-07 dan UC-08).
