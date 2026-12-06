<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="KhanhHa — selected digital works, coding, and system design.">

        <title>Works — KhanhHa</title>

        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        <style>
            @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:ital,wght@1,400;1,500;1,600&family=Quicksand:wght@600&display=swap');

            * {
                box-sizing: border-box;
                margin: 0;
                padding: 0;
            }

            body {
                margin: 0;
                padding: 0;
                font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
                background-color: #f7f5f0;
                color: #1a1a1a;
                overflow-x: hidden;
                overflow-y: auto; /* Allow scrolling */
                -webkit-font-smoothing: antialiased;
                -moz-osx-font-smoothing: grayscale;
            }

            /* Fixed Background Layers matching homepage format */
            .fixed-background {
                position: fixed;
                top: 0;
                left: 0;
                width: 100vw;
                height: 100vh;
                z-index: -1;
                overflow: hidden;
                pointer-events: none;
            }

            .fixed-background img {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
                user-select: none;
                -webkit-user-drag: none;
            }

            .layer-bg { z-index: 1; }
            .layer-mg { z-index: 2; }
            .layer-fg { z-index: 4; }

            .page {
                position: relative;
                z-index: 10;
                width: min(1200px, calc(100% - 40px));
                margin: 0 auto;
                padding: 32px 0 40px;
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
            }

            /* Header Overlay Style */
            .main-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                width: 100%;
                z-index: 10;
                margin-bottom: 60px;
            }

            .logo {
                display: inline-flex;
                align-items: center;
                font-family: 'Quicksand', 'Inter', sans-serif;
                font-weight: 600;
                font-size: 21px;
                color: #111111;
                text-decoration: none;
                letter-spacing: 0.01em;
                transition: opacity 0.25s ease;
            }

            .logo:hover {
                opacity: 0.8;
            }

            .nav-links {
                display: flex;
                align-items: center;
                gap: 28px;
            }

            @media (max-width: 768px) { .nav-links { display: flex; gap: 20px; } }

            .nav-link {
                text-decoration: none;
                font-family: 'Inter', sans-serif;
                font-size: 11.5px;
                color: rgba(17, 17, 17, 0.72);
                font-weight: 500;
                text-transform: uppercase;
                letter-spacing: 0.14em;
                position: relative;
                padding: 4px 0;
                transition: color 0.25s ease;
            }

            .nav-link:hover {
                color: #111111;
            }

            .nav-link::after {
                content: '';
                position: absolute;
                bottom: 0;
                left: 0;
                width: 100%;
                height: 1px;
                background-color: #111111;
                transform: scaleX(0);
                transform-origin: right;
                transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            }

            .nav-link:hover::after,
            .nav-link.active::after {
                transform: scaleX(1);
                transform-origin: left;
            }

            .nav-link.active {
                font-weight: 600;
                color: #111111;
            }

            .btn-pill {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                background-color: #121212;
                color: #ffffff;
                text-decoration: none;
                border-radius: 9999px;
                font-size: 14px;
                font-weight: 500;
                padding: 10px 24px;
                transition: background-color 0.2s cubic-bezier(0.16, 1, 0.3, 1), transform 0.15s ease;
                border: 1px solid transparent;
            }

            .btn-pill:hover {
                background-color: #2a2a2a;
                transform: translateY(-1px);
            }

            /* Glassmorphic Hero Frame */
            .work-hero-frame {
                position: relative;
                border: 1px solid rgba(255, 255, 255, 0.5);
                border-radius: 24px;
                padding: 80px 24px 60px;
                text-align: center;
                background: rgba(255, 255, 255, 0.75);
                backdrop-filter: blur(16px);
                -webkit-backdrop-filter: blur(16px);
                margin: 0 auto 60px;
                max-width: 1080px;
                width: 100%;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
            }

            .work-hero-frame .tick {
                position: absolute;
                font-size: 1.1rem;
                font-weight: 300;
                color: rgba(16, 24, 32, 0.3);
                user-select: none;
                line-height: 1;
            }

            .work-hero-frame .tick.tl { top: 8px; left: 12px; }
            .work-hero-frame .tick.tr { top: 8px; right: 12px; }
            .work-hero-frame .tick.bl { bottom: 8px; left: 12px; }
            .work-hero-frame .tick.br { bottom: 8px; right: 12px; }

            .kicker-dean {
                background: rgba(16, 24, 32, 0.04);
                border: 1px solid rgba(16, 24, 32, 0.08);
                border-radius: 999px;
                padding: 6px 16px;
                font-size: 0.82rem;
                font-weight: 400;
                display: inline-block;
                margin-bottom: 28px;
                color: #1e1e1d;
                letter-spacing: 0.02em;
            }

            .main-heading {
                display: flex;
                align-items: center;
                justify-content: center;
                flex-wrap: wrap;
                gap: 16px 24px;
                margin: 0 auto;
                max-width: 960px;
                font-family: 'Inter', sans-serif;
                font-size: clamp(2rem, 5vw, 4.5rem);
                font-weight: 500;
                letter-spacing: -0.03em;
                line-height: 1.1;
                text-transform: uppercase;
                color: #101820;
            }

            .avatar-wrap {
                position: relative;
                width: clamp(70px, 8vw, 90px);
                height: clamp(70px, 8vw, 90px);
                display: inline-flex;
                align-items: center;
                justify-content: center;
                border-radius: 50%;
                background: #ffffff;
                border: 2px solid rgba(16, 24, 32, 0.08);
                box-shadow: 0 8px 24px rgba(0, 0, 0, 0.04);
                vertical-align: middle;
                overflow: hidden;
            }

            .animated-avatar {
                width: 180%;
                height: 180%;
                border-radius: 50%;
                object-fit: cover;
                object-position: 50% 9%;
                animation: floatAvatar 3s ease-in-out infinite;
                z-index: 2;
            }

            @keyframes floatAvatar {
                0%, 100% { transform: translateY(0); }
                50% { transform: translateY(-4px); }
            }

            .hero-desc {
                font-size: 1.05rem;
                color: #333333;
                max-width: 600px;
                margin: 24px auto 0;
                line-height: 1.6;
                font-weight: 400;
            }

            .btn-chat {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                background: #1e1e1d;
                color: #ffffff;
                border-radius: 999px;
                padding: 12px 24px;
                font-weight: 500;
                font-size: 0.9rem;
                box-shadow: 0 6px 20px rgba(16, 24, 32, 0.1);
                transition: transform 200ms ease, box-shadow 200ms ease, background-color 0.2s;
                margin-top: 28px;
                text-decoration: none;
                line-height: 1;
            }

            .btn-chat:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 24px rgba(16, 24, 32, 0.15);
                background: #2d2d2c;
            }

            .btn-chat .dot {
                width: 7px;
                height: 7px;
                border-radius: 50%;
                background: #dfc18c;
            }

            /* Projects Section Header */
            .projects-section-header {
                margin-top: 60px;
                margin-bottom: 32px;
                padding-bottom: 12px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.4);
                max-width: 1080px;
                margin-left: auto;
                margin-right: auto;
                width: 100%;
            }

            .projects-section-header h2 {
                font-size: 1.4rem;
                font-weight: 600;
                letter-spacing: -0.02em;
                text-transform: uppercase;
                color: #111111;
            }

            /* Glassmorphic Projects Grid */
            .work-grid {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 32px;
                max-width: 1080px;
                margin: 0 auto 60px;
                width: 100%;
            }

            @media (max-width: 768px) {
                .page {
                    width: min(100% - 28px, 100%);
                    padding-top: 24px;
                }

                .main-header {
                    margin-bottom: 32px;
                }

                .work-hero-frame {
                    padding: 48px 18px 40px;
                    margin-bottom: 36px;
                }

                .main-heading {
                    font-size: clamp(1.7rem, 10vw, 2.9rem);
                    line-height: 1.15;
                    gap: 10px 14px;
                    overflow-wrap: anywhere;
                }

                .hero-desc {
                    font-size: 0.95rem;
                    max-width: 30ch;
                }

                .work-grid {
                    grid-template-columns: 1fr;
                    gap: 20px;
                }
            }

            .work-item {
                background: rgba(255, 255, 255, 0.75);
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
                border: 1px solid rgba(255, 255, 255, 0.5);
                border-radius: 20px;
                padding: 24px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.015);
                transition: transform 220ms cubic-bezier(0.16, 1, 0.3, 1), box-shadow 220ms cubic-bezier(0.16, 1, 0.3, 1);
            }

            .work-item:hover {
                transform: translateY(-4px);
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.04);
            }

            .work-visual {
                height: 240px;
                border-radius: 12px;
                background: linear-gradient(135deg, rgba(223, 193, 140, 0.12), rgba(223, 193, 140, 0.04));
                border: 1px solid rgba(16, 24, 32, 0.04);
                display: grid;
                place-items: center;
                font-size: 2.5rem;
                margin-bottom: 20px;
            }

            .work-info h3 {
                margin: 0 0 8px;
                font-size: 1.25rem;
                font-weight: 500;
                letter-spacing: -0.01em;
                color: #111111;
            }

            .work-info p {
                margin: 0 0 16px;
                color: #444444;
                line-height: 1.55;
                font-size: 0.92rem;
            }

            .work-tags {
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
            }

            .work-tags span {
                font-size: 0.75rem;
                font-weight: 400;
                background: rgba(244, 243, 238, 0.8);
                padding: 4px 10px;
                border-radius: 9999px;
                letter-spacing: 0.02em;
                color: #555555;
            }

            .wordmark {
                width: 100%;
                text-align: center;
                font-size: clamp(3rem, 10vw, 7.5rem);
                line-height: 0.9;
                letter-spacing: 0.15em;
                font-weight: 400;
                color: rgba(16, 24, 32, 0.04);
                user-select: none;
                margin: 40px 0;
            }

            /* Footer links */
            .footer-raw-bottom {
                display: flex;
                justify-content: space-between;
                align-items: center;
                width: 100%;
                padding-top: 32px;
                padding-bottom: 12px;
                border-top: 1px solid rgba(255, 255, 255, 0.4);
                color: #555555;
                font-size: 0.85rem;
                flex-wrap: wrap;
                gap: 12px;
            }

            .footer-left-raw {
                display: flex;
                gap: 16px;
            }

            .footer-right-raw {
                display: flex;
                gap: 20px;
            }

            .footer-right-raw a {
                color: #555555;
                text-decoration: none;
                transition: color 0.2s;
            }

            .footer-right-raw a:hover {
                color: #111111;
            }
        </style>
        @include('partials.google-analytics')
    </head>
    <body>
        <!-- Fixed layers matching homepage -->
        <div class="fixed-background">
            <img src="https://framerusercontent.com/images/CQolT7pNbKjqpl7iVfUegyYCSEE.jpg?scale-down-to=4096&width=4320&height=2430" class="layer-bg" alt="Tuscany Sky & Mountains" draggable="false">
            <img src="https://framerusercontent.com/images/WHoMq8xXXy3ogXpDpTqBo3Wth0A.png?width=1920&height=1080" class="layer-mg" alt="Tuscany Villa & Hills" draggable="false">
            <img src="https://framerusercontent.com/images/XJFnEl7vAfaE6X8jKg1Z1PeitIc.png?width=1920&height=1080" class="layer-fg" alt="Tuscany Vineyards Foreground" draggable="false">
        </div>

        <main class="page">
            <!-- Header -->
            <header class="main-header">
                <a href="/" class="logo">takhanhha</a>
                <nav class="nav-links">
                    <a href="/about" class="nav-link">ABOUT</a>
                    <a href="#" class="nav-link" onclick="showFamilyComingSoon(event)">FAMILY</a>
                </nav>
            </header>

            <section class="work-hero-frame">
                <!-- corner crosshairs (decoration ticks) -->
                <span class="tick tl">+</span>
                <span class="tick tr">+</span>
                <span class="tick bl">+</span>
                <span class="tick br">+</span>

                <div class="kicker-dean">Hi, I'm KhanhHa</div>

                <h1 class="main-heading">
                    <span class="word">DIGITAL MARKETING</span>
                </h1>

                <p class="hero-desc">
                    From Da Nang, I shape creative, high-converting digital marketing strategies for brands and businesses looking to make an impact.
                </p>

                <a href="mailto:hatk217@gmail.com" class="btn-chat">
                    <span>Let's Chat</span>
                    <span class="dot"></span>
                </a>
            </section>

            <div class="projects-section-header">
                <h2>PROJECTS</h2>
            </div>

            <div class="work-grid">
                <div class="work-item">
                    <div class="work-info">
                        <h3>Minimal E-Commerce Experience</h3>
                        <p>A calm, distraction-free shopping interface focused on typography and speed.</p>
                        <div class="work-tags">
                            <span>Web Design</span>
                            <span>Frontend</span>
                            <span>UX Design</span>
                        </div>
                    </div>
                </div>

                <div class="work-item">
                    <div class="work-info">
                        <h3>Brand Identity &amp; Systems</h3>
                        <p>Creating typographic systems and guidelines for digital-first agencies.</p>
                        <div class="work-tags">
                            <span>Identity</span>
                            <span>Typography</span>
                            <span>Design System</span>
                        </div>
                    </div>
                </div>

                <div class="work-item">
                    <div class="work-info">
                        <h3>Interactive Web Archives</h3>
                        <p>Curating and coding high-performance personal logs and media storage vaults.</p>
                        <div class="work-tags">
                            <span>Creative Coding</span>
                            <span>Laravel</span>
                            <span>CSS/JS</span>
                        </div>
                    </div>
                </div>

                <div class="work-item">
                    <div class="work-info">
                        <h3>Utility Extensions</h3>
                        <p>Small, robust tools to automate daily developer workflows and clean up digital noise.</p>
                        <div class="work-tags">
                            <span>Tooling</span>
                            <span>Scripting</span>
                            <span>Workflow</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="wordmark">KhanhHa</div>

            <footer class="footer-raw-bottom">
                <div class="footer-left-raw">
                    <span>© 2026 KhanhHa</span>
                    <span>•</span>
                    <span>Based in Da Nang, Vietnam</span>
                </div>
                <div class="footer-right-raw">
                    <a href="/work">Work</a>
                    <a href="/about">About</a>
                    <a href="#" onclick="showFamilyComingSoon(event)">Family</a>
                </div>
            </footer>
        </main>
    </body>
</html>
