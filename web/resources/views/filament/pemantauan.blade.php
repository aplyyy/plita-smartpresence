<x-filament-panels::page>
    <div class="plita-saring">
        <label>Tanggal
            <input type="date" wire:model.live="tanggal">
        </label>
        <span class="plita-pengguna" style="margin:0">{{ $this->tanggalTampil() }}</span>
    </div>

    <div class="plita-deret">
        @foreach ($this->ringkasan() as $nama => $jumlah)
            <div class="plita-angka"><span>{{ $nama }}</span><strong>{{ $jumlah }}</strong></div>
        @endforeach
    </div>

    {{ $this->table }}
</x-filament-panels::page>
