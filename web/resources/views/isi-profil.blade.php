@php($akun = auth()->user())
@php($namaLengkap = $akun?->getFilamentName() ?? '-')
@php($inisial = mb_strtoupper(mb_substr(trim($namaLengkap), 0, 1)) ?: 'P')
@php($nomor = filled($akun?->guru?->nip) ? $akun->guru->nip : (filled($akun?->siswa?->nis) ? $akun->siswa->nis : '-'))
@php($kelas = $akun?->siswa?->kelas?->nama_kelas ?? $akun?->guru?->kelasWali->pluck('nama_kelas')->join(', '))
@php($kelasTampil = filled($kelas) ? $kelas : '-')

<style>
    .plita-profile-card {
        max-width: 720px;
        background: #ffffff;
        border: 1px solid #e6dfd6;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 6px 18px rgba(31, 26, 23, 0.05);
    }

    .plita-profile-banner {
        background: linear-gradient(135deg, #8b0000 0%, #bb080b 65%, #991b1b 100%);
        color: #ffffff;
        padding: 22px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .plita-profile-identity {
        display: flex;
        align-items: center;
        gap: 16px;
        min-width: 0;
    }

    .plita-profile-avatar {
        width: 56px;
        height: 56px;
        border-radius: 999px;
        background: #fbf9f4;
        color: #8b0000;
        font-size: 22px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .plita-profile-heading {
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-width: 0;
    }

    .plita-profile-name {
        margin: 0;
        font-size: 19px;
        font-weight: 700;
        line-height: 1.3;
        color: #ffffff;
    }

    .plita-profile-meta {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        font-size: 12px;
        color: #f5f1e9;
    }

    .plita-profile-role {
        display: inline-block;
        background: rgba(251, 249, 244, 0.22);
        color: #ffffff;
        padding: 3px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }

    .plita-profile-body {
        padding: 20px 24px;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 14px;
    }

    .plita-profile-item {
        background: #f5f1e9;
        border: 1px solid #e6dfd6;
        border-radius: 10px;
        padding: 14px 16px;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .plita-profile-label {
        font-size: 12px;
        font-weight: 600;
        color: #6b5f57;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .plita-profile-value {
        font-size: 15px;
        font-weight: 600;
        color: #1f1a17;
        word-break: break-word;
    }

    .plita-profile-footer {
        padding: 14px 24px;
        background: #fbf9f4;
        border-top: 1px solid #e6dfd6;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .plita-profile-school {
        font-size: 12px;
        color: #6b5f57;
        font-weight: 600;
    }

    .plita-profile-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .plita-profile-btn {
        display: inline-flex;
        align-items: center;
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid #d7cfc4;
        background: #ffffff;
        color: #1f1a17;
        cursor: pointer;
    }

    .plita-profile-btn:hover {
        background: #f0ede8;
    }

    .plita-profile-btn--danger {
        background: #8b0000;
        border-color: #8b0000;
        color: #ffffff;
    }

    .plita-profile-btn--danger:hover {
        background: #991b1b;
    }

    @media (max-width: 640px) {
        .plita-profile-banner,
        .plita-profile-body,
        .plita-profile-footer {
            padding: 16px;
        }
    }
</style>

<div class="plita-profile-card">
    <div class="plita-profile-banner">
        <div class="plita-profile-identity">
            <div class="plita-profile-avatar">{{ $inisial }}</div>
            <div class="plita-profile-heading">
                <h2 class="plita-profile-name">{{ $namaLengkap }}</h2>
                <div class="plita-profile-meta">
                    <span class="plita-profile-role">{{ ucfirst($akun?->peran ?? '-') }}</span>
                    <span>&bull;</span>
                    <span>{{ $akun?->username ?? '-' }} ({{ ucfirst($akun?->status ?? 'aktif') }})</span>
                </div>
            </div>
        </div>
    </div>

    <div class="plita-profile-body">
        <div class="plita-profile-item">
            <span class="plita-profile-label">Nama</span>
            <span class="plita-profile-value">{{ $namaLengkap }}</span>
        </div>

        <div class="plita-profile-item">
            <span class="plita-profile-label">NIP atau NIS</span>
            <span class="plita-profile-value">{{ $nomor }}</span>
        </div>

        <div class="plita-profile-item">
            <span class="plita-profile-label">Peran</span>
            <span class="plita-profile-value">{{ ucfirst($akun?->peran ?? '-') }}</span>
        </div>

        <div class="plita-profile-item">
            <span class="plita-profile-label">Kelas</span>
            <span class="plita-profile-value">{{ $kelasTampil }}</span>
        </div>
    </div>

    @if ($akun)
        <div class="plita-profile-footer">
            <span class="plita-profile-school">PLITA &bull; SDN 3 Ciherang</span>

            <div class="plita-profile-actions">
                <a href="{{ $akun->beranda() }}" class="plita-profile-btn">Kembali ke Beranda</a>

                <form method="POST" action="/keluar" style="margin:0">
                    @csrf
                    <button type="submit" class="plita-profile-btn plita-profile-btn--danger">Keluar</button>
                </form>
            </div>
        </div>
    @endif
</div>
