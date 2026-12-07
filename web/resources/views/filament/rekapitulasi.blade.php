<x-filament-panels::page>
    <form wire:submit="tampilkan" style="display:flex; gap:12px; flex-wrap:wrap">
        <select wire:model="idKelas">
            <option value="">Pilih kelas</option>
            @foreach ($this->daftarKelas() as $id => $nama)
                <option value="{{ $id }}">{{ $nama }}</option>
            @endforeach
        </select>
        <input type="date" wire:model="dari">
        <input type="date" wire:model="sampai">
        <x-filament::button type="submit">Tampilkan</x-filament::button>
    </form>

    @if ($tampil && $idKelas)
        @php($baris = $this->baris())
        @if ($baris->sum(fn ($s) => $s->hadir + $s->sakit + $s->izin + $s->alpa) === 0)
            <p>Tidak ada data pada periode itu.</p>
        @else
            <style>
                .rekap { width:100%; border-collapse:collapse; text-align:left; background:#fff; color:#111 }
                .rekap th, .rekap td { padding:10px 14px; border-bottom:1px solid #e5e7eb }
                .rekap th { background:#f9fafb }
            </style>
            <table class="rekap">
                <tr><th>NIS</th><th>Nama</th><th>Hadir</th><th>Sakit</th><th>Izin</th><th>Alpa</th></tr>
                @foreach ($baris as $s)
                    <tr>
                        <td>{{ $s->nis }}</td><td>{{ $s->nama }}</td><td>{{ $s->hadir }}</td>
                        <td>{{ $s->sakit }}</td><td>{{ $s->izin }}</td><td>{{ $s->alpa }}</td>
                    </tr>
                @endforeach
            </table>
        @endif
    @endif
</x-filament-panels::page>
