<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk &mdash; PLITA SDN 3 Ciherang</title>
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
            color: #1f1a17;
            background:
                radial-gradient(circle at top left, rgba(187, 8, 11, 0.05), transparent 40%),
                radial-gradient(circle at bottom right, rgba(139, 0, 0, 0.04), transparent 45%),
                #f5f1e9;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }

        .login-wrap {
            width: 100%;
            max-width: 420px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .login-card {
            background: #ffffff;
            border: 1px solid #e6dfd6;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(31, 26, 23, 0.06);
            overflow: hidden;
        }

        .login-header {
            background: #fbf9f4;
            border-bottom: 1px solid #ece5dc;
            padding: 26px 28px 22px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .login-logo {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: linear-gradient(135deg, #8b0000 0%, #bb080b 100%);
            color: #fbf9f4;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(139, 0, 0, 0.18);
        }

        .login-title {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 0.04em;
            line-height: 1.2;
            color: #1f1a17;
        }

        .login-subtitle {
            margin: 0;
            font-size: 13px;
            font-weight: 600;
            color: #8b0000;
            line-height: 1.4;
        }

        .login-body {
            padding: 26px 28px 28px;
        }

        .login-intro {
            margin: 0 0 20px;
            font-size: 14px;
            color: #5c4f47;
            text-align: center;
            line-height: 1.5;
        }

        .login-form {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .login-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .login-label {
            font-size: 13px;
            font-weight: 600;
            color: #3b2f2a;
        }

        .login-input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }

        .login-input-icon {
            position: absolute;
            left: 13px;
            color: #8a7b72;
            pointer-events: none;
            display: flex;
            align-items: center;
        }

        .login-input {
            width: 100%;
            height: 44px;
            padding: 10px 14px 10px 40px;
            font-size: 14px;
            color: #1f1a17;
            background: #fbf9f4;
            border: 1px solid #dfd7cc;
            border-radius: 10px;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
        }

        .login-input:focus {
            outline: none;
            background: #ffffff;
            border-color: #991b1b;
            box-shadow: 0 0 0 3px rgba(153, 27, 27, 0.12);
        }

        .login-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.4;
        }

        .login-btn {
            margin-top: 4px;
            width: 100%;
            height: 44px;
            border: 0;
            border-radius: 10px;
            background: #991b1b;
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.02em;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(139, 0, 0, 0.18);
            transition: background-color 0.15s ease, box-shadow 0.15s ease, transform 0.1s ease;
        }

        .login-btn:hover {
            background: #8b0000;
            box-shadow: 0 4px 12px rgba(139, 0, 0, 0.24);
        }

        .login-btn:active {
            transform: translateY(1px);
        }

        .login-footer {
            text-align: center;
            font-size: 12px;
            color: #6b5f57;
            margin: 0;
        }

        @media (max-width: 480px) {
            .login-header {
                padding: 22px 20px 18px;
            }

            .login-body {
                padding: 22px 20px 24px;
            }
        }
    </style>
</head>
<body>
    <main class="login-wrap">
        <section class="login-card">
            <header class="login-header">
                <div class="login-logo" aria-hidden="true">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7" rx="1"/>
                        <rect x="14" y="3" width="7" height="7" rx="1"/>
                        <rect x="3" y="14" width="7" height="7" rx="1"/>
                        <path d="M14 14h3v3h-3z"/>
                        <path d="M20 14v3h1"/>
                        <path d="M14 20h7"/>
                    </svg>
                </div>
                <h1 class="login-title">PLITA</h1>
                <p class="login-subtitle">Pemantauan Siswa Terpadu &bull; SDN 3 Ciherang</p>
            </header>

            <div class="login-body">
                <p class="login-intro">Masuk menggunakan akun Operator atau Guru untuk mengakses sistem.</p>

                <form class="login-form" method="POST" action="/login">
                    @csrf

                    <div class="login-field">
                        <label class="login-label" for="username">Username</label>
                        <div class="login-input-wrap">
                            <span class="login-input-icon" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                                    <circle cx="12" cy="7" r="4"/>
                                </svg>
                            </span>
                            <input
                                id="username"
                                class="login-input"
                                name="username"
                                type="text"
                                value="{{ old('username') }}"
                                placeholder="Masukkan username"
                                autocomplete="username"
                                required
                                autofocus
                            >
                        </div>
                    </div>

                    <div class="login-field">
                        <label class="login-label" for="password">Password</label>
                        <div class="login-input-wrap">
                            <span class="login-input-icon" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                            </span>
                            <input
                                id="password"
                                class="login-input"
                                name="password"
                                type="password"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required
                            >
                        </div>
                    </div>

                    @error('username')
                        <div class="login-error" role="alert">{{ $message }}</div>
                    @enderror

                    <button type="submit" class="login-btn">Masuk</button>
                </form>
            </div>
        </section>

        <p class="login-footer">&copy; 2026 PLITA &bull; SDN 3 Ciherang</p>
    </main>
</body>
</html>
