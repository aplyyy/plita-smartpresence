<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table('guru', key: 'id_guru', timestamps: false)]
#[Fillable(['id_akun', 'nip', 'nama'])]
class Guru extends Model
{
    public function akun(): BelongsTo
    {
        return $this->belongsTo(Akun::class, 'id_akun', 'id_akun');
    }

    public function kelasWali(): HasMany
    {
        return $this->hasMany(Kelas::class, 'id_guru', 'id_guru');
    }
}
