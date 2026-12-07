<div style="text-align:center">
    <img src="{{ \App\Services\QrService::gambar($s->kode_qr) }}" style="width:200px;margin:auto">
    <p><strong>{{ $s->nama }}</strong><br>{{ $s->kelas->nama_kelas }}</p>
</div>
