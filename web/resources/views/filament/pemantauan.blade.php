<x-filament-panels::page>
    <style>
        .plita-monitor {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .plita-filter-card {
            background: #ffffff;
            border: 1px solid #e6dfd6;
            border-top: 3px solid #bb080b;
            border-radius: 14px;
            padding: 18px 22px;
            box-shadow: 0 4px 14px rgba(31, 26, 23, 0.04);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }

        .plita-filter-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .plita-filter-label {
            font-size: 13px;
            font-weight: 600;
            color: #4b3f39;
        }

        .plita-date-input {
            background: #f5f1e9;
            color: #1f1a17;
            border: 1px solid #d7cfc4;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 14px;
            min-height: 40px;
        }

        .plita-date-input:focus {
            outline: 2px solid #8b0000;
            outline-offset: 1px;
            background: #ffffff;
        }

        .plita-filter-meta {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 6px;
        }

        .plita-filter-note {
            font-size: 13px;
            color: #4b3f39;
            background: #f5f1e9;
            padding: 8px 12px;
            border-radius: 8px;
            font-weight: 500;
        }

        .plita-filter-warn {
            font-size: 12px;
            color: #8b0000;
            background: #fef2f2;
            border: 1px solid #fecaca;
            padding: 6px 10px;
            border-radius: 8px;
            font-weight: 600;
        }

        .plita-summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(175px, 1fr));
            gap: 12px;
        }

        .plita-stat-card {
            background: #ffffff;
            border: 1px solid #e6dfd6;
            border-radius: 12px;
            padding: 16px 18px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            border-left: 4px solid #991b1b;
        }

        .plita-stat-card--hadir { border-left-color: #15803d; }
        .plita-stat-card--izin { border-left-color: #b45309; }
        .plita-stat-card--alpa { border-left-color: #991b1b; }
        .plita-stat-card--belum { border-left-color: #78716c; background: #fbf9f4; }

        .plita-stat-label {
            font-size: 13px;
            font-weight: 600;
            color: #6b5f57;
        }

        .plita-stat-value {
            font-size: 26px;
            font-weight: 700;
            line-height: 1.2;
            color: #1f1a17;
            font-variant-numeric: tabular-nums;
        }

        .plita-stat-sub {
            font-size: 12px;
            color: #6b5f57;
            font-variant-numeric: tabular-nums;
        }

        @media (max-width: 640px) {
            .plita-filter-card {
                flex-direction: column;
                align-items: stretch;
            }

            .plita-filter-meta {
                align-items: flex-start;
            }

            .plita-date-input {
                width: 100%;
                box-sizing: border-box;
            }
        }
    </style>

    @php($ringkasan = $this->ringkasan())
    @php($totalSiswa = array_sum($ringkasan))
    @php($persenHadir = $totalSiswa > 0 ? round(($ringkasan['Hadir'] / $totalSiswa) * 100) : 0)

    <div class="plita-monitor">
        <div class="plita-filter-card">
            <div class="plita-filter-field">
                <label class="plita-filter-label" for="tanggal-pemantauan">Tanggal Pemantauan</label>
                <input id="tanggal-pemantauan" class="plita-date-input" type="date" wire:model.live="tanggal">
            </div>

            <div class="plita-filter-meta">
                <div class="plita-filter-note">
                    {{ $this->tanggalTampil() }} &bull; {{ $totalSiswa }} siswa aktif ({{ $persenHadir }}% hadir)
                </div>

                @unless ($this->bolehUbahTanggal())
                    <div class="plita-filter-warn">
                        Tanggal melebihi hari ini — perubahan status dinonaktifkan.
                    </div>
                @endunless
            </div>
        </div>

        <div class="plita-summary-grid">
            @foreach ($ringkasan as $nama => $jumlah)
                @php($persen = $totalSiswa > 0 ? round(($jumlah / $totalSiswa) * 100) : 0)
                @php($modifier = match ($nama) {
                    'Hadir' => 'plita-stat-card--hadir',
                    'Sakit dan izin' => 'plita-stat-card--izin',
                    'Alpa' => 'plita-stat-card--alpa',
                    default => 'plita-stat-card--belum',
                })
                <div class="plita-stat-card {{ $modifier }}">
                    <span class="plita-stat-label">{{ $nama }}</span>
                    <strong class="plita-stat-value">{{ $jumlah }}</strong>
                    <span class="plita-stat-sub">{{ $persen }}% dari {{ $totalSiswa }} siswa</span>
                </div>
            @endforeach
        </div>

        <div>
            {{ $this->table }}
        </div>
    </div>
</x-filament-panels::page>
