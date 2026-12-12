<x-filament-panels::page>
    @include('filament.partials.nav-halaman')

    <style>
        .plita-rekap-wrap {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .plita-rekap-card {
            background: #ffffff;
            border: 1px solid #e6dfd6;
            border-radius: 16px;
            padding: 20px 24px;
            box-shadow: 0 2px 10px rgba(31, 26, 23, 0.04);
        }

        .plita-rekap-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 14px;
            align-items: end;
        }

        .plita-rekap-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .plita-rekap-label {
            font-size: 13px;
            font-weight: 600;
            color: #4b3f39;
        }

        .plita-rekap-control {
            width: 100%;
            box-sizing: border-box;
            min-height: 42px;
            padding: 8px 12px;
            font-size: 14px;
            color: #1f1a17;
            background: #fbf9f4;
            border: 1px solid #dfd7cc;
            border-radius: 10px;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
        }

        .plita-rekap-control:focus {
            outline: none;
            background: #ffffff;
            border-color: #991b1b;
            box-shadow: 0 0 0 3px rgba(153, 27, 27, 0.12);
        }

        .plita-rekap-readonly {
            display: flex;
            align-items: center;
            min-height: 42px;
            padding: 8px 12px;
            font-size: 14px;
            font-weight: 600;
            color: #4b3f39;
            background: #fbf9f4;
            border: 1px solid #e6dfd6;
            border-radius: 10px;
        }

        .plita-rekap-error {
            font-size: 12px;
            color: #991b1b;
            font-weight: 600;
        }

        .plita-rekap-actions {
            display: flex;
            align-items: center;
        }

        .plita-rekap-summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(165px, 1fr));
            gap: 14px;
        }

        .plita-rekap-stat {
            background: #ffffff;
            border: 1px solid #e6dfd6;
            border-radius: 16px;
            padding: 18px 20px;
            box-shadow: 0 2px 10px rgba(31, 26, 23, 0.04);
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .plita-rekap-stat-head {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .plita-rekap-dot {
            width: 9px;
            height: 9px;
            border-radius: 999px;
            flex-shrink: 0;
        }

        .plita-rekap-dot--hadir { background: #15803d; }
        .plita-rekap-dot--sakit { background: #b45309; }
        .plita-rekap-dot--izin { background: #0369a1; }
        .plita-rekap-dot--alpa { background: #991b1b; }

        .plita-rekap-stat-label {
            font-size: 13px;
            font-weight: 600;
            color: #5c4f47;
        }

        .plita-rekap-stat-value {
            font-size: 26px;
            font-weight: 700;
            line-height: 1.15;
            color: #1f1a17;
            font-variant-numeric: tabular-nums;
        }

        .plita-rekap-header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 16px;
        }

        .plita-rekap-title {
            font-size: 16px;
            font-weight: 700;
            color: #1f1a17;
            margin: 0;
        }

        .plita-rekap-period {
            font-size: 13px;
            color: #4b3f39;
            background: #fbf9f4;
            border: 1px solid #e6dfd6;
            padding: 6px 12px;
            border-radius: 999px;
            font-weight: 600;
        }

        .plita-rekap-empty {
            background: #fbf9f4;
            border: 1px solid #e6dfd6;
            color: #4b3f39;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            font-size: 14px;
            font-weight: 500;
        }

        .plita-rekap-scroll {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #e6dfd6;
            border-radius: 12px;
        }

        .plita-rekap-table {
            width: 100%;
            min-width: 560px;
            border-collapse: collapse;
            text-align: left;
            background: #ffffff;
            color: #1f1a17;
            font-size: 14px;
        }

        .plita-rekap-table th {
            background: #fbf9f4;
            color: #3b2f2a;
            font-weight: 700;
            padding: 13px 16px;
            border-bottom: 1px solid #e6dfd6;
            white-space: nowrap;
        }

        .plita-rekap-table td {
            padding: 12px 16px;
            border-bottom: 1px solid #f0ede8;
        }

        .plita-rekap-table tbody tr:hover {
            background: #fbf9f4;
        }

        .plita-rekap-table tfoot td {
            background: #fbf9f4;
            font-weight: 700;
            border-top: 1px solid #e6dfd6;
            border-bottom: 0;
        }

        .plita-rekap-num {
            text-align: center;
            font-variant-numeric: tabular-nums;
            font-weight: 600;
        }

        @media (max-width: 640px) {
            .plita-rekap-card {
                padding: 16px;
            }

            .plita-rekap-actions {
                width: 100%;
            }

            .plita-rekap-actions > button {
                width: 100%;
                justify-content: center;
            }
        }
    </style>

    @php($daftarKelas = $this->daftarKelas())
    @php($guruSatuKelas = auth()->user()?->peran === 'guru' && $daftarKelas->count() === 1)

    <div class="plita-rekap-wrap">
        <div class="plita-rekap-card">
            @if ($daftarKelas->isEmpty())
                <div class="plita-rekap-empty">
                    Anda belum ditugaskan sebagai wali kelas.
                </div>
            @else
                <form wire:submit="tampilkan" class="plita-rekap-form">
                    <div class="plita-rekap-field">
                        <label class="plita-rekap-label" for="rekap-kelas">Kelas</label>
                        @if ($guruSatuKelas)
                            <div class="plita-rekap-readonly">{{ $daftarKelas->first() }}</div>
                        @else
                            <select id="rekap-kelas" class="plita-rekap-control" wire:model="idKelas">
                                <option value="">Pilih kelas</option>
                                @foreach ($daftarKelas as $id => $nama)
                                    <option value="{{ $id }}">{{ $nama }}</option>
                                @endforeach
                            </select>
                        @endif
                        @error('idKelas')
                            <span class="plita-rekap-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="plita-rekap-field">
                        <label class="plita-rekap-label" for="rekap-dari">Dari Tanggal</label>
                        <input id="rekap-dari" class="plita-rekap-control" type="date" wire:model="dari">
                        @error('dari')
                            <span class="plita-rekap-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="plita-rekap-field">
                        <label class="plita-rekap-label" for="rekap-sampai">Sampai Tanggal</label>
                        <input id="rekap-sampai" class="plita-rekap-control" type="date" wire:model="sampai">
                        @error('sampai')
                            <span class="plita-rekap-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="plita-rekap-actions">
                        <x-filament::button type="submit">Tampilkan</x-filament::button>
                    </div>
                </form>
            @endif
        </div>

        @if ($tampil && $idKelas && $daftarKelas->has($idKelas))
            @php($baris = $this->baris())
            @php($namaKelas = $daftarKelas->get($idKelas, '-'))
            @php($totalHadir = $baris->sum('hadir'))
            @php($totalSakit = $baris->sum('sakit'))
            @php($totalIzin = $baris->sum('izin'))
            @php($totalAlpa = $baris->sum('alpa'))

            <div class="plita-rekap-summary">
                <div class="plita-rekap-stat">
                    <div class="plita-rekap-stat-head">
                        <span class="plita-rekap-dot plita-rekap-dot--hadir" aria-hidden="true"></span>
                        <span class="plita-rekap-stat-label">Total Hadir</span>
                    </div>
                    <strong class="plita-rekap-stat-value">{{ $totalHadir }}</strong>
                </div>
                <div class="plita-rekap-stat">
                    <div class="plita-rekap-stat-head">
                        <span class="plita-rekap-dot plita-rekap-dot--sakit" aria-hidden="true"></span>
                        <span class="plita-rekap-stat-label">Total Sakit</span>
                    </div>
                    <strong class="plita-rekap-stat-value">{{ $totalSakit }}</strong>
                </div>
                <div class="plita-rekap-stat">
                    <div class="plita-rekap-stat-head">
                        <span class="plita-rekap-dot plita-rekap-dot--izin" aria-hidden="true"></span>
                        <span class="plita-rekap-stat-label">Total Izin</span>
                    </div>
                    <strong class="plita-rekap-stat-value">{{ $totalIzin }}</strong>
                </div>
                <div class="plita-rekap-stat">
                    <div class="plita-rekap-stat-head">
                        <span class="plita-rekap-dot plita-rekap-dot--alpa" aria-hidden="true"></span>
                        <span class="plita-rekap-stat-label">Total Alpa</span>
                    </div>
                    <strong class="plita-rekap-stat-value">{{ $totalAlpa }}</strong>
                </div>
            </div>

            <div class="plita-rekap-card">
                <div class="plita-rekap-header">
                    <h3 class="plita-rekap-title">Rekap Kehadiran &mdash; {{ $namaKelas }} ({{ $baris->count() }} siswa)</h3>
                    <span class="plita-rekap-period">{{ $this->periodeTampil() }}</span>
                </div>

                @if ($totalHadir + $totalSakit + $totalIzin + $totalAlpa === 0)
                    <div class="plita-rekap-empty">
                        Tidak ada data pada periode itu.
                    </div>
                @else
                    <div class="plita-rekap-scroll">
                        <table class="plita-rekap-table">
                            <thead>
                                <tr>
                                    <th>NIS</th>
                                    <th>Nama</th>
                                    <th class="plita-rekap-num">Hadir</th>
                                    <th class="plita-rekap-num">Sakit</th>
                                    <th class="plita-rekap-num">Izin</th>
                                    <th class="plita-rekap-num">Alpa</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($baris as $s)
                                    <tr>
                                        <td>{{ $s->nis }}</td>
                                        <td>{{ $s->nama }}</td>
                                        <td class="plita-rekap-num">{{ $s->hadir }}</td>
                                        <td class="plita-rekap-num">{{ $s->sakit }}</td>
                                        <td class="plita-rekap-num">{{ $s->izin }}</td>
                                        <td class="plita-rekap-num">{{ $s->alpa }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="2">Total</td>
                                    <td class="plita-rekap-num">{{ $totalHadir }}</td>
                                    <td class="plita-rekap-num">{{ $totalSakit }}</td>
                                    <td class="plita-rekap-num">{{ $totalIzin }}</td>
                                    <td class="plita-rekap-num">{{ $totalAlpa }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endif
            </div>
        @endif
    </div>
</x-filament-panels::page>
