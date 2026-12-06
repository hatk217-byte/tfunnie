<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="KhanhHa — education, university days, and things learned.">

        <title>Education — KhanhHa</title>

        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        <style>
            @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@1,400;1,500;1,600&display=swap');

            :root {
                --bg: #f7f7f5;
                --surface: #ffffff;
                --surface-2: #f3f2ef;
                --text: #101820;
                --muted: #5f6872;
                --accent: #f4cc63;
                --sun: #f4cc63;
                --line: rgba(16, 24, 32, 0.08);
                --shadow: 0 24px 60px rgba(0, 0, 0, 0.08);
                --shadow-soft: 0 10px 24px rgba(0, 0, 0, 0.06);
                --radius-xl: 30px;
                --radius-lg: 22px;
                --radius-md: 16px;
                --pill: 999px;
            }

            * {
                box-sizing: border-box;
            }

            html,
            body {
                margin: 0;
                padding: 0;
                background: var(--bg);
                color: var(--text);
                scroll-behavior: smooth;
                overflow-x: hidden;
            }

            body {
                min-height: 100vh;
                font-family: "Inter", ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
                font-weight: 400;
                background:
                    radial-gradient(circle at 7% 9%, rgba(244, 204, 99, 0.12), transparent 18rem),
                    var(--bg);
            }

            a {
                color: inherit;
                text-decoration: none;
            }

            .serif {
                font-family: "Playfair Display", Georgia, "Times New Roman", serif;
                font-style: italic;
                font-weight: 400;
                letter-spacing: -0.035em;
            }

            .page {
                width: min(1160px, calc(100% - 28px));
                margin: 0 auto;
                padding: 24px 0 36px;
            }

            .nav {
                width: min(820px, 100%);
                margin: 0 auto 68px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 18px;
                padding: 14px 18px;
                border-radius: 20px;
                background: #1e1e1d;
                color: #f7f7f5;
                border: 1px solid rgba(255, 255, 255, 0.06);
                box-shadow:
                    0 18px 34px rgba(0, 0, 0, 0.18),
                    0 6px 10px rgba(0, 0, 0, 0.08),
                    inset 0 1px 0 rgba(255, 255, 255, 0.03);
            }

            .brand {
                display: flex;
                align-items: center;
                gap: 12px;
                font-size: 1.05rem;
                font-weight: 400;
                letter-spacing: -0.015em;
            }

            .brand::before {
                content: "";
                width: 8px;
                height: 8px;
                border-radius: 50%;
                background: var(--sun);
                flex-shrink: 0;
            }

            .nav-links {
                display: flex;
                align-items: center;
                flex-wrap: wrap;
                gap: 12px;
                color: rgba(255, 255, 255, 0.78);
                font-size: 0.9rem;
                font-weight: 400;
            }

            .nav-links a {
                padding: 10px 14px;
                border-radius: 999px;
                transition: background 160ms ease, color 160ms ease;
            }

            .nav-links a:hover {
                background: rgba(255, 255, 255, 0.08);
                color: #fff;
            }

            .nav-cta {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 12px 18px;
                border-radius: 14px;
                background: var(--sun);
                color: #111827;
                font-weight: 400;
                box-shadow:
                    inset 0 0 0 1px rgba(16, 24, 32, 0.08),
                    0 6px 14px rgba(0, 0, 0, 0.14);
                transition: transform 160ms ease, box-shadow 160ms ease;
            }

            .nav-cta:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            }

            .hero {
                text-align: center;
                padding: 48px 0 24px;
            }

            .hero h1 {
                font-size: clamp(2.3rem, 5.2vw, 4.4rem);
                line-height: 1.05;
                letter-spacing: -0.05em;
                font-weight: 400;
                margin: 0 0 16px;
            }

            .hero p {
                max-width: 600px;
                margin: 0 auto;
                font-size: 1.1rem;
                line-height: 1.6;
                color: var(--muted);
            }

            .edu-timeline {
                max-width: 800px;
                margin: 64px auto 0;
                display: grid;
                gap: 32px;
                position: relative;
            }

            .edu-timeline::before {
                content: "";
                position: absolute;
                left: 140px;
                top: 8px;
                bottom: 8px;
                width: 1px;
                background: var(--line);
            }

            .edu-item {
                display: grid;
                grid-template-columns: 120px 1fr;
                gap: 40px;
                position: relative;
            }

            .edu-year {
                text-align: right;
                font-variant-numeric: tabular-nums;
                font-weight: 400;
                color: var(--muted);
                padding-top: 2px;
            }

            .edu-details {
                position: relative;
            }

            .edu-details::before {
                content: "";
                position: absolute;
                left: -24px;
                top: 8px;
                width: 7px;
                height: 7px;
                border-radius: 50%;
                background: var(--sun);
                border: 2px solid var(--bg);
                box-shadow: 0 0 0 2px var(--sun);
                transform: translateX(-50%);
            }

            .edu-details h3 {
                margin: 0 0 8px;
                font-size: 1.25rem;
                font-weight: 400;
                letter-spacing: -0.02em;
            }

            .edu-details h4 {
                margin: 0 0 12px;
                font-size: 1rem;
                font-weight: 400;
                color: var(--muted);
            }

            .edu-details p {
                margin: 0;
                color: var(--muted);
                line-height: 1.6;
                font-size: 0.95rem;
            }

            .wordmark {
                width: min(1360px, 100%);
                margin: 100px auto 0;
                text-align: center;
                font-size: clamp(3.5rem, 9vw, 7.5rem);
                line-height: 0.9;
                letter-spacing: 0.16em;
                word-spacing: 0.07em;
                font-weight: 400;
                color: #101820;
                overflow-wrap: normal;
                white-space: nowrap;
                padding: 8px 0 18px;
            }

            .footer-links {
                width: min(1360px, 100%);
                margin: 0 auto;
                display: flex;
                justify-content: space-between;
                gap: 16px;
                flex-wrap: wrap;
                color: #6b7280;
                font-size: 0.98rem;
                padding-bottom: 12px;
                border-top: 1px solid var(--line);
                padding-top: 24px;
            }

            .footer-links .left,
            .footer-links .right {
                display: flex;
                gap: 20px;
                flex-wrap: wrap;
            }

            @media (max-width: 1024px) {
                .nav {
                    width: 100%;
                    flex-direction: column;
                    align-items: stretch;
                    gap: 14px;
                }

                .brand,
                .nav-cta,
                .nav-links {
                    justify-content: center;
                }

                .wordmark {
                    font-size: clamp(3rem, 12vw, 5.5rem);
                }
            }

            @media (max-width: 720px) {
                .edu-timeline::before {
                    display: none;
                }

                .edu-item {
                    grid-template-columns: 1fr;
                    gap: 12px;
                }

                .edu-year {
                    text-align: left;
                    font-size: 0.9rem;
                }

                .edu-details::before {
                    display: none;
                }

                .wordmark {
                    font-size: clamp(2rem, 8vw, 3rem);
                }
            }
            @media (max-width: 768px) {
                .hero h1,
                .wordmark {
                    max-width: 100%;
                    white-space: normal;
                    overflow-wrap: anywhere;
                    letter-spacing: 0;
                }

                .wordmark {
                    font-size: clamp(2.4rem, 13vw, 4.5rem);
                    line-height: 1;
                }
            }
        </style>
        @include('partials.google-analytics')
    </head>
    <body>
        <main class="page">
            <header class="nav">
                <a href="/" class="brand">KhanhHa</a>

                <nav class="nav-links" aria-label="Primary">
                    <a href="/about">About</a>
                    <a href="#" onclick="showFamilyComingSoon(event)">Family</a>
                    <a href="/homie">Homie</a>
                    <a href="/education" style="background: rgba(255, 255, 255, 0.08); color: #fff;">Education</a>
                    <a href="/work">Work</a>
                </nav>

                <a class="nav-cta" href="#" onclick="showFamilyComingSoon(event)">Family</a>
            </header>

            <section class="hero">
                <h1>Places that <span class="serif">shaped the thinking</span></h1>
                <p>A timeline of academic roots and foundational stages that shaped the core discipline and workflow.</p>
            </section>

            <div class="edu-timeline">
                <div class="edu-item">
                    <div class="edu-year">2018–2022</div>
                    <div class="edu-details">
                        <h3>FPT University</h3>
                        <h4>Software Engineering &amp; Design</h4>
                        <p>Diving into computer science, user experiences, and frontend systems engineering.</p>
                    </div>
                </div>

                <div class="edu-item">
                    <div class="edu-year">2015–2018</div>
                    <div class="edu-details">
                        <h3>Phan Chau Trinh High School</h3>
                        <h4>Hometown Schooling</h4>
                        <p>Foundational science, collaborative team projects, and basic design discoveries.</p>
                    </div>
                </div>

                <div class="edu-item">
                    <div class="edu-year">2010–2015</div>
                    <div class="edu-details">
                        <h3>Trung Vuong Secondary School</h3>
                        <h4>Middle School Stage</h4>
                        <p>Early days of tech interest, basic coding exploration, and personal projects.</p>
                    </div>
                </div>
            </div>

            <div class="wordmark">KhanhHa</div>

            <footer class="footer-links">
                <div class="left">
                    <span>© 2026 KhanhHa</span>
                    <span>All rights reserved</span>
                    <span>Based in Da Nang, Vietnam</span>
                </div>
                <div class="right">
                    <a href="/about">About</a>
                    <a href="#" onclick="showFamilyComingSoon(event)">Family</a>
                    <a href="/homie">Homie</a>
                    <a href="/education">Education</a>
                    <a href="/work">Work</a>
                </div>
            </footer>
        </main>
    </body>
</html>
