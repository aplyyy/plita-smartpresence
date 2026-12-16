<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('kehadiran', key: 'id_kehadiran', timestamps: false)]
#[Fillable(['id_siswa', 'id_guru', 'tanggal', 'jam_datang', 'jam_pulang', 'status', 'keterangan'])]
class Kehadiran extends Model
{
    /**
     * Simpan status yang diubah guru. Selain "hadir", jam datang dan pulang dikosongkan
     * supaya tidak ada catatan sakit yang masih punya jam datang.
     */
    public static function ubahStatus(int $idSiswa, string $tanggal, array $data, int $idGuru): self
    {
        $isi = $data + ['id_guru' => $idGuru];
        if (($data['status'] ?? null) !== 'hadir') {
            $isi += ['jam_datang' => null, 'jam_pulang' => null];
        }

        return self::updateOrCreate(['id_siswa' => $idSiswa, 'tanggal' => $tanggal], $isi);
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'id_guru', 'id_guru');
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class, 'id_kehadiran', 'id_kehadiran');
    }
}
