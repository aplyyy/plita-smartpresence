<?php

namespace App\Models;

use App\Services\QrService;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('siswa', key: 'id_siswa', timestamps: false)]
#[Fillable(['id_akun', 'id_kelas', 'nis', 'nama', 'no_wa_ortu', 'setuju_wa'])]
#[Hidden(['kode_qr'])]
class Siswa extends Model
{
    protected $attributes = ['setuju_wa' => false];

    protected function casts(): array
    {
        return ['setuju_wa' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::creating(function (Siswa $siswa) {
            $siswa->kode_qr ??= QrService::buatKode();   // QR dibuat otomatis
        });
    }

    public function akun(): BelongsTo
    {
        return $this->belongsTo(Akun::class, 'id_akun', 'id_akun');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }

    public function kehadiran(): HasMany
    {
        return $this->hasMany(Kehadiran::class, 'id_siswa', 'id_siswa');
    }
}
