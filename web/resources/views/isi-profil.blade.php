@php($akun = auth()->user())
<p>Nama: <strong>{{ $akun->getFilamentName() }}</strong></p>
<p>NIP atau NIS: {{ $akun->guru?->nip ?? $akun->siswa?->nis ?? '-' }}</p>
<p>Peran: {{ ucfirst($akun->peran) }}</p>
<p>Kelas: {{ $akun->siswa?->kelas?->nama_kelas ?? $akun->guru?->kelasWali->pluck('nama_kelas')->join(', ') ?: '-' }}</p>
