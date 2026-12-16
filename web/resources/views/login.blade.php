<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · PLITA</title>
    <link rel="icon" href="{{ file_exists(public_path('logo.png')) ? asset('logo.png') : asset('favicon.ico') }}">
    <style>
        @keyframes muncul { from { opacity: 0; transform: translateY(20px) } to { opacity: 1; transform: none } }
        @keyframes pindai { 0%, 100% { top: 12% } 50% { top: 84% } }
        @keyframes datang { from { opacity: 0; transform: translateX(24px) } }
        * { box-sizing: border-box; margin: 0 }
        body { font-family: system-ui, "Segoe UI", sans-serif; min-height: 100vh; display: grid; grid-template-columns: 1.1fr 1fr; background: #f0ede8; color: #1f1a1a }
        .merah { position: relative; overflow: hidden; color: #fff; background: linear-gradient(135deg, #e4262c, #6e0406); display: flex; flex-direction: column; justify-content: center; align-items: center; gap: 28px; padding: 40px; text-align: center }
        .merah::before, .merah::after { content: ""; position: absolute; border-radius: 50%; background: rgba(255,255,255,.08); width: 380px; height: 380px }
        .merah::before { top: -140px; right: -100px }
        .merah::after { bottom: -160px; left: -120px }
        h1 { font-size: 4rem; font-weight: 900; letter-spacing: 1px }
        .kartu { position: relative; background: #fff; color: #1f1a1a; border-radius: 20px; padding: 20px; box-shadow: 0 30px 60px rgba(0,0,0,.35); z-index: 1 }
        .kartu svg { display: block }
        .garis { position: absolute; left: 12px; right: 12px; height: 4px; border-radius: 2px; background: #ff4b50; box-shadow: 0 0 18px 4px #ff4b50; animation: pindai 2.4s ease-in-out 2 }
        .pesan { background: #fff; color: #1f1a1a; border-radius: 20px; padding: 12px 20px; box-shadow: 0 16px 32px rgba(0,0,0,.3); animation: datang .5s ease-out 1s backwards; z-index: 1; font-size: .95rem }
        .pesan b { color: #15803d }
        main { display: grid; place-items: center; padding: 32px }
        form { width: min(420px, 100%); background: #fff; border-radius: 20px; padding: 36px; box-shadow: 0 24px 60px rgba(90,15,15,.14); animation: muncul .6s ease-out }
        form h2 { font-size: 1.9rem }
        form p { color: #6b5f5d; margin: 4px 0 20px }
        label { display: block; font-weight: 600; font-size: .9rem; margin-bottom: 14px }
        input { width: 100%; margin-top: 6px; padding: 14px; font-size: 1rem; border: 2px solid #eadfdb; border-radius: 12px; transition: border-color .2s, box-shadow .2s }
        input:focus { outline: none; border-color: #bb080b; box-shadow: 0 0 0 4px rgba(187,8,11,.14) }
        button { width: 100%; padding: 15px; margin-top: 8px; font-size: 1rem; font-weight: 700; color: #fff; border: 0; border-radius: 12px; cursor: pointer; background: #bb080b; transition: background-color .15s, transform .1s }
        .uji { margin-top: 22px; padding-top: 16px; border-top: 1px dashed #d9d2c8; font-size: .8rem; color: #6b5f5d }
        .uji div { display: flex; gap: 8px; margin-top: 8px }
        .uji button { margin: 0; padding: 10px; font-size: .85rem; background: #fff; color: #bb080b; border: 1px solid #bb080b }
        button:hover { background: #8f070a }
        .uji button:hover { background: #fbf1ef }
        button:active { transform: translateY(1px) }
        button:focus-visible { outline: 3px solid rgba(187,8,11,.45); outline-offset: 2px }
        .galat { color: #bb080b; margin: 0 0 8px }
        @media (max-width: 820px) { body { grid-template-columns: 1fr } .kartu, .pesan { display: none } .merah { padding: 32px 20px } h1 { font-size: 2.8rem } main { padding: 20px } }
        .merah { align-items: flex-start; text-align: left; margin: 20px 0 20px 20px; border-radius: 20px; padding: 48px 56px }
        .judul { position: relative; z-index: 1; display: grid; gap: 10px; max-width: 420px }
        .judul p { line-height: 1.5 } .judul small { opacity: .85 }
        .judul img { width: 72px; height: 72px; border-radius: 20px; background: #fff; padding: 8px; object-fit: contain }
        .peraga { position: relative; z-index: 1; width: 420px; max-width: 100%; height: 310px }
        .tali { position: absolute; left: 48px; top: 0; width: 8px; height: 110px; background: #f4a6a8; transform: rotate(-30deg); transform-origin: bottom; border-radius: 4px }
        .tali.kanan { left: 100px; transform: rotate(30deg) }
        .peraga .kartu { position: absolute; left: 0; top: 104px; width: 164px; padding: 0 0 12px; border-radius: 12px; text-align: center; overflow: hidden }
        .peraga .kartu .atas { background: #bb080b; color: #fff; font-weight: 700; font-size: .8rem; padding: 9px }
        .peraga .kartu svg { margin: 10px auto 8px } .peraga .kartu b, .peraga .kartu small { display: block } .peraga .kartu small { color: #6b5f5d; font-size: .75rem }
        .peraga .pesan { position: absolute; left: 172px; top: 140px; display: flex; gap: 10px; align-items: center; font-size: .82rem; text-align: left; white-space: nowrap }
        .peraga .pesan.dua { top: 208px; left: 160px; animation-delay: 1.6s }
        .pesan i { display: grid; place-items: center; width: 28px; height: 28px; border-radius: 50%; background: #16a34a; color: #fff; font-style: normal }
        .pesan.dua i { background: #bb080b } .pesan small { display: block; color: #6b5f5d }
        @media (max-width: 820px) { .peraga { display: none } .merah { margin: 0; border-radius: 0; padding: 32px 24px } }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation: none !important; transition: none !important } }
    </style>
</head>
<body>
    <section class="merah">
        <div class="judul">
            {{-- Logo dari Kania: web/public/logo.png. Selama belum ada, cukup tulisan PLITA. --}}
            @if (file_exists(public_path('logo.png')))
                <img src="{{ asset('logo.png') }}" alt="Logo PLITA">
            @endif
            <h1>PLITA</h1>
            <b>Pemantauan Siswa Terpadu</b>
            <p>Kartu QR siswa dipindai guru, orang tua langsung tahu lewat WhatsApp.</p>
            <small>SDN 3 Ciherang</small>
        </div>
        <div class="peraga" aria-hidden="true">
            <span class="tali"></span><span class="tali kanan"></span>
            <div class="kartu">
                <div class="atas">SDN 3 Ciherang</div>
                <svg viewBox="0 0 21 21" width="130" height="130" fill="#1f1a1a" shape-rendering="crispEdges">
                <path d="M0 0h7v7H0zM1 1v5h5V1zM2 2h3v3H2zM14 0h7v7h-7zM15 1v5h5V1zM16 2h3v3h-3zM0 14h7v7H0zM1 15v5h5v-5zM2 16h3v3H2z" fill-rule="evenodd"/>
                <path d="M8 0h2v1H8zM11 1h2v2h-2zM8 3h1v3H8zM10 4h2v1h-2zM9 7h3v2H9zM0 8h2v2H0zM3 9h3v1H3zM13 8h2v3h-2zM17 8h4v1h-4zM6 10h4v2H6zM1 12h3v1H1zM16 11h3v3h-3zM9 13h2v3H9zM12 12h3v1h-3zM13 15h4v2h-4zM19 15h2v3h-2zM8 18h3v1H8zM12 19h2v2h-2zM16 19h3v2h-3z"/>
            </svg>
                <b>Ahmad Fauzi</b><small>Kelas 1</small>
                <span class="garis"></span>
            </div>
            <div class="pesan"><i>✓</i><div><b>Ahmad sudah datang</b><small>WhatsApp orang tua · 06.48</small></div></div>
            <div class="pesan dua"><i>✓</i><div><b>Ahmad sudah pulang</b><small>WhatsApp orang tua · 12.15</small></div></div>
        </div>
    </section>
    <main>
        <form method="POST" action="/login">
            @csrf
            <h2>Masuk</h2>
            <p>Operator dan Guru masuk lewat halaman ini.</p>
            <label>Username <input name="username" value="{{ old('username') }}" required autofocus></label>
            <label>Password <input name="password" type="password" required></label>
            @error('username') <p class="galat">{{ $message }}</p> @enderror
            <button>Masuk</button>
            @if (app()->environment('local'))
                {{-- Hanya muncul di laptop (APP_ENV=local). Akun contoh dari DatabaseSeeder. --}}
                <div class="uji">
                    Masuk cepat (mode uji)
                    <div>
                        <button type="button" data-u="operator">Operator</button>
                        <button type="button" data-u="guru1">Guru</button>
                    </div>
                </div>
                <script>
                    document.querySelectorAll('.uji [data-u]').forEach(function (b) {
                        b.addEventListener('click', function () {
                            var f = b.closest('form');
                            f.username.value = b.dataset.u;
                            f.password.value = 'rahasia-lokal-123';
                            f.submit();
                        });
                    });
                </script>
            @endif
        </form>
    </main>
</body>
</html>
