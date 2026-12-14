<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · PLITA</title>
    <style>
        @keyframes muncul { from { opacity: 0; transform: translateY(20px) } to { opacity: 1; transform: none } }
        @keyframes melayang { 50% { transform: translateY(-12px) } }
        @keyframes pindai { 0%, 100% { top: 12% } 50% { top: 84% } }
        @keyframes datang { 0%, 8% { opacity: 0; transform: translateX(40px) } 18%, 88% { opacity: 1; transform: none } 100% { opacity: 0 } }
        * { box-sizing: border-box; margin: 0 }
        body { font-family: system-ui, "Segoe UI", sans-serif; min-height: 100vh; display: grid; grid-template-columns: 1.1fr 1fr; background: #f6f0eb; color: #1f1a1a }
        .merah { position: relative; overflow: hidden; color: #fff; background: linear-gradient(135deg, #e4262c, #6e0406); display: flex; flex-direction: column; justify-content: center; align-items: center; gap: 28px; padding: 40px; text-align: center }
        .merah::before, .merah::after { content: ""; position: absolute; border-radius: 50%; background: rgba(255,255,255,.08); width: 380px; height: 380px; animation: melayang 7s ease-in-out infinite }
        .merah::before { top: -140px; right: -100px }
        .merah::after { bottom: -160px; left: -120px; animation-delay: -3s }
        h1 { font-size: 4rem; font-weight: 900; letter-spacing: 1px }
        .kartu { position: relative; background: #fff; color: #1f1a1a; border-radius: 24px; padding: 20px; box-shadow: 0 30px 60px rgba(0,0,0,.35); animation: melayang 4s ease-in-out infinite; z-index: 1 }
        .kartu svg { display: block }
        .garis { position: absolute; left: 12px; right: 12px; height: 4px; border-radius: 2px; background: #ff4b50; box-shadow: 0 0 18px 4px #ff4b50; animation: pindai 2.4s ease-in-out infinite }
        .pesan { background: #fff; color: #1f1a1a; border-radius: 18px; padding: 12px 20px; box-shadow: 0 16px 32px rgba(0,0,0,.3); animation: datang 5s ease-in-out infinite; z-index: 1; font-size: .95rem }
        .pesan b { color: #15803d }
        main { display: grid; place-items: center; padding: 32px }
        form { width: min(420px, 100%); background: #fff; border-radius: 28px; padding: 36px; box-shadow: 0 24px 60px rgba(90,15,15,.14); animation: muncul .6s ease-out }
        form h2 { font-size: 1.9rem }
        form p { color: #7a6e6c; margin: 4px 0 20px }
        label { display: block; font-weight: 600; font-size: .9rem; margin-bottom: 14px }
        input { width: 100%; margin-top: 6px; padding: 14px; font-size: 1rem; border: 2px solid #eadfdb; border-radius: 14px; transition: border-color .2s, box-shadow .2s }
        input:focus { outline: none; border-color: #bb080b; box-shadow: 0 0 0 4px rgba(187,8,11,.14) }
        button { width: 100%; padding: 15px; margin-top: 8px; font-size: 1rem; font-weight: 700; color: #fff; border: 0; border-radius: 14px; cursor: pointer; background: linear-gradient(120deg, #e4262c, #8f070a); transition: transform .15s, box-shadow .15s }
        .uji { margin-top: 22px; padding-top: 16px; border-top: 1px dashed #d9d2c8; font-size: .8rem; color: #8a817a }
        .uji div { display: flex; gap: 8px; margin-top: 8px }
        .uji button { margin: 0; padding: 10px; font-size: .85rem; background: #fff; color: #bb080b; border: 1px solid #bb080b }
        button:hover { transform: translateY(-2px); box-shadow: 0 12px 24px rgba(187,8,11,.35) }
        .galat { color: #bb080b; margin: 0 0 8px }
        @media (max-width: 820px) { body { grid-template-columns: 1fr } .kartu, .pesan { display: none } .merah { padding: 32px 20px } h1 { font-size: 2.8rem } main { padding: 20px } }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation: none !important; transition: none !important } }
    </style>
</head>
<body>
    <section class="merah">
        <div>
            <h1>PLITA</h1>
            <div>Pemantauan Siswa Terpadu · SDN 3 Ciherang</div>
        </div>
        <div class="kartu" aria-hidden="true">
            <svg viewBox="0 0 21 21" width="190" height="190" fill="#1f1a1a" shape-rendering="crispEdges">
                <path d="M0 0h7v7H0zM1 1v5h5V1zM2 2h3v3H2zM14 0h7v7h-7zM15 1v5h5V1zM16 2h3v3h-3zM0 14h7v7H0zM1 15v5h5v-5zM2 16h3v3H2z" fill-rule="evenodd"/>
                <path d="M8 0h2v1H8zM11 1h2v2h-2zM8 3h1v3H8zM10 4h2v1h-2zM9 7h3v2H9zM0 8h2v2H0zM3 9h3v1H3zM13 8h2v3h-2zM17 8h4v1h-4zM6 10h4v2H6zM1 12h3v1H1zM16 11h3v3h-3zM9 13h2v3H9zM12 12h3v1h-3zM13 15h4v2h-4zM19 15h2v3h-2zM8 18h3v1H8zM12 19h2v2h-2zM16 19h3v2h-3z"/>
            </svg>
            <span class="garis"></span>
        </div>
        <div class="pesan" aria-hidden="true"><b>✓</b> Pesan WhatsApp terkirim ke orang tua</div>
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
