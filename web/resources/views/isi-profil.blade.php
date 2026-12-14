@php($akun = auth()->user())
<div class="plita-kepala plita-muncul">
    <div>
        <p class="plita-kecil">{{ ucfirst($akun->peran) }} · SDN 3 Ciherang</p>
        <h2>{{ $akun->getFilamentName() }}</h2>
    </div>
</div>
<div class="plita-deret">
    @foreach ([
        'Nama' => $akun->getFilamentName(),
        'NIP atau NIS' => $akun->guru?->nip ?? $akun->siswa?->nis ?? '-',
        'Peran' => ucfirst($akun->peran),
        'Kelas' => $akun->siswa?->kelas?->nama_kelas ?? $akun->guru?->kelasWali->pluck('nama_kelas')->join(', ') ?: '-',
    ] as $judul => $isi)
        <div class="plita-angka" style="--warna: #bb080b">
            <span>{{ $judul }}</span><b>{{ $isi }}</b>
        </div>
    @endforeach
</div>
