<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="TaKhanhHa - Life is better with a little curiosity.">

        <title>TaKhanhHa</title>

        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&family=Quicksand:wght@500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">

        <style>

            * {
                box-sizing: border-box;
                margin: 0;
                padding: 0;
            }

            html, body {
                height: 100%;
            }

            body {
                margin: 0;
                padding: 0;
                font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
                background-color: #08090c;
                color: #ffffff;
                overflow: hidden;
                -webkit-font-smoothing: antialiased;
                -moz-osx-font-smoothing: grayscale;
            }

            /* Main Layout */
            .hero-section {
                position: relative;
                width: 100%;
                height: 100vh;
                height: 100dvh;
                min-height: 600px;
                overflow: hidden;
                display: flex;
                flex-direction: column;
                padding: 32px clamp(24px, 5vw, 72px);
            }

            @media (max-width: 768px) {
                .hero-section {
                    padding: 22px 22px;
                    min-height: 100svh;
                }
            }

            /* Background Image with smooth parallax */
            .parallax-layer {
                position: absolute;
                top: -4%;
                left: -4%;
                width: 108%;
                height: 108%;
                max-width: none;
                object-fit: cover;
                object-position: center;
                pointer-events: none;
                user-select: none;
                -webkit-user-drag: none;
                will-change: transform;
            }

            .layer-bg {
                z-index: 1;
                animation: scaleUpBg 2.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            }

            @keyframes scaleUpBg {
                from { transform: scale(1.1); opacity: 0; }
                to { transform: scale(1.04); opacity: 1; }
            }

            .hero-scrim {
                position: absolute;
                inset: 0;
                z-index: 2;
                pointer-events: none;
                background:
                    radial-gradient(ellipse 68% 60% at 20% 70%, rgba(5, 6, 9, 0.78) 0%, rgba(5, 6, 9, 0.25) 68%, transparent 100%),
                    linear-gradient(180deg, rgba(6, 7, 10, 0.58) 0%, rgba(6, 7, 10, 0.14) 36%, rgba(6, 7, 10, 0.68) 100%);
            }

            /* Content Overlay */
            .content-container {
                position: relative;
                z-index: 10;
                width: 100%;
                margin: 0 auto;
                height: 100%;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                pointer-events: none;
                flex-grow: 1;
            }

            /* Header */
            .main-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                width: 100%;
                pointer-events: auto;
                opacity: 0;
                transform: translateY(-10px);
                animation: headerReveal 1s cubic-bezier(0.16, 1, 0.3, 1) 0.15s forwards;
            }

            @keyframes headerReveal {
                to { opacity: 1; transform: translateY(0); }
            }

            .logo {
                display: inline-flex;
                align-items: center;
                font-family: 'Quicksand', 'Inter', sans-serif;
                font-weight: 600;
                font-size: 21px;
                color: #ffffff;
                text-decoration: none;
                letter-spacing: 0.01em;
                transition: opacity 0.25s ease;
            }

            .logo:hover {
                opacity: 0.85;
            }

            .nav-links {
                display: flex;
                align-items: center;
                gap: 28px;
            }

            @media (max-width: 768px) {
                .nav-links {
                    gap: 20px;
                }
            }

            .nav-link {
                text-decoration: none;
                font-family: 'Inter', 'Plus Jakarta Sans', sans-serif;
                font-size: 11.5px;
                color: rgba(255, 255, 255, 0.78);
                font-weight: 500;
                text-transform: uppercase;
                letter-spacing: 0.14em;
                position: relative;
                padding: 4px 0;
                transition: color 0.25s ease;
            }

            .nav-link:hover {
                color: #ffffff;
            }

            .nav-link::after {
                content: '';
                position: absolute;
                bottom: 0;
                left: 0;
                width: 100%;
                height: 1px;
                background-color: #ffffff;
                transform: scaleX(0);
                transform-origin: right;
                transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            }

            .nav-link:hover::after {
                transform: scaleX(1);
                transform-origin: left;
            }

            /* Left-aligned Editorial Hero */
            .hero-content {
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                text-align: left;
                max-width: 780px;
                margin: auto 0 11vh;
                padding: 0;
                pointer-events: auto;
            }

            .hero-title {
                font-family: 'Quicksand', 'Inter', sans-serif;
                font-size: clamp(2.75rem, 5.2vw, 4.35rem);
                font-weight: 600;
                font-kerning: normal;
                color: #ffffff;
                line-height: 1.05;
                letter-spacing: -0.025em;
                margin-bottom: 12px;
                text-shadow: 0 8px 32px rgba(0, 0, 0, 0.5);
                opacity: 0;
                transform: translateY(20px);
                animation: heroReveal 1.1s cubic-bezier(0.16, 1, 0.3, 1) 0.15s forwards;
            }

            .hero-subtitle {
                font-family: 'Inter', sans-serif;
                font-size: clamp(0.98rem, 1.3vw, 1.16rem);
                line-height: 1.55;
                color: rgba(255, 255, 255, 0.86);
                font-weight: 400;
                letter-spacing: -0.005em;
                text-shadow: 0 4px 18px rgba(0, 0, 0, 0.5);
                opacity: 0;
                transform: translateY(16px);
                animation: heroReveal 1.1s cubic-bezier(0.16, 1, 0.3, 1) 0.3s forwards;
            }

            .hero-links {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                margin-top: 24px;
                font-family: 'Inter', sans-serif;
                font-size: 15px;
                font-weight: 400;
                opacity: 0;
                transform: translateY(14px);
                animation: heroReveal 1.1s cubic-bezier(0.16, 1, 0.3, 1) 0.45s forwards;
            }

            .hero-link {
                display: inline-flex;
                align-items: center;
                gap: 5px;
                color: rgba(255, 255, 255, 0.88);
                text-decoration: none;
                transition: color 0.25s ease;
            }

            .hero-link-label {
                border-bottom: 1px solid rgba(255, 255, 255, 0.45);
                padding-bottom: 2px;
                transition: border-color 0.25s ease;
            }

            .hero-link .arrow {
                display: inline-block;
                font-size: 0.9em;
                color: rgba(255, 255, 255, 0.72);
                transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), color 0.25s ease;
            }

            .hero-link:hover {
                color: #ffffff;
            }

            .hero-link:hover .hero-link-label {
                border-bottom-color: #ffffff;
            }

            .hero-link:hover .arrow {
                color: #ffffff;
                transform: translate(2px, -2px);
            }

            .hero-link-sep {
                color: rgba(255, 255, 255, 0.42);
                user-select: none;
            }

            @keyframes heroReveal {
                to { opacity: 1; transform: translateY(0); }
            }

            /* Bottom Metadata */
            .hero-footer {
                width: 100%;
                display: flex;
                justify-content: flex-end;
                align-items: center;
                pointer-events: auto;
                opacity: 0;
                animation: footerReveal 1.1s cubic-bezier(0.16, 1, 0.3, 1) 0.55s forwards;
            }

            @keyframes footerReveal {
                to { opacity: 1; }
            }

            .hero-location {
                font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
                font-size: 11px;
                font-weight: 400;
                letter-spacing: 0.16em;
                text-transform: uppercase;
                color: rgba(255, 255, 255, 0.62);
                text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
            }

            .family-soon-card {
                color: rgba(255, 255, 255, 0.85);
                text-shadow: 0 4px 14px rgba(0, 0, 0, 0.6);
            }

            @media (max-width: 480px) {
                .hero-title {
                    font-size: clamp(2.4rem, 12vw, 3.2rem);
                }

                .hero-subtitle {
                    font-size: 1rem;
                }

                .hero-location {
                    font-size: 10px;
                    letter-spacing: 0.12em;
                }
            }
        </style>
        @include('partials.google-analytics')
    </head>
    <body>
        <div class="hero-section">
            <!-- Hero background image -->
            <img src="https://images.pexels.com/photos/35923550/pexels-photo-35923550.jpeg?cs=srgb&dl=pexels-optical-chemist-340351297-35923550.jpg&fm=jpg" class="parallax-layer layer-bg" alt="Radio City Music Hall neon night marquee" draggable="false">
            <div class="hero-scrim"></div>

            <!-- Content Overlay -->
            <div class="content-container">
                <!-- Header -->
                <header class="main-header"></header>

                <!-- Left-aligned Hero -->
                <div class="hero-content">
                    <h1 class="hero-title">TaKhanhHa</h1>
                    <p class="hero-subtitle">Life is better with a little curiosity.</p>
                    <div class="hero-links">
                        <a href="/about/khanhha" class="hero-link">
                            <span class="hero-link-label">work</span>
                            <span class="arrow" aria-hidden="true">&#8599;&#xFE0E;</span>
                        </a>
                        <span class="hero-link-sep" aria-hidden="true">/</span>
                        <a href="/about/tfunnie" class="hero-link">
                            <span class="hero-link-label">life</span>
                            <span class="arrow" aria-hidden="true">&#8599;&#xFE0E;</span>
                        </a>
                        <span class="hero-link-sep" aria-hidden="true">/</span>
                        <a href="/odds" class="hero-link">
                            <span class="hero-link-label">odds</span>
                            <span class="arrow" aria-hidden="true">&#8599;&#xFE0E;</span>
                        </a>
                    </div>
                </div>

                <!-- Bottom Right Location -->
                <footer class="hero-footer">
                    <p class="hero-location">DANANG - VIETNAM - 2026</p>
                </footer>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const bg = document.querySelector('.layer-bg');

                // Subtle mouse move parallax with inertia
                let mouseX = 0, mouseY = 0;
                let targetX = 0, targetY = 0;

                document.addEventListener('mousemove', (e) => {
                    targetX = (window.innerWidth / 2 - e.clientX) / (window.innerWidth / 2);
                    targetY = (window.innerHeight / 2 - e.clientY) / (window.innerHeight / 2);
                });

                function updateParallax() {
                    mouseX += (targetX - mouseX) * 0.08;
                    mouseY += (targetY - mouseY) * 0.08;

                    if (bg) bg.style.transform = `scale(1.04) translate(${mouseX * 8}px, ${mouseY * 8}px)`;

                    requestAnimationFrame(updateParallax);
                }
                updateParallax();
            });
        </script>
    </body>
</html>
