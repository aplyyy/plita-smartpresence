<x-filament-widgets::widget>
    @php($baris = $this->baris())
    <div class="plita-kartu plita-gulung">
        <table class="plita-tabel">
            <tr><th>Kelas</th><th>Siswa</th><th>Hadir</th><th>Sakit/Izin</th><th>Belum absen</th></tr>
            @foreach ($baris as $b)
                <tr><td><b>{{ $b['kelas'] }}</b></td><td>{{ $b['siswa'] }}</td><td>{{ $b['hadir'] }}</td><td>{{ $b['izin'] }}</td><td>{{ $b['belum'] }}</td></tr>
            @endforeach
        </table>
    </div>
    <div class="plita-kartu plita-gulung" style="margin-top:14px">
        <b>Persentase hadir hari ini</b>
        <div class="plita-batang">
            @foreach ($baris as $b)
                <div>
                    <b>{{ $b['persen'] }}%</b>
                    <div class="lajur"><div class="isi" style="height: {{ $b['persen'] }}%"></div></div>
                    {{ $b['kelas'] }}
                </div>
            @endforeach
        </div>
    </div>
</x-filament-widgets::widget>
