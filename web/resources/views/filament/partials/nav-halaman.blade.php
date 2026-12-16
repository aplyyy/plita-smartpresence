@include('filament.partials.tema-plita')

@php
    $akun = auth()->user();
    $peran = $akun?->peran;

    $tautan = match ($peran) {
        'operator' => [
            ['label' => 'Beranda', 'url' => url('/operator'), 'aktif' => request()->is('operator')],
            ['label' => 'Akun', 'url' => \App\Filament\Operator\Resources\Akuns\AkunResource::getUrl(), 'aktif' => request()->is('operator/akuns*')],
            ['label' => 'Data Guru', 'url' => \App\Filament\Operator\Resources\Gurus\GuruResource::getUrl(), 'aktif' => request()->is('operator/gurus*')],
            ['label' => 'Data Siswa', 'url' => \App\Filament\Operator\Resources\Siswas\SiswaResource::getUrl(), 'aktif' => request()->is('operator/siswas*')],
            ['label' => 'Data Kelas', 'url' => \App\Filament\Operator\Resources\Kelas\KelasResource::getUrl(), 'aktif' => request()->is('operator/kelas*')],
            ['label' => 'Pemantauan', 'url' => \App\Filament\Operator\Pages\Pemantauan::getUrl(), 'aktif' => request()->is('operator/pemantauan*')],
            ['label' => 'Rekapitulasi', 'url' => \App\Filament\Operator\Pages\Rekapitulasi::getUrl(), 'aktif' => request()->is('operator/rekapitulasi*')],
            ['label' => 'Profil', 'url' => \App\Filament\Operator\Pages\Profil::getUrl(), 'aktif' => request()->is('operator/profil*')],
        ],
        'guru' => [
            ['label' => 'Beranda', 'url' => url('/guru'), 'aktif' => request()->is('guru')],
            ['label' => 'Data Kehadiran', 'url' => \App\Filament\Guru\Pages\DataKehadiran::getUrl(), 'aktif' => request()->is('guru/data-kehadiran*')],
            ['label' => 'Pemantauan', 'url' => \App\Filament\Guru\Pages\Pemantauan::getUrl(), 'aktif' => request()->is('guru/pemantauan*')],
            ['label' => 'Rekapitulasi', 'url' => \App\Filament\Guru\Pages\Rekapitulasi::getUrl(), 'aktif' => request()->is('guru/rekapitulasi*')],
            ['label' => 'Profil', 'url' => \App\Filament\Guru\Pages\Profil::getUrl(), 'aktif' => request()->is('guru/profil*')],
        ],
        default => [],
    };
@endphp

@if (count($tautan))
    @once
    <style>
        .plita-subnav {
            background: linear-gradient(135deg, #fbf9f4 0%, #f3ece0 100%);
            border: 1px solid #e6dfd6;
            border-radius: 16px;
            padding: 12px 16px;
            box-shadow: 0 2px 10px rgba(31, 26, 23, 0.04);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 4px;
        }

        .plita-subnav-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 12px;
            font-weight: 700;
            color: #8b0000;
            letter-spacing: 0.02em;
        }

        .plita-subnav-badge {
            background: linear-gradient(135deg, #8b0000 0%, #bb080b 100%);
            color: #fbf9f4;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.04em;
        }

        .plita-subnav-links {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .plita-subnav-link {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            color: #4b3f39;
            background: rgba(255, 255, 255, 0.78);
            border: 1px solid #e6dfd6;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        .plita-subnav-link:hover {
            background: #ffffff;
            color: #8b0000;
            border-color: #d7cfc4;
        }

        .plita-subnav-link--active {
            background: linear-gradient(135deg, #8b0000 0%, #bb080b 100%);
            color: #ffffff;
            border-color: #8b0000;
            box-shadow: 0 2px 8px rgba(139, 0, 0, 0.18);
        }

        .plita-subnav-link--active:hover {
            color: #ffffff;
        }

        @media (max-width: 640px) {
            .plita-subnav {
                padding: 12px;
            }

            .plita-subnav-links {
                width: 100%;
            }
        }
    </style>
    @endonce

    <nav class="plita-subnav" aria-label="Navigasi cepat halaman">
        <div class="plita-subnav-brand">
            <span class="plita-subnav-badge">PLITA</span>
            <span>SDN 3 Ciherang &bull; {{ ucfirst($peran) }}</span>
        </div>

        <div class="plita-subnav-links">
            @foreach ($tautan as $item)
                <a
                    href="{{ $item['url'] }}"
                    class="plita-subnav-link {{ $item['aktif'] ? 'plita-subnav-link--active' : '' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </div>
    </nav>
@endif
