<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="KhanhHa — say hi and leave a note.">

        <title>Contact — KhanhHa</title>

        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        <style>
            @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Instrument+Serif:ital,wght@0,400;1,400&family=Outfit:wght@300;400;500;600;700&display=swap');

            * {
                box-sizing: border-box;
                margin: 0;
                padding: 0;
            }

            body {
                margin: 0;
                padding: 0;
                font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
                background: #f7f5f0;
                color: #1a1a1a;
                overflow: hidden; /* Lock viewport for desktop to match home page */
                -webkit-font-smoothing: antialiased;
                -moz-osx-font-smoothing: grayscale;
            }

            .fixed-background {
                position: fixed;
                top: 0;
                left: 0;
                width: 100vw;
                height: 100vh;
                z-index: 0;
                overflow: hidden;
                pointer-events: none;
            }

            .parallax-layer {
                position: absolute;
                top: -5%;
                left: -5%;
                width: 110%;
                height: 110%;
                max-width: none; /* Override Tailwind's img preflight style */
                object-fit: cover;
                pointer-events: none;
                user-select: none;
                -webkit-user-drag: none;
                will-change: transform;
            }

            .layer-bg {
                z-index: 1;
                animation: scaleUpBg 2.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            }

            .layer-mg {
                z-index: 2;
                animation: scaleUpMg 2.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            }

            .layer-fg {
                z-index: 4;
                animation: scaleUpFg 2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            }

            @keyframes scaleUpBg {
                from { transform: scale(1.12); opacity: 0; }
                to { transform: scale(1.05); opacity: 1; }
            }
            @keyframes scaleUpMg {
                from { transform: scale(1.15); opacity: 0; }
                to { transform: scale(1.05); opacity: 1; }
            }
            @keyframes scaleUpFg {
                from { transform: scale(1.18); opacity: 0; }
                to { transform: scale(1.05); opacity: 1; }
            }

            .fixed-background::after {
                content: '';
                position: absolute;
                inset: 0;
                background:
                    linear-gradient(180deg, rgba(247,245,240,0.08) 0%, rgba(247,245,240,0.02) 36%, rgba(9, 17, 15, 0.12) 100%),
                    linear-gradient(90deg, rgba(247,245,240,0.38) 0%, rgba(247,245,240,0.12) 36%, rgba(247,245,240,0.02) 100%);
                z-index: 5;
            }

            .page {
                position: relative;
                z-index: 10;
                width: 100%;
                margin: 0 auto;
                padding: 32px 64px;
                height: 100vh;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                overflow: hidden;
            }

            @media (max-width: 1024px) {
                .page {
                    padding: 24px 32px;
                }
            }

            @media (max-width: 768px) {
                .page {
                    padding: 20px 20px;
                    height: auto;
                    min-height: 100vh;
                    overflow: auto;
                }
                body {
                    overflow: auto;
                }
            }

            /* Header */
            .main-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                width: 100%;
                pointer-events: auto;
                opacity: 0;
                transform: translateY(-15px);
                animation: headerReveal 1.2s cubic-bezier(0.16, 1, 0.3, 1) 0.5s forwards;
            }

            @keyframes headerReveal {
                to { opacity: 1; transform: translateY(0); }
            }

            .logo {
                display: flex;
                align-items: center;
                font-family: 'Outfit', sans-serif;
                font-weight: 600;
                font-size: 17px;
                color: #111111;
                text-decoration: none;
                letter-spacing: -0.02em;
                transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            }

            .logo svg {
                width: 15px;
                height: 15px;
                margin-right: 8px;
                color: #111111;
                transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1), color 0.6s ease;
            }

            .logo:hover svg {
                transform: rotate(90deg);
                color: #bfa175;
            }

            .nav-links {
                display: flex;
                align-items: center;
                gap: 32px;
            }

            @media (max-width: 768px) { .nav-links { display: flex; gap: 18px; } }

            .nav-link {
                text-decoration: none;
                font-size: 13.5px;
                color: #333333;
                font-weight: 500;
                letter-spacing: 0.02em;
                position: relative;
                padding: 4px 0;
                transition: color 0.3s ease, transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            }

            .nav-link:hover {
                color: #000000;
            }

            .nav-link.active {
                font-weight: 600;
                color: #000000;
            }

            .nav-link::after {
                content: '';
                position: absolute;
                bottom: 0;
                left: 0;
                width: 100%;
                height: 1.5px;
                background-color: #000000;
                transform: scaleX(0);
                transform-origin: right;
                transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            }

            .nav-link.active::after {
                transform: scaleX(1);
                transform-origin: left;
            }

            .nav-link:hover::after {
                transform: scaleX(1);
                transform-origin: left;
            }

            .btn-pill {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                background: linear-gradient(135deg, #111111 0%, #222222 100%);
                color: #ffffff;
                text-decoration: none;
                border-radius: 9999px;
                font-size: 13.5px;
                font-weight: 500;
                padding: 10px 24px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
                transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
                border: 1px solid rgba(255, 255, 255, 0.1);
                position: relative;
                overflow: hidden;
            }

            .btn-pill::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(
                    90deg,
                    transparent,
                    rgba(255, 255, 255, 0.15),
                    transparent
                );
                transition: 0.5s;
            }

            .btn-pill:hover::before {
                left: 100%;
            }

            .btn-pill:hover {
                background: linear-gradient(135deg, #222222 0%, #333333 100%);
                box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15), 0 0 0 4px rgba(0, 0, 0, 0.03);
                transform: translateY(-2px);
            }

            .btn-pill:active {
                transform: translateY(0);
            }

            .contact-container {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                flex-grow: 1;
                width: 100%;
                max-width: 1200px;
                margin: 0 auto;
                padding: 0;
                pointer-events: auto;
            }

            .contact-form-card {
                width: min(480px, 100%);
                background: rgba(255, 255, 255, 0.15); /* Light warm transparent glass look */
                backdrop-filter: blur(24px); /* Stronger blur for soft milky glass */
                -webkit-backdrop-filter: blur(24px);
                border: 1px solid rgba(255, 255, 255, 0.45); /* Soft white border highlight */
                border-radius: 24px;
                padding: 48px;
                box-shadow: 
                    0 24px 60px rgba(0, 0, 0, 0.03), 
                    0 4px 24px rgba(0, 0, 0, 0.02),
                    inset 0 0 0 1px rgba(255, 255, 255, 0.2);
                opacity: 0;
                transform: translateY(25px);
                animation: cardReveal 1.5s cubic-bezier(0.16, 1, 0.3, 1) 0.2s forwards;
                transition: border-color 0.4s ease, box-shadow 0.4s ease;
                margin: 0 auto;
            }

            .contact-form-card:hover {
                border-color: rgba(191, 161, 117, 0.45);
                box-shadow: 
                    0 30px 70px rgba(191, 161, 117, 0.08), 
                    0 8px 32px rgba(0, 0, 0, 0.03);
            }

            @keyframes cardReveal {
                to { opacity: 1; transform: translateY(0); }
            }

            .note-intro {
                margin: 0 0 24px;
                color: #141414;
            }

            .note-copy {
                display: block;
                font-family: 'Instrument Serif', Georgia, serif;
                font-size: clamp(24px, 3.2vw, 30px);
                font-style: italic; /* Instrument Serif Italic is extremely elegant */
                font-weight: 400;
                line-height: 1.25;
                color: #1a1a1a;
                margin-top: 4px;
                text-align: center;
            }

            .contact-form-card form {
                display: flex;
                flex-direction: column;
                gap: 20px;
                align-items: flex-start;
                width: 100%;
            }

            .form-group {
                margin-bottom: 0;
                display: flex;
                flex-direction: column;
                gap: 8px;
                width: 100%;
            }

            .form-control {
                width: 100%;
                padding: 16px 0;
                font-family: inherit;
                font-size: 15px;
                line-height: 1.6;
                border: none;
                border-bottom: 1.5px solid rgba(20, 20, 18, 0.15); /* Minimal elegant bottom border */
                border-radius: 0; /* Reset border radius for flat editorial look */
                background: transparent; /* Fully transparent paper feel */
                box-shadow: none;
                color: #111111;
                transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            }

            .form-control::placeholder {
                color: rgba(17, 17, 17, 0.35);
                font-style: italic;
            }

            .form-control:focus {
                outline: none;
                border-bottom-color: #bfa175; /* Elegant gold focus line */
            }

            textarea.form-control {
                resize: vertical;
                min-height: 100px;
                max-height: 240px;
            }

            .form-submit {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 100%;
                background: #111111;
                color: #ffffff;
                border: 1px solid rgba(255, 255, 255, 0.1);
                border-radius: 9999px;
                padding: 14px 28px;
                font-size: 13.5px;
                font-weight: 500;
                letter-spacing: 0.05em;
                text-transform: uppercase;
                cursor: pointer;
                box-shadow: 0 4px 14px rgba(0, 0, 0, 0.1);
                position: relative;
                overflow: hidden;
                transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
                margin-top: 12px;
            }

            .form-submit::before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(
                    90deg,
                    transparent,
                    rgba(255, 255, 255, 0.15),
                    transparent
                );
                transition: 0.5s;
            }

            .form-submit:hover::before {
                left: 100%;
            }

            .form-submit:hover {
                background: #bfa175; /* Elegant gold highlight on hover */
                box-shadow: 0 6px 20px rgba(191, 161, 117, 0.25);
                transform: translateY(-2px);
            }

            .form-submit:active {
                transform: translateY(0);
            }

            @media (max-width: 768px) {
                .page {
                    padding: 24px 20px 28px;
                }

                .contact-container {
                    padding-top: 84px;
                    padding-bottom: 36px;
                }

                .contact-form-card {
                    width: 100%;
                    padding: 24px 20px;
                }
            }

            /* Luxury Greeting Toast */
            .greeting-toast {
                position: fixed;
                top: 32px;
                left: 50%;
                transform: translate(-50%, -40px);
                z-index: 1000;
                width: min(420px, calc(100vw - 40px));
                background: rgba(255, 255, 255, 0.15);
                backdrop-filter: blur(24px);
                -webkit-backdrop-filter: blur(24px);
                border: 1px solid rgba(255, 255, 255, 0.45);
                border-radius: 20px;
                padding: 20px 28px;
                box-shadow: 
                    0 30px 60px rgba(0, 0, 0, 0.05),
                    0 4px 20px rgba(0, 0, 0, 0.02),
                    inset 0 0 0 1px rgba(255, 255, 255, 0.2);
                pointer-events: none;
                opacity: 0;
                transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
                display: flex;
                align-items: center;
                gap: 20px;
            }

            .greeting-toast.show {
                opacity: 1;
                transform: translate(-50%, 0);
                pointer-events: auto;
            }

            .toast-icon {
                color: #bfa175;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
                animation: spinSlow 12s linear infinite;
            }

            .toast-icon svg {
                width: 24px;
                height: 24px;
                filter: drop-shadow(0 2px 8px rgba(191, 161, 117, 0.3));
            }

            @keyframes spinSlow {
                from { transform: rotate(0deg); }
                to { transform: rotate(360deg); }
            }

            .toast-content {
                display: flex;
                flex-direction: column;
                gap: 4px;
            }

            .toast-title {
                font-family: 'Outfit', sans-serif;
                font-style: normal;
                font-size: 15px;
                font-weight: 500;
                color: #111111;
                line-height: 1.3;
                text-transform: none;
                letter-spacing: -0.01em;
            }

            .toast-desc {
                font-family: 'Inter', sans-serif;
                font-size: 13px;
                font-weight: 500;
                color: #55554f;
                letter-spacing: -0.01em;
            }

        </style>
        @include('partials.google-analytics')
    </head>
    <body>
        <div class="fixed-background">
            <img src="https://framerusercontent.com/images/CQolT7pNbKjqpl7iVfUegyYCSEE.jpg?scale-down-to=4096&width=4320&height=2430" class="parallax-layer layer-bg" alt="Tuscany Sky & Mountains" draggable="false">
            <img src="https://framerusercontent.com/images/WHoMq8xXXy3ogXpDpTqBo3Wth0A.png?width=1920&height=1080" class="parallax-layer layer-mg" alt="Tuscany Villa & Hills" draggable="false">
            <img src="https://framerusercontent.com/images/XJFnEl7vAfaE6X8jKg1Z1PeitIc.png?width=1920&height=1080" class="parallax-layer layer-fg" alt="Tuscany Vineyards Foreground" draggable="false">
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
                    <a href="/about" class="nav-link">About</a>
                    <a href="#" class="nav-link" onclick="showFamilyComingSoon(event)">Family</a>
                    <a href="/contact" class="nav-link active">Contact</a>
                </nav>
                <a href="#" class="btn-pill btn-say-hello">Say hello</a>
            </header>

            <div class="contact-container">
                <div class="contact-form-card">
                    <p class="note-intro">
                        <span class="note-copy">A short note can make KhanhHa&apos;s day.</span>
                    </p>
                    <form action="mailto:hatk217@gmail.com" method="get" enctype="text/plain">
                        <div class="form-group">
                            <textarea id="message" name="body" class="form-control" placeholder="Type something small..." required></textarea>
                        </div>
                        <button type="submit" class="form-submit">Send note</button>
                    </form>
                </div>
            </div>
        </main>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const bg = document.querySelector('.layer-bg');
                const mg = document.querySelector('.layer-mg');
                const fg = document.querySelector('.layer-fg');

                // Smooth mouse move parallax with inertia
                let mouseX = 0, mouseY = 0;
                let targetX = 0, targetY = 0;

                document.addEventListener('mousemove', (e) => {
                    targetX = (window.innerWidth / 2 - e.clientX) / (window.innerWidth / 2);
                    targetY = (window.innerHeight / 2 - e.clientY) / (window.innerHeight / 2);
                });

                function updateParallax() {
                    mouseX += (targetX - mouseX) * 0.08;
                    mouseY += (targetY - mouseY) * 0.08;

                    if (bg) bg.style.transform = `scale(1.05) translate(${mouseX * 6}px, ${mouseY * 6}px)`;
                    if (mg) mg.style.transform = `scale(1.05) translate(${mouseX * 16}px, ${mouseY * 16}px)`;
                    if (fg) fg.style.transform = `scale(1.05) translate(${mouseX * 32}px, ${mouseY * 32}px)`;

                    requestAnimationFrame(updateParallax);
                }
                updateParallax();

                // Magnetic interaction for interactive elements (matching homepage style)
                const magneticElements = document.querySelectorAll('.logo, .nav-link, .btn-pill, .form-submit');
                magneticElements.forEach(el => {
                    el.addEventListener('mousemove', (e) => {
                        const rect = el.getBoundingClientRect();
                        const x = e.clientX - rect.left - rect.width / 2;
                        const y = e.clientY - rect.top - rect.height / 2;
                        el.style.transform = `translate(${x * 0.25}px, ${y * 0.25}px) scale(1.05)`;
                    });

                    el.addEventListener('mouseleave', () => {
                        el.style.transform = '';
                    });
                });

                // Magnetic inertia for the whole Form Card
                const card = document.querySelector('.contact-form-card');
                if (card) {
                    card.addEventListener('mousemove', (e) => {
                        const rect = card.getBoundingClientRect();
                        const x = e.clientX - rect.left - rect.width / 2;
                        const y = e.clientY - rect.top - rect.height / 2;
                        card.style.transform = `translate(${x * 0.06}px, ${y * 0.06}px) scale(1.01)`;
                    });

                    card.addEventListener('mouseleave', () => {
                        card.style.transform = '';
                    });
                }

                // Say Hello Toast Notification Trigger
                const sayHelloBtn = document.querySelector('.btn-say-hello');
                let toastTimeout;
                
                if (sayHelloBtn) {
                    sayHelloBtn.addEventListener('click', (e) => {
                        e.preventDefault();
                        
                        // Create toast element if it doesn't exist
                        let toast = document.querySelector('.greeting-toast');
                        if (!toast) {
                            toast = document.createElement('div');
                            toast.className = 'greeting-toast';
                            toast.innerHTML = `
                                <div class="toast-icon">
                                    <svg viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 0L14.6 9.4L24 12L14.6 14.6L12 24L9.4 14.6L0 12L9.4 9.4Z"/>
                                    </svg>
                                </div>
                                <div class="toast-content">
                                    <h4 class="toast-title">I hope today is kind to you.</h4>
                                    <p class="toast-desc">Thank you for dropping by my little space.</p>
                                </div>
                            `;
                            document.body.appendChild(toast);
                        }
                        
                        // Show toast
                        clearTimeout(toastTimeout);
                        setTimeout(() => {
                            toast.classList.add('show');
                        }, 50);

                        // Auto hide after 4 seconds
                        toastTimeout = setTimeout(() => {
                            toast.classList.remove('show');
                        }, 4000);
                    });
                }
            });
        </script>
    </body>
</html>
