<?php

namespace App\Filament\Operator\Pages;

use App\Models\{Kelas, Siswa};
use Filament\Pages\Page;

class Rekapitulasi extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = \Filament\Support\Icons\Heroicon::OutlinedDocumentChartBar;
    protected static ?int $navigationSort = 7;
    protected static ?string $title = 'Rekapitulasi Absensi';
    protected static ?string $navigationLabel = 'Rekapitulasi';
    protected string $view = 'filament.rekapitulasi';

    public ?int $idKelas = null;
    public string $dari = '';
    public string $sampai = '';
    public bool $tampil = false;

    public function mount(): void
    {
        $this->dari = today()->startOfMonth()->toDateString();
        $this->sampai = today()->toDateString();

        // guru hanya punya kelas sendiri, jadi langsung dipilihkan
        if (auth()->user()->peran === 'guru') {
            $this->idKelas = $this->daftarKelas()->keys()->first();
        }
    }

    public function daftarKelas()
    {
        $query = Kelas::orderBy('nama_kelas');
        if (auth()->user()->peran === 'guru') {
            $query->where('id_guru', auth()->user()->guru?->id_guru);
        }

        return $query->pluck('nama_kelas', 'id_kelas');
    }

    public function tampilkan(): void
    {
        $this->validate([
            'idKelas' => 'required',
            'dari' => 'required|date',
            'sampai' => 'required|date|after_or_equal:dari',
        ]);
        $this->tampil = true;
    }

    public function baris()
    {
        abort_unless($this->daftarKelas()->has($this->idKelas), 403);

        $hitung = fn (string $status) => fn ($q) => $q
            ->where('status', $status)
            ->whereBetween('tanggal', [$this->dari, $this->sampai]);

        return Siswa::where('id_kelas', $this->idKelas)->orderBy('nama')->withCount([
            'kehadiran as hadir' => $hitung('hadir'),
            'kehadiran as sakit' => $hitung('sakit'),
            'kehadiran as izin' => $hitung('izin'),
            'kehadiran as alpa' => $hitung('alpa'),
        ])->get();
    }
}
