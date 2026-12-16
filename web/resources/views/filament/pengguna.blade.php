@php($nama = auth()->user()?->getFilamentName() ?? '')
<div class="plita-pengguna">
    <div>
        <i>{{ mb_strtoupper(mb_substr($nama, 0, 2)) }}</i>
        <div><b>{{ $nama }}</b><span>SDN 3 Ciherang</span></div>
    </div>
</div>
