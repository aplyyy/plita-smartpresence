<x-filament-panels::page>
    <label>Tanggal <input type="date" wire:model.live="tanggal"></label>

    <div style="display:flex; gap:12px; flex-wrap:wrap">
        @foreach ($this->ringkasan() as $nama => $jumlah)
            <x-filament::section>{{ $nama }}: <strong>{{ $jumlah }}</strong></x-filament::section>
        @endforeach
    </div>

    {{ $this->table }}
</x-filament-panels::page>
