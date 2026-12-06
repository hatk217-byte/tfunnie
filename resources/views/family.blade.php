<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Trang gia đình của Khánh Hà đang cập nhật.">

        <title>Family — Coming Soon</title>

        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        <style>
            @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@400;500&display=swap');

            * { box-sizing: border-box; }

            html, body {
                margin: 0;
                min-height: 100%;
                background: #f4f8fd;
                color: #1b2230;
                font-family: "Inter", ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            }

            body {
                min-height: 100vh;
                background:
                    radial-gradient(circle at 15% 12%, rgba(111, 143, 184, 0.16), transparent 18rem),
                    radial-gradient(circle at 86% 18%, rgba(203, 220, 239, 0.28), transparent 22rem),
                    linear-gradient(180deg, #f9fcff 0%, #eef5fc 100%);
            }

            a { color: inherit; text-decoration: none; }

            .page {
                width: min(1200px, calc(100% - 40px));
                min-height: 100vh;
                margin: 0 auto;
                padding: 32px 0 40px;
                display: flex;
                flex-direction: column;
            }

            .main-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                width: 100%;
                z-index: 10;
            }

            .logo {
                display: flex;
                align-items: center;
                font-weight: 500;
                font-size: 16px;
                color: #1b2230;
                letter-spacing: -0.01em;
            }

            .logo svg {
                width: 14px;
                height: 14px;
                margin-right: 6px;
            }

            .nav-links {
                display: flex;
                align-items: center;
                gap: 32px;
            }

            .nav-link {
                font-size: 14px;
                color: #39465a;
                font-weight: 400;
                transition: color 0.2s ease;
            }

            .nav-link:hover,
            .nav-link.active {
                color: #1b2230;
            }

            .nav-link.active {
                font-weight: 600;
            }

            .btn-pill {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                background-color: #1f2f44;
                color: #ffffff;
                border-radius: 9999px;
                font-size: 14px;
                font-weight: 500;
                padding: 10px 24px;
                transition: background-color 0.2s ease, transform 0.15s ease;
            }

            .btn-pill:hover {
                background-color: #304862;
                transform: translateY(-1px);
            }

            .soon {
                flex: 1;
                display: grid;
                place-items: center;
                text-align: center;
                padding: 80px 0;
            }

            .soon-card {
                width: min(640px, 100%);
                padding: 56px 28px;
                border: 1px solid rgba(90, 102, 120, 0.12);
                border-radius: 28px;
                background: rgba(255, 255, 255, 0.72);
                box-shadow: 0 24px 70px rgba(44, 58, 82, 0.12);
                backdrop-filter: blur(18px);
            }

            .eyebrow {
                margin-bottom: 18px;
                color: #6f8fb8;
                font-size: 12px;
                font-weight: 600;
                letter-spacing: 0.22em;
                text-transform: uppercase;
            }

            h1 {
                margin: 0;
                font-family: "Playfair Display", Georgia, serif;
                font-size: clamp(48px, 8vw, 84px);
                line-height: 0.95;
                font-weight: 400;
                letter-spacing: -0.05em;
            }

            p {
                max-width: 34ch;
                margin: 18px auto 0;
                color: #5a6678;
                line-height: 1.7;
                font-size: 16px;
            }

            @media (max-width: 768px) {
                .page {
                    width: min(100% - 28px, 100%);
                    padding-top: 24px;
                }

                .nav-links {
                    gap: 18px;
                }

                .btn-pill {
                    display: inline-flex;
                }
            }
        </style>
        @include('partials.google-analytics')
    </head>
    <body>
        <main class="page">
            <header class="main-header">
                <a href="/" class="logo">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 0L14.6 9.4L24 12L14.6 14.6L12 24L9.4 14.6L0 12L9.4 9.4Z"/>
                    </svg>
                    KhanhHa
                </a>
                <nav class="nav-links">
                    <a href="/about" class="nav-link">About</a>
                    <a href="/family" class="nav-link active">Family</a>
                </nav>
                <a href="mailto:hatk217@gmail.com" class="btn-pill">Say hello</a>
            </header>

            <section class="soon">
                <div class="soon-card">
                    <div class="eyebrow">Family</div>
                    <h1>Coming soon</h1>
                    <p>Trang này đang được cập nhật. Mình sẽ mở lại sau.</p>
                </div>
            </section>
        </main>
    </body>
</html>
