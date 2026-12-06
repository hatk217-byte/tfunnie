<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Choose between KhanhHa (professional) and TFUNNIE (personal) spaces.">

        <title>About — KhanhHa</title>

        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        <style>
            @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Instrument+Serif:ital@0;1&family=Playfair+Display:ital,wght@1,400;1,500;1,600&display=swap');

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
                overflow: hidden; /* Lock viewport for gateway page */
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
                height: 100vh;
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
            }

            .logo {
                display: flex;
                align-items: center;
                font-family: 'Inter', sans-serif;
                font-weight: 500;
                font-size: 16px;
                color: #111111;
                text-decoration: none;
                letter-spacing: -0.01em;
            }

            .logo svg {
                width: 14px;
                height: 14px;
                margin-right: 6px;
                color: #111111;
            }

            .nav-links {
                display: flex;
                align-items: center;
                gap: 32px;
            }

            @media (max-width: 768px) { .nav-links { display: flex; gap: 18px; } }

            .nav-link {
                text-decoration: none;
                font-size: 14px;
                color: #333333;
                font-weight: 400;
                transition: color 0.2s ease;
            }

            .nav-link:hover {
                color: #111111;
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

            /* Gateway Grid */
            .gateway-container {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 40px;
                max-width: 960px;
                width: 100%;
                margin: auto auto;
                z-index: 10;
            }

            @media (max-width: 768px) {
                .gateway-container {
                    grid-template-columns: 1fr;
                    gap: 20px;
                    margin-top: 40px;
                }
            }

            /* Selection Card */
            .gateway-card {
                background: rgba(255, 255, 255, 0.12); /* Lower opacity for clear glass look */
                backdrop-filter: blur(12px); /* Softer blur to let background detail show through */
                -webkit-backdrop-filter: blur(12px);
                border: 1px solid rgba(255, 255, 255, 0.35); /* Softer, thinner borders */
                border-radius: 20px;
                padding: 48px 40px;
                text-align: left; /* Editorial left alignment */
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                min-height: 250px;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.02);
                text-decoration: none;
                color: inherit;
                position: relative;
                overflow: hidden;
                transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
            }

            .gateway-card:hover {
                transform: translateY(-8px);
                background: rgba(250, 249, 246, 0.55); /* Keeps glass transparency active on hover */
                border-color: rgba(191, 161, 117, 0.6); /* Soft elegant gold border focus */
                box-shadow: 0 30px 60px rgba(191, 161, 117, 0.06); /* Ambient gold green glow */
            }

            @media (max-width: 768px) {
                .gateway-card {
                    min-height: 200px;
                    padding: 32px 24px;
                }
            }

            .gateway-card-top {
                display: flex;
                flex-direction: column;
                align-items: flex-start; /* Left-aligned content flow */
            }

            .gateway-card-kicker {
                font-family: 'Inter', sans-serif;
                font-size: 11px;
                font-weight: 600;
                letter-spacing: 0.15em;
                color: #bfa175; /* Gold tag kicker */
                text-transform: uppercase;
                margin-bottom: 20px;
                display: block;
            }

            .gateway-card h2 {
                font-family: 'Instrument Serif', Georgia, serif;
                font-style: normal; /* Upright elegant serif */
                font-size: clamp(32px, 4vw, 44px);
                font-weight: 300;
                color: #111111;
                margin-bottom: 0;
                letter-spacing: -0.5px;
                transition: color 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            }

            /* Custom hover colors matching target spaces */
            .gateway-card:first-child:hover h2 {
                color: #425c38; /* Professional brand green highlight */
            }

            .gateway-card:last-child:hover h2 {
                color: #bfa175; /* Personal brand gold highlight */
            }

            .gateway-action-link {
                font-family: 'Inter', sans-serif;
                font-size: 12px;
                font-weight: 600;
                letter-spacing: 0.12em;
                text-transform: uppercase;
                color: #111111;
                display: inline-flex;
                align-items: center;
                gap: 8px;
                transition: color 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            }

            .gateway-action-link .arrow {
                transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            }

            .gateway-card:hover .gateway-action-link .arrow {
                transform: translateX(6px); /* Glide arrow dynamically on hover */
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
                margin-bottom: 16px;
            }

            /* Footer links */
            .footer-raw-bottom {
                display: flex;
                justify-content: space-between;
                align-items: center;
                width: 100%;
                padding-top: 24px;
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

            @media (max-width: 768px) {
                body {
                    overflow-y: auto;
                }

                .page {
                    min-height: 100svh;
                    height: auto;
                    padding: 24px 0 28px;
                    justify-content: flex-start;
                    gap: 24px;
                }

                .gateway-container {
                    gap: 16px;
                    margin: 12px auto 0;
                }

                .gateway-card {
                    min-height: 156px;
                    padding: 24px 20px;
                }

                .gateway-card-kicker {
                    margin-bottom: 14px;
                    line-height: 1.25;
                }

                .gateway-card h2 {
                    font-size: clamp(30px, 12vw, 42px);
                    line-height: 1;
                }

                .footer-raw-bottom {
                    position: relative;
                    margin-top: 0;
                    padding-bottom: 0;
                }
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
                <a href="/" class="logo">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 0L14.6 9.4L24 12L14.6 14.6L12 24L9.4 14.6L0 12L9.4 9.4Z"/>
                    </svg>
                    KhanhHa
                </a>
                <nav class="nav-links">
                    <a href="/about" class="nav-link active">About</a>
                    <a href="#" class="nav-link" onclick="showFamilyComingSoon(event)">Family</a>
                </nav>
                <a href="mailto:hatk217@gmail.com" class="btn-pill">Say hello</a>
            </header>

            <!-- Gateway split selection -->
            <div class="gateway-container">
                <a href="/about/khanhha" class="gateway-card">
                    <div class="gateway-card-top">
                        <span class="gateway-card-kicker">01 / PROFESSIONAL</span>
                        <h2>KhanhHa</h2>
                    </div>
                    <div class="gateway-btn-wrap">
                        <span class="gateway-action-link">Enter Space <span class="arrow">→</span></span>
                    </div>
                </a>

                <a href="/about/tfunnie" class="gateway-card">
                    <div class="gateway-card-top">
                        <span class="gateway-card-kicker">02 / ANOTHER VERSION</span>
                        <h2>TFUNNIE</h2>
                    </div>
                    <div class="gateway-btn-wrap">
                        <span class="gateway-action-link">Step Inside <span class="arrow">→</span></span>
                    </div>
                </a>
            </div>

            <footer class="footer-raw-bottom">
                <div class="footer-left-raw">
                    <span>© 2026 KhanhHa</span>
                    <span>•</span>
                    <span>Based in Da Nang, Vietnam</span>
                </div>
                <div class="footer-right-raw">
                    <a href="/about">About</a>
                    <a href="#" onclick="showFamilyComingSoon(event)">Family</a>
                </div>
            </footer>
        </main>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                // ===== Magnetic Inertia Effect for Cards and Buttons =====
                const magneticCards = document.querySelectorAll('.gateway-card');
                magneticCards.forEach(card => {
                    card.addEventListener('mousemove', (e) => {
                        const rect = card.getBoundingClientRect();
                        const x = e.clientX - rect.left - rect.width / 2;
                        const y = e.clientY - rect.top - rect.height / 2;
                        
                        // Gently float the card (12% drag weight)
                        card.style.transform = `translate(${x * 0.12}px, ${y * 0.12}px) scale(1.02)`;
                    });

                    card.addEventListener('mouseleave', () => {
                        card.style.transform = '';
                    });
                });

                const magneticBtns = document.querySelectorAll('.logo, .nav-link, .btn-pill');
                magneticBtns.forEach(btn => {
                    btn.addEventListener('mousemove', (e) => {
                        const rect = btn.getBoundingClientRect();
                        const x = e.clientX - rect.left - rect.width / 2;
                        const y = e.clientY - rect.top - rect.height / 2;
                        btn.style.transform = `translate(${x * 0.25}px, ${y * 0.25}px) scale(1.05)`;
                    });

                    btn.addEventListener('mouseleave', () => {
                        btn.style.transform = '';
                    });
                });
            });
        </script>
    </body>
</html>
