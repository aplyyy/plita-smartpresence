# Riset: Riwayat Kehadiran Siswa

Tidak ada penanda NEEDS CLARIFICATION di spesifikasi. Keputusan di bawah diambil dari kode yang sudah ada.

## Keputusan 1: Satu alamat API dengan parameter bulan
- **Keputusan**: `GET /api/siswa/riwayat?bulan=YYYY-MM`, tanpa parameter berarti bulan berjalan.
- **Alasan**: Sudah tertulis di `docs/ACUAN.md`, dan satu bulan paling banyak sekitar 23 baris, jadi tidak perlu halaman.
- **Alternatif**: Pagination (terlalu rumit untuk data sekecil ini); satu tahun penuh (lambat dan tidak dibutuhkan).

## Keputusan 2: Pembatasan data lewat akun yang login
- **Keputusan**: Server mengambil siswa dari token login, bukan dari kiriman HP.
- **Alasan**: HP tidak bisa meminta data siswa lain, sehingga FR-005 terpenuhi.
- **Alternatif**: Mengirim id siswa dari HP (berisiko ditukar).

## Keputusan 3: Pesan kosong dan galat di sisi aplikasi
- **Keputusan**: Daftar kosong menampilkan "Belum ada data kehadiran."; galat jaringan memakai pesan dari lapisan API.
- **Alasan**: Sesuai FR-004 dan kasus tepi di spesifikasi.

## Keputusan 4: Uji otomatis di sisi server
- **Keputusan**: Tambah `RiwayatTest` memakai `RefreshDatabase` dan `Sanctum::actingAs`, meniru gaya `AbsensiTest`.
- **Alasan**: Alamat ini belum punya tes; aturan "dicoba sebelum dicentang" menuntutnya.
- **Alternatif**: Hanya uji manual (tidak bisa diulang oleh anggota tim lain).
