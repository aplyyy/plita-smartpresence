<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasName;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

#[Table('akun', key: 'id_akun', timestamps: false)]
#[Fillable(['username', 'password', 'peran', 'status'])]
#[Hidden(['password'])]
class Akun extends Authenticatable implements FilamentUser, HasName
{
    use HasApiTokens;                    // token login aplikasi HP

    protected $rememberTokenName = '';   // tabel tidak punya remember_token
    protected $attributes = ['status' => 'aktif'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];  // password otomatis diacak
    }

    protected static function booted(): void
    {
        // akun dinonaktifkan atau ganti password: HP langsung keluar
        static::updated(function (Akun $akun) {
            if ($akun->wasChanged(['status', 'password', 'peran'])) {
                $akun->tokens()->delete();
            }
        });
    }

    public function guru(): HasOne
    {
        return $this->hasOne(Guru::class, 'id_akun', 'id_akun');
    }

    public function siswa(): HasOne
    {
        return $this->hasOne(Siswa::class, 'id_akun', 'id_akun');
    }

    public function canAccessPanel(Panel $panel): bool
    {
        // ID panel sama dengan nama peran: operator, guru
        return $this->status === 'aktif' && $panel->getId() === $this->peran;
    }

    public function getFilamentName(): string
    {
        return $this->guru?->nama ?? $this->siswa?->nama ?? $this->username;
    }

    public function beranda(): string
    {
        return match ($this->peran) {
            'operator' => '/operator',
            'guru' => '/guru',
            default => '/login',   // siswa memakai aplikasi HP
        };
    }
}
