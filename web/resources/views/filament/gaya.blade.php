{{-- Gaya bersama panel Operator dan Guru, mengikuti desain Figma "PLITA Final" --}}
<style>
    @keyframes plita-muncul { from { opacity: 0; transform: translateY(14px) } to { opacity: 1; transform: none } }

    .fi-body { background: linear-gradient(160deg, #fdfaf7, #f4ebe5) fixed }

    /* Bilah samping merah */
    .fi-sidebar.fi-sidebar { background: linear-gradient(165deg, #e4262c 0%, #bb080b 45%, #6e0406 100%); overflow: hidden }
    .fi-sidebar::after { content: ""; position: absolute; width: 230px; height: 230px; border-radius: 50%; left: -90px; bottom: 40px; background: rgba(255,255,255,.07); pointer-events: none }
    @media (min-width: 1024px) { .fi-sidebar.fi-sidebar { margin: 14px 0 14px 14px; height: calc(100dvh - 28px); border-radius: 24px; top: 14px } }
    .fi-sidebar-header { background: transparent !important; box-shadow: none !important; --tw-ring-shadow: none }
    .fi-sidebar-nav { position: relative; z-index: 1 }
    .fi-sidebar-item-btn, .fi-sidebar-footer .fi-user-menu-trigger { border-radius: 12px; transition: background-color .15s, transform .15s }
    .fi-sidebar-item-btn .fi-sidebar-item-label, .fi-sidebar-item-btn .fi-sidebar-item-icon, .fi-sidebar-footer .fi-user-menu-trigger * { color: #fff !important }
    .fi-sidebar-item-btn:hover { background: rgba(255,255,255,.14) !important; transform: translateX(3px) }
    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn { background: #fff !important; box-shadow: 0 8px 18px rgba(0,0,0,.18) }
    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-sidebar-item-label,
    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-sidebar-item-icon { color: #bb080b !important; font-weight: 700 }
    .fi-sidebar-footer { position: relative; z-index: 1 }
    .plita-merek { display: flex; align-items: center; gap: 10px; color: #fff; line-height: 1.15 }
    .plita-merek i { display: grid; place-items: center; width: 34px; height: 34px; border-radius: 10px; background: #fff; color: #bb080b; font-style: normal; font-weight: 800; font-size: 13px }
    .plita-merek b { display: block; font-size: 15px }
    .plita-merek small { display: block; font-size: 11px; opacity: .85; font-weight: 500 }
    @media (max-width: 1023px) { .fi-topbar .plita-merek { color: #bb080b } .fi-topbar .plita-merek i { background: #bb080b; color: #fff } }

    /* Judul halaman dan penanda pengguna */
    .fi-header-heading { font-weight: 800; color: #1f1a1a }
    .plita-pengguna { display: flex; justify-content: flex-end; margin-bottom: -14px }
    .plita-pengguna > div { display: flex; align-items: center; gap: 10px; background: #fff; border-radius: 999px; padding: 6px 16px 6px 6px; box-shadow: 0 8px 22px rgba(90,15,15,.08); font-size: 12px; line-height: 1.25 }
    .plita-pengguna i { display: grid; place-items: center; width: 32px; height: 32px; border-radius: 50%; background: #bb080b; color: #fff; font-style: normal; font-weight: 700 }
    .plita-pengguna span { display: block; color: #7a6e6c; font-size: 11px }

    /* Kartu dan tabel */
    .fi-section, .fi-ta-ctn, .plita-kartu { background: #fff; border: 0; border-radius: 18px; box-shadow: 0 10px 28px -14px rgba(90,15,15,.18) }
    .fi-ta-ctn { overflow: hidden }
    .plita-kartu { padding: 18px 20px; animation: plita-muncul .45s ease-out backwards; color: #1f1a1a }
    .fi-ta-table thead tr, .plita-tabel th { background: #fbf1ef }
    .fi-ta-table thead th, .fi-ta-table thead th * , .plita-tabel th { color: #8f2a2c; font-weight: 700 }
    .fi-ta-row:hover { background: #fdf7f5 }
    .plita-tabel { width: 100%; border-collapse: collapse; text-align: left; font-size: 14px }
    .plita-tabel th, .plita-tabel td { padding: 12px 14px; border-bottom: 1px solid #f3e7e4 }
    .plita-gulung { overflow-x: auto }

    /* Kartu angka: yang pertama merah */
    .plita-deret { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px }
    .plita-angka, .fi-wi-stats-overview-stat { background: #fff; border: 0; border-radius: 18px; box-shadow: 0 10px 28px -14px rgba(90,15,15,.18); animation: plita-muncul .45s ease-out backwards; transition: transform .2s }
    .plita-angka { padding: 16px 20px; color: #1f1a1a }
    .plita-angka:hover, .fi-wi-stats-overview-stat:hover { transform: translateY(-3px) }
    .plita-angka span { display: block; font-size: 13px; color: #7a6e6c }
    .plita-angka strong { font-size: 30px; font-weight: 800 }
    .plita-angka:first-child, .fi-grid-col:first-child > .fi-sc-component > .fi-wi-stats-overview-stat { background: linear-gradient(125deg, #e4262c, #8f070a) }
    .plita-angka:first-child, .plita-angka:first-child span,
    .fi-grid-col:first-child > .fi-sc-component > .fi-wi-stats-overview-stat * { color: #fff !important }

    /* Saringan */
    .plita-saring { display: flex; gap: 12px; flex-wrap: wrap; align-items: end }
    .plita-saring label { display: flex; flex-direction: column; gap: 4px; font-size: 12px; font-weight: 600; color: #4b3f39 }
    .plita-saring select, .plita-saring input { border: 1px solid #eadfdb; border-radius: 12px; padding: 9px 14px; background: #fff; color: #1f1a1a; min-width: 180px }
    .plita-galat { color: #bb080b; font-size: 12px }

    /* Batang persentase per kelas */
    .plita-batang { display: flex; justify-content: space-around; gap: 12px; align-items: flex-end; text-align: center; font-size: 12px }
    .plita-batang .lajur { width: 46px; height: 140px; margin: 6px auto; border-radius: 12px; background: #f8ecea; display: flex; align-items: flex-end; overflow: hidden }
    .plita-batang .isi { width: 100%; border-radius: 12px; background: linear-gradient(170deg, #f0474c, #a80609) }

    @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation: none !important; transition: none !important } }
</style>
