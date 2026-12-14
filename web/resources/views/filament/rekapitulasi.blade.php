<x-filament-panels::page>
    <form wire:submit="tampilkan" class="plita-saring">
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
            <div class="plita-deret">
                @foreach (['hadir' => ['Hadir', '#16a34a'], 'sakit' => ['Sakit', '#d97706'], 'izin' => ['Izin', '#2563eb'], 'alpa' => ['Alpa', '#bb080b']] as $kunci => [$judul, $warna])
                    <div class="plita-angka" style="--warna: {{ $warna }}">
                        <span>{{ $judul }}</span><strong>{{ $baris->sum($kunci) }}</strong>
                    </div>
                @endforeach
            </div>
            <table class="plita-tabel">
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
