<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('notifikasi', key: 'id_notifikasi', timestamps: false)]
#[Fillable(['id_kehadiran', 'jenis', 'pesan', 'waktu_kirim', 'status_kirim', 'id_pesan', 'percobaan', 'galat'])]
class Notifikasi extends Model
{
    protected $attributes = ['status_kirim' => 'menunggu', 'percobaan' => 0];

    protected function casts(): array
    {
        return ['waktu_kirim' => 'datetime', 'dibuat_pada' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::creating(function (Notifikasi $n) {
            $n->dibuat_pada ??= now();
        });
    }

    public function kehadiran(): BelongsTo
    {
        return $this->belongsTo(Kehadiran::class, 'id_kehadiran', 'id_kehadiran');
    }
}
