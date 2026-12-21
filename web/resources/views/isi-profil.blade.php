@php($akun = auth()->user())
@php($nama = $akun->getFilamentName())
@php($nomor = $akun->guru?->nip ?? $akun->siswa?->nis)
@php($kelas = $akun->siswa?->kelas?->nama_kelas ?? $akun->guru?->kelasWali->pluck('nama_kelas')->join(', '))
<div class="plita-kartu" style="text-align:center; background:linear-gradient(125deg,#e4262c,#7f0608); color:#fff">
    <div style="font-size:1.6rem; font-weight:800">{{ $nama }}</div>
    <div style="opacity:.85">{{ ucfirst($akun->peran) }} · SDN 3 Ciherang</div>
</div>
<div class="plita-kartu plita-gulung" style="margin-top:14px">
    <table class="plita-tabel">
        <tr><th>Nama</th><td>{{ $nama }}</td></tr>
        <tr><th>Nomor induk</th><td>{{ $nomor ?: '-' }}</td></tr>
        <tr><th>Username</th><td>{{ $akun->username }}</td></tr>
        <tr><th>Peran</th><td>{{ ucfirst($akun->peran) }}</td></tr>
        <tr><th>Kelas</th><td>{{ $kelas ?: '-' }}</td></tr>
    </table>
</div>
