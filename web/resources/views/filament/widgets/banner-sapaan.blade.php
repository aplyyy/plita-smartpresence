<x-filament-widgets::widget>
    @include('filament.partials.tema-plita')

    <style>
        .plita-panel-card {
            background: linear-gradient(135deg, #ffffff 0%, #fbf9f4 100%);
            color: #1f1a17;
            border: 1px solid #e6dfd6;
            border-radius: 16px;
            padding: 18px 22px;
            box-shadow: 0 2px 12px rgba(31, 26, 23, 0.05);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 12px;
        }

        .plita-panel-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .plita-panel-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .plita-brand-mark {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, #8b0000 0%, #bb080b 100%);
            color: #fbf9f4;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 4px 10px rgba(139, 0, 0, 0.16);
        }

        .plita-brand-meta {
            display: flex;
            flex-direction: column;
            gap: 2px;
            min-width: 0;
        }

        .plita-brand-title {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.25;
            color: #1f1a17;
        }

        .plita-brand-sub {
            margin: 0;
            font-size: 12px;
            font-weight: 600;
            color: #8b0000;
        }

        .plita-panel-date {
            background: #f5efe4;
            border: 1px solid #e6dfd6;
            color: #4b3f39;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .plita-panel-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding-top: 12px;
            border-top: 1px solid #ede6dc;
        }

        .plita-panel-context {
            margin: 0;
            font-size: 13px;
            color: #5c4f47;
            font-weight: 500;
            line-height: 1.4;
        }

        .plita-panel-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .plita-panel-btn {
            display: inline-flex;
            align-items: center;
            padding: 7px 14px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            background: linear-gradient(135deg, #8b0000 0%, #bb080b 100%);
            color: #ffffff;
            border: 1px solid #8b0000;
            box-shadow: 0 2px 8px rgba(139, 0, 0, 0.16);
            transition: filter 0.15s ease;
        }

        .plita-panel-btn:hover {
            filter: brightness(1.06);
        }

        .plita-panel-btn--secondary {
            background: #ffffff;
            color: #8b0000;
            border-color: #dfd7cc;
            box-shadow: none;
        }

        .plita-panel-btn--secondary:hover {
            background: #f5f1e9;
            filter: none;
        }

        @media (max-width: 640px) {
            .plita-panel-card {
                padding: 16px;
            }

            .plita-panel-actions {
                width: 100%;
            }
        }
    </style>

    <div class="plita-panel-card">
        <div class="plita-panel-top">
            <div class="plita-panel-brand">
                <div class="plita-brand-mark" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7" rx="1"/>
                        <rect x="14" y="3" width="7" height="7" rx="1"/>
                        <rect x="3" y="14" width="7" height="7" rx="1"/>
                        <path d="M14 14h3v3h-3z"/>
                        <path d="M20 14v3h1"/>
                        <path d="M14 20h7"/>
                    </svg>
                </div>

                <div class="plita-brand-meta">
                    <h2 class="plita-brand-title">{{ $this->judul() }}</h2>
                    <p class="plita-brand-sub">PLITA &bull; Pemantauan Siswa Terpadu &bull; SDN 3 Ciherang</p>
                </div>
            </div>

            <span class="plita-panel-date">{{ $this->tanggalHariIni() }}</span>
        </div>

        <div class="plita-panel-bottom">
            <p class="plita-panel-context">{{ $this->subjudul() }}</p>

            <div class="plita-panel-actions">
                @foreach ($this->aksi() as $tombol)
                    <a
                        href="{{ $tombol['url'] }}"
                        class="plita-panel-btn {{ $loop->first ? '' : 'plita-panel-btn--secondary' }}"
                    >
                        {{ $tombol['label'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</x-filament-widgets::widget>
