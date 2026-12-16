<div class="plita-merek">
    {{-- Logo dari Kania: simpan di web/public/logo.png. Selama belum ada, tampil tanda "PL". --}}
    @if (file_exists(public_path('logo.png')))
        <img src="{{ asset('logo.png') }}" alt="" class="plita-logo">
    @else
        <i>PL</i>
    @endif
    <div><b>PLITA</b><small>Panel {{ ucfirst(filament()->getId()) }}</small></div>
</div>
