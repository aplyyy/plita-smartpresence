<x-filament-panels::page>
    @php($daftarKelas = $this->daftarKelas())

    <div class="plita-kartu">
        @if ($daftarKelas->isEmpty())
            <p>Belum ada kelas yang bisa direkap.</p>
        @else
            <form wire:submit="tampilkan" class="plita-saring">
                <label>Kelas
                    <select wire:model="idKelas">
                        <option value="">Pilih kelas</option>
                        @foreach ($daftarKelas as $id => $nama)
                            <option value="{{ $id }}">{{ $nama }}</option>
                        @endforeach
                    </select>
                    @error('idKelas') <span class="plita-galat">{{ $message }}</span> @enderror
                </label>
                <label>Dari
                    <input type="date" wire:model="dari">
                    @error('dari') <span class="plita-galat">{{ $message }}</span> @enderror
                </label>
                <label>Sampai
                    <input type="date" wire:model="sampai">
                    @error('sampai') <span class="plita-galat">{{ $message }}</span> @enderror
                </label>
                <x-filament::button type="submit">Tampilkan</x-filament::button>
            </form>
        @endif
    </div>

    @if ($tampil && $idKelas && $daftarKelas->has($idKelas))
        @php($baris = $this->baris())
        <div class="plita-deret">
            @foreach (['hadir' => 'Hadir', 'sakit' => 'Sakit', 'izin' => 'Izin', 'alpa' => 'Alpa'] as $kunci => $label)
                <div class="plita-angka"><span>{{ $label }}</span><strong>{{ $baris->sum($kunci) }}</strong></div>
            @endforeach
        </div>

        <div class="plita-kartu plita-gulung">
            <p><b>{{ $daftarKelas->get($idKelas) }}</b> · {{ $this->periodeTampil() }}</p>
            <table class="plita-tabel">
                <tr><th>NIS</th><th>Nama siswa</th><th>Hadir</th><th>Sakit</th><th>Izin</th><th>Alpa</th></tr>
                @forelse ($baris as $s)
                    <tr><td>{{ $s->nis }}</td><td>{{ $s->nama }}</td><td>{{ $s->hadir }}</td><td>{{ $s->sakit }}</td><td>{{ $s->izin }}</td><td>{{ $s->alpa }}</td></tr>
                @empty
                    <tr><td colspan="6">Belum ada siswa di kelas ini.</td></tr>
                @endforelse
            </table>
        </div>
    @endif
</x-filament-panels::page>
