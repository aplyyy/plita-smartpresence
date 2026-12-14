<x-filament-widgets::widget>
    <div class="plita-kepala">
        <div>
            <p class="plita-kecil">{{ now()->locale('id')->translatedFormat('l, j F Y') }}</p>
            <h2>Selamat datang, {{ auth()->user()->getFilamentName() }}</h2>
            <p class="plita-kecil">SDN 3 Ciherang · {{ ucfirst(auth()->user()->peran) }}</p>
        </div>
        <svg class="plita-melayang" viewBox="0 0 24 24" width="88" height="88" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
            <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/>
            <rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM21 14v.01M21 21v-3M18 21h-4"/>
        </svg>
    </div>
</x-filament-widgets::widget>
