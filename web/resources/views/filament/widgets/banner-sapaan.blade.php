<x-filament-widgets::widget>
    <style>
        .plita-panel-card {
            height: 100%;
            background: #ffffff;
            color: #1f1a17;
            border: 1px solid #e6dfd6;
            border-top: 3px solid #bb080b;
            border-radius: 14px;
            padding: 18px 20px;
            box-shadow: 0 4px 16px rgba(31, 26, 23, 0.05);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 14px;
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
            border-radius: 11px;
            background: #f5f1e9;
            border: 1px solid #e6dfd6;
            color: #8b0000;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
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
            background: #fbf9f4;
            border: 1px solid #e6dfd6;
            color: #4b3f39;
            padding: 5px 11px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .plita-panel-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            padding-top: 12px;
            border-top: 1px solid #f0ede8;
        }

        .plita-panel-context {
            margin: 0;
            font-size: 13px;
            color: #5c4f47;
            font-weight: 500;
        }

        .plita-panel-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .plita-panel-btn {
            display: inline-flex;
            align-items: center;
            padding: 7px 13px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            background: #bb080b;
            color: #ffffff;
            border: 1px solid #bb080b;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .plita-panel-btn:hover {
            background: #8b0000;
            border-color: #8b0000;
        }

        .plita-panel-btn--secondary {
            background: #f5f1e9;
            color: #8b0000;
            border-color: #e6dfd6;
        }

        .plita-panel-btn--secondary:hover {
            background: #ebe4d8;
            border-color: #d7cfc4;
        }

        @media (max-width: 640px) {
            .plita-panel-card {
                padding: 15px 16px;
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
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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
