<x-filament-panels::page>
    <div class="plita-saring">
        <label>Tanggal <input type="date" wire:model.live="tanggal"></label>
    </div>

    @php($warna = ['Hadir' => '#16a34a', 'Sakit dan izin' => '#d97706', 'Alpa' => '#bb080b', 'Belum absen' => '#2563eb'])
    <div class="plita-deret">
        @foreach ($this->ringkasan() as $nama => $jumlah)
            <div class="plita-angka" style="--warna: {{ $warna[$nama] }}">
                <span>{{ $nama }}</span><strong>{{ $jumlah }}</strong>
            </div>
        @endforeach
    </div>

    {{ $this->table }}
</x-filament-panels::page>
