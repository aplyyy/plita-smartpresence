<?php

namespace App\Filament\Operator\Pages;

use App\Filament\Operator\Widgets\SapaanOperator;
use App\Models\{Kelas, Siswa};
use Carbon\Carbon;
use Filament\Pages\Page;
use Illuminate\Support\Collection;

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

        // guru hanya melihat kelasnya sendiri, jadi langsung dipilihkan & ditampilkan
        if (auth()->user()?->peran === 'guru') {
            $this->idKelas = $this->daftarKelas()->keys()->first();
            $this->tampil = $this->idKelas !== null;
        }
    }

    public function daftarKelas(): Collection
    {
        $query = Kelas::orderBy('nama_kelas');
        $akun = auth()->user();

        if ($akun?->peran === 'guru') {
            $idGuru = $akun->guru?->id_guru;
            $idGuru
                ? $query->where('id_guru', $idGuru)
                : $query->whereRaw('1 = 0');
        }

        return $query->pluck('nama_kelas', 'id_kelas');
    }

    public function tampilkan(): void
    {
        $this->validate(
            [
                'idKelas' => 'required|integer',
                'dari' => 'required|date',
                'sampai' => 'required|date|after_or_equal:dari',
            ],
            [
                'idKelas.required' => 'Kelas wajib dipilih.',
                'dari.required' => 'Tanggal mulai wajib diisi.',
                'sampai.required' => 'Tanggal selesai wajib diisi.',
                'sampai.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
            ],
        );

        abort_unless($this->daftarKelas()->has($this->idKelas), 403);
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

    public function periodeTampil(): string
    {
        if (blank($this->dari) || blank($this->sampai)) {
            return '-';
        }

        return SapaanOperator::formatTanggalIndonesia(Carbon::parse($this->dari))
            . ' s.d. '
            . SapaanOperator::formatTanggalIndonesia(Carbon::parse($this->sampai));
    }
}
