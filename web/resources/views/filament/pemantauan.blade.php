<x-filament-panels::page>
    @include('filament.partials.nav-halaman')

    <style>
        .plita-monitor {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .plita-filter-card {
            background: #ffffff;
            border: 1px solid #e6dfd6;
            border-radius: 16px;
            padding: 20px 24px;
            box-shadow: 0 2px 10px rgba(31, 26, 23, 0.04);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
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
            background: #fbf9f4;
            color: #1f1a17;
            border: 1px solid #dfd7cc;
            border-radius: 10px;
            padding: 8px 12px;
            font-size: 14px;
            min-height: 42px;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
        }

        .plita-date-input:focus {
            outline: none;
            background: #ffffff;
            border-color: #991b1b;
            box-shadow: 0 0 0 3px rgba(153, 27, 27, 0.12);
        }

        .plita-filter-meta {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 8px;
        }

        .plita-filter-note {
            font-size: 13px;
            color: #4b3f39;
            background: #fbf9f4;
            border: 1px solid #e6dfd6;
            padding: 8px 14px;
            border-radius: 999px;
            font-weight: 600;
        }

        .plita-filter-warn {
            font-size: 12px;
            color: #991b1b;
            background: #fef2f2;
            border: 1px solid #fecaca;
            padding: 6px 12px;
            border-radius: 10px;
            font-weight: 600;
        }

        .plita-summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(185px, 1fr));
            gap: 14px;
        }

        .plita-stat-card {
            background: #ffffff;
            border: 1px solid #e6dfd6;
            border-radius: 16px;
            padding: 18px 20px;
            box-shadow: 0 2px 10px rgba(31, 26, 23, 0.04);
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .plita-stat-card--belum {
            background: #fbf9f4;
        }

        .plita-stat-head {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .plita-stat-dot {
            width: 9px;
            height: 9px;
            border-radius: 999px;
            flex-shrink: 0;
        }

        .plita-stat-dot--hadir { background: #15803d; }
        .plita-stat-dot--izin { background: #b45309; }
        .plita-stat-dot--alpa { background: #991b1b; }
        .plita-stat-dot--belum { background: #78716c; }

        .plita-stat-label {
            font-size: 13px;
            font-weight: 600;
            color: #5c4f47;
        }

        .plita-stat-value {
            font-size: 28px;
            font-weight: 700;
            line-height: 1.15;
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
                padding: 16px;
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
                        Tanggal melebihi hari ini &mdash; perubahan status dinonaktifkan.
                    </div>
                @endunless
            </div>
        </div>

        <div class="plita-summary-grid">
            @foreach ($ringkasan as $nama => $jumlah)
                @php($persen = $totalSiswa > 0 ? round(($jumlah / $totalSiswa) * 100) : 0)
                @php($dot = match ($nama) {
                    'Hadir' => 'plita-stat-dot--hadir',
                    'Sakit dan izin' => 'plita-stat-dot--izin',
                    'Alpa' => 'plita-stat-dot--alpa',
                    default => 'plita-stat-dot--belum',
                })
                <div class="plita-stat-card {{ $nama === 'Belum absen' ? 'plita-stat-card--belum' : '' }}">
                    <div class="plita-stat-head">
                        <span class="plita-stat-dot {{ $dot }}" aria-hidden="true"></span>
                        <span class="plita-stat-label">{{ $nama }}</span>
                    </div>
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
