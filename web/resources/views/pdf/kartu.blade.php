<style>
    @page { margin: 10mm; }
    body { font-family: DejaVu Sans, sans-serif; font-size: 11px; }
    table { border-collapse: collapse; }
    tr { page-break-inside: avoid; }
    td { width: 60mm; height: 88mm; border: 1px dashed #999; text-align: center; }
    img { width: 45mm; height: 45mm; }
</style>
<table>
    @foreach ($siswa->chunk(3) as $baris)
        <tr>
            @foreach ($baris as $s)
                <td>
                    <strong style="color:#BB080B">PLITA - SDN 3 Ciherang</strong><br>
                    <img src="{{ \App\Services\QrService::gambar($s->kode_qr) }}"><br>
                    <strong>{{ $s->nama }}</strong><br>{{ $s->kelas->nama_kelas }}
                </td>
            @endforeach
        </tr>
    @endforeach
</table>
