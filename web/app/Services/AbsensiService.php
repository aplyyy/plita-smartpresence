<?php

namespace App\Services;

use App\Jobs\KirimWa;
use App\Models\{Kehadiran, Notifikasi, Siswa};
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

class AbsensiService
{
    /** Mengembalikan ['kode' => kode HTTP, 'pesan' => teks untuk layar] */
    public function catat(string $kodeQr, string $jenis, int $idGuru): array
    {
        $siswa = Siswa::with(['akun', 'kelas'])->where('kode_qr', $kodeQr)->first();

        if (! $siswa || $siswa->akun->status !== 'aktif') {
            return $this->tolak('QR Code tidak dikenali.', 404);
        }

        return $jenis === 'datang'
            ? $this->catatDatang($siswa, $idGuru)
            : $this->catatPulang($siswa);
    }

    private function catatDatang(Siswa $siswa, int $idGuru): array
    {
        $kini = now();

        try {
            $notif = DB::transaction(function () use ($siswa, $idGuru, $kini) {
                $k = Kehadiran::create([
                    'id_siswa' => $siswa->id_siswa,
                    'id_guru' => $idGuru,
                    'tanggal' => $kini->toDateString(),
                    'jam_datang' => $kini->format('H:i:s'),
                    'status' => 'hadir',
                ]);

                return $this->buatNotifikasi($k, $siswa, 'datang', $kini);
            });
        } catch (UniqueConstraintViolationException) {
            return $this->tolak("{$siswa->nama} sudah absen hari ini.", 409);
        }

        return $this->berhasil($siswa, 'datang', $kini, $notif);
    }

    private function catatPulang(Siswa $siswa): array
    {
        $kini = now();

        if ($kini->format('H:i') < config('plita.jam_pulang')) {
            return $this->tolak('Belum jam pulang.', 422);
        }

        $hasil = DB::transaction(function () use ($siswa, $kini) {
            $k = Kehadiran::where('id_siswa', $siswa->id_siswa)
                ->where('tanggal', $kini->toDateString())
                ->lockForUpdate()          // pindaian kedua menunggu di sini
                ->first();

            if (! $k || $k->status !== 'hadir') {
                return "{$siswa->nama} belum tercatat datang.";
            }
            if ($k->jam_pulang) {
                return "{$siswa->nama} sudah absen pulang.";
            }

            $k->update(['jam_pulang' => $kini->format('H:i:s')]);

            return $this->buatNotifikasi($k, $siswa, 'pulang', $kini);
        }, 3);

        return is_string($hasil)
            ? $this->tolak($hasil, 409)
            : $this->berhasil($siswa, 'pulang', $kini, $hasil);
    }

    private function buatNotifikasi(Kehadiran $k, Siswa $siswa, string $jenis, $kini): ?Notifikasi
    {
        if (! $siswa->setuju_wa || blank($siswa->no_wa_ortu)) {
            return null;   // tanpa persetujuan, tanpa pesan
        }

        return $k->notifikasi()->create([
            'jenis' => $jenis,
            'pesan' => "PLITA SDN 3 Ciherang: {$siswa->nama} ({$siswa->kelas->nama_kelas}) "
                . "tercatat {$jenis} pada {$kini->format('d-m-Y H:i')}.",
        ]);
    }

    private function berhasil(Siswa $siswa, string $jenis, $kini, ?Notifikasi $notif): array
    {
        if ($notif) {
            // dikirim setelah jawaban diberikan ke HP guru
            KirimWa::dispatch($notif->id_notifikasi)->onConnection('deferred');
        }

        $wa = $notif ? 'Pesan WA diproses.' : 'Tanpa pesan WA.';

        return [
            'kode' => 200,
            'pesan' => "{$siswa->nama} - {$siswa->kelas->nama_kelas}\n"
                . ucfirst($jenis) . " {$kini->format('H:i')}. {$wa}",
        ];
    }

    private function tolak(string $pesan, int $kode): array
    {
        return compact('kode', 'pesan');
    }
}
