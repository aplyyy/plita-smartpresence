{{-- Gaya dan animasi bersama untuk panel Operator dan Guru --}}
<style>
    @keyframes plita-muncul { from { opacity: 0; transform: translateY(18px) } to { opacity: 1; transform: none } }
    @keyframes plita-melayang { 50% { transform: translateY(-10px) rotate(3deg) } }

    .fi-wi-widget, .fi-ta-ctn, .fi-page-content > .fi-section, .plita-muncul { animation: plita-muncul .5s ease-out backwards }
    .fi-wi-widget:nth-child(2) { animation-delay: .08s }
    .fi-wi-widget:nth-child(3) { animation-delay: .16s }
    .fi-wi-widget:nth-child(4) { animation-delay: .24s }

    .fi-wi-stats-overview-stat, .plita-angka { animation: plita-muncul .5s ease-out backwards; transition: transform .2s, box-shadow .2s }
    .fi-wi-stats-overview-stat:nth-child(2), .plita-angka:nth-child(2) { animation-delay: .08s }
    .fi-wi-stats-overview-stat:nth-child(3), .plita-angka:nth-child(3) { animation-delay: .16s }
    .fi-wi-stats-overview-stat:nth-child(4), .plita-angka:nth-child(4) { animation-delay: .24s }
    .fi-wi-stats-overview-stat:hover, .plita-angka:hover { transform: translateY(-4px); box-shadow: 0 14px 28px -12px rgba(127,10,12,.35) }

    .fi-section, .fi-ta-ctn, .fi-wi-stats-overview-stat { border-radius: 1.25rem }
    .fi-sidebar-item-btn { transition: transform .15s, background-color .15s }
    .fi-sidebar-item-btn:hover { transform: translateX(4px) }
    .fi-ta-row { transition: background-color .15s }

    .plita-kepala { display: flex; justify-content: space-between; align-items: center; gap: 16px; color: #fff;
        padding: 24px 28px; border-radius: 1.5rem; background: linear-gradient(120deg, #e4262c, #7f0608); overflow: hidden }
    .plita-kepala h2 { font-size: 1.7rem; font-weight: 800; line-height: 1.3 }
    .plita-kecil { opacity: .85; font-size: .9rem }
    .plita-melayang { opacity: .8; flex: none; animation: plita-melayang 3.5s ease-in-out infinite }

    .plita-deret { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 12px }
    .plita-angka { background: #fff; border-radius: 1.25rem; padding: 16px 20px; border-left: 6px solid var(--warna) }
    .plita-angka span { display: block; font-size: .85rem; color: #6b7280 }
    .plita-angka strong { font-size: 2rem; font-weight: 800; color: var(--warna) }

    .plita-saring { display: flex; gap: 12px; flex-wrap: wrap; align-items: center }
    .plita-saring select, .plita-saring input { border: 1px solid #d1d5db; border-radius: .75rem; padding: 8px 12px; background: #fff; color: #111 }
    .plita-saring select { padding-right: 36px }

    .plita-tabel { width: 100%; border-collapse: collapse; text-align: left; background: #fff; color: #111; border-radius: 1.25rem; overflow: hidden }
    .plita-tabel th, .plita-tabel td { padding: 12px 16px; border-bottom: 1px solid #f1e5e3 }
    .plita-tabel th { background: #fbf1ef; color: #8f2a2c }
    .plita-tabel tr { animation: plita-muncul .4s ease-out backwards }

    .dark .plita-angka, .dark .plita-tabel { background: #18181b; color: #f4f4f5 }
    .dark .plita-tabel th { background: #27272a; color: #fca5a5 }
    .dark .plita-tabel th, .dark .plita-tabel td { border-color: #27272a }
    .dark .plita-saring select, .dark .plita-saring input { background: #18181b; color: #f4f4f5; border-color: #3f3f46 }

    @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation: none !important; transition: none !important } }
</style>
