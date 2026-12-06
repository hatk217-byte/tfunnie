<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="TFUNNIE — A quiet personal space for gentle thoughts, letters to the future, and memories.">

        <title>TFUNNIE — About</title>

        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        <style>
            @import url('https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600&family=Inter:wght@400;500;600;700;800&family=Lora:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Outfit:wght@300;400;500;600;700&family=Instrument+Serif:ital@0;1&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&display=swap');

            * { box-sizing: border-box; margin: 0; padding: 0; }

            body {
                margin: 0;
                font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
                background: linear-gradient(180deg, #f7f6f2 0%, #f3f6fa 48%, #f8f4ee 100%);
                background-attachment: fixed;
                color: #1a1a1a;
                overflow-x: hidden;
                -webkit-font-smoothing: antialiased;
                -moz-osx-font-smoothing: grayscale;
                transition: background 0.6s ease, color 0.6s ease;
            }

            /* ─── Hero Video ─── */
            .hero-section {
                position: relative;
                width: 100vw;
                min-height: clamp(640px, 100vh, 1080px);
                margin: 0;
                margin-left: calc(50% - 50vw);
                margin-right: calc(50% - 50vw);
                border-radius: 0;
                overflow: hidden;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 132px clamp(24px, 4vw, 56px) 72px;
            }
            .hero-media {
                position: absolute;
                inset: 0;
                overflow: hidden;
                pointer-events: none;
            }
            .hero-video-bg {
                position: absolute; top: 0; left: 0;
                width: 100%; height: 100%;
                object-fit: cover;
                object-position: center;
                pointer-events: none; user-select: none;
                transition: filter 0.8s ease;
            }
            .video-overlay {
                position: absolute; top: 0; left: 0;
                width: 100%; height: 100%;
                background:
                    linear-gradient(180deg, rgba(247,245,240,0.18) 0%, rgba(247,245,240,0.06) 28%, rgba(247,245,240,0.32) 100%),
                    linear-gradient(90deg, rgba(255,255,255,0.08) 0%, transparent 18%, transparent 82%, rgba(255,255,255,0.08) 100%);
                z-index: 2; pointer-events: none;
            }
            .hero-content {
                position: relative;
                z-index: 3;
                width: min(1200px, calc(100% - 80px));
                display: flex;
                flex-direction: column;
                align-items: flex-start;
            }
            .hero-wordmark {
                max-width: 760px;
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            .hero-kicker {
                margin: 0;
                font-family: 'Inter', sans-serif;
                font-size: clamp(0.82rem, 1vw, 0.98rem);
                font-weight: 500;
                letter-spacing: 0.28em;
                text-transform: uppercase;
                color: rgba(255, 244, 236, 0.9);
                text-shadow: 0 2px 18px rgba(0,0,0,0.24);
            }
            .hero-title {
                margin: 0;
                font-family: 'Instrument Serif', Georgia, serif;
                font-style: normal;
                font-weight: 400;
                font-size: clamp(4rem, 9vw, 7.75rem);
                line-height: 0.9;
                letter-spacing: -0.05em;
                color: #fff8f2;
                text-shadow:
                    0 10px 30px rgba(0,0,0,0.16),
                    0 2px 10px rgba(0,0,0,0.22);
            }
            .hero-title-line {
                display: block;
                position: relative;
                width: fit-content;
                opacity: 0;
                transform: translateY(18px);
                filter: blur(10px);
                animation: heroLineReveal 1.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            }
            .hero-title-line:last-child {
                margin-left: clamp(22px, 4vw, 56px);
                animation-delay: 0.22s;
            }
            @keyframes heroLineReveal {
                0% {
                    opacity: 0;
                    transform: translateY(18px);
                    filter: blur(10px);
                }
                100% {
                    opacity: 1;
                    transform: translateY(0);
                    filter: blur(0);
                }
            }
            @media (max-width: 768px) {
                .hero-section {
                    min-height: 100svh;
                    padding: 112px 18px 36px;
                    margin-bottom: 64px;
                }
                .hero-content {
                    width: calc(100% - 32px);
                }
                .hero-wordmark {
                    max-width: 100%;
                    gap: 8px;
                }
                .hero-title-line:last-child {
                    margin-left: 18px;
                }
            }

            /* ─── Page Container ─── */
            .page {
                position: relative; z-index: 10;
                width: min(1200px, calc(100% - 80px));
                margin: 0 auto;
                padding: 0 0 60px;
                min-height: 100vh;
            }
            @media (max-width: 768px) {
                .page { width: calc(100% - 40px); }
            }

            /* ─── Header ─── */
            .main-header {
                display: flex; align-items: center; justify-content: space-between;
                width: min(1200px, calc(100% - 80px));
                position: absolute;
                top: 32px;
                left: 50%;
                z-index: 20;
                margin-bottom: 0;
                opacity: 0; transform: translateX(-50%) translateY(-10px);
                animation: headerReveal 1s cubic-bezier(0.16, 1, 0.3, 1) 0.2s forwards;
            }
            @keyframes headerReveal { to { opacity: 1; transform: translateX(-50%) translateY(0); } }

            .logo {
                display: flex; align-items: center;
                font-family: 'Inter', sans-serif; font-weight: 600; font-size: 16px;
                color: #fff; text-decoration: none; letter-spacing: -0.01em;
                text-shadow: 0 2px 16px rgba(0,0,0,0.28);
                transition: transform 0.2s;
            }
            .logo:hover { transform: scale(1.02); }
            .logo svg { width: 14px; height: 14px; margin-right: 6px; color: #fff; }

            .nav-links { display: flex; align-items: center; gap: 32px; }
            @media (max-width: 768px) { .nav-links { display: flex; gap: 18px; } }

            .nav-link {
                text-decoration: none; font-size: 14px; color: rgba(255,255,255,0.82); font-weight: 500;
                position: relative; padding: 4px 0; transition: color 0.3s;
                text-shadow: 0 2px 16px rgba(0,0,0,0.28);
            }
            .nav-link:hover { color: #fff; }
            .nav-link::after {
                content: ''; position: absolute; bottom: 0; left: 0;
                width: 100%; height: 2px; background: #fff;
                transform: scaleX(0); transform-origin: right;
                transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            }
            .nav-link:hover::after { transform: scaleX(1); transform-origin: left; }
            .nav-link.active { font-weight: 600; color: #fff; }
            .nav-link.active::after { transform: scaleX(1); }

            .btn-pill {
                display: inline-flex; align-items: center; justify-content: center;
                background: #121212; color: #fff; text-decoration: none;
                border-radius: 9999px; font-size: 14px; font-weight: 500;
                padding: 10px 24px;
                transition: background-color 0.2s, transform 0.15s, box-shadow 0.2s;
                border: 1px solid transparent;
            }
            .btn-pill:hover {
                background: #2a2a2a; transform: translateY(-1px);
                box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            }
            @media (max-width: 768px) {
                .main-header {
                    width: calc(100% - 40px);
                    top: 20px;
                }
            }

            /* ─── Vibe Selector ─── */
            .vibe-control {
                display: flex; align-items: center; gap: 12px;
                background: rgba(255,255,255,0.65); backdrop-filter: blur(16px);
                -webkit-backdrop-filter: blur(16px);
                border: 1px solid rgba(255,255,255,0.5);
                padding: 8px 20px; border-radius: 9999px;
                box-shadow: 0 4px 20px rgba(0,0,0,0.02);
                margin: 0 auto; width: fit-content;
            }
            .vibe-label { font-size: 13px; font-weight: 500; color: #555; }
            .vibe-options { display: flex; gap: 6px; }
            .vibe-btn {
                background: rgba(255,255,255,0.5); border: 1px solid rgba(0,0,0,0.04);
                border-radius: 9999px; padding: 6px 14px; font-size: 13px;
                cursor: pointer; transition: all 0.3s; font-family: inherit;
            }
            .vibe-btn:hover { background: #fff; transform: translateY(-1px); }
            .vibe-btn.active { background: #121212; color: #fff; border-color: #121212; }

            /* ─── Section Containers ─── */
            .content-section {
                max-width: 960px; width: 100%;
                margin: 0 auto 80px;
            }

            .glass-card {
                background: rgba(255,255,255,0.75);
                backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
                border: 1px solid rgba(255,255,255,0.5);
                border-radius: 24px; padding: 48px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.015);
            }
            @media (max-width: 768px) { .glass-card { padding: 32px 20px; } }

            .tfunnie-band {
                position: relative;
                width: 100vw;
                max-width: none;
                margin-left: calc(50% - 50vw);
                margin-right: calc(50% - 50vw);
                margin-bottom: 0;
                overflow: hidden;
                padding: 96px clamp(24px, 5vw, 88px);
                background:
                    linear-gradient(180deg, #fff8f0 0%, #f4f9ff 52%, #fff3df 100%),
                    linear-gradient(120deg, rgba(255,255,255,0.72), transparent 44%);
                border: 0;
                box-shadow: none;
            }
            .tfunnie-band::before {
                content: '';
                position: absolute;
                inset: 0;
                background:
                    radial-gradient(ellipse at 16% 20%, rgba(255,255,255,0.86) 0 12%, transparent 32%),
                    radial-gradient(ellipse at 86% 28%, rgba(206, 229, 255, 0.34), transparent 30%),
                    linear-gradient(128deg, transparent 0 58%, rgba(255, 226, 190, 0.24) 58% 63%, transparent 76%);
                pointer-events: none;
                z-index: 0;
            }
            .section-shell {
                position: relative;
                z-index: 1;
                width: min(1120px, 100%);
                margin: 0 auto;
            }
            .section-label {
                margin: 0 0 14px;
                font-size: 0.82rem;
                font-weight: 600;
                text-transform: uppercase;
                color: rgba(133, 98, 71, 0.82);
            }

            .section-title {
                font-family: 'Instrument Serif', Georgia, serif;
                font-style: normal; font-size: 2.2rem; font-weight: 400;
                margin-bottom: 24px; color: #111; letter-spacing: -0.01em;
            }

            .section-subtitle {
                font-family: 'Inter', sans-serif; font-size: 15px;
                line-height: 1.7; color: #555; margin-bottom: 28px;
            }

            /* ─── Welcome / Hero ─── */
            .bio-intro { font-size: 1.05rem; line-height: 1.7; color: #333; }

            /* ─── Puzzle ─── */
            .puzzle-section {
                position: relative;
                width: 100vw;
                max-width: none;
                margin-left: calc(50% - 50vw);
                margin-right: calc(50% - 50vw);
                margin-bottom: 0;
                overflow: hidden;
                min-height: 100vh;
                display: flex;
                align-items: center;
                padding: 88px clamp(24px, 5vw, 88px);
                background: transparent;
                border: 0;
                box-shadow: none;
            }
            .puzzle-section::before {
                display: none;
            }
            .puzzle-section::after {
                display: none;
            }
            .puzzle-layout {
                position: relative;
                z-index: 1;
                display: grid;
                grid-template-columns: minmax(320px, 420px) minmax(420px, 560px);
                gap: clamp(28px, 4vw, 56px);
                align-items: center;
                justify-content: center;
                width: min(1180px, 100%);
                margin: 0 auto;
            }
            .puzzle-copy {
                position: relative;
                align-self: center;
                max-width: 420px;
            }
            .puzzle-copy::after {
                content: '✦';
                position: absolute;
                right: 12%;
                top: -32px;
                font-size: 2.1rem;
                color: rgba(197, 142, 76, 0.46);
                text-shadow: 0 0 20px rgba(255,255,255,0.9);
                animation: puzzleTwinkle 3.8s ease-in-out infinite;
            }
            .puzzle-header {
                position: relative;
                z-index: 1;
                max-width: 420px;
                margin: 0;
                text-align: left;
            }
            .puzzle-kicker {
                margin: 0 0 14px;
                font-size: 0.82rem;
                font-weight: 600;
                letter-spacing: 0;
                text-transform: uppercase;
                color: rgba(133, 98, 71, 0.82);
            }
            .puzzle-section .section-title {
                margin-bottom: 20px;
                font-size: 4.45rem;
                line-height: 0.96;
                letter-spacing: 0;
                color: #271f1c;
                text-shadow: 0 18px 40px rgba(255,255,255,0.72);
            }
            .puzzle-container {
                position: relative;
                z-index: 1;
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                text-align: left;
            }
            .puzzle-intro {
                font-size: 1.04rem;
                color: rgba(62, 55, 50, 0.76);
                margin: 0;
                line-height: 1.8;
                max-width: 350px;
            }
            .puzzle-note {
                width: fit-content;
                margin-top: 22px;
                padding: 8px 14px;
                font-family: 'Inter', sans-serif;
                font-size: 0.88rem;
                line-height: 1.2;
                color: rgba(92, 77, 66, 0.74);
                background: rgba(255, 251, 245, 0.66);
                border: 1px solid rgba(255,255,255,0.7);
                border-radius: 999px;
                box-shadow: 0 12px 28px rgba(120, 92, 76, 0.06);
            }
            .puzzle-fact-line {
                margin-top: 18px;
                font-family: 'Inter', sans-serif;
                font-size: 0.96rem;
                line-height: 1.75;
                color: rgba(50, 44, 40, 0.88);
                max-width: 430px;
                min-height: 0;
                opacity: 0;
                transform: translateY(8px);
                transition: opacity 0.35s ease, transform 0.35s ease;
            }
            .puzzle-fact-line.active {
                opacity: 1;
                transform: translateY(0);
            }
            .puzzle-visual {
                position: relative;
                display: flex;
                justify-content: center;
            }
            .puzzle-visual::before,
            .puzzle-visual::after {
                position: absolute;
                z-index: 2;
                color: rgba(255, 246, 218, 0.9);
                text-shadow:
                    0 0 12px rgba(255,255,255,0.94),
                    0 0 28px rgba(255, 207, 128, 0.48);
                pointer-events: none;
                animation: puzzleTwinkle 4.4s ease-in-out infinite;
            }
            .puzzle-visual::before {
                content: '✦';
                top: 58px;
                left: 8%;
                font-size: 1.7rem;
            }
            .puzzle-visual::after {
                content: '✧';
                right: 6%;
                bottom: 168px;
                font-size: 2rem;
                animation-delay: 1.2s;
            }
            .puzzle-stage {
                position: relative;
                display: flex;
                flex-direction: column;
                align-items: center;
                width: min(100%, 560px);
                padding: 0;
                background: transparent;
                box-shadow: none;
            }
            .puzzle-stage::before,
            .puzzle-stage::after {
                content: '';
                position: absolute;
                pointer-events: none;
            }
            .puzzle-stage::before {
                width: 440px;
                height: 440px;
                top: 22px;
                left: 50%;
                transform: translateX(-50%) rotate(-8deg);
                background: linear-gradient(135deg, rgba(255, 226, 186, 0.34), rgba(218, 238, 255, 0.36));
                border-radius: 44% 56% 48% 52%;
                filter: blur(2px);
            }
            .puzzle-stage::after {
                display: none;
            }
            .puzzle-board {
                display: grid; grid-template-columns: repeat(3, 1fr); grid-template-rows: repeat(3, 1fr);
                position: relative;
                z-index: 1;
                gap: 4px; width: 400px; height: 400px;
                background: rgba(255, 249, 238, 0.72);
                border-radius: 38px;
                padding: 14px;
                overflow: hidden;
                border: 1px solid rgba(255,255,255,0.72);
                box-shadow:
                    0 38px 82px rgba(95, 67, 54, 0.22),
                    0 0 0 14px rgba(255,255,255,0.18),
                    inset 0 1px 0 rgba(255,255,255,0.84);
                transform: rotate(-2.4deg);
                animation: puzzleBoardFloat 6s ease-in-out infinite;
                transition: gap 0.5s ease, padding 0.5s ease, background 0.5s ease;
            }
            .puzzle-board.solved { gap: 0 !important; padding: 0 !important; background: transparent !important; }
            .puzzle-piece {
                position: relative; background-image: url('/child_photo.png');
                background-size: 400px 400px; background-repeat: no-repeat;
                filter: blur(12px) grayscale(70%) brightness(0.65);
                cursor: pointer;
                border-radius: 10px;
                transition: filter 0.5s ease, transform 0.2s ease, box-shadow 0.2s ease;
            }
            .puzzle-piece:hover { transform: translateY(-3px) scale(1.02); z-index: 10; box-shadow: 0 10px 18px rgba(0,0,0,0.12); }
            .puzzle-piece.solved { filter: none !important; cursor: default; transform: none !important; box-shadow: none !important; }
            .piece-overlay {
                position: absolute; top: 0; left: 0; width: 100%; height: 100%;
                display: flex; align-items: center; justify-content: center;
                color: rgba(255,255,255,0.72); font-size: 1.55rem; font-weight: 600;
                transition: opacity 0.3s;
            }
            .puzzle-piece.solved .piece-overlay { opacity: 0; pointer-events: none; }
            .puzzle-fact-box {
                width: 100%;
                max-width: 540px;
                min-height: 84px;
                margin-top: 34px;
                background: rgba(255, 251, 245, 0.78);
                border: 1px solid rgba(255,255,255,0.68);
                border-radius: 30px;
                padding: 22px 30px;
                display: flex; align-items: center; justify-content: center;
                box-shadow:
                    inset 0 1px 0 rgba(255,255,255,0.82),
                    0 24px 44px rgba(120, 92, 76, 0.08);
                transition: all 0.3s;
                transform: rotate(1deg);
            }
            .puzzle-fact-box p {
                font-size: 0.96rem;
                line-height: 1.65;
                color: rgba(73, 65, 60, 0.78);
                font-style: italic;
                margin: 0;
            }
            .puzzle-fact-box.active {
                background: rgba(255, 247, 236, 0.86);
                border-color: rgba(255,255,255,0.76);
                transform: translateY(-2px) rotate(1deg);
            }
            .puzzle-complete-banner {
                max-height: 0; opacity: 0; overflow: hidden;
                width: 100%; max-width: 540px; margin-top: 0;
                background: rgba(255, 248, 239, 0.82);
                border: 1px solid rgba(255,255,255,0.64);
                border-radius: 28px;
                padding: 0 24px; text-align: center;
                transition: max-height 0.5s, opacity 0.5s, padding 0.5s, margin 0.5s;
            }
            .puzzle-complete-banner.show { max-height: 180px; opacity: 1; padding: 20px; margin-top: 24px; }
            .puzzle-complete-banner h3 { font-family: 'Instrument Serif', Georgia, serif; font-style: normal; font-weight: 400; color: #b98958; margin-bottom: 8px; font-size: 1.45rem; }
            .puzzle-complete-banner p { font-size: 0.92rem; color: #5c504a; line-height: 1.6; }
            @keyframes puzzleBoardFloat {
                0%, 100% { transform: translateY(0) rotate(-2.4deg); }
                50% { transform: translateY(-10px) rotate(-1.2deg); }
            }
            @keyframes puzzleTwinkle {
                0%, 100% {
                    opacity: 0.38;
                    transform: translateY(0) scale(0.92);
                }
                50% {
                    opacity: 1;
                    transform: translateY(-8px) scale(1.08);
                }
            }
            @media (max-width: 960px) {
                .puzzle-section {
                    padding: 84px 28px 76px;
                }
                .puzzle-layout {
                    grid-template-columns: 1fr;
                    gap: 44px;
                }
                .puzzle-header,
                .puzzle-container {
                    text-align: center;
                    align-items: center;
                    margin-left: auto;
                    margin-right: auto;
                }
                .puzzle-copy {
                    max-width: 100%;
                }
                .puzzle-header {
                    max-width: 560px;
                }
                .puzzle-note {
                    margin-top: 22px;
                    max-width: 420px;
                }
                .puzzle-stage::after {
                    display: none;
                }
            }
            @media (max-width: 768px) {
                .puzzle-section {
                    padding: 72px 22px 64px;
                }
                .puzzle-header {
                    margin-bottom: 22px;
                }
                .puzzle-section .section-title {
                    font-size: 3.2rem;
                }
                .puzzle-stage {
                    width: 100%;
                }
                .puzzle-board {
                    width: 310px;
                    height: 310px;
                    border-radius: 32px;
                    transform: rotate(-1.4deg);
                }
                .puzzle-piece {
                    background-size: 310px 310px;
                }
                .puzzle-fact-box {
                    border-radius: 28px;
                    padding: 18px 20px;
                    transform: none;
                }
            }
            @media (max-width: 350px) {
                .puzzle-board { width: 270px; height: 270px; }
                .puzzle-piece { background-size: 270px 270px; }
            }

            /* ─── Homie Notes ─── */
            .love-notes-section {
                position: relative;
                width: 100vw;
                max-width: none;
                margin-left: calc(50% - 50vw);
                margin-right: calc(50% - 50vw);
                margin-bottom: 0;
                padding-top: 110px;
                padding-bottom: 100px;
                padding-left: clamp(24px, 5vw, 88px);
                padding-right: clamp(24px, 5vw, 88px);
                background: transparent;
            }
            .love-notes-layout {
                display: grid;
                grid-template-columns: minmax(260px, 360px) minmax(0, 1fr);
                gap: clamp(32px, 5vw, 76px);
                align-items: start;
                width: min(1120px, 100%);
                margin: 0 auto;
            }
            .love-notes-copy {
                position: sticky;
                top: 96px;
            }
            .love-notes-copy .section-title,
            .numerology-copy .section-title {
                font-size: clamp(3.2rem, 6vw, 5.6rem);
                line-height: 0.92;
                letter-spacing: 0;
                margin-bottom: 20px;
                color: #271f1c;
            }
            .love-notes-copy .section-subtitle,
            .numerology-copy .section-subtitle {
                max-width: 340px;
                margin: 0;
                color: rgba(62, 55, 50, 0.72);
                font-size: 1rem;
                line-height: 1.8;
            }
            .notes-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 22px;
                align-items: start;
                counter-reset: love-note;
            }
            .note-card:nth-child(even) {
                margin-top: 34px;
            }
            .note-card {
                counter-increment: love-note;
                background:
                    linear-gradient(180deg, rgba(255,255,255,0.92), rgba(255, 250, 244, 0.8));
                border: 1px solid rgba(255,255,255,0.84);
                border-radius: 8px;
                padding: 26px;
                display: flex; flex-direction: column; justify-content: space-between;
                min-height: 248px;
                box-shadow:
                    0 24px 58px rgba(94, 82, 74, 0.08),
                    inset 0 1px 0 rgba(255,255,255,0.82);
                position: relative; overflow: visible;
                transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s ease;
            }
            .note-card::before {
                content: '';
                position: absolute;
                top: 0;
                left: 24px;
                right: 24px;
                height: 3px;
                background: linear-gradient(90deg, rgba(197, 142, 76, 0.48), rgba(181, 217, 255, 0.58));
            }
            .note-card::after {
                content: '0' counter(love-note);
                position: absolute;
                right: 18px;
                bottom: 12px;
                font-family: 'Instrument Serif', Georgia, serif;
                font-size: 3.4rem;
                line-height: 1;
                color: rgba(185, 137, 88, 0.08);
                pointer-events: none;
            }
            .note-card:hover { transform: translateY(-5px); box-shadow: 0 30px 72px rgba(120, 92, 76, 0.12); }
            .note-header { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 20px; }
            .note-author { font-weight: 600; font-size: 0.78rem; color: rgba(133, 98, 71, 0.82); text-transform: uppercase; }
            .note-years { font-size: 0.74rem; color: rgba(62, 55, 50, 0.58); text-align: right; }
            .note-content { font-family: 'Instrument Serif', Georgia, serif; font-size: 1.3rem; line-height: 1.38; color: #271f1c; font-style: normal; }
            .note-clue-btn {
                font-size: 0.82rem; color: #b98958; cursor: pointer;
                margin-top: auto; padding-top: 20px; font-weight: 600;
                display: inline-flex; align-items: center;
                transition: color 0.2s; user-select: none;
            }
            .note-clue-btn:hover { color: #c5a66b; }
            .note-clue-content {
                max-height: 0; opacity: 0; overflow: hidden;
                font-size: 0.84rem; line-height: 1.6; color: rgba(62, 55, 50, 0.72);
                background: rgba(255,255,255,0.68); border-radius: 8px; padding: 0 12px; margin-top: 0;
                transition: max-height 0.4s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.3s, padding 0.3s, margin 0.3s;
                border: 1px solid transparent;
            }
            .note-clue-content.active { max-height: 120px; opacity: 1; padding: 10px 12px; margin-top: 10px; border-color: rgba(197, 142, 76, 0.13); }
            @media (max-width: 900px) {
                .love-notes-layout {
                    grid-template-columns: 1fr;
                }
                .love-notes-copy {
                    position: relative;
                    top: auto;
                }
                .love-notes-copy .section-subtitle,
                .numerology-copy .section-subtitle {
                    max-width: 560px;
                }
            }
            @media (max-width: 680px) {
                .notes-grid {
                    grid-template-columns: 1fr;
                }
                .note-card:nth-child(even) {
                    margin-top: 0;
                }
                .love-notes-section,
                .numerology-section {
                    padding: 78px 22px;
                }
            }

            /* ─── Numerology ─── */
            .numerology-section {
                position: relative;
                width: 100vw;
                max-width: none;
                margin-left: calc(50% - 50vw);
                margin-right: calc(50% - 50vw);
                margin-bottom: 0;
                padding-top: 100px;
                padding-bottom: 108px;
                padding-left: clamp(24px, 5vw, 88px);
                padding-right: clamp(24px, 5vw, 88px);
                background: transparent;
            }
            .numerology-layout {
                display: grid;
                grid-template-columns: minmax(260px, 390px) minmax(0, 620px);
                gap: clamp(32px, 5vw, 72px);
                align-items: center;
                justify-content: center;
                width: min(1120px, 100%);
                margin: 0 auto;
            }
            .numerology-copy {
                max-width: 390px;
            }
            .numerology-panel {
                position: relative;
                padding: 36px;
                border-radius: 8px;
                background:
                    linear-gradient(180deg, rgba(255,255,255,0.92), rgba(255, 250, 244, 0.82));
                border: 1px solid rgba(255,255,255,0.84);
                box-shadow:
                    0 28px 68px rgba(94, 82, 74, 0.09),
                    inset 0 1px 0 rgba(255,255,255,0.82);
            }
            .numerology-panel::before {
                content: '✦';
                position: absolute;
                right: 26px;
                top: -20px;
                color: rgba(197, 142, 76, 0.42);
                font-size: 2rem;
                animation: puzzleTwinkle 4.2s ease-in-out infinite;
            }
            .numerology-container { display: flex; flex-direction: column; gap: 20px; text-align: left; }
            .numerology-inputs { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
            @media (max-width: 600px) { .numerology-inputs { grid-template-columns: 1fr; } }
            .numerology-field { display: flex; flex-direction: column; gap: 8px; }
            .numerology-field label { font-size: 0.8rem; font-weight: 600; color: rgba(133, 98, 71, 0.86); text-transform: uppercase; }
            .numerology-field input {
                padding: 13px 15px; border-radius: 8px;
                border: 1px solid rgba(197, 142, 76, 0.18); background: rgba(255,255,255,0.72);
                font-family: inherit; font-size: 0.9rem; outline: none;
                transition: border-color 0.2s, box-shadow 0.2s;
            }
            .numerology-field input:focus { border-color: rgba(39,31,28,0.58); box-shadow: 0 0 0 4px rgba(197, 142, 76, 0.08); }
            .numerology-btn {
                background: #271f1c; color: #fff8f0; border: none;
                padding: 14px 24px; border-radius: 8px; font-size: 0.92rem; font-weight: 600;
                cursor: pointer; align-self: flex-start; transition: all 0.2s; margin-top: 6px; outline: none;
            }
            .numerology-btn:hover { background: #dfc18c; color: #1a201c; }
            .num-report {
                display: none; flex-direction: column; gap: 28px;
                width: min(1160px, 100%);
                margin: 48px auto 0;
                padding: clamp(28px, 5vw, 48px);
                background:
                    radial-gradient(circle at 15% 0%, rgba(223,193,140,0.1), transparent 45%),
                    radial-gradient(circle at 85% 100%, rgba(181,217,255,0.06), transparent 45%),
                    linear-gradient(145deg, rgba(255,255,255,0.92), rgba(255,250,244,0.72));
                backdrop-filter: blur(20px);
                -webkit-backdrop-filter: blur(20px);
                border: 1px solid rgba(197, 142, 76, 0.12);
                border-radius: 28px;
                box-shadow: 0 32px 100px rgba(61, 43, 28, 0.06), inset 0 1px 0 rgba(255,255,255,0.9);
                animation: numReportEntrance 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            }
            @keyframes numReportEntrance {
                from { opacity: 0; transform: translateY(24px) scale(0.98); }
                to { opacity: 1; transform: translateY(0) scale(1); }
            }
            @keyframes numCardEntrance {
                from { opacity: 0; transform: translateY(18px) scale(0.95); }
                to { opacity: 1; transform: translateY(0) scale(1); }
            }
            @keyframes shimmerBorder {
                0% { background-position: -200% 0; }
                100% { background-position: 200% 0; }
            }
            @keyframes numGlow {
                from { text-shadow: 0 0 12px rgba(185,137,88,0.12); }
                to { text-shadow: 0 0 28px rgba(185,137,88,0.3); }
            }
            @keyframes readingSectionEntrance {
                from { opacity: 0; transform: translateX(-14px); }
                to { opacity: 1; transform: translateX(0); }
            }
            @keyframes detailCardEntrance {
                from { opacity: 0; transform: translateY(16px); }
                to { opacity: 1; transform: translateY(0); }
            }
            @keyframes pulseRing {
                0%, 100% { box-shadow: 0 0 0 0 rgba(185,137,88,0.15); }
                50% { box-shadow: 0 0 0 8px rgba(185,137,88,0); }
            }
            .num-grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 14px;
                padding-bottom: 2px;
            }
            .num-card {
                position: relative;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 10px;
                min-width: 140px;
                min-height: 200px;
                background: linear-gradient(145deg, rgba(255,255,255,0.92), rgba(255,252,247,0.7));
                border: 1px solid rgba(197,142,76,0.1);
                border-radius: 20px;
                padding: 22px 16px;
                text-align: center;
                box-shadow: 0 8px 32px rgba(61, 43, 28, 0.04);
                overflow: hidden;
                transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.4s ease;
                animation: numCardEntrance 0.5s cubic-bezier(0.16, 1, 0.3, 1) both;
            }
            .num-card:nth-child(1) { animation-delay: 0.1s; }
            .num-card:nth-child(2) { animation-delay: 0.2s; }
            .num-card:nth-child(3) { animation-delay: 0.3s; }
            .num-card::before {
                content: '';
                position: absolute;
                top: 0; left: 0; right: 0;
                height: 3px;
                background: linear-gradient(90deg, #c58e4c, #dfc18c, #b98958, #c58e4c);
                background-size: 200% 100%;
                animation: shimmerBorder 3s ease infinite;
            }
            .num-card::after {
                content: '';
                position: absolute;
                top: -40%; left: -40%;
                width: 180%; height: 180%;
                background: radial-gradient(circle, rgba(197,142,76,0.05), transparent 55%);
                opacity: 0;
                transition: opacity 0.4s;
                pointer-events: none;
            }
            .num-card:hover {
                transform: translateY(-6px);
                box-shadow: 0 18px 52px rgba(185, 137, 88, 0.12);
            }
            .num-card:hover::after { opacity: 1; }
            .num-card h5 {
                font-size: 0.7rem;
                text-transform: uppercase;
                letter-spacing: 0.14em;
                color: #8a786a;
                margin: 0;
                text-align: center;
                position: relative;
                z-index: 1;
            }
            .num-card:nth-child(1) h5::before { content: '✧ '; color: #c58e4c; font-size: 0.6rem; }
            .num-card:nth-child(2) h5::before { content: '◇ '; color: #c58e4c; font-size: 0.6rem; }
            .num-card:nth-child(3) h5::before { content: '✦ '; color: #c58e4c; font-size: 0.6rem; }
            .num-value {
                display: grid;
                place-items: center;
                width: 74px;
                height: 74px;
                border-radius: 50%;
                background: radial-gradient(circle, rgba(185,137,88,0.1), rgba(185,137,88,0.03));
                border: 2px solid rgba(185,137,88,0.14);
                font-family: 'Instrument Serif', Georgia, serif;
                font-size: 2.4rem;
                font-weight: 400;
                color: #b98958;
                line-height: 1;
                text-shadow: 0 0 18px rgba(185,137,88,0.18);
                animation: numGlow 3s ease-in-out infinite alternate, pulseRing 4s ease-in-out infinite;
                position: relative;
                z-index: 1;
            }
            .num-card p { font-size: 0.78rem; line-height: 1.5; color: #4f4740; margin: 0; max-width: 20ch; position: relative; z-index: 1; }

            /* Quick Reading */
            .numerology-reading {
                display: grid;
                grid-template-columns: repeat(4, minmax(200px, 1fr));
                gap: 14px;
                overflow-x: auto;
                padding: 24px;
                border-radius: 20px;
                background: linear-gradient(145deg, rgba(255,255,255,0.82), rgba(255,252,247,0.6));
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                border: 1px solid rgba(197,142,76,0.1);
                text-align: left;
                box-shadow: 0 12px 44px rgba(61, 43, 28, 0.04);
                animation: numCardEntrance 0.5s cubic-bezier(0.16, 1, 0.3, 1) 0.35s both;
            }
            .numerology-reading h5,
            .birth-chart-card h5 {
                grid-column: 1 / -1;
                margin: 0;
                font-size: 0.72rem;
                font-weight: 700;
                color: #8a6240;
                letter-spacing: 0.14em;
                text-transform: uppercase;
                display: flex;
                align-items: center;
                gap: 8px;
            }
            .numerology-reading h5::before,
            .birth-chart-card h5::before {
                content: '';
                display: inline-block;
                width: 18px;
                height: 2px;
                background: linear-gradient(90deg, #c58e4c, rgba(197,142,76,0.2));
                border-radius: 2px;
            }
            .numerology-reading p {
                margin: 0;
                font-size: 0.86rem;
                line-height: 1.7;
                color: #4f4740;
            }
            .reading-section {
                display: grid;
                gap: 10px;
                min-width: 0;
                padding: 16px 16px 16px 22px;
                border: 1px solid rgba(197,142,76,0.06);
                border-radius: 14px;
                background: linear-gradient(135deg, rgba(255,252,247,0.82), rgba(255,255,255,0.5));
                position: relative;
                overflow: hidden;
                transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;
                animation: readingSectionEntrance 0.4s cubic-bezier(0.16, 1, 0.3, 1) both;
            }
            .reading-section:nth-of-type(1) { animation-delay: 0.12s; }
            .reading-section:nth-of-type(2) { animation-delay: 0.2s; }
            .reading-section:nth-of-type(3) { animation-delay: 0.28s; }
            .reading-section:nth-of-type(4) { animation-delay: 0.36s; }
            .reading-section::before {
                content: '';
                position: absolute;
                left: 0;
                top: 10px;
                bottom: 10px;
                width: 3px;
                border-radius: 3px;
                background: linear-gradient(180deg, #c58e4c, rgba(197,142,76,0.12));
            }
            .reading-section:hover {
                transform: translateX(3px);
                box-shadow: -3px 4px 18px rgba(185, 137, 88, 0.06);
                background: linear-gradient(135deg, rgba(255,252,247,0.95), rgba(255,255,255,0.7));
            }
            .reading-kicker {
                font-size: 0.66rem;
                font-weight: 800;
                letter-spacing: 0.14em;
                text-transform: uppercase;
                color: #9b7a52;
                display: flex;
                align-items: center;
                gap: 7px;
            }
            .reading-kicker::before {
                content: '◇';
                font-size: 0.55rem;
                color: #c58e4c;
                animation: numGlow 3s ease-in-out infinite alternate;
            }
            .reading-lead {
                font-family: 'Instrument Serif', Georgia, serif;
                font-size: clamp(1.45rem, 3vw, 2rem);
                line-height: 1.12;
                color: #2d2520;
            }
            .reading-lead strong { color: #b98958; font-weight: 400; text-shadow: 0 0 12px rgba(185,137,88,0.1); }
            .reading-pill-row { display: flex; flex-wrap: wrap; gap: 8px; }
            .reading-pill {
                display: inline-flex;
                align-items: center;
                min-height: 30px;
                padding: 7px 14px;
                border-radius: 999px;
                background: linear-gradient(135deg, rgba(185,137,88,0.12), rgba(185,137,88,0.05));
                border: 1px solid rgba(185,137,88,0.12);
                color: #7d5b37;
                font-size: 0.7rem;
                font-weight: 700;
                letter-spacing: 0.05em;
                text-transform: uppercase;
                transition: all 0.3s ease;
            }
            .reading-pill:hover {
                background: linear-gradient(135deg, rgba(185,137,88,0.2), rgba(185,137,88,0.1));
                transform: translateY(-1px);
                box-shadow: 0 4px 12px rgba(185,137,88,0.08);
            }

            /* Core Profile */
            .birth-chart-card {
                display: grid;
                gap: 18px;
                padding: 24px;
                border-radius: 20px;
                background: linear-gradient(145deg, rgba(255,255,255,0.82), rgba(255,252,247,0.6));
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                border: 1px solid rgba(197,142,76,0.1);
                text-align: left;
                box-shadow: 0 12px 44px rgba(61, 43, 28, 0.04);
                animation: numCardEntrance 0.5s cubic-bezier(0.16, 1, 0.3, 1) 0.4s both;
            }
            .birth-chart-layout {
                display: grid;
                grid-template-columns: minmax(0, 1fr);
                gap: 16px;
                align-items: start;
            }
            .birth-chart-grid {
                display: grid;
                grid-template-columns: repeat(5, minmax(0, 1fr));
                gap: 10px;
                overflow-x: auto;
                padding-bottom: 2px;
            }
            .chart-cell {
                min-width: 100px;
                min-height: 108px;
                border-radius: 16px;
                border: 1px solid rgba(197,142,76,0.12);
                background: linear-gradient(145deg, rgba(255,252,247,0.88), rgba(255,255,255,0.6));
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 14px 10px;
                color: #3f362c;
                font-size: 0.82rem;
                line-height: 1.15;
                text-align: center;
                position: relative;
                overflow: hidden;
                transition: transform 0.3s ease, box-shadow 0.3s ease;
            }
            .chart-cell::after {
                content: '';
                position: absolute;
                bottom: 0;
                left: 15%;
                right: 15%;
                height: 2px;
                background: linear-gradient(90deg, transparent, rgba(185,137,88,0.25), transparent);
                border-radius: 2px;
            }
            .chart-cell:hover {
                transform: translateY(-3px);
                box-shadow: 0 8px 24px rgba(185, 137, 88, 0.08);
            }
            .chart-cell strong { display: block; font-family: 'Instrument Serif', Georgia, serif; font-size: 1.8rem; font-weight: 400; color: #b98958; text-shadow: 0 0 12px rgba(185,137,88,0.1); }
            .chart-cell small { display: block; margin-top: 5px; font-size: 0.64rem; line-height: 1.22; color: #756b63; }
            .chart-cell.empty { color: #9a9188; background: rgba(255,255,255,0.42); }
            .birth-chart-copy { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }
            .birth-chart-copy p {
                margin: 0;
                padding: 13px 14px;
                border-radius: 12px;
                background: linear-gradient(135deg, rgba(255,252,247,0.72), rgba(255,255,255,0.4));
                font-size: 0.8rem;
                line-height: 1.55;
                color: #555;
                border: 1px solid rgba(197,142,76,0.06);
            }
            @media (max-width: 760px) { .birth-chart-copy { grid-template-columns: 1fr; } }
            @media (max-width: 520px) {
                .num-grid { grid-template-columns: 1fr; gap: 12px; }
                .num-card { padding: 18px 16px; min-height: 160px; flex-direction: row; gap: 16px; }
                .num-value { width: 58px; height: 58px; font-size: 2rem; }
                .chart-cell { min-height: 90px; min-width: 80px; }
                .numerology-reading { grid-template-columns: 1fr; }
                .pinnacles-detail-grid { grid-template-columns: 1fr; }
            }

            /* Life Peaks Map */
            .pinnacles-container {
                padding: 24px;
                margin-top: 0;
                text-align: left;
                border: 1px solid rgba(197,142,76,0.1);
                border-radius: 20px;
                background: linear-gradient(145deg, rgba(255,255,255,0.82), rgba(255,252,247,0.6));
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                box-shadow: 0 12px 44px rgba(61, 43, 28, 0.04);
                animation: numCardEntrance 0.5s cubic-bezier(0.16, 1, 0.3, 1) 0.5s both;
            }
            .pinnacles-container h5,
            .pinnacles-explainer h5 {
                font-size: 0.72rem;
                font-weight: 700;
                color: #8a6240;
                letter-spacing: 0.14em;
                text-transform: uppercase;
                margin: 0 0 14px 0;
                display: flex;
                align-items: center;
                gap: 8px;
            }
            .pinnacles-container h5::before,
            .pinnacles-explainer h5::before {
                content: '';
                display: inline-block;
                width: 18px;
                height: 2px;
                background: linear-gradient(90deg, #c58e4c, rgba(197,142,76,0.2));
                border-radius: 2px;
            }
            .pinnacles-grid {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 12px;
                position: relative;
            }
            .pinnacles-grid::before {
                content: '';
                position: absolute;
                top: 50%;
                left: 8%;
                right: 8%;
                height: 2px;
                background: linear-gradient(90deg, transparent, rgba(185,137,88,0.2), rgba(185,137,88,0.2), transparent);
                z-index: 0;
                transform: translateY(-50%);
                border-radius: 2px;
            }
            @media (max-width: 600px) {
                .pinnacles-grid { grid-template-columns: repeat(2, 1fr); }
                .pinnacles-grid::before { display: none; }
            }
            .pinnacle-item {
                background: linear-gradient(145deg, rgba(255,252,247,0.9), rgba(255,255,255,0.65));
                border-radius: 16px;
                padding: 18px 14px;
                text-align: center;
                border: 1px solid rgba(197,142,76,0.1);
                position: relative;
                z-index: 1;
                transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s ease;
                animation: numCardEntrance 0.5s cubic-bezier(0.16, 1, 0.3, 1) both;
            }
            .pinnacle-item:nth-child(1) { animation-delay: 0.1s; }
            .pinnacle-item:nth-child(2) { animation-delay: 0.18s; }
            .pinnacle-item:nth-child(3) { animation-delay: 0.26s; }
            .pinnacle-item:nth-child(4) { animation-delay: 0.34s; }
            .pinnacle-item::before {
                content: '';
                position: absolute;
                top: -1px;
                left: 20%;
                right: 20%;
                height: 3px;
                border-radius: 0 0 3px 3px;
                background: linear-gradient(90deg, transparent, #c58e4c, transparent);
            }
            .pinnacle-item:hover {
                transform: translateY(-5px);
                box-shadow: 0 14px 36px rgba(185, 137, 88, 0.1);
            }
            .pinnacle-age { min-height: 32px; font-size: 0.66rem; line-height: 1.25; color: #8a786a; margin-bottom: 8px; letter-spacing: 0.02em; }
            .pinnacle-num {
                font-family: 'Instrument Serif', Georgia, serif;
                font-size: 2rem;
                font-weight: 400;
                color: #b98958;
                line-height: 1;
                text-shadow: 0 0 12px rgba(185,137,88,0.12);
            }

            /* Peak Breakdown */
            .pinnacles-explainer {
                padding: 24px;
                margin-top: 0;
                text-align: left;
                border: 1px solid rgba(197,142,76,0.1);
                border-radius: 20px;
                background: linear-gradient(145deg, rgba(255,255,255,0.82), rgba(255,252,247,0.6));
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                box-shadow: 0 12px 44px rgba(61, 43, 28, 0.04);
                animation: numCardEntrance 0.5s cubic-bezier(0.16, 1, 0.3, 1) 0.6s both;
            }
            .pinnacles-explainer-intro { font-size: 0.84rem; line-height: 1.6; color: #5b524b; margin: 0 0 18px 0; max-width: 68ch; }
            .pinnacles-detail-grid {
                display: grid;
                grid-template-columns: repeat(4, minmax(200px, 1fr));
                gap: 14px;
                overflow-x: auto;
                padding-bottom: 4px;
            }
            .numerology-note {
                display: none;
                margin-top: 18px;
                padding: 14px 16px;
                border-radius: 8px;
                border: 1px solid rgba(197,142,76,0.16);
                background: linear-gradient(180deg, rgba(255,248,235,0.95), rgba(255,255,255,0.76));
                color: #5a4633;
                font-size: 0.84rem;
                line-height: 1.6;
                box-shadow: 0 10px 28px rgba(61, 43, 28, 0.035);
            }
            .numerology-note strong {
                display: block;
                margin-bottom: 4px;
                font-size: 0.72rem;
                letter-spacing: 0.12em;
                text-transform: uppercase;
                color: #9b7a52;
            }
            .numerology-note span {
                display: block;
                margin-top: 8px;
                font-size: 0.78rem;
                color: #7d654b;
            }
            @media (max-width: 900px) {
                .pinnacles-detail-grid { grid-template-columns: repeat(2, 1fr); }
            }
            @media (max-width: 600px) {
                .pinnacles-detail-grid { grid-template-columns: 1fr; }
            }
            .pinnacle-detail-card {
                background: linear-gradient(145deg, rgba(255,252,247,0.88), rgba(255,255,255,0.6));
                border: 1px solid rgba(197,142,76,0.08);
                border-radius: 16px;
                padding: 20px;
                position: relative;
                overflow: hidden;
                transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s ease;
                animation: detailCardEntrance 0.5s cubic-bezier(0.16, 1, 0.3, 1) both;
            }
            .pinnacle-detail-card:nth-child(1) { animation-delay: 0.15s; }
            .pinnacle-detail-card:nth-child(2) { animation-delay: 0.25s; }
            .pinnacle-detail-card:nth-child(3) { animation-delay: 0.35s; }
            .pinnacle-detail-card:nth-child(4) { animation-delay: 0.45s; }
            .pinnacle-detail-card::before {
                content: '';
                position: absolute;
                inset: 0 auto auto 0;
                width: 100%;
                height: 3px;
                background: linear-gradient(90deg, #c58e4c, rgba(223,193,140,0.35), transparent);
            }
            .pinnacle-detail-card:hover {
                transform: translateY(-4px);
                box-shadow: 0 14px 40px rgba(185, 137, 88, 0.08);
            }
            .pinnacle-detail-kicker {
                font-size: 0.68rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.1em;
                color: #9b7a52;
                margin: 6px 0 10px;
                display: flex;
                align-items: center;
                gap: 6px;
            }
            .pinnacle-detail-kicker::before {
                content: '▲';
                font-size: 0.5rem;
                color: #c58e4c;
                opacity: 0.7;
            }
            .pinnacle-detail-summary { font-size: 0.8rem; line-height: 1.55; color: #3f362c; margin: 0 0 14px 0; }
            .pinnacle-detail-rows { display: grid; gap: 10px; }
            .pinnacle-detail-row {
                display: grid;
                grid-template-columns: 78px minmax(0, 1fr);
                gap: 10px;
                align-items: start;
                padding: 9px 12px;
                border-radius: 10px;
                background: rgba(255,252,247,0.55);
                border: 1px solid rgba(197,142,76,0.05);
                transition: background 0.2s;
            }
            .pinnacle-detail-row:hover { background: rgba(255,252,247,0.85); }
            .pinnacle-detail-label {
                font-size: 0.72rem;
                font-weight: 700;
                letter-spacing: 0.05em;
                text-transform: uppercase;
                color: #9b7a52;
                padding-top: 1px;
                display: flex;
                align-items: center;
                gap: 5px;
            }
            .detail-icon {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 18px;
                height: 18px;
                border-radius: 50%;
                font-size: 0.6rem;
                font-weight: 700;
                font-style: normal;
                flex-shrink: 0;
            }
            .detail-icon.do {
                background: rgba(76, 175, 80, 0.1);
                color: #4caf50;
            }
            .detail-icon.avoid {
                background: rgba(239, 83, 80, 0.08);
                color: #ef5350;
            }
            .pinnacle-detail-text { font-size: 0.8rem; line-height: 1.5; color: #555; }
            @media (max-width: 900px) {
                .numerology-layout {
                    grid-template-columns: 1fr;
                }
                .numerology-panel {
                    padding: 26px;
                }
            }

            /* ─── Capsule ─── */
            .capsule-section {
                position: relative;
                width: 100vw;
                max-width: none;
                margin-left: calc(50% - 50vw);
                margin-right: calc(50% - 50vw);
                margin-bottom: 0;
                overflow: hidden;
                padding: 88px clamp(24px, 5vw, 88px) 96px;
                background: #fff6ee;
                border: 0;
                box-shadow: none;
            }
            .capsule-section::before {
                display: none;
            }
            .capsule-inner {
                position: relative;
                z-index: 1;
                display: grid;
                grid-template-columns: minmax(280px, 420px) minmax(360px, 560px);
                gap: clamp(28px, 4vw, 64px);
                align-items: start;
                justify-content: center;
                width: min(1180px, 100%);
                margin: 0 auto;
            }
            .capsule-copy {
                max-width: 420px;
                padding-top: 10px;
            }
            .capsule-kicker {
                margin: 0 0 14px;
                font-size: 0.82rem;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.18em;
                color: #9b7a52;
            }
            .capsule-section .section-title {
                margin-bottom: 18px;
                font-size: clamp(3.2rem, 5vw, 4.3rem);
                line-height: 1;
                letter-spacing: 0;
                color: #2f2622;
                text-shadow: none;
            }
            .capsule-intro {
                font-size: 1.02rem;
                color: #5c5148;
                line-height: 1.8;
                margin: 0;
                max-width: 380px;
            }
            .capsule-container {
                position: relative;
                display: flex;
                flex-direction: column;
                align-items: stretch;
                text-align: left;
                padding: 28px;
                border-radius: 28px;
                background: #ffdac1;
                border: 1px solid rgba(255,255,255,0.4);
                box-shadow: none;
            }
            .capsule-results {
                width: min(1180px, 100%);
                margin: 18px auto 0;
            }
            .capsule-container::before {
                content: '';
                position: absolute;
                inset: 16px 16px auto 16px;
                height: 1px;
                background: linear-gradient(90deg, rgba(47,38,34,0.12), rgba(47,38,34,0));
            }
            .capsule-input-row { display: flex; gap: 12px; width: 100%; }
            #capsule-input {
                flex: 1; padding: 12px 20px; border-radius: 9999px;
                border: 1px solid rgba(3,56,89,0.12); background: #fffaf7;
                font-family: inherit; font-size: 0.9rem; outline: none;
                transition: border-color 0.25s, box-shadow 0.25s;
                color: #033859;
            }
            #capsule-input::placeholder { color: rgba(3,56,89,0.48); }
            #capsule-input:focus { border-color: #033859; box-shadow: 0 0 0 3px rgba(3,56,89,0.08); }
            #capsule-btn {
                background: #033859; color: #fff; border: none;
                padding: 0 24px; border-radius: 9999px; font-size: 0.9rem; font-weight: 500;
                cursor: pointer; transition: all 0.25s;
            }
            #capsule-btn:hover { background: #022e40; color: #fff; }
            #capsule-feedback { font-size: 0.9rem; line-height: 1.6; width: 100%; max-width: 100%; transition: all 0.3s; }
            .letter-state {
                display: grid;
                gap: 14px;
            }
            .letter-hint {
                font-size: 0.84rem;
                line-height: 1.65;
                color: #6a6258;
                padding: 14px 16px;
                border-radius: 16px;
                background: rgba(255,255,255,0.48);
                border: 1px solid rgba(0,0,0,0.05);
            }
            .letter-shell {
                --letter-accent: #ecdcc2;
                --letter-base: #fffaf4;
                --letter-text-deep: #2f2622;
                --letter-text-mid: #4a403a;
                --letter-text-soft: #84786f;
                position: relative;
                overflow: hidden;
                max-width: 720px;
                margin: 0 auto;
                border-radius: 18px;
                background: #fffdf9;
                border: 1px solid rgba(215, 231, 230, 0.72);
                box-shadow: none;
                padding: 0;
                transform-origin: top center;
                animation: letterShellEnter 0.6s cubic-bezier(0.16, 1, 0.3, 1) both;
            }
            .letter-shell::before,
            .letter-shell::after {
                content: '';
                position: absolute;
                left: 0;
                right: 0;
                pointer-events: none;
                z-index: 1;
            }
            .letter-shell::before {
                top: 0;
                height: 48px;
                background: #e4f2f1;
                clip-path: polygon(0 0, 50% 100%, 100% 0);
                transform-origin: top center;
                transform: rotateX(0deg);
                transition: transform 0.34s cubic-bezier(0.16, 1, 0.3, 1);
            }
            .letter-shell::after {
                display: none;
            }
            .letter-shell[data-gender="female"],
            .letter-shell[data-gender="male"] { --letter-base: #fffaf4; }
            .letter-envelope {
                position: relative;
                min-height: 0;
                padding: 0;
                perspective: 1400px;
            }
            .letter-flap {
                position: absolute;
                inset: 0;
                height: 48px;
                background: #d2eae8;
                clip-path: polygon(0 0, 50% 100%, 100% 0);
                transform-origin: top center;
                transform: rotateX(0deg);
                transition: transform 0.34s cubic-bezier(0.16, 1, 0.3, 1);
                z-index: 4;
            }
            .letter-paper {
                position: relative;
                z-index: 2;
                min-height: 100%;
                margin: 0;
                padding: clamp(48px, 5vw, 62px) clamp(42px, 6vw, 70px) clamp(42px, 5vw, 58px);
                border-radius: 0 0 18px 18px;
                background: transparent;
                box-shadow: none;
                transform: translateY(48px) scale(0.99);
                opacity: 0;
                transition: transform 0.52s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.22s ease;
                transition-delay: 0.18s;
            }
            .letter-paper::before {
                content: '✦';
                position: absolute;
                top: 32px;
                right: 34px;
                width: 44px;
                height: 44px;
                border: 1px solid rgba(210, 234, 232, 0.82);
                border-radius: 999px;
                display: grid;
                place-items: center;
                color: rgba(126, 171, 168, 0.58);
                font-size: 0.92rem;
                line-height: 1;
                pointer-events: none;
            }
            .letter-paper::after {
                content: '';
                position: absolute;
                left: 34px;
                bottom: 30px;
                width: 46px;
                height: 16px;
                border-top: 1px solid rgba(210, 234, 232, 0.9);
                border-bottom: 1px solid rgba(210, 234, 232, 0.48);
                opacity: 0.72;
                pointer-events: none;
            }
            .letter-shell.is-flap-open .letter-flap { transform: rotateX(180deg); }
            .letter-shell.is-flap-open::before { transform: rotateX(180deg); }
            .letter-shell.is-open .letter-paper { transform: translateY(0) scale(1); opacity: 1; }
            .letter-body {
                max-width: 62ch;
                margin: 0 auto;
                font-family: 'Outfit', 'Inter', sans-serif;
                font-size: 0.86rem;
                font-weight: 400;
                line-height: 1.9;
                letter-spacing: 0.1em;
                color: #756c66;
                white-space: normal;
                text-align: left;
            }
            .letter-body p {
                margin: 0;
            }
            .letter-body p + p {
                margin-top: 24px;
            }
            .letter-meta {
                display: none;
            }
            .letter-content-block {
                position: relative;
                z-index: 2;
                display: grid;
                gap: 0;
            }
            .letter-empty {
                padding: 24px;
                border-radius: 18px;
                border: 1px solid rgba(0,0,0,0.08);
                color: #6c6458;
                background: rgba(255,255,255,0.4);
                font-size: 0.92rem;
                line-height: 1.6;
                text-align: center;
            }
            @keyframes letterShellEnter {
                from { opacity: 0; transform: translateY(16px) scale(0.98); }
                to { opacity: 1; transform: translateY(0) scale(1); }
            }
            @media (max-width: 960px) {
                .capsule-section {
                    padding: 72px 28px 84px;
                }
                .capsule-inner {
                    grid-template-columns: 1fr;
                    gap: 32px;
                }
                .capsule-copy,
                .capsule-intro {
                    max-width: 560px;
                    text-align: center;
                    margin-left: auto;
                    margin-right: auto;
                }
                .capsule-section .section-title {
                    font-size: 3.5rem;
                    text-align: center;
                }
                .capsule-kicker {
                    text-align: center;
                }
            }
            @media (max-width: 640px) {
                .capsule-input-row {
                    flex-direction: column;
                }
                #capsule-btn {
                    min-height: 46px;
                }
                .capsule-container {
                    padding: 24px;
                    border-radius: 28px;
                }
                .letter-envelope {
                    min-height: 0;
                    padding: 0;
                }
                .letter-flap {
                    height: 44px;
                }
                .letter-paper {
                    padding: 48px 22px 52px;
                }
                .letter-body {
                    letter-spacing: 0.06em;
                    font-size: 0.84rem;
                }
                .letter-paper::before {
                    top: 22px;
                    right: 22px;
                    width: 34px;
                    height: 34px;
                    font-size: 0.78rem;
                }
                .letter-paper::after {
                    left: 22px;
                    bottom: 22px;
                }
            }

            /* ─── Footer / Quote / Wordmark ─── */
            .poetic-quote { text-align: center; padding: 60px 24px; max-width: 760px; margin: 0 auto 40px; }
            .poetic-quote::before {
                content: '✦   HIGH ON LIFE   ✦';
                display: block;
                margin-bottom: 24px;
                font-family: 'Inter', sans-serif;
                font-size: 0.62rem;
                font-weight: 600;
                letter-spacing: 0.28em;
                color: rgba(197, 142, 76, 0.6);
            }
            .poetic-quote blockquote {
                font-family: 'Playfair Display', Georgia, serif; font-style: italic;
                font-size: clamp(1.4rem, 3.5vw, 2.2rem); line-height: 1.45; color: #111; margin-bottom: 20px;
                position: relative;
                display: inline-block;
                padding: 0 clamp(24px, 6vw, 48px);
            }
            .poetic-quote blockquote::before {
                content: '“';
                position: absolute;
                left: 0;
                top: -0.1em;
                font-family: Georgia, serif;
                font-size: clamp(3rem, 6vw, 4.5rem);
                color: rgba(197, 142, 76, 0.35);
                line-height: 1;
                font-weight: normal;
            }
            .poetic-quote blockquote::after {
                content: '”';
                position: absolute;
                right: 0;
                bottom: -0.45em;
                font-family: Georgia, serif;
                font-size: clamp(3rem, 6vw, 4.5rem);
                color: rgba(197, 142, 76, 0.35);
                line-height: 1;
                font-weight: normal;
            }
            .poetic-quote cite { font-size: 0.9rem; font-style: normal; text-transform: uppercase; letter-spacing: 0.1em; color: #7a838d; font-weight: 500; }

            .wordmark {
                width: 100%; text-align: center;
                font-size: clamp(3rem, 10vw, 7.5rem); line-height: 0.9;
                letter-spacing: 0.15em; font-weight: 400;
                color: rgba(16,24,32,0.04); user-select: none; margin: 40px 0;
            }


            .footer-raw-bottom {
                display: flex; justify-content: space-between; align-items: center;
                width: 100%; padding-top: 32px; padding-bottom: 12px;
                border-top: 1px solid rgba(255,255,255,0.4);
                color: #555; font-size: 0.85rem; flex-wrap: wrap; gap: 12px;
            }
            .footer-left-raw { display: flex; gap: 16px; }
            .footer-right-raw { display: flex; gap: 20px; }
            .footer-right-raw a { color: #555; text-decoration: none; transition: color 0.2s; }
            .footer-right-raw a:hover { color: #111; }

            /* ─── Sparkle Cursor ─── */
            .sparkle {
                position: absolute; width: 10px; height: 10px;
                background: #dfc18c; pointer-events: none; z-index: 9999; opacity: 0.8;
                clip-path: polygon(50% 0%, 61% 35%, 98% 35%, 68% 57%, 79% 91%, 50% 70%, 21% 91%, 32% 57%, 2% 35%, 39% 35%);
                animation: fadeSparkle 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            }
            @keyframes fadeSparkle { 0% { transform: translateY(0) scale(1) rotate(0deg); opacity: 0.8; } 100% { transform: translateY(-40px) scale(0.1) rotate(180deg); opacity: 0; } }
            @keyframes slideUpCapsule { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

            /* ─── Scroll Reveal ─── */
            .reveal-on-scroll {
                opacity: 0; transform: translateY(30px);
                transition: opacity 1s cubic-bezier(0.16, 1, 0.3, 1), transform 1s cubic-bezier(0.16, 1, 0.3, 1);
            }
            .reveal-on-scroll.revealed { opacity: 1; transform: translateY(0); }
            .delay-100 { transition-delay: 100ms; }
            .delay-200 { transition-delay: 200ms; }
            .delay-300 { transition-delay: 300ms; }

            /* ═══════ VIBE THEMES ═══════ */
            .hero-video-bg { transition: filter 0.8s ease; }
            .glass-card, .note-card, .btn-pill, .logo, .logo svg, .nav-link, h2, h3, h4, p { transition: all 0.5s ease; }

            /* HACKER */
            body.vibe-hacker { background-color: #0b0f0b !important; color: #39ff14 !important; }
            body.vibe-hacker .hero-video-bg { filter: hue-rotate(120deg) brightness(0.2) contrast(1.5) blur(2px); }
            body.vibe-hacker .video-overlay { background: linear-gradient(180deg, rgba(11,15,11,0.6) 0%, transparent 100%); }
            body.vibe-hacker .glass-card, body.vibe-hacker .note-card, body.vibe-hacker .numerology-panel { background: rgba(10,20,12,0.88) !important; border-color: rgba(57,255,20,0.3) !important; box-shadow: 0 10px 40px rgba(57,255,20,0.05) !important; }
            body.vibe-hacker .section-title, body.vibe-hacker h3, body.vibe-hacker h4, body.vibe-hacker .logo, body.vibe-hacker .logo svg, body.vibe-hacker .nav-link, body.vibe-hacker .note-author { color: #39ff14 !important; }
            body.vibe-hacker p, body.vibe-hacker .bio-intro p, body.vibe-hacker .note-content { color: #32cd32 !important; }
            body.vibe-hacker .btn-pill { background-color: #39ff14 !important; color: #0b0f0b !important; }
            body.vibe-hacker .vibe-control { background: rgba(10,20,12,0.6) !important; border-color: rgba(57,255,20,0.2) !important; }
            body.vibe-hacker .vibe-label { color: #32cd32 !important; }
            body.vibe-hacker .note-clue-btn { color: #39ff14 !important; }
            body.vibe-hacker .note-clue-content { background: #0d160f !important; color: #32cd32 !important; border-color: rgba(57,255,20,0.1) !important; }
            body.vibe-hacker #capsule-input { background: rgba(13,22,15,0.8) !important; color: #39ff14 !important; border-color: rgba(57,255,20,0.2) !important; }
            body.vibe-hacker #capsule-btn { background: #39ff14 !important; color: #0b0f0b !important; }
            body.vibe-hacker .capsule-unlock-card, body.vibe-hacker .unlocked-friend-card { background: #0a0d0a !important; border-color: #39ff14 !important; color: #32cd32 !important; }
            body.vibe-hacker .friend-info h3 { color: #39ff14 !important; }
            body.vibe-hacker .friend-meta, body.vibe-hacker .friend-thoughts li { color: #32cd32 !important; }
            body.vibe-hacker .friend-blurb, body.vibe-hacker .friend-note { color: #32cd32 !important; }
            body.vibe-hacker .friend-meta span strong { color: #39ff14 !important; }
            body.vibe-hacker .friend-thoughts li::before { color: #39ff14 !important; }
            body.vibe-hacker .sparkle { background: #39ff14 !important; }
            body.vibe-hacker .puzzle-board { background: #0d160f !important; }
            body.vibe-hacker .puzzle-piece { filter: blur(12px) grayscale(70%) brightness(0.65) sepia(0.5) hue-rotate(80deg); }
            body.vibe-hacker .puzzle-piece.solved { filter: sepia(0.5) hue-rotate(80deg) brightness(0.8) !important; }
            body.vibe-hacker .puzzle-fact-box, body.vibe-hacker .puzzle-complete-banner { background: #0a0d0a !important; border-color: #39ff14 !important; color: #32cd32 !important; }
            body.vibe-hacker .num-card, body.vibe-hacker .pinnacle-item { background: rgba(10,20,12,0.6) !important; border-color: rgba(57,255,20,0.15) !important; color: #32cd32 !important; }
            body.vibe-hacker .num-card::before, body.vibe-hacker .pinnacle-item::before, body.vibe-hacker .pinnacle-detail-card::before { background: linear-gradient(90deg, #39ff14, rgba(57,255,20,0.2), transparent) !important; }
            body.vibe-hacker .num-card h5::before { color: #39ff14 !important; }
            body.vibe-hacker .pinnacle-num, body.vibe-hacker .numerology-field label { color: #39ff14 !important; }
            body.vibe-hacker .numerology-field input { background: rgba(13,22,15,0.8) !important; color: #39ff14 !important; border-color: rgba(57,255,20,0.2) !important; }
            body.vibe-hacker .numerology-btn { background: #39ff14 !important; color: #0b0f0b !important; }
            body.vibe-hacker .quiz-result-banner, body.vibe-hacker .num-report { background: rgba(10,15,10,0.92) !important; border-color: rgba(57,255,20,0.3) !important; color: #32cd32 !important; backdrop-filter: blur(16px) !important; }
            body.vibe-hacker .num-value { color: #39ff14 !important; text-shadow: 0 0 20px rgba(57,255,20,0.4) !important; border-color: rgba(57,255,20,0.25) !important; background: rgba(57,255,20,0.06) !important; }
            body.vibe-hacker .numerology-reading, body.vibe-hacker .birth-chart-card, body.vibe-hacker .pinnacles-container, body.vibe-hacker .pinnacles-explainer { background: rgba(10,20,12,0.5) !important; border-color: rgba(57,255,20,0.12) !important; }
            body.vibe-hacker .reading-section, body.vibe-hacker .chart-cell, body.vibe-hacker .pinnacle-detail-row { background: rgba(10,20,12,0.4) !important; border-color: rgba(57,255,20,0.1) !important; }
            body.vibe-hacker .reading-section::before { background: linear-gradient(180deg, #39ff14, rgba(57,255,20,0.1)) !important; }
            body.vibe-hacker .reading-kicker, body.vibe-hacker .reading-kicker::before { color: #39ff14 !important; }
            body.vibe-hacker .chart-cell strong { color: #39ff14 !important; text-shadow: 0 0 12px rgba(57,255,20,0.3) !important; }
            body.vibe-hacker .pinnacles-grid::before { background: linear-gradient(90deg, transparent, rgba(57,255,20,0.15), rgba(57,255,20,0.15), transparent) !important; }
            body.vibe-hacker .pinnacles-explainer { border-top-color: rgba(57,255,20,0.15) !important; }
            body.vibe-hacker .pinnacles-explainer-intro,
            body.vibe-hacker .pinnacle-detail-summary,
            body.vibe-hacker .pinnacle-detail-text { color: #9cff8a !important; }
            body.vibe-hacker .pinnacle-detail-card { background: rgba(10,20,12,0.6) !important; border-color: rgba(57,255,20,0.15) !important; }
            body.vibe-hacker .pinnacle-detail-kicker,
            body.vibe-hacker .pinnacle-detail-kicker::before,
            body.vibe-hacker .pinnacle-detail-label { color: #39ff14 !important; }
            body.vibe-hacker .detail-icon.do { background: rgba(57,255,20,0.12) !important; color: #39ff14 !important; }
            body.vibe-hacker .detail-icon.avoid { background: rgba(255,50,50,0.12) !important; color: #ff4444 !important; }
            body.vibe-hacker .reading-pill { background: rgba(57,255,20,0.08) !important; border-color: rgba(57,255,20,0.2) !important; color: #39ff14 !important; }
            body.vibe-hacker .birth-chart-copy p { background: rgba(10,20,12,0.4) !important; border-color: rgba(57,255,20,0.08) !important; color: #9cff8a !important; }

            /* NOSTALGIA */
            body.vibe-nostalgia { background-color: #efe9db !important; color: #5d4037 !important; }
            body.vibe-nostalgia .hero-video-bg { filter: sepia(0.7) brightness(0.85) contrast(0.9) blur(1px); }
            body.vibe-nostalgia .glass-card, body.vibe-nostalgia .note-card, body.vibe-nostalgia .numerology-panel { background-color: rgba(248,245,237,0.88) !important; border-color: rgba(139,115,85,0.25) !important; box-shadow: 0 10px 40px rgba(139,115,85,0.04) !important; }
            body.vibe-nostalgia .section-title, body.vibe-nostalgia h3, body.vibe-nostalgia h4, body.vibe-nostalgia .logo, body.vibe-nostalgia .logo svg, body.vibe-nostalgia .nav-link, body.vibe-nostalgia .note-author { color: #5d4037 !important; }
            body.vibe-nostalgia p, body.vibe-nostalgia .bio-intro p, body.vibe-nostalgia .note-content { color: #795548 !important; }
            body.vibe-nostalgia .btn-pill { background-color: #5d4037 !important; color: #efe9db !important; }
            body.vibe-nostalgia .vibe-control { background: rgba(248,245,237,0.6) !important; border-color: rgba(139,115,85,0.2) !important; }
            body.vibe-nostalgia .vibe-label { color: #795548 !important; }
            body.vibe-nostalgia .note-clue-btn { color: #8d6e63 !important; }
            body.vibe-nostalgia .note-clue-content { background: #efe9db !important; color: #795548 !important; border-color: rgba(139,115,85,0.15) !important; }
            body.vibe-nostalgia #capsule-input { background: rgba(253,250,242,0.8) !important; color: #5d4037 !important; border-color: rgba(139,115,85,0.2) !important; }
            body.vibe-nostalgia #capsule-btn { background: #5d4037 !important; color: #efe9db !important; }
            body.vibe-nostalgia .capsule-unlock-card, body.vibe-nostalgia .unlocked-friend-card { background: #fdfaf2 !important; border-color: #8d6e63 !important; color: #795548 !important; }
            body.vibe-nostalgia .friend-info h3 { color: #5d4037 !important; }
            body.vibe-nostalgia .friend-meta, body.vibe-nostalgia .friend-thoughts li { color: #795548 !important; }
            body.vibe-nostalgia .friend-blurb, body.vibe-nostalgia .friend-note { color: #795548 !important; }
            body.vibe-nostalgia .friend-meta span strong { color: #8d6e63 !important; }
            body.vibe-nostalgia .friend-thoughts li::before { color: #8d6e63 !important; }
            body.vibe-nostalgia .sparkle { background: #8d6e63 !important; }
            body.vibe-nostalgia .puzzle-piece { filter: blur(12px) sepia(0.8) brightness(0.65); }
            body.vibe-nostalgia .puzzle-piece.solved { filter: sepia(0.6) brightness(0.9) !important; }
            body.vibe-nostalgia .puzzle-fact-box, body.vibe-nostalgia .puzzle-complete-banner { background: #fdfaf2 !important; border-color: #8d6e63 !important; color: #795548 !important; }
            body.vibe-nostalgia .num-card, body.vibe-nostalgia .pinnacle-item { background: rgba(248,245,237,0.6) !important; border-color: rgba(139,115,85,0.15) !important; color: #795548 !important; }
            body.vibe-nostalgia .num-card::before, body.vibe-nostalgia .pinnacle-item::before, body.vibe-nostalgia .pinnacle-detail-card::before { background: linear-gradient(90deg, #8d6e63, rgba(139,115,85,0.2), transparent) !important; }
            body.vibe-nostalgia .num-card h5::before { color: #8d6e63 !important; }
            body.vibe-nostalgia .pinnacle-num, body.vibe-nostalgia .numerology-field label { color: #5d4037 !important; }
            body.vibe-nostalgia .numerology-field input { background: rgba(253,250,242,0.8) !important; color: #5d4037 !important; border-color: rgba(139,115,85,0.2) !important; }
            body.vibe-nostalgia .numerology-btn { background: #5d4037 !important; color: #efe9db !important; }
            body.vibe-nostalgia .quiz-result-banner, body.vibe-nostalgia .num-report { background: rgba(253,250,242,0.92) !important; border-color: rgba(139,115,85,0.2) !important; color: #795548 !important; }
            body.vibe-nostalgia .num-value { color: #8d6e63 !important; text-shadow: 0 0 12px rgba(139,115,85,0.15) !important; border-color: rgba(139,115,85,0.2) !important; }
            body.vibe-nostalgia .numerology-reading, body.vibe-nostalgia .birth-chart-card, body.vibe-nostalgia .pinnacles-container, body.vibe-nostalgia .pinnacles-explainer { background: rgba(248,245,237,0.5) !important; border-color: rgba(139,115,85,0.12) !important; }
            body.vibe-nostalgia .reading-section, body.vibe-nostalgia .chart-cell, body.vibe-nostalgia .pinnacle-detail-row { background: rgba(248,245,237,0.4) !important; border-color: rgba(139,115,85,0.1) !important; }
            body.vibe-nostalgia .reading-section::before { background: linear-gradient(180deg, #8d6e63, rgba(139,115,85,0.1)) !important; }
            body.vibe-nostalgia .reading-kicker, body.vibe-nostalgia .reading-kicker::before { color: #8d6e63 !important; }
            body.vibe-nostalgia .chart-cell strong { color: #8d6e63 !important; }
            body.vibe-nostalgia .pinnacles-grid::before { background: linear-gradient(90deg, transparent, rgba(139,115,85,0.15), rgba(139,115,85,0.15), transparent) !important; }
            body.vibe-nostalgia .pinnacles-explainer { border-top-color: rgba(139,115,85,0.15) !important; }
            body.vibe-nostalgia .pinnacles-explainer-intro,
            body.vibe-nostalgia .pinnacle-detail-summary,
            body.vibe-nostalgia .pinnacle-detail-text { color: #795548 !important; }
            body.vibe-nostalgia .pinnacle-detail-card { background: rgba(248,245,237,0.6) !important; border-color: rgba(139,115,85,0.15) !important; }
            body.vibe-nostalgia .pinnacle-detail-kicker,
            body.vibe-nostalgia .pinnacle-detail-kicker::before,
            body.vibe-nostalgia .pinnacle-detail-label { color: #8d6e63 !important; }
            body.vibe-nostalgia .detail-icon.do { background: rgba(139,115,85,0.12) !important; color: #6d4c41 !important; }
            body.vibe-nostalgia .detail-icon.avoid { background: rgba(188,143,143,0.12) !important; color: #a1887f !important; }
            body.vibe-nostalgia .reading-pill { background: rgba(139,115,85,0.08) !important; border-color: rgba(139,115,85,0.15) !important; color: #795548 !important; }
            body.vibe-nostalgia .birth-chart-copy p { background: rgba(248,245,237,0.4) !important; border-color: rgba(139,115,85,0.08) !important; }

            /* ─── Storybook World: everything below the hero ─── */
            :root {
                --story-ink: #2d2524;
                --story-muted: #746a68;
                --story-gold: #bd8a54;
                --story-blue: #9db8d5;
                --story-rose: #e4b9b2;
                --story-cream: #fff9ef;
            }

            body {
                background:
                    radial-gradient(circle at 12% 26%, rgba(255, 255, 255, 0.96) 0 8%, transparent 25%),
                    radial-gradient(circle at 88% 42%, rgba(214, 229, 247, 0.56), transparent 23%),
                    linear-gradient(180deg, #f8f3ec 0%, #f2f6fb 37%, #fff7e9 70%, #f4ede7 100%);
                color: var(--story-ink);
            }

            .puzzle-section,
            .capsule-section,
            .love-notes-section,
            .numerology-section {
                isolation: isolate;
                min-height: auto;
                padding-top: clamp(108px, 11vw, 174px);
                padding-bottom: clamp(108px, 11vw, 174px);
            }

            .puzzle-section::before,
            .capsule-section::before,
            .love-notes-section::before,
            .numerology-section::before {
                content: '';
                display: block;
                position: absolute;
                z-index: -2;
                pointer-events: none;
            }

            .puzzle-section::after,
            .capsule-section::after,
            .love-notes-section::after,
            .numerology-section::after {
                content: '✦';
                display: block;
                position: absolute;
                z-index: -1;
                font-family: Georgia, serif;
                color: rgba(189, 138, 84, 0.28);
                pointer-events: none;
                animation: storyTwinkle 4.8s ease-in-out infinite;
            }

            .puzzle-section::before {
                inset: 0;
                background:
                    radial-gradient(ellipse at 75% 42%, rgba(239, 218, 192, 0.42), transparent 30%),
                    radial-gradient(ellipse at 14% 70%, rgba(210, 225, 237, 0.46), transparent 29%),
                    linear-gradient(180deg, #faf8f4 0%, #f4f6f6 100%);
            }
            .puzzle-section::after { left: 8vw; top: 23%; font-size: 2.3rem; }

            .puzzle-layout {
                grid-template-columns: minmax(330px, 0.82fr) minmax(440px, 1fr);
                gap: clamp(56px, 9vw, 138px);
                width: min(1160px, 100%);
            }
            .puzzle-copy { padding-left: clamp(0px, 2vw, 28px); }
            .puzzle-kicker,
            .capsule-kicker,
            .section-label {
                display: inline-flex;
                align-items: center;
                gap: 12px;
                margin-bottom: 22px;
                font-family: 'Inter', sans-serif;
                font-size: 0.72rem;
                font-weight: 700;
                letter-spacing: 0.22em;
                color: var(--story-gold);
            }
            .puzzle-kicker::before,
            .capsule-kicker::before,
            .section-label::before {
                content: '';
                width: 34px;
                height: 1px;
                background: currentColor;
            }
            .puzzle-section .section-title,
            .capsule-section .section-title,
            .love-notes-copy .section-title,
            .numerology-copy .section-title {
                font-family: 'Instrument Serif', Georgia, serif;
                font-size: clamp(4.25rem, 7vw, 7rem);
                line-height: 0.82;
                letter-spacing: -0.045em;
                color: var(--story-ink);
                text-shadow: none;
            }
            .puzzle-section .section-title { max-width: 510px; }
            .puzzle-intro,
            .capsule-intro,
            .love-notes-copy .section-subtitle,
            .numerology-copy .section-subtitle {
                max-width: 390px;
                font-family: 'Outfit', sans-serif;
                font-size: 1.05rem;
                line-height: 1.72;
                color: var(--story-muted);
            }
            .puzzle-note {
                margin-top: 32px;
                padding: 0;
                border: 0;
                border-radius: 0;
                background: none;
                box-shadow: none;
                font-family: 'Instrument Serif', Georgia, serif;
                font-size: 1.35rem;
                font-style: italic;
                color: rgba(133, 98, 71, 0.72);
            }
            .puzzle-note::before { content: '✧  '; color: var(--story-gold); }
            .puzzle-copy::after { right: 8%; top: -64px; }
            .puzzle-stage::before {
                width: 490px;
                height: 470px;
                top: -28px;
                border-radius: 51% 49% 45% 55% / 44% 57% 43% 56%;
                background:
                    radial-gradient(circle at 45% 38%, rgba(255,255,255,0.88), transparent 28%),
                    linear-gradient(145deg, rgba(217, 232, 241, 0.66), rgba(242, 221, 197, 0.54));
                filter: blur(1px);
                transform: translateX(-50%) rotate(-7deg);
            }
            .puzzle-board {
                width: 400px;
                height: 400px;
                padding: 12px;
                gap: 3px;
                border-radius: 46px;
                border: 2px solid rgba(255,255,255,0.82);
                box-shadow: 0 42px 100px rgba(82, 66, 62, 0.2), 0 0 0 12px rgba(255,255,255,0.22);
            }
            .puzzle-piece { background-size: 400px 400px; }
            .puzzle-fact-box {
                position: relative;
                width: min(100%, 470px);
                margin-top: 46px;
                min-height: 0;
                padding: 20px 24px 22px;
                display: block;
                border: 1px solid rgba(143, 119, 98, 0.12);
                border-radius: 20px;
                background: rgba(255, 253, 249, 0.9);
                box-shadow:
                    0 18px 44px rgba(79, 66, 58, 0.09),
                    inset 0 1px 0 rgba(255,255,255,0.94);
                transform: none;
                text-align: left;
                backdrop-filter: blur(14px);
                -webkit-backdrop-filter: blur(14px);
            }
            .puzzle-fact-box::before {
                content: none;
            }
            .puzzle-fact-box::after {
                content: none;
            }
            .puzzle-fact-box p {
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
                font-size: 0.87rem;
                font-style: normal;
                font-weight: 400;
                line-height: 1.72;
                color: #5f5753;
            }
            .puzzle-fact-box.active {
                background: rgba(255, 253, 249, 0.94);
                border-color: rgba(185, 120, 67, 0.18);
                transform: translateY(-3px);
            }

            .capsule-section::before {
                inset: 0;
                width: auto;
                height: auto;
                border-radius: 0;
                background:
                    radial-gradient(ellipse at 84% 36%, rgba(207, 224, 237, 0.46), transparent 30%),
                    radial-gradient(ellipse at 22% 70%, rgba(239, 217, 193, 0.4), transparent 31%),
                    linear-gradient(180deg, #f4f6f6 0%, #faf6ef 100%);
                filter: none;
            }
            .capsule-section::after { right: 11vw; bottom: 18%; font-size: 3rem; animation-delay: 1s; }
            .capsule-inner {
                grid-template-columns: minmax(330px, 0.88fr) minmax(460px, 1.12fr);
                gap: clamp(56px, 9vw, 130px);
                width: min(1140px, 100%);
            }
            .capsule-section .section-title { margin-bottom: 28px; }
            .capsule-container {
                padding: clamp(34px, 5vw, 64px);
                border: 0;
                border-radius: 52% 48% 46% 54% / 16% 18% 14% 17%;
                background:
                    linear-gradient(145deg, rgba(255,255,255,0.78), rgba(255,247,235,0.72));
                box-shadow: 0 38px 90px rgba(105, 77, 66, 0.13), inset 0 0 0 1px rgba(255,255,255,0.8);
                transform: rotate(-1deg);
            }
            .capsule-container::before {
                content: '✦';
                right: 7%;
                top: -32px;
                font-size: 3.2rem;
                color: rgba(189, 138, 84, 0.55);
            }
            .capsule-inner:has(.unlocked-friend-card) {
                grid-template-columns: 1fr;
                width: min(1080px, 100%);
                gap: 46px;
            }
            .capsule-inner:has(.unlocked-friend-card) .capsule-copy {
                max-width: 760px;
            }
            .capsule-inner:has(.unlocked-friend-card) .capsule-container {
                width: 100%;
                transform: none;
                border-radius: 54px;
            }
            .capsule-inner:has(.unlocked-friend-card) .capsule-input-row {
                width: min(720px, 100%);
                margin: 0 auto;
            }
            .capsule-inner:has(.unlocked-friend-card) #capsule-feedback {
                margin-top: 28px;
            }
            .capsule-inner:has(.unlocked-friend-card) .unlocked-friend-card {
                display: grid;
                grid-template-columns: minmax(270px, 320px) minmax(0, 1fr);
                width: 100%;
                max-width: none;
                gap: clamp(34px, 5vw, 64px);
                margin-top: 0;
                padding: clamp(22px, 3vw, 32px);
                overflow: visible;
                border: 0;
                border-radius: 40px;
                background:
                    radial-gradient(circle at 4% 8%, rgba(213, 229, 242, 0.7), transparent 30%),
                    linear-gradient(145deg, #fffefa 0%, #fbf6ee 100%);
                box-shadow:
                    0 32px 80px rgba(78, 62, 55, 0.13),
                    inset 0 0 0 1px rgba(255,255,255,0.92);
            }
            .capsule-inner:has(.unlocked-friend-card) .friend-avatar-wrap {
                width: 100%;
                height: auto;
                min-height: 470px;
                border-radius: 28px 28px 104px 28px;
                box-shadow: 0 22px 48px rgba(53, 62, 70, 0.16);
            }
            .capsule-inner:has(.unlocked-friend-card) .friend-avatar-wrap img {
                display: block;
                height: 100%;
                min-height: 470px;
                object-position: center top;
                transition: transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
            }
            .capsule-inner:has(.unlocked-friend-card) .friend-avatar-wrap:hover img {
                transform: scale(1.025);
            }
            .capsule-inner:has(.unlocked-friend-card) .friend-info {
                min-width: 0;
                justify-content: flex-start;
                gap: 22px;
                padding: 12px 6px 10px 0;
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
            }
            .capsule-inner:has(.unlocked-friend-card) .friend-info h3 {
                margin: 0;
                font-family: 'Lora', Georgia, serif;
                font-size: clamp(3rem, 5vw, 4.35rem);
                font-weight: 500;
                line-height: 1.02;
                letter-spacing: -0.055em;
                color: #342c2a;
            }
            .capsule-inner:has(.unlocked-friend-card) .friend-info h3::before {
                content: 'A little portrait of';
                display: block;
                margin-bottom: 9px;
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
                font-size: 0.66rem;
                font-weight: 600;
                line-height: 1;
                letter-spacing: 0.19em;
                text-transform: uppercase;
                color: #b97843;
            }
            .capsule-inner:has(.unlocked-friend-card) .friend-meta {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
                padding: 0;
                border: 0;
            }
            .capsule-inner:has(.unlocked-friend-card) .friend-meta span {
                min-width: 0;
                padding: 16px 18px 17px;
                border-radius: 18px;
                background: rgba(255,255,255,0.72);
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
                font-size: 0.79rem;
                font-weight: 400;
                line-height: 1.65;
                color: #665d59;
                box-shadow: inset 0 0 0 1px rgba(148, 116, 85, 0.11);
            }
            .capsule-inner:has(.unlocked-friend-card) .friend-meta span:first-child {
                grid-column: 1 / -1;
            }
            .capsule-inner:has(.unlocked-friend-card) .friend-meta span strong {
                display: block;
                margin-bottom: 8px;
                font-size: 0.62rem;
                font-weight: 600;
                line-height: 1.3;
                letter-spacing: 0.16em;
                text-transform: uppercase;
                color: #b97843;
            }
            .capsule-inner:has(.unlocked-friend-card) .friend-thoughts {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 18px;
                margin: 0;
                padding: 4px 0 0;
                border: 0;
                counter-reset: friend-thought;
            }
            .capsule-inner:has(.unlocked-friend-card) .friend-thoughts li {
                counter-increment: friend-thought;
                padding: 13px 0 0;
                border-top: 1px solid rgba(126, 98, 76, 0.22);
                font-family: 'Lora', Georgia, serif;
                font-size: 0.92rem;
                font-weight: 400;
                line-height: 1.55;
                color: #4f4541;
            }
            .capsule-inner:has(.unlocked-friend-card) .friend-thoughts li::before {
                content: '0' counter(friend-thought);
                position: static;
                display: block;
                margin-bottom: 8px;
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
                font-size: 0.58rem;
                font-weight: 600;
                letter-spacing: 0.14em;
                color: #b97843;
            }
            .capsule-inner:has(.unlocked-friend-card) .friend-note {
                position: relative;
                margin: 0;
                padding: 18px 22px 18px 51px;
                border: 0;
                border-radius: 18px;
                background: #f2e8dc;
                font-family: 'Lora', Georgia, serif;
                font-size: 0.82rem;
                font-style: italic;
                line-height: 1.65;
                color: #66534b;
            }
            .capsule-inner:has(.unlocked-friend-card) .friend-note::before {
                content: '“';
                position: absolute;
                left: 19px;
                top: 8px;
                font-family: 'Lora', Georgia, serif;
                font-size: 2.8rem;
                font-style: normal;
                line-height: 1;
                color: #b97843;
            }
            .capsule-inner:has(.friend-nghia) .friend-info {
                gap: 0;
            }
            .capsule-inner:has(.friend-nghia) .nghia-season {
                margin: 18px 0 0;
                padding: 18px 0 20px;
                border-top: 1px solid rgba(126, 98, 76, 0.2);
                border-bottom: 1px solid rgba(126, 98, 76, 0.2);
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
                font-size: 0.94rem;
                line-height: 1.75;
                color: #514945;
            }
            .capsule-inner:has(.friend-nghia) .nghia-season strong {
                display: inline;
                margin-right: 8px;
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
                font-size: 0.62rem;
                font-weight: 600;
                letter-spacing: 0.16em;
                text-transform: uppercase;
                color: #b97843;
            }
            .capsule-inner:has(.friend-nghia) .nghia-story {
                padding: 22px 0 25px;
            }
            .capsule-inner:has(.friend-nghia) .nghia-story p {
                margin: 0 0 15px;
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
                font-size: 0.94rem;
                line-height: 1.75;
                color: #4f514c;
            }
            .capsule-inner:has(.friend-nghia) .nghia-story p:first-child {
                margin-bottom: 22px;
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
                font-size: 0.94rem;
                line-height: 1.75;
                color: #4f514c;
            }
            .capsule-inner:has(.friend-nghia) .nghia-story p:last-child {
                margin-bottom: 0;
            }
            .capsule-inner:has(.friend-nghia) .nghia-letter {
                margin: 0;
                padding: 22px 0 2px 22px;
                border: 0;
                border-left: 2px solid #b97843;
                border-radius: 0;
                background: transparent;
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
                font-size: 0.94rem;
                font-style: normal;
                line-height: 1.75;
                color: #594c46;
            }
            .capsule-inner:has(.friend-nghia) .nghia-letter::before {
                content: none;
            }
            .capsule-inner:has(.friend-nghia) .nghia-letter span {
                display: block;
                margin-bottom: 8px;
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
                font-size: 0.62rem;
                font-weight: 600;
                font-style: normal;
                letter-spacing: 0.14em;
                text-transform: uppercase;
                color: #b97843;
            }
            .capsule-input-row { align-items: stretch; gap: 10px; }
            #capsule-input {
                min-width: 0;
                padding: 17px 22px;
                border: 1px solid rgba(120, 99, 89, 0.16);
                background: rgba(255,255,255,0.78);
                font-family: 'Outfit', sans-serif;
                font-size: 1rem;
                box-shadow: inset 0 2px 8px rgba(64, 49, 45, 0.035);
            }
            #capsule-btn,
            .numerology-btn {
                border-radius: 999px;
                background: var(--story-ink);
                color: #fffaf2;
                padding: 14px 26px;
                font-family: 'Outfit', sans-serif;
                box-shadow: 0 12px 28px rgba(45, 37, 36, 0.18);
            }
            #capsule-btn:hover,
            .numerology-btn:hover { background: #a7784c; color: #fff; transform: translateY(-2px); }

            .capsule-section { padding-bottom: 86px; }
            .love-notes-section::before {
                inset: 4% 0 0;
                background:
                    radial-gradient(ellipse at 14% 26%, rgba(255, 221, 216, 0.36), transparent 25%),
                    radial-gradient(ellipse at 82% 62%, rgba(199, 220, 243, 0.46), transparent 28%);
            }
            .love-notes-section::after { left: 44%; top: 11%; font-size: 2.8rem; }
            .love-notes-layout {
                grid-template-columns: minmax(300px, 0.74fr) minmax(520px, 1.26fr);
                gap: clamp(54px, 8vw, 118px);
                width: min(1160px, 100%);
            }
            .love-notes-copy { top: 120px; }
            .love-notes-copy .section-title,
            .numerology-copy .section-title { margin-bottom: 32px; }
            .notes-grid { gap: 30px 26px; }
            .note-card {
                min-height: 280px;
                padding: 34px 32px 30px;
                border: 0;
                border-radius: 4px 20px 6px 18px;
                background:
                    linear-gradient(145deg, rgba(255,255,255,0.95), rgba(255,247,236,0.88));
                box-shadow: 0 26px 64px rgba(80, 65, 62, 0.11), inset 0 0 0 1px rgba(255,255,255,0.9);
                transform: rotate(-1.2deg);
            }
            .note-card:nth-child(even) { margin-top: 48px; transform: rotate(1.6deg); }
            .note-card:nth-child(3) { transform: rotate(1deg); }
            .note-card:nth-child(4) { transform: rotate(-1.3deg); }
            .note-card::before {
                top: -12px;
                left: 50%;
                right: auto;
                width: 74px;
                height: 24px;
                background: rgba(221, 196, 157, 0.52);
                transform: translateX(-50%) rotate(-2deg);
                box-shadow: none;
            }
            .note-card:hover { transform: translateY(-8px) rotate(0); }
            .note-header { padding-bottom: 14px; border-bottom: 1px solid rgba(158, 126, 98, 0.12); }
            .note-author { letter-spacing: 0.14em; color: var(--story-gold); }
            .note-content { font-size: 1.36rem; line-height: 1.42; }
            .note-clue-btn { color: var(--story-gold); font-size: 0.78rem; letter-spacing: 0.08em; text-transform: uppercase; }
            .note-clue-btn::after { content: '  →'; margin-left: 8px; }

            /* ─── Friendship Parade ─── */
            .friend-marquee-section {
                position: relative;
                width: 100vw;
                margin-left: calc(50% - 50vw);
                margin-right: calc(50% - 50vw);
                padding: 18px 0 96px;
                overflow: hidden;
                isolation: isolate;
            }
            .friend-marquee-section::before {
                content: '';
                position: absolute;
                z-index: -1;
                left: 50%;
                top: 42%;
                width: min(1100px, 84vw);
                height: 240px;
                transform: translate(-50%, -50%);
                border-radius: 50%;
                background: radial-gradient(ellipse, rgba(214, 229, 246, 0.54), rgba(255, 231, 207, 0.24) 48%, transparent 72%);
                filter: blur(12px);
            }
            .friend-marquee-heading {
                width: min(1120px, calc(100% - 48px));
                margin: 0 auto 40px;
                text-align: center;
            }
            .friend-marquee-kicker {
                display: inline-flex;
                align-items: center;
                gap: 12px;
                margin: 0 0 8px;
                font-size: 0.7rem;
                font-weight: 700;
                letter-spacing: 0.2em;
                text-transform: uppercase;
                color: var(--story-gold);
            }
            .friend-marquee-kicker::before,
            .friend-marquee-kicker::after {
                content: '✦';
                font-family: Georgia, serif;
                font-size: 0.78rem;
                font-weight: 400;
            }
            .friend-marquee-title {
                margin: 0;
                font-family: 'Instrument Serif', Georgia, serif;
                font-size: clamp(2.5rem, 4vw, 4rem);
                font-weight: 400;
                line-height: 1;
                letter-spacing: -0.035em;
                color: var(--story-ink);
            }
            .friend-marquee {
                width: 100%;
                overflow: hidden;
                padding: 22px 0 34px;
                -webkit-mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
                mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
            }
            .friend-marquee-track {
                display: flex;
                width: max-content;
                animation: friendMarquee 34s linear infinite;
                will-change: transform;
            }
            .friend-marquee:hover .friend-marquee-track { animation-play-state: paused; }
            .friend-marquee-group {
                display: flex;
                align-items: center;
                gap: 24px;
                padding-right: 24px;
            }
            .friend-orbit-card {
                position: relative;
                flex: 0 0 auto;
                width: 176px;
                padding: 8px;
                border-radius: 52% 48% 49% 51% / 46% 53% 47% 54%;
                background: rgba(255,255,255,0.66);
                box-shadow:
                    0 22px 44px rgba(82, 68, 68, 0.12),
                    inset 0 0 0 1px rgba(255,255,255,0.86);
            }
            .friend-orbit-card:nth-child(3n + 1) { transform: translateY(-13px) rotate(-2deg); }
            .friend-orbit-card:nth-child(3n + 2) { transform: translateY(13px) rotate(1.8deg); }
            .friend-orbit-card:nth-child(3n) { transform: translateY(-2px) rotate(-0.8deg); }
            .friend-face-placeholder {
                position: relative;
                display: block;
                width: 160px;
                aspect-ratio: 1 / 1.14;
                overflow: hidden;
                border-radius: 50% 50% 47% 53% / 44% 48% 52% 56%;
                background:
                    radial-gradient(circle at 28% 18%, rgba(255,255,255,0.86) 0 3%, transparent 3.5%),
                    radial-gradient(circle at 76% 28%, rgba(255,255,255,0.62) 0 2%, transparent 2.5%),
                    var(--friend-wash, linear-gradient(145deg, #d9e8f5, #f4d5c9));
            }
            .friend-face-placeholder::before {
                content: '';
                position: absolute;
                left: 50%;
                top: 28%;
                width: 58px;
                height: 66px;
                transform: translateX(-50%);
                border-radius: 48% 52% 46% 54%;
                background: rgba(255, 250, 241, 0.76);
                box-shadow: 0 8px 28px rgba(86, 72, 80, 0.1);
            }
            .friend-face-placeholder::after {
                content: '';
                position: absolute;
                left: 50%;
                bottom: -30px;
                width: 126px;
                height: 110px;
                transform: translateX(-50%);
                border-radius: 50% 50% 14% 14%;
                background: rgba(255, 250, 241, 0.7);
                box-shadow: 0 -8px 30px rgba(255,255,255,0.18);
            }
            .friend-face-placeholder.has-photo img {
                display: block;
                width: 100%;
                height: 100%;
                object-fit: cover;
            }
            .friend-face-placeholder.has-photo::before { display: none; }
            .friend-face-placeholder.has-photo::after {
                display: block;
                inset: 0;
                width: auto;
                height: auto;
                transform: none;
                border-radius: inherit;
                background: linear-gradient(180deg, transparent 52%, rgba(42,31,34,0.58) 100%);
                box-shadow: none;
            }
            .friend-orbit-card:nth-child(6n + 1) { --friend-wash: linear-gradient(145deg, #cadff2, #f1cbbf); }
            .friend-orbit-card:nth-child(6n + 2) { --friend-wash: linear-gradient(145deg, #f2d8b9, #d5e6d8); }
            .friend-orbit-card:nth-child(6n + 3) { --friend-wash: linear-gradient(145deg, #e3d6ef, #f4cfc8); }
            .friend-orbit-card:nth-child(6n + 4) { --friend-wash: linear-gradient(145deg, #c9e4df, #f2d4b8); }
            .friend-orbit-card:nth-child(6n + 5) { --friend-wash: linear-gradient(145deg, #f0cad5, #d7e6f3); }
            .friend-orbit-card:nth-child(6n) { --friend-wash: linear-gradient(145deg, #d8ddf1, #edd8b8); }
            .friend-orbit-card::after {
                content: '✦';
                position: absolute;
                z-index: 3;
                right: 3px;
                top: 9px;
                color: #fff6d7;
                font-size: 1.25rem;
                text-shadow: 0 0 12px rgba(189, 138, 84, 0.5);
            }
            @keyframes friendMarquee {
                from { transform: translate3d(0, 0, 0); }
                to { transform: translate3d(-50%, 0, 0); }
            }

            .numerology-section::before {
                width: min(920px, 78vw);
                height: min(920px, 78vw);
                left: -22vw;
                top: -16%;
                border-radius: 50%;
                background: radial-gradient(circle, rgba(209, 226, 244, 0.58), rgba(255, 224, 189, 0.2) 48%, transparent 70%);
            }
            .numerology-section::after { right: 8vw; top: 15%; font-size: 2.2rem; animation-delay: 2s; }
            .numerology-layout {
                grid-template-columns: minmax(330px, 0.8fr) minmax(530px, 1.2fr);
                gap: clamp(56px, 8vw, 116px);
                width: min(1160px, 100%);
            }
            .numerology-copy { max-width: 430px; }
            .numerology-panel {
                padding: clamp(38px, 5vw, 62px);
                border: 1px solid rgba(255,255,255,0.78);
                border-radius: 48% 52% 47% 53% / 9% 11% 8% 12%;
                background:
                    radial-gradient(circle at 84% 12%, rgba(255, 226, 178, 0.32), transparent 25%),
                    linear-gradient(145deg, rgba(255,255,255,0.84), rgba(239, 246, 254, 0.78));
                box-shadow: 0 36px 90px rgba(72, 82, 103, 0.13), inset 0 0 0 1px rgba(255,255,255,0.6);
            }
            .numerology-panel::before { content: '✦'; top: -32px; right: 12%; font-size: 3.2rem; color: rgba(189,138,84,0.55); }
            .numerology-inputs { gap: 18px; }
            .numerology-field { gap: 10px; }
            .numerology-field label { letter-spacing: 0.13em; font-size: 0.7rem; color: #8b704f; }
            .numerology-field input {
                padding: 16px 17px;
                border: 0;
                border-bottom: 1px solid rgba(80, 70, 68, 0.22);
                border-radius: 0;
                background: transparent;
                font-family: 'Outfit', sans-serif;
                font-size: 1rem;
            }
            .numerology-field input:focus { border-color: var(--story-gold); box-shadow: none; }
            .numerology-btn { margin-top: 10px; align-self: flex-start; }
            .num-report { border-radius: 32px; background: rgba(255,255,255,0.6); backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px); margin-top: 56px; }
            .num-card { border: 0; border-radius: 22px; background: rgba(255,255,255,0.66); }
            .numerology-reading, .birth-chart-card, .pinnacles-container, .pinnacles-explainer { border-radius: 22px; }
            .reading-section { border-radius: 16px; }
            .pinnacle-item { border-radius: 18px; }
            .pinnacle-detail-card { border-radius: 18px; }

            .poetic-quote {
                position: relative;
                width: min(980px, calc(100% - 48px));
                max-width: none;
                margin: clamp(40px, 6vw, 90px) auto clamp(90px, 10vw, 150px);
                padding: clamp(68px, 9vw, 116px) clamp(30px, 7vw, 96px);
                overflow: hidden;
                border-radius: 52% 48% 50% 50% / 20% 22% 18% 20%;
                background:
                    radial-gradient(circle at 50% 0%, rgba(255, 226, 176, 0.26), transparent 34%),
                    linear-gradient(145deg, #2e3e58, #263246 62%, #3c3540);
                box-shadow: 0 42px 100px rgba(47, 49, 64, 0.22);
            }
            .poetic-quote::before {
                content: '✦   HIGH ON LIFE   ✦';
                display: block;
                margin-bottom: 32px;
                color: #edcf96;
                font-family: 'Inter', sans-serif;
                font-size: 0.65rem;
                font-weight: 600;
                letter-spacing: 0.3em;
            }
            .poetic-quote blockquote {
                font-family: 'Instrument Serif', Georgia, serif;
                font-style: normal;
                font-size: clamp(2.2rem, 4.5vw, 4.3rem);
                line-height: 1.06;
                letter-spacing: -0.025em;
                color: #fff8eb;
                position: relative;
                display: inline-block;
                padding: 0 clamp(36px, 8vw, 84px);
            }
            .poetic-quote blockquote::before {
                font-family: 'Instrument Serif', Georgia, serif;
                color: rgba(237, 207, 150, 0.28);
                left: 10px;
                top: -0.15em;
                font-size: clamp(4.5rem, 9vw, 8rem);
            }
            .poetic-quote blockquote::after {
                font-family: 'Instrument Serif', Georgia, serif;
                color: rgba(237, 207, 150, 0.28);
                right: 10px;
                bottom: -0.5em;
                font-size: clamp(4.5rem, 9vw, 8rem);
            }
            .poetic-quote cite { color: #edcf96; letter-spacing: 0.18em; }
            .wordmark {
                font-family: 'Instrument Serif', Georgia, serif;
                font-size: clamp(5rem, 15vw, 12rem);
                letter-spacing: -0.04em;
                color: rgba(83, 91, 113, 0.075);
                margin: 0 0 40px;
            }
            .footer-raw-bottom {
                margin: 0 auto;
                padding: 34px 0 28px;
                border-top-color: rgba(72, 61, 59, 0.12);
                color: #746a68;
            }

            @keyframes storyTwinkle {
                0%, 100% { opacity: 0.35; transform: translateY(0) rotate(0deg) scale(0.92); }
                50% { opacity: 0.9; transform: translateY(-10px) rotate(12deg) scale(1.08); }
            }

            @media (max-width: 960px) {
                .puzzle-layout,
                .capsule-inner,
                .love-notes-layout,
                .numerology-layout { grid-template-columns: 1fr; gap: 64px; }
                .puzzle-copy,
                .capsule-copy,
                .love-notes-copy,
                .numerology-copy { max-width: 620px; padding-left: 0; position: relative; top: auto; }
                .puzzle-header,
                .puzzle-container,
                .capsule-copy { text-align: left; align-items: flex-start; margin-left: 0; }
                .capsule-section .section-title,
                .capsule-kicker { text-align: left; }
                .capsule-intro { margin-left: 0; }
                .notes-grid { width: min(100%, 720px); margin-left: auto; }
                .numerology-panel { width: min(100%, 700px); margin-left: auto; }
            }

            @media (max-width: 680px) {
                .puzzle-section,
                .capsule-section,
                .love-notes-section,
                .numerology-section { padding: 92px 22px; }
                .puzzle-section .section-title,
                .capsule-section .section-title,
                .love-notes-copy .section-title,
                .numerology-copy .section-title { font-size: clamp(3.7rem, 18vw, 5rem); line-height: 0.88; }
                .puzzle-layout,
                .capsule-inner,
                .love-notes-layout,
                .numerology-layout { gap: 50px; }
                .puzzle-board { width: min(310px, calc(100vw - 64px)); height: min(310px, calc(100vw - 64px)); }
                .puzzle-piece { background-size: min(310px, calc(100vw - 64px)) min(310px, calc(100vw - 64px)); }
                .puzzle-stage::before { width: 116%; height: 108%; top: -4%; }
                .puzzle-fact-box { margin-top: 36px; }
                .capsule-container { padding: 30px 22px; border-radius: 36px; transform: none; }
                .capsule-inner:has(.unlocked-friend-card) { gap: 36px; }
                .capsule-inner:has(.unlocked-friend-card) .capsule-container {
                    padding: 24px 16px;
                    border-radius: 32px;
                }
                .capsule-inner:has(.unlocked-friend-card) .capsule-input-row {
                    width: 100%;
                }
                .capsule-inner:has(.unlocked-friend-card) .unlocked-friend-card {
                    grid-template-columns: 1fr;
                    gap: 28px;
                    padding: 16px;
                    border-radius: 28px;
                }
                .capsule-inner:has(.unlocked-friend-card) .friend-avatar-wrap,
                .capsule-inner:has(.unlocked-friend-card) .friend-avatar-wrap img {
                    min-height: 330px;
                }
                .capsule-inner:has(.unlocked-friend-card) .friend-info {
                    padding: 2px 4px 8px;
                }
                .capsule-inner:has(.unlocked-friend-card) .friend-info h3 {
                    font-size: 3.5rem;
                }
                .capsule-inner:has(.unlocked-friend-card) .friend-meta,
                .capsule-inner:has(.unlocked-friend-card) .friend-thoughts {
                    grid-template-columns: 1fr;
                }
                .notes-grid { gap: 32px; }
                .note-card,
                .note-card:nth-child(even),
                .note-card:nth-child(3),
                .note-card:nth-child(4) { margin-top: 0; transform: none; }
                .numerology-panel { padding: 32px 22px; border-radius: 34px; }
                .friend-marquee-section { padding: 8px 0 74px; }
                .friend-marquee-heading { margin-bottom: 26px; }
                .friend-marquee { padding-top: 14px; }
                .friend-marquee-group { gap: 15px; padding-right: 15px; }
                .friend-orbit-card { width: 140px; padding: 7px; }
                .friend-face-placeholder { width: 126px; }
                .poetic-quote { border-radius: 42px; }
                .footer-raw-bottom { align-items: flex-start; flex-direction: column; }
            }

            @media not all {
            /* ─── After Dark: a grown-up fairytale below the hero ─── */
            :root {
                --fairytale-night: #111a2b;
                --fairytale-night-soft: #1a263b;
                --fairytale-paper: #f2ede4;
                --fairytale-paper-light: #faf7f1;
                --fairytale-ink: #242127;
                --fairytale-muted: #746d69;
                --fairytale-gold: #b99757;
                --fairytale-gold-light: #d8bd82;
                --fairytale-wine: #512b38;
                --fairytale-line: rgba(87, 70, 54, 0.16);
            }

            body {
                background: var(--fairytale-paper);
                color: var(--fairytale-ink);
            }
            .puzzle-section,
            .capsule-section,
            .love-notes-section,
            .friend-marquee-section,
            .numerology-section {
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
            }
            .puzzle-section,
            .capsule-section,
            .love-notes-section,
            .numerology-section {
                padding-top: clamp(110px, 10vw, 156px);
                padding-bottom: clamp(110px, 10vw, 156px);
            }
            .puzzle-kicker,
            .capsule-kicker,
            .section-label,
            .friend-marquee-kicker {
                gap: 14px;
                margin-bottom: 24px;
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
                font-size: 0.64rem;
                font-weight: 600;
                letter-spacing: 0.24em;
                color: var(--fairytale-gold);
            }
            .puzzle-kicker::before,
            .capsule-kicker::before,
            .section-label::before {
                width: 42px;
                background: currentColor;
            }
            .puzzle-section .section-title,
            .capsule-section .section-title,
            .love-notes-copy .section-title,
            .numerology-copy .section-title,
            .friend-marquee-title {
                font-family: 'Lora', Georgia, serif;
                font-weight: 500;
                letter-spacing: -0.055em;
            }
            .puzzle-intro,
            .capsule-intro,
            .love-notes-copy .section-subtitle,
            .numerology-copy .section-subtitle {
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
                font-size: 0.94rem;
                line-height: 1.85;
            }
            .puzzle-section::after,
            .capsule-section::after,
            .love-notes-section::after,
            .numerology-section::after { animation: none; }
            .sparkle { display: none !important; }

            /* Chapter I — portrait fragments */
            .puzzle-section {
                border-top: 1px solid rgba(255,255,255,0.5);
                background: var(--fairytale-paper);
            }
            .puzzle-section::before {
                inset: 0;
                background:
                    linear-gradient(90deg, transparent 0 49.93%, rgba(116, 91, 62, 0.08) 50%, transparent 50.07%),
                    radial-gradient(circle at 80% 22%, rgba(185, 151, 87, 0.11), transparent 28%),
                    linear-gradient(180deg, #f7f3ec, #eee8de);
            }
            .puzzle-section::after {
                content: 'I';
                left: 5vw;
                top: 8%;
                font-family: 'Lora', Georgia, serif;
                font-size: clamp(8rem, 18vw, 16rem);
                font-weight: 400;
                color: rgba(81, 43, 56, 0.035);
            }
            .puzzle-layout {
                grid-template-columns: minmax(320px, 0.78fr) minmax(440px, 1fr);
                gap: clamp(70px, 10vw, 148px);
                width: min(1120px, 100%);
            }
            .puzzle-copy { padding-left: 0; }
            .puzzle-copy::after,
            .puzzle-visual::before,
            .puzzle-visual::after { display: none; }
            .puzzle-section .section-title {
                max-width: 560px;
                font-size: clamp(3.6rem, 6vw, 5.7rem);
                line-height: 1.02;
                color: var(--fairytale-ink);
            }
            .puzzle-intro { max-width: 380px; color: var(--fairytale-muted); }
            .puzzle-note {
                margin-top: 34px;
                padding-top: 17px;
                border-top: 1px solid var(--fairytale-line);
                font-family: 'Lora', Georgia, serif;
                font-size: 1rem;
                font-style: italic;
                color: #6e5a47;
            }
            .puzzle-note::before { content: none; }
            .puzzle-stage::before {
                width: 424px;
                height: 424px;
                top: -18px;
                border: 1px solid rgba(185, 151, 87, 0.5);
                border-radius: 2px;
                background: transparent;
                filter: none;
                transform: translateX(-50%) rotate(2deg);
            }
            .puzzle-board {
                width: 400px;
                height: 400px;
                padding: 8px;
                gap: 2px;
                border: 7px solid #faf7f1;
                border-radius: 2px;
                background: #e6ded2;
                box-shadow: 0 30px 70px rgba(30, 26, 29, 0.2);
                transform: none;
                animation: none;
            }
            .puzzle-piece { border-radius: 0; filter: blur(10px) grayscale(62%) brightness(0.64); }
            .piece-overlay {
                font-family: 'Lora', Georgia, serif;
                font-size: 1.25rem;
                font-weight: 400;
                color: rgba(255,255,255,0.78);
            }
            .puzzle-fact-box {
                width: min(100%, 470px);
                margin-top: 42px;
                padding: 20px 24px 22px;
                border: 1px solid rgba(78, 60, 45, 0.14);
                border-left: 3px solid var(--fairytale-gold);
                border-radius: 2px;
                background: rgba(250, 247, 241, 0.9);
                box-shadow: 0 16px 36px rgba(46, 38, 34, 0.08);
                backdrop-filter: none;
                -webkit-backdrop-filter: none;
            }
            .puzzle-fact-box::after { display: none; }
            .puzzle-fact-box::before { color: #8c6d3e; }
            .puzzle-fact-box p { color: #5f5854; line-height: 1.75; }
            .puzzle-complete-banner {
                border-radius: 2px;
                background: var(--fairytale-night);
                color: #f8f1e6;
            }
            .puzzle-complete-banner h3 { font-family: 'Lora', Georgia, serif; color: var(--fairytale-gold-light); }
            .puzzle-complete-banner p { color: rgba(248,241,230,0.7); }

            /* Chapter II — the name archive */
            .capsule-section {
                background: var(--fairytale-night);
                color: #f8f2e8;
            }
            .capsule-section::before {
                inset: 0;
                background:
                    radial-gradient(circle at 82% 24%, rgba(185,151,87,0.12), transparent 25%),
                    radial-gradient(circle at 18% 82%, rgba(91,75,108,0.16), transparent 30%),
                    linear-gradient(135deg, #111a2b, #17243a 58%, #101827);
            }
            .capsule-section::after {
                content: '✦';
                right: 7vw;
                bottom: 10%;
                color: rgba(216,189,130,0.32);
                font-size: 1.3rem;
            }
            .capsule-inner {
                grid-template-columns: minmax(330px, 0.8fr) minmax(480px, 1.1fr);
                width: min(1120px, 100%);
                gap: clamp(70px, 10vw, 140px);
            }
            .capsule-section .section-title {
                font-size: clamp(3.7rem, 6vw, 5.8rem);
                line-height: 1.02;
                color: #f8f1e6;
            }
            .capsule-intro { color: rgba(238, 231, 222, 0.68); }
            .capsule-container {
                padding: clamp(34px, 5vw, 54px);
                border: 1px solid rgba(216,189,130,0.26);
                border-radius: 2px;
                background: rgba(255,255,255,0.035);
                box-shadow: 0 34px 80px rgba(0,0,0,0.28);
                transform: none;
            }
            .capsule-container::before {
                content: 'THE NAME ARCHIVE';
                position: static;
                display: block;
                margin-bottom: 28px;
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
                font-size: 0.6rem;
                font-weight: 600;
                letter-spacing: 0.22em;
                color: var(--fairytale-gold-light);
                animation: none;
            }
            #capsule-input {
                min-height: 52px;
                padding: 14px 4px;
                border: 0;
                border-bottom: 1px solid rgba(255,255,255,0.28);
                border-radius: 0;
                background: transparent;
                color: #fffaf1;
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
                box-shadow: none;
            }
            #capsule-input::placeholder { color: rgba(255,255,255,0.42); }
            #capsule-input:focus { border-color: var(--fairytale-gold-light); box-shadow: none; }
            #capsule-btn,
            .numerology-btn {
                border: 1px solid var(--fairytale-gold);
                border-radius: 2px;
                background: var(--fairytale-gold);
                color: #111a2b;
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
                font-size: 0.72rem;
                font-weight: 600;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                box-shadow: none;
            }
            #capsule-btn:hover,
            .numerology-btn:hover { background: transparent; color: var(--fairytale-gold-light); transform: none; }
            .capsule-inner:has(.unlocked-friend-card) .capsule-container {
                padding: 30px;
                border-radius: 2px;
                background: rgba(255,255,255,0.025);
            }
            .capsule-inner:has(.unlocked-friend-card) .unlocked-friend-card {
                border-radius: 2px;
                background: #f6f0e6;
                box-shadow: 0 32px 80px rgba(0,0,0,0.32);
            }
            .capsule-inner:has(.unlocked-friend-card) .friend-avatar-wrap {
                border-radius: 1px;
                box-shadow: 12px 12px 0 rgba(185,151,87,0.22);
            }
            .capsule-inner:has(.unlocked-friend-card) .friend-info h3 { color: var(--fairytale-ink); }
            .capsule-inner:has(.unlocked-friend-card) .friend-meta span,
            .capsule-inner:has(.unlocked-friend-card) .friend-note { border-radius: 1px; }

            /* Chapter IV — letters and constellation */
            .love-notes-section {
                background: var(--fairytale-paper-light);
                border-top: 1px solid var(--fairytale-line);
            }
            .love-notes-section::before {
                inset: 0;
                background: radial-gradient(circle at 12% 20%, rgba(185,151,87,0.09), transparent 24%);
            }
            .love-notes-section::after {
                content: 'IV';
                left: auto;
                right: 5vw;
                top: 7%;
                font-family: 'Lora', Georgia, serif;
                font-size: clamp(8rem, 18vw, 16rem);
                color: rgba(81,43,56,0.035);
            }
            .love-notes-layout { gap: clamp(64px, 9vw, 126px); }
            .love-notes-copy { top: 90px; }
            .love-notes-copy .section-title,
            .numerology-copy .section-title {
                font-size: clamp(3.7rem, 6vw, 5.8rem);
                line-height: 1;
            }
            .notes-grid { gap: 18px; }
            .note-card,
            .note-card:nth-child(even),
            .note-card:nth-child(3),
            .note-card:nth-child(4) {
                min-height: 292px;
                margin-top: 0;
                padding: 30px;
                border: 1px solid rgba(93,72,54,0.15);
                border-radius: 2px;
                background: #fffdf9;
                box-shadow: 0 18px 42px rgba(55,44,38,0.08);
                transform: none;
            }
            .note-card::before {
                top: 0;
                left: 0;
                width: 3px;
                height: 100%;
                background: var(--fairytale-gold);
                transform: none;
            }
            .note-card::after {
                right: 20px;
                bottom: 12px;
                font-family: 'Lora', Georgia, serif;
                color: rgba(81,43,56,0.055);
            }
            .note-card:hover { transform: translateY(-5px); }
            .note-author { color: #8c6d3e; }
            .note-content {
                font-family: 'Lora', Georgia, serif;
                font-size: 1.04rem;
                line-height: 1.65;
                color: #3d3738;
            }
            .note-clue-btn { color: #7b5c33; }
            .note-clue-content { border-radius: 1px; }

            .friend-marquee-section {
                padding: 110px 0 120px;
                background: var(--fairytale-wine);
                color: #f8f0e4;
            }
            .friend-marquee-section::before {
                inset: 0;
                width: auto;
                height: auto;
                transform: none;
                border-radius: 0;
                background:
                    radial-gradient(circle at 50% 18%, rgba(216,189,130,0.1), transparent 28%),
                    linear-gradient(145deg, #472431, #5a3040 58%, #3f2330);
                filter: none;
            }
            .friend-marquee-heading { margin-bottom: 50px; }
            .friend-marquee-kicker { color: var(--fairytale-gold-light); }
            .friend-marquee-kicker::before,
            .friend-marquee-kicker::after { content: ''; width: 34px; height: 1px; background: currentColor; }
            .friend-marquee-title {
                font-size: clamp(3.5rem, 6vw, 5.8rem);
                color: #fbf4e9;
            }
            .friend-marquee-group { gap: 14px; padding-right: 14px; }
            .friend-orbit-card,
            .friend-orbit-card:nth-child(3n + 1),
            .friend-orbit-card:nth-child(3n + 2),
            .friend-orbit-card:nth-child(3n) {
                width: 184px;
                padding: 6px;
                border: 1px solid rgba(216,189,130,0.35);
                border-radius: 1px;
                background: rgba(255,255,255,0.07);
                box-shadow: 0 18px 40px rgba(24,12,18,0.24);
                transform: none;
            }
            .friend-face-placeholder {
                width: 170px;
                aspect-ratio: 3 / 4;
                border-radius: 0;
                filter: saturate(0.62) sepia(0.12);
            }
            .friend-face-placeholder::before { background: rgba(250,241,226,0.58); }
            .friend-face-placeholder::after { background: rgba(250,241,226,0.5); }
            .friend-face-placeholder span {
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
                font-size: 0.58rem;
                font-style: normal;
                letter-spacing: 0.14em;
                text-transform: uppercase;
                color: rgba(55,42,42,0.66);
            }
            .friend-orbit-card::after { display: none; }

            /* Chapter V — celestial ledger */
            .numerology-section {
                background: #ddd5c8;
                border-top: 1px solid rgba(255,255,255,0.45);
            }
            .numerology-section::before {
                inset: 0;
                width: auto;
                height: auto;
                border-radius: 0;
                background:
                    radial-gradient(circle at 15% 32%, rgba(255,255,255,0.42), transparent 25%),
                    linear-gradient(135deg, #e3dccf, #d7cec0);
            }
            .numerology-section::after {
                content: 'V';
                right: 5vw;
                top: 7%;
                font-family: 'Lora', Georgia, serif;
                font-size: clamp(8rem, 18vw, 16rem);
                color: rgba(17,26,43,0.035);
            }
            .numerology-panel {
                padding: clamp(38px, 5vw, 58px);
                border: 1px solid rgba(216,189,130,0.3);
                border-radius: 2px;
                background: var(--fairytale-night);
                box-shadow: 0 34px 76px rgba(27,25,30,0.22);
                color: #f8f1e7;
            }
            .numerology-panel::before {
                content: 'CELESTIAL LEDGER';
                position: static;
                display: block;
                margin-bottom: 30px;
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
                font-size: 0.6rem;
                font-weight: 600;
                letter-spacing: 0.22em;
                color: var(--fairytale-gold-light);
            }
            .numerology-field label { color: var(--fairytale-gold-light); }
            .numerology-field input {
                color: #fff9ef;
                border-bottom-color: rgba(255,255,255,0.25);
            }
            .numerology-field input::-webkit-calendar-picker-indicator { filter: invert(1) opacity(0.65); }
            .num-report {
                border: 1px solid rgba(216,189,130,0.18);
                border-radius: 4px;
                background: rgba(255,255,255,0.04);
                backdrop-filter: blur(16px);
                -webkit-backdrop-filter: blur(16px);
            }
            .num-card {
                border-radius: 4px;
                background: rgba(255,255,255,0.055);
            }
            .num-card::before, .pinnacle-item::before, .pinnacle-detail-card::before { background: linear-gradient(90deg, var(--fairytale-gold-light), rgba(216,189,130,0.2), transparent) !important; }
            .num-card h5::before { color: var(--fairytale-gold-light) !important; }
            .num-card h5,
            .num-card p,
            .pinnacles-container h5,
            .pinnacle-age { color: rgba(248,241,231,0.66); }
            .num-value,
            .pinnacle-num { color: var(--fairytale-gold-light); text-shadow: 0 0 18px rgba(216,189,130,0.3); border-color: rgba(216,189,130,0.2); }
            .pinnacle-item { border-radius: 4px; background: rgba(255,255,255,0.055); }
            .numerology-reading, .birth-chart-card, .pinnacles-container, .pinnacles-explainer { background: rgba(255,255,255,0.035); border-color: rgba(216,189,130,0.12); border-radius: 4px; }
            .reading-section, .chart-cell, .pinnacle-detail-row { background: rgba(255,255,255,0.03); border-color: rgba(216,189,130,0.08); border-radius: 2px; }
            .reading-section::before { background: linear-gradient(180deg, var(--fairytale-gold-light), rgba(216,189,130,0.1)) !important; }
            .reading-kicker, .reading-kicker::before { color: var(--fairytale-gold-light) !important; }
            .reading-lead, .reading-lead strong { color: #fff9ef !important; }
            .reading-pill { background: rgba(216,189,130,0.08) !important; border-color: rgba(216,189,130,0.15) !important; color: var(--fairytale-gold-light) !important; }
            .chart-cell strong { color: var(--fairytale-gold-light) !important; text-shadow: 0 0 12px rgba(216,189,130,0.25) !important; }
            .pinnacles-grid::before { background: linear-gradient(90deg, transparent, rgba(216,189,130,0.15), rgba(216,189,130,0.15), transparent) !important; }
            .pinnacles-explainer { border-top-color: rgba(216,189,130,0.18); }
            .pinnacles-explainer-intro { color: rgba(248,241,231,0.72); }
            .birth-chart-copy p { background: rgba(255,255,255,0.03) !important; border-color: rgba(216,189,130,0.08) !important; color: rgba(248,241,231,0.72) !important; }
            .numerology-reading p { color: rgba(248,241,231,0.72) !important; }
            .pinnacle-detail-card {
                border-radius: 4px;
                background: rgba(255,255,255,0.055);
                border-color: rgba(216,189,130,0.14);
                box-shadow: none;
            }
            .pinnacle-detail-kicker,
            .pinnacle-detail-kicker::before,
            .pinnacle-detail-summary,
            .pinnacle-detail-text { color: rgba(248,241,231,0.76); }
            .pinnacle-detail-label { color: var(--fairytale-gold-light); }
            .detail-icon.do { background: rgba(150,200,150,0.1) !important; color: rgba(150,220,150,0.8) !important; }
            .detail-icon.avoid { background: rgba(220,150,150,0.1) !important; color: rgba(220,150,150,0.8) !important; }
            .numerology-reading h5::before, .birth-chart-card h5::before, .pinnacles-container h5::before, .pinnacles-explainer h5::before { background: linear-gradient(90deg, var(--fairytale-gold-light), rgba(216,189,130,0.2)) !important; }

            /* Closing frame */
            .poetic-quote {
                width: 100vw;
                max-width: none;
                margin: 0 0 90px calc(50% - 50vw);
                padding: clamp(100px, 12vw, 170px) max(28px, calc((100vw - 980px) / 2));
                border-radius: 0;
                background:
                    radial-gradient(circle at 50% 0%, rgba(185,151,87,0.16), transparent 34%),
                    linear-gradient(145deg, #101827, #17243a);
                box-shadow: none;
            }
            .poetic-quote::before {
                content: '✦   HIGH ON LIFE   ✦';
                margin-bottom: 34px;
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
                font-size: 0.62rem;
                font-weight: 600;
                letter-spacing: 0.28em;
                color: var(--fairytale-gold-light);
            }
            .poetic-quote blockquote {
                max-width: 900px;
                margin: 0 auto 28px;
                font-family: 'Lora', Georgia, serif;
                font-size: clamp(2rem, 4.4vw, 4rem);
                line-height: 1.25;
                color: #fbf4e9;
                position: relative;
                display: inline-block;
                padding: 0 clamp(36px, 8vw, 84px);
            }
            .poetic-quote blockquote::before {
                font-family: 'Lora', Georgia, serif;
                color: rgba(216, 189, 130, 0.28) !important;
                left: 10px;
                top: -0.15em;
                font-size: clamp(4.5rem, 9vw, 8rem);
            }
            .poetic-quote blockquote::after {
                font-family: 'Lora', Georgia, serif;
                color: rgba(216, 189, 130, 0.28) !important;
                right: 10px;
                bottom: -0.5em;
                font-size: clamp(4.5rem, 9vw, 8rem);
            }
            .poetic-quote cite { color: var(--fairytale-gold-light); }
            .wordmark {
                font-family: 'Lora', Georgia, serif;
                font-size: clamp(5rem, 15vw, 11rem);
                color: rgba(17,26,43,0.07);
                letter-spacing: -0.06em;
            }
            .footer-raw-bottom {
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
                border-top: 1px solid rgba(17,26,43,0.16);
                color: #68615e;
            }
            .footer-right-raw a { color: #68615e; }
            .footer-right-raw a:hover { color: var(--fairytale-wine); }

            @media (max-width: 960px) {
                .puzzle-layout,
                .capsule-inner,
                .love-notes-layout,
                .numerology-layout { grid-template-columns: 1fr; gap: 64px; }
                .love-notes-copy { top: auto; }
                .capsule-inner:has(.unlocked-friend-card) .friend-avatar-wrap { box-shadow: 8px 8px 0 rgba(185,151,87,0.22); }
            }
            @media (max-width: 680px) {
                .puzzle-section,
                .capsule-section,
                .love-notes-section,
                .numerology-section { padding: 88px 22px; }
                .puzzle-section .section-title,
                .capsule-section .section-title,
                .love-notes-copy .section-title,
                .numerology-copy .section-title,
                .friend-marquee-title { font-size: clamp(2.8rem, 13vw, 4rem); line-height: 1.04; }
                .puzzle-stage::before { width: calc(100% - 2px); height: auto; aspect-ratio: 1; top: -10px; }
                .puzzle-board { border-width: 5px; border-radius: 1px; }
                .puzzle-fact-box { border-radius: 1px; }
                .capsule-container { padding: 28px 22px; border-radius: 1px; }
                .capsule-input-row { gap: 16px; }
                #capsule-btn { min-height: 50px; }
                .notes-grid { gap: 14px; }
                .note-card,
                .note-card:nth-child(even),
                .note-card:nth-child(3),
                .note-card:nth-child(4) { padding: 26px 24px; }
                .friend-marquee-section { padding: 88px 0 96px; }
                .friend-orbit-card { width: 150px; }
                .friend-face-placeholder { width: 136px; }
                .numerology-panel { padding: 30px 22px; border-radius: 1px; }
                .poetic-quote { margin-bottom: 70px; }
            }

            /* ─── Enchanted balance: dreamlike, grown and softly alluring ─── */
            .puzzle-section::before {
                background:
                    radial-gradient(ellipse at 78% 24%, rgba(203, 174, 126, 0.22), transparent 30%),
                    radial-gradient(ellipse at 14% 76%, rgba(176, 187, 213, 0.2), transparent 28%),
                    linear-gradient(135deg, #fbf7f0 0%, #eee7df 54%, #ece9ee 100%);
            }
            .puzzle-stage::before {
                width: 440px;
                height: 440px;
                top: -22px;
                border: 1px solid rgba(185, 151, 87, 0.42);
                border-radius: 46% 54% 44% 56% / 52% 44% 56% 48%;
                background: linear-gradient(145deg, rgba(255,255,255,0.42), rgba(190,174,205,0.12));
                box-shadow: 0 0 70px rgba(170, 143, 111, 0.13);
                transform: translateX(-50%) rotate(-4deg);
            }
            .puzzle-board {
                border-radius: 38% 38% 24px 24px / 24% 24% 24px 24px;
                box-shadow:
                    0 34px 80px rgba(35, 27, 31, 0.22),
                    0 0 42px rgba(202, 170, 115, 0.12);
                transform: rotate(0.65deg);
            }
            .puzzle-piece:first-child { border-radius: 80px 0 0; }
            .puzzle-piece:nth-child(3) { border-radius: 0 80px 0 0; }
            .puzzle-fact-box {
                border-left-width: 2px;
                border-radius: 22px 6px 22px 6px;
                background: rgba(255, 252, 247, 0.82);
                box-shadow: 0 20px 52px rgba(57, 43, 40, 0.1), 0 0 32px rgba(255,255,255,0.48);
                backdrop-filter: blur(18px);
                -webkit-backdrop-filter: blur(18px);
            }
            .puzzle-note { border-top-color: rgba(185,151,87,0.28); }

            .capsule-section {
                border-radius: 0 0 10vw 0;
                box-shadow: 0 28px 80px rgba(17,26,43,0.16);
            }
            .capsule-section::before {
                background:
                    radial-gradient(ellipse at 80% 20%, rgba(211, 176, 119, 0.18), transparent 28%),
                    radial-gradient(ellipse at 22% 82%, rgba(132, 102, 151, 0.2), transparent 34%),
                    radial-gradient(circle at 58% 46%, rgba(92, 114, 154, 0.14), transparent 28%),
                    linear-gradient(135deg, #0f192b 0%, #1b2740 54%, #241b31 100%);
            }
            .capsule-section::after {
                animation: storyTwinkle 6s ease-in-out infinite;
                text-shadow: 0 0 24px rgba(216,189,130,0.5);
            }
            .capsule-section .section-title {
                text-shadow: 0 12px 42px rgba(116, 85, 134, 0.2);
            }
            .capsule-container {
                border-color: rgba(216,189,130,0.3);
                border-radius: 44px 10px 44px 10px;
                background:
                    linear-gradient(145deg, rgba(255,255,255,0.085), rgba(255,255,255,0.025));
                box-shadow:
                    0 36px 90px rgba(0,0,0,0.3),
                    inset 0 1px 0 rgba(255,255,255,0.11),
                    0 0 60px rgba(108, 85, 132, 0.1);
                backdrop-filter: blur(20px);
                -webkit-backdrop-filter: blur(20px);
            }
            #capsule-btn,
            .numerology-btn {
                border-radius: 999px;
                background: linear-gradient(135deg, #d0ad69, #a98043);
            }
            #capsule-btn:hover,
            .numerology-btn:hover {
                border-color: var(--fairytale-gold-light);
                background: transparent;
                color: var(--fairytale-gold-light);
            }
            .capsule-inner:has(.unlocked-friend-card) .capsule-container {
                border-radius: 52px 12px 52px 12px;
            }
            .capsule-inner:has(.unlocked-friend-card) .unlocked-friend-card {
                border-radius: 38px 8px 38px 8px;
                background:
                    radial-gradient(circle at 8% 10%, rgba(207,220,235,0.55), transparent 30%),
                    linear-gradient(145deg, #fbf7ef, #f1e8dd);
            }
            .capsule-inner:has(.unlocked-friend-card) .friend-avatar-wrap {
                border-radius: 42% 42% 18px 18px / 18% 18% 18px 18px;
                box-shadow: 12px 14px 0 rgba(185,151,87,0.18), 0 28px 58px rgba(27,25,34,0.2);
            }
            .capsule-inner:has(.unlocked-friend-card) .friend-meta span { border-radius: 18px 5px 18px 5px; }
            .capsule-inner:has(.unlocked-friend-card) .friend-note {
                border-radius: 22px 5px 22px 5px;
                background: linear-gradient(135deg, #eee0d1, #e6dce0);
            }
            .capsule-inner:has(.friend-nghia) .friend-note.nghia-letter {
                border-radius: 0;
                background: transparent;
            }

            .love-notes-section::before {
                background:
                    radial-gradient(ellipse at 12% 22%, rgba(185,151,87,0.13), transparent 27%),
                    radial-gradient(ellipse at 88% 72%, rgba(177,159,190,0.13), transparent 25%),
                    linear-gradient(180deg, #faf7f1, #f5f0ea);
            }
            .note-card,
            .note-card:nth-child(even),
            .note-card:nth-child(3),
            .note-card:nth-child(4) {
                border-radius: 24px 5px 24px 5px;
                background: linear-gradient(145deg, rgba(255,255,255,0.96), rgba(248,241,235,0.9));
                box-shadow: 0 20px 48px rgba(61,45,42,0.1);
            }
            .note-card:nth-child(2),
            .note-card:nth-child(3) { transform: translateY(20px); }
            .note-card:hover,
            .note-card:nth-child(2):hover,
            .note-card:nth-child(3):hover { transform: translateY(-5px); }
            .note-card::before { border-radius: 3px; }
            .note-clue-content { border-radius: 14px 4px 14px 4px; }

            .friend-marquee-section {
                border-radius: 10vw 0 10vw 0;
                box-shadow: 0 30px 90px rgba(56,28,40,0.17);
            }
            .friend-marquee-section::before {
                background:
                    radial-gradient(ellipse at 50% 8%, rgba(223,191,139,0.18), transparent 28%),
                    radial-gradient(ellipse at 15% 78%, rgba(132,103,151,0.16), transparent 30%),
                    linear-gradient(145deg, #3f2230, #633246 54%, #312031);
            }
            .friend-orbit-card,
            .friend-orbit-card:nth-child(3n + 1),
            .friend-orbit-card:nth-child(3n + 2),
            .friend-orbit-card:nth-child(3n) {
                border-radius: 50% 50% 22px 22px / 20% 20% 22px 22px;
                background: linear-gradient(145deg, rgba(255,255,255,0.14), rgba(255,255,255,0.045));
                box-shadow: 0 22px 48px rgba(20,10,16,0.28), 0 0 28px rgba(216,189,130,0.08);
            }
            .friend-orbit-card:nth-child(even) { transform: translateY(14px); }
            .friend-face-placeholder { border-radius: 48% 48% 14px 14px / 18% 18% 14px 14px; }

            .numerology-section::before {
                background:
                    radial-gradient(ellipse at 15% 30%, rgba(255,255,255,0.48), transparent 28%),
                    radial-gradient(ellipse at 85% 70%, rgba(158,137,176,0.16), transparent 28%),
                    linear-gradient(135deg, #e7dfd2, #d9d0c5 58%, #ddd7df);
            }
            .numerology-panel {
                border-radius: 58px 12px 58px 12px;
                background:
                    radial-gradient(circle at 88% 8%, rgba(185,151,87,0.15), transparent 24%),
                    linear-gradient(145deg, #111b2e, #1c2840 62%, #241b31);
                box-shadow: 0 38px 92px rgba(29,25,36,0.28), 0 0 55px rgba(112,88,128,0.1);
            }
            .num-report,
            .num-card,
            .pinnacle-item { border-radius: 18px 5px 18px 5px; }

            .poetic-quote {
                width: min(1080px, calc(100% - 48px));
                margin: clamp(80px, 10vw, 140px) auto;
                padding: clamp(100px, 12vw, 155px) clamp(32px, 8vw, 110px);
                border-radius: 46% 46% 36px 36px / 18% 18% 36px 36px;
                background:
                    radial-gradient(ellipse at 50% 0%, rgba(211,175,117,0.2), transparent 36%),
                    radial-gradient(ellipse at 20% 90%, rgba(111,84,135,0.18), transparent 30%),
                    linear-gradient(145deg, #10192b, #1c2942 58%, #2a1d31);
                box-shadow: 0 42px 110px rgba(28,24,36,0.3), 0 0 60px rgba(185,151,87,0.09);
            }
            .poetic-quote blockquote {
                text-shadow: 0 8px 34px rgba(0,0,0,0.2);
                position: relative;
                display: inline-block;
                padding: 0 clamp(36px, 8vw, 84px);
            }
            .poetic-quote blockquote::before {
                color: rgba(216, 189, 130, 0.28) !important;
                left: 10px;
                top: -0.15em;
                font-size: clamp(4.5rem, 9vw, 8rem);
            }
            .poetic-quote blockquote::after {
                color: rgba(216, 189, 130, 0.28) !important;
                right: 10px;
                bottom: -0.5em;
                font-size: clamp(4.5rem, 9vw, 8rem);
            }

            @media (max-width: 680px) {
                .puzzle-stage::before { border-radius: 46% 54% 44% 56% / 52% 44% 56% 48%; }
                .puzzle-board { border-radius: 34% 34% 18px 18px / 18% 18% 18px 18px; }
                .puzzle-fact-box { border-radius: 18px 5px 18px 5px; }
                .capsule-section { border-radius: 0 0 54px 0; }
                .capsule-container { border-radius: 32px 8px 32px 8px; }
                .note-card,
                .note-card:nth-child(even),
                .note-card:nth-child(3),
                .note-card:nth-child(4) { border-radius: 20px 5px 20px 5px; transform: none; }
                .friend-marquee-section { border-radius: 54px 0 54px 0; }
                .friend-orbit-card { border-radius: 46% 46% 16px 16px / 18% 18% 16px 16px; }
                .numerology-panel { border-radius: 38px 8px 38px 8px; }
                .poetic-quote {
                    width: calc(100% - 28px);
                    border-radius: 42% 42% 28px 28px / 12% 12% 28px 28px;
                }
            }

            }

            .love-notes-section {
                background: #faf6ef;
            }
            .love-notes-section::before {
                inset: 0;
                background:
                    radial-gradient(ellipse at 14% 26%, rgba(255, 221, 216, 0.24), transparent 27%),
                    radial-gradient(ellipse at 82% 62%, rgba(199, 220, 243, 0.3), transparent 30%),
                    linear-gradient(180deg, #faf6ef 0%, rgba(247, 246, 244, 0.96) 44%, #fff8ec 100%);
            }

            /* Each person gets a visual language shaped by their own story. */
            .friend-profile {
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
            }
            .friend-profile .profile-eyebrow {
                margin: 0;
                font-size: 0.62rem;
                font-weight: 600;
                letter-spacing: 0.18em;
                text-transform: uppercase;
            }
            .capsule-inner:has(.friend-profile) .friend-info h3::before { content: none; }
            .friend-profile .profile-lead {
                margin: 0;
                font-size: 0.9rem;
                line-height: 1.75;
            }
            .profile-signoff {
                margin: 0;
                font-family: 'Lora', Georgia, serif;
                font-size: 1rem;
                font-style: italic;
                line-height: 1.65;
            }
            .capsule-inner:has(.friend-profile) .friend-avatar-wrap,
            .capsule-inner:has(.friend-profile) .friend-avatar-wrap img,
            .capsule-inner:has(.friend-profile) .friend-portrait,
            .capsule-inner:has(.friend-profile) .phuc-portrait,
            .capsule-inner:has(.friend-profile) .tri-portrait,
            .capsule-inner:has(.friend-profile) .nam-hero,
            .capsule-inner:has(.friend-profile) .friend-monogram {
                display: none;
            }
            .capsule-inner:has(.friend-profile) .unlocked-friend-card {
                grid-template-columns: 1fr;
                gap: 0;
            }
            .capsule-inner:has(.friend-profile) .friend-info,
            .capsule-inner:has(.friend-profile) .phuc-copy,
            .capsule-inner:has(.friend-profile) .tri-copy {
                padding: 0;
                gap: 16px;
            }

            .capsule-inner:has(.friend-tinh) .capsule-container,
            .capsule-inner:has(.friend-hai) .capsule-container,
            .capsule-inner:has(.friend-nam) .capsule-container,
            .capsule-inner:has(.friend-thang) .capsule-container,
            .capsule-inner:has(.friend-phuc) .capsule-container,
            .capsule-inner:has(.friend-tri) .capsule-container,
            .capsule-inner:has(.friend-phu) .capsule-container {
                padding: clamp(22px, 3vw, 34px);
            }

            /* Thanh Tịnh — a soft sunrise and a friendship in two chapters. */
            .capsule-inner:has(.unlocked-friend-card) .friend-tinh {
                grid-template-columns: minmax(250px, 0.76fr) minmax(0, 1.24fr);
                gap: clamp(34px, 5vw, 64px);
                border-radius: 38px 38px 110px 38px;
                background:
                    radial-gradient(circle at 9% 10%, rgba(255, 217, 145, 0.46), transparent 31%),
                    linear-gradient(145deg, #fffaf0, #f2eadf);
            }
            .capsule-inner:has(.friend-tinh) .friend-avatar-wrap {
                min-height: 500px;
                border-radius: 150px 150px 28px 28px;
                position: relative;
            }
            .capsule-inner:has(.friend-tinh) .friend-avatar-wrap img { min-height: 500px; object-position: center; }
            .friend-tinh .friend-avatar-wrap::after {
                content: 'Bạn mẫu giáo · gặp lại khi trưởng thành';
                position: absolute;
                left: 18px;
                right: 18px;
                bottom: 18px;
                padding: 10px 13px;
                border-radius: 999px;
                background: rgba(255,250,239,0.84);
                backdrop-filter: blur(12px);
                color: #765b39;
                font-size: 0.62rem;
                letter-spacing: 0.05em;
                text-align: center;
            }
            .friend-tinh .profile-eyebrow { color: #b97b36; }
            .capsule-inner:has(.friend-tinh) .friend-info h3 { color: #48362f; }
            .friend-tinh .profile-lead { color: #6d5e56; }
            .tinh-season {
                width: fit-content;
                padding: 8px 13px;
                border: 1px solid rgba(185,123,54,0.2);
                border-radius: 999px;
                color: #9e6328;
                font-size: 0.68rem;
                font-weight: 600;
                letter-spacing: 0.06em;
                text-transform: uppercase;
            }
            .tinh-journey {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 12px;
            }
            .tinh-journey > div {
                padding: 18px;
                border-radius: 22px 6px 22px 6px;
                background: rgba(255,255,255,0.6);
                box-shadow: inset 0 0 0 1px rgba(160,115,65,0.1);
                color: #655951;
                font-size: 0.77rem;
                line-height: 1.7;
            }
            .tinh-journey span {
                display: block;
                margin-bottom: 8px;
                color: #b97b36;
                font-size: 0.58rem;
                font-weight: 600;
                letter-spacing: 0.14em;
                text-transform: uppercase;
            }
            .friend-tinh .profile-signoff {
                padding: 17px 21px;
                border-left: 2px solid #d39a4d;
                border-radius: 0 20px 20px 0;
                background: rgba(255,233,190,0.38);
                color: #6e513a;
            }

            /* Ích Hải — an intelligent rivalry, framed like a match card. */
            .capsule-inner:has(.unlocked-friend-card) .friend-hai {
                grid-template-columns: minmax(220px, 0.82fr) minmax(0, 1.18fr);
                gap: clamp(28px, 4vw, 52px);
                padding: clamp(28px, 4vw, 52px);
                border-radius: 34px;
                background: #172333;
                box-shadow: 0 32px 80px rgba(26,34,44,0.28);
            }
            .capsule-inner:has(.friend-hai) .friend-avatar-wrap {
                position: sticky;
                top: 24px;
                align-self: start;
                width: 100%;
                height: auto;
                min-height: 0;
                aspect-ratio: 1;
                overflow: hidden;
                border-radius: 20px;
                box-shadow: 0 18px 38px rgba(0,0,0,0.22);
            }
            .capsule-inner:has(.friend-hai) .friend-avatar-wrap img {
                width: 100%;
                height: 100%;
                object-position: center;
                object-fit: cover;
                filter: saturate(0.82) contrast(1.04);
            }
            .capsule-inner:has(.friend-hai) .friend-info {
                gap: 20px;
                flex: 1 1 auto;
                padding: 0;
                color: #edf2f4;
            }
            .friend-hai .profile-eyebrow { color: #e6b965; }
            .capsule-inner:has(.friend-hai) .friend-info h3 { color: #fff8e9; }
            .friend-hai .profile-lead { color: rgba(237,242,244,0.74); }
            .capsule-inner:has(.friend-hai) .hai-story {
                padding: 22px 0 25px;
            }
            .capsule-inner:has(.friend-hai) .hai-story p {
                margin: 0 0 15px;
            }
            .capsule-inner:has(.friend-hai) .hai-story p:first-child {
                margin-bottom: 22px;
            }
            .capsule-inner:has(.friend-hai) .hai-story p:last-child {
                margin-bottom: 0;
            }
            .hai-rivalry {
                display: grid;
                grid-template-columns: 1fr auto 1fr;
                align-items: center;
                gap: 10px;
                padding: 14px 16px;
                border-top: 1px solid rgba(255,255,255,0.12);
                border-bottom: 1px solid rgba(255,255,255,0.12);
                text-align: center;
            }
            .hai-rivalry strong {
                font-family: 'Lora', Georgia, serif;
                font-size: 1.35rem;
                color: #fff8e9;
            }
            .hai-rivalry span { color: #e6b965; font-size: 0.58rem; letter-spacing: 0.15em; }
            .friend-hai .profile-signoff { color: #f1d79e; }
            .capsule-inner:has(.friend-hai) .hai-letter {
                margin: 0;
                padding: 22px 0 2px 22px;
                border: 0;
                border-left: 2px solid #e4a45b;
                border-radius: 0;
                background: transparent;
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
                color: #ffe9c0;
            }
            .capsule-inner:has(.friend-hai) .hai-letter::before { color: #efb15f; }
            .capsule-inner:has(.friend-hai) .hai-letter-label {
                display: block;
                margin-bottom: 6px;
                color: #ffe1a3;
            }
            .capsule-inner:has(.friend-hai) .hai-letter-body {
                color: #fff4dc;
            }

            /* Hoàng Nam — bold, cinematic, and built around his signature answer. */
            .capsule-inner:has(.unlocked-friend-card) .friend-nam {
                display: block;
                padding: 16px;
                border-radius: 38px;
                background: #282022;
                box-shadow: 0 34px 86px rgba(45,31,32,0.28);
            }
            .nam-hero {
                position: relative;
                min-height: 470px;
                overflow: hidden;
                border-radius: 26px 26px 8px 8px;
            }
            .nam-hero img {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
                object-position: center 42%;
                filter: saturate(0.78) contrast(1.04);
            }
            .nam-hero::after {
                content: '';
                position: absolute;
                inset: 0;
                background: linear-gradient(90deg, rgba(29,20,22,0.14), transparent 45%), linear-gradient(0deg, rgba(29,20,22,0.76), transparent 52%);
            }
            .nam-title {
                position: absolute;
                z-index: 1;
                left: clamp(24px, 5vw, 56px);
                bottom: 30px;
                color: #fff8ed;
            }
            .nam-title p {
                margin: 0 0 8px;
                color: #e9bd73;
                font-size: 0.62rem;
                font-weight: 600;
                letter-spacing: 0.18em;
                text-transform: uppercase;
            }
            .nam-title h3 {
                margin: 0;
                font-family: 'Lora', Georgia, serif;
                font-size: clamp(3.3rem, 7vw, 6rem);
                font-weight: 500;
                line-height: 0.95;
                letter-spacing: -0.06em;
            }
            .nam-body {
                display: grid;
                grid-template-columns: minmax(0, 1.2fr) minmax(240px, 0.8fr);
                gap: clamp(28px, 5vw, 62px);
                padding: clamp(28px, 5vw, 52px);
                border-radius: 0 0 26px 26px;
                background: #f6eee4;
            }
            .capsule-inner:has(.friend-nam) .nam-body {
                grid-template-columns: 1fr;
                gap: 0;
            }
            .nam-story { color: #5f5350; font-size: 0.84rem; line-height: 1.8; }
            .nam-story p + p { margin-top: 16px; }
            .capsule-inner:has(.friend-nam) .nam-story p:nth-of-type(7),
            .capsule-inner:has(.friend-nam) .nam-story p:nth-of-type(8),
            .capsule-inner:has(.friend-nam) .nam-story p:nth-of-type(9),
            .capsule-inner:has(.friend-nam) .nam-story p:nth-of-type(10),
            .capsule-inner:has(.friend-nam) .nam-story p:nth-of-type(11),
            .capsule-inner:has(.friend-nam) .nam-story p:nth-of-type(12),
            .capsule-inner:has(.friend-nam) .nam-story p:nth-of-type(13) {
                padding-left: 16px;
                border-left: 2px solid rgba(123,78,53,0.16);
            }
            .capsule-inner:has(.friend-nam) .nam-story p:nth-of-type(7),
            .capsule-inner:has(.friend-nam) .nam-story p:nth-of-type(8) {
                padding-left: 18px;
                border-left-color: rgba(123,78,53,0.24);
                color: #6d4c45;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.04em;
            }
            .capsule-inner:has(.friend-nam) .nam-story p:nth-of-type(9),
            .capsule-inner:has(.friend-nam) .nam-story p:nth-of-type(10),
            .capsule-inner:has(.friend-nam) .nam-story p:nth-of-type(11),
            .capsule-inner:has(.friend-nam) .nam-story p:nth-of-type(12),
            .capsule-inner:has(.friend-nam) .nam-story p:nth-of-type(13) {
                color: #694d45;
            }
            .nam-motif {
                display: flex;
                flex-direction: column;
                justify-content: center;
                padding-left: 26px;
                border-left: 1px solid rgba(123,78,53,0.18);
            }
            .capsule-inner:has(.friend-nam) .nam-motif {
                display: none;
            }
            .nam-motif strong {
                font-family: 'Lora', Georgia, serif;
                font-size: clamp(2rem, 4vw, 3.3rem);
                font-weight: 500;
                line-height: 1.05;
                color: #7d3c36;
            }
            .nam-motif span { margin-top: 14px; color: #8a7065; font-size: 0.72rem; line-height: 1.65; }
            .nam-message {
                grid-column: 1 / -1;
                margin: 0;
                padding-top: 22px;
                border-top: 1px solid rgba(123,78,53,0.16);
                font-family: 'Lora', Georgia, serif;
                font-size: 1rem;
                font-style: italic;
                line-height: 1.7;
                color: #694d45;
            }

            /* Hoàng Phú — the reserved place, warm as sunrise. */
            .capsule-inner:has(.unlocked-friend-card) .friend-phu {
                grid-template-columns: 1fr;
                gap: 0;
                border-radius: 110px 38px 38px 38px;
                background:
                    radial-gradient(circle at 13% 25%, rgba(255,207,111,0.52), transparent 25%),
                    linear-gradient(145deg, #fff9ed, #f2e9dc);
            }
            .friend-phu .friend-monogram { display: none; }
            .friend-phu .profile-eyebrow { color: #b97b36; }
            .capsule-inner:has(.friend-phu) .friend-info h3 { color: #493832; }
            .friend-phu .profile-lead { color: #685b55; }
            .phu-slot {
                padding: 16px 19px;
                border: 1px dashed rgba(183,120,54,0.32);
                border-radius: 20px;
                color: #8b643e;
                font-size: 0.76rem;
                line-height: 1.65;
            }
            .friend-phu .profile-signoff {
                color: #6e5547;
                padding-top: 18px;
                border-top: 1px solid rgba(139,100,62,0.16);
            }

            /* Anh Thắng — a mentor card with sharper, more editorial energy. */
            .capsule-inner:has(.unlocked-friend-card) .friend-thang {
                grid-template-columns: minmax(260px, 0.68fr) minmax(0, 1.32fr);
                gap: 0;
                padding: 16px;
                border-radius: 36px;
                background:
                    radial-gradient(circle at 14% 16%, rgba(207, 231, 247, 0.78), transparent 30%),
                    linear-gradient(145deg, #fefcf8 0%, #f3ece3 100%);
                box-shadow: 0 34px 88px rgba(78, 62, 55, 0.18);
                align-items: start;
            }
            .capsule-inner:has(.friend-thang) .friend-avatar-wrap {
                width: min(100%, 430px);
                min-height: 470px;
                border-radius: 30px 12px 12px 110px;
                box-shadow: 0 22px 48px rgba(53, 62, 70, 0.16);
                position: relative;
                justify-self: start;
            }
            .capsule-inner:has(.friend-thang) .friend-avatar-wrap img {
                min-height: 470px;
                object-position: center 28%;
                filter: saturate(0.95) contrast(1.04);
            }
            .friend-thang .friend-avatar-wrap::after {
                content: 'Mentor · đồng hành nghề nghiệp';
                position: absolute;
                left: 18px;
                right: 18px;
                bottom: 18px;
                padding: 10px 13px;
                border-radius: 999px;
                background: rgba(255,252,246,0.84);
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
                color: #6f5c4d;
                font-size: 0.62rem;
                letter-spacing: 0.05em;
                text-align: center;
            }
            .capsule-inner:has(.friend-thang) .friend-info {
                gap: 18px;
                padding: 18px 10px 14px 8px;
            }
            .friend-thang .profile-eyebrow { color: #a07239; }
            .capsule-inner:has(.friend-thang) .friend-info h3 { color: #352a25; }
            .thang-aliases {
                width: fit-content;
                padding: 8px 13px;
                border: 1px solid rgba(160,114,57,0.18);
                border-radius: 999px;
                color: #8a6240;
                font-size: 0.68rem;
                font-weight: 600;
                letter-spacing: 0.04em;
                background: rgba(255,255,255,0.52);
            }
            .thang-notes {
                display: grid;
                grid-template-columns: 1.15fr 0.85fr;
                gap: 12px;
            }
            .thang-notes > div {
                padding: 18px;
                border-radius: 22px;
                background: rgba(255,255,255,0.64);
                box-shadow: inset 0 0 0 1px rgba(160,115,65,0.1);
                color: #655951;
                font-size: 0.78rem;
                line-height: 1.72;
            }
            .thang-notes span {
                display: block;
                margin-bottom: 8px;
                color: #a07239;
                font-size: 0.58rem;
                font-weight: 600;
                letter-spacing: 0.14em;
                text-transform: uppercase;
            }
            .friend-thang .profile-signoff {
                padding-top: 18px;
                border-top: 1px solid rgba(125,92,63,0.16);
                color: #5c4941;
            }

            /* Đình Phúc — split editorial, airy and calm. */
            .capsule-inner:has(.unlocked-friend-card) .friend-phuc {
                grid-template-columns: minmax(300px, 0.9fr) minmax(0, 1.1fr);
                gap: clamp(18px, 2.4vw, 28px);
                padding: clamp(18px, 2.3vw, 24px);
                border-radius: 40px;
                background:
                    radial-gradient(circle at 14% 16%, rgba(225, 191, 141, 0.26), transparent 28%),
                    radial-gradient(circle at 88% 12%, rgba(255, 255, 255, 0.58), transparent 18%),
                    linear-gradient(145deg, #fbf4eb 0%, #f4eadf 100%);
                box-shadow: 0 34px 88px rgba(78, 62, 55, 0.14);
                align-items: stretch;
                overflow: hidden;
            }
            .friend-phuc .phuc-portrait {
                position: relative;
                min-width: 0;
            }
            .capsule-inner:has(.friend-phuc) .friend-avatar-wrap {
                width: 100%;
                min-height: 580px;
                border-radius: 30px 18px 18px 112px;
                box-shadow: 0 18px 42px rgba(53, 62, 70, 0.12);
                overflow: hidden;
            }
            .capsule-inner:has(.friend-phuc) .friend-avatar-wrap img {
                min-height: 580px;
                object-position: center 18%;
                filter: saturate(0.92) contrast(1.02);
            }
            .friend-phuc .phuc-copy {
                display: flex;
                flex-direction: column;
                gap: 18px;
                padding: clamp(22px, 2.8vw, 34px);
                border-radius: 30px;
                background: rgba(255,255,255,0.46);
                box-shadow: inset 0 0 0 1px rgba(160,114,57,0.08);
                min-width: 0;
            }
            .friend-phuc .profile-eyebrow { color: #a07239; }
            .friend-phuc .phuc-copy h3 {
                margin: 0;
                font-family: 'Lora', Georgia, serif;
                font-size: clamp(3.1rem, 5.8vw, 5.2rem);
                font-weight: 500;
                line-height: 0.96;
                letter-spacing: -0.06em;
                color: #352a25;
            }
            .phuc-season {
                width: fit-content;
                padding: 8px 13px;
                border: 1px solid rgba(160,114,57,0.16);
                border-radius: 999px;
                color: #8a6240;
                font-size: 0.68rem;
                font-weight: 600;
                letter-spacing: 0.04em;
                background: rgba(255,255,255,0.56);
            }
            .friend-phuc .phuc-story {
                display: grid;
                gap: 14px;
            }
            .friend-phuc .profile-lead {
                margin: 0;
                color: #5f5248;
                font-size: 0.9rem;
                line-height: 1.9;
            }
            .friend-phuc .profile-signoff {
                margin-top: 4px;
                padding: 16px 18px;
                border-left: 2px solid rgba(160,114,57,0.28);
                border-radius: 0 18px 18px 0;
                background: rgba(255,255,255,0.48);
                color: #5c4941;
                font-size: 0.94rem;
            }

            /* Hữu Trí — cool, confident, and more compact. */
            .capsule-inner:has(.unlocked-friend-card) .friend-tri {
                grid-template-columns: minmax(270px, 0.82fr) minmax(0, 1.18fr);
                gap: clamp(18px, 2.4vw, 28px);
                padding: clamp(18px, 2.3vw, 24px);
                border-radius: 40px;
                background:
                    radial-gradient(circle at 16% 16%, rgba(187, 214, 233, 0.3), transparent 28%),
                    radial-gradient(circle at 90% 12%, rgba(255, 255, 255, 0.55), transparent 18%),
                    linear-gradient(145deg, #f7f8fb 0%, #ebeff5 100%);
                box-shadow: 0 34px 88px rgba(78, 62, 55, 0.14);
                align-items: stretch;
                overflow: hidden;
            }
            .friend-tri .tri-portrait {
                position: relative;
                min-width: 0;
            }
            .capsule-inner:has(.friend-tri) .friend-avatar-wrap {
                width: 100%;
                min-height: 540px;
                border-radius: 30px 18px 18px 92px;
                box-shadow: 0 18px 42px rgba(41, 54, 66, 0.12);
                overflow: hidden;
            }
            .capsule-inner:has(.friend-tri) .friend-avatar-wrap img {
                min-height: 540px;
                object-position: center 20%;
                filter: saturate(0.9) contrast(1.04);
            }
            .friend-tri .tri-copy {
                display: flex;
                flex-direction: column;
                gap: 16px;
                padding: clamp(22px, 2.8vw, 34px);
                border-radius: 30px;
                background: rgba(255,255,255,0.54);
                box-shadow: inset 0 0 0 1px rgba(72, 95, 122, 0.08);
                min-width: 0;
            }
            .friend-tri .profile-eyebrow { color: #5c7791; }
            .friend-tri .tri-copy h3 {
                margin: 0;
                font-family: 'Lora', Georgia, serif;
                font-size: clamp(3rem, 5.4vw, 5rem);
                font-weight: 500;
                line-height: 0.96;
                letter-spacing: -0.06em;
                color: #27303a;
            }
            .tri-aliases {
                width: fit-content;
                padding: 8px 13px;
                border: 1px solid rgba(92,119,145,0.16);
                border-radius: 999px;
                color: #577089;
                font-size: 0.68rem;
                font-weight: 600;
                letter-spacing: 0.04em;
                background: rgba(255,255,255,0.58);
            }
            .friend-tri .tri-story {
                display: grid;
                gap: 12px;
            }
            .friend-tri .profile-lead {
                margin: 0;
                color: #4f5862;
                font-size: 0.9rem;
                line-height: 1.9;
            }
            .tri-highlights {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
            }
            .tri-highlights span {
                padding: 8px 12px;
                border-radius: 999px;
                border: 1px solid rgba(92,119,145,0.16);
                background: rgba(255,255,255,0.54);
                color: #577089;
                font-size: 0.64rem;
                font-weight: 600;
                letter-spacing: 0.05em;
            }
            .friend-tri .profile-signoff {
                margin-top: 4px;
                padding: 16px 18px;
                border-left: 2px solid rgba(92,119,145,0.24);
                border-radius: 0 18px 18px 0;
                background: rgba(255,255,255,0.5);
                color: #3f4b57;
                font-size: 0.94rem;
            }

            @media (max-width: 680px) {
                .capsule-inner:has(.unlocked-friend-card) .friend-tinh,
                .capsule-inner:has(.unlocked-friend-card) .friend-hai,
                .capsule-inner:has(.unlocked-friend-card) .friend-thang,
                .capsule-inner:has(.unlocked-friend-card) .friend-phuc,
                .capsule-inner:has(.unlocked-friend-card) .friend-phu {
                    grid-template-columns: 1fr;
                    gap: 26px;
                    border-radius: 28px;
                }
                .capsule-inner:has(.friend-tinh) .friend-avatar-wrap,
                .capsule-inner:has(.friend-tinh) .friend-avatar-wrap img { min-height: 330px; }
                .capsule-inner:has(.friend-hai) .friend-avatar-wrap {
                    position: static;
                    width: 100%;
                    height: auto;
                    min-height: 0;
                    aspect-ratio: 1;
                    border-radius: 22px 22px 6px 6px;
                }
                .capsule-inner:has(.friend-hai) .friend-avatar-wrap img {
                    width: 100%;
                    height: 100%;
                    min-height: 0;
                }
                .capsule-inner:has(.friend-hai) .friend-info { padding: 0; }
                .tinh-journey { grid-template-columns: 1fr; }
                .nam-hero { min-height: 370px; }
                .nam-body { grid-template-columns: 1fr; padding: 26px 20px; }
                .nam-motif { padding: 20px 0 0; border-left: 0; border-top: 1px solid rgba(123,78,53,0.18); }
                .nam-message { grid-column: auto; }
                .capsule-inner:has(.friend-thang) .friend-avatar-wrap,
                .capsule-inner:has(.friend-thang) .friend-avatar-wrap img { min-height: 390px; }
                .capsule-inner:has(.friend-thang) .friend-avatar-wrap {
                    width: 100%;
                    border-radius: 22px 22px 6px 6px;
                }
                .thang-notes { grid-template-columns: 1fr; }
                .capsule-inner:has(.friend-phuc) .friend-avatar-wrap,
                .capsule-inner:has(.friend-phuc) .friend-avatar-wrap img { min-height: 390px; }
                .capsule-inner:has(.friend-phuc) .friend-avatar-wrap {
                    width: 100%;
                    border-radius: 22px 22px 6px 6px;
                }
                .capsule-inner:has(.friend-tri) .friend-avatar-wrap,
                .capsule-inner:has(.friend-tri) .friend-avatar-wrap img { min-height: 390px; }
                .capsule-inner:has(.friend-tri) .friend-avatar-wrap {
                    width: 100%;
                    border-radius: 22px 22px 6px 6px;
                }
                .friend-phuc .phuc-copy,
                .friend-tri .tri-copy { padding: 20px 18px 22px; }
                .friend-phu .friend-monogram { min-height: 330px; }
            }

            @media (prefers-reduced-motion: reduce) {
                .puzzle-board,
                .puzzle-copy::after,
                .puzzle-visual::before,
                .puzzle-visual::after,
                .puzzle-section::after,
                .capsule-section::after,
                .love-notes-section::after,
                .numerology-section::after,
                .friend-marquee-track { animation: none !important; }
                .friend-marquee { overflow-x: auto; mask-image: none; -webkit-mask-image: none; }
            }
            /* ─── Puzzle facts: one framed reveal card ─── */
            .puzzle-facts-list {
                width: min(100%, 540px);
                margin-top: 28px;
                min-height: 0;
            }
            .puzzle-fact-box {
                position: relative;
                width: 100%;
                min-height: 0;
                padding: 18px 22px 20px;
                display: block;
                text-align: left;
                border: 1px solid rgba(143, 119, 98, 0.14);
                border-radius: 22px;
                background: rgba(255, 253, 249, 0.9);
                box-shadow:
                    0 18px 44px rgba(79, 66, 58, 0.09),
                    inset 0 1px 0 rgba(255,255,255,0.94);
                backdrop-filter: blur(14px);
                -webkit-backdrop-filter: blur(14px);
                transform: translateY(6px);
                opacity: 0;
                transition: opacity 0.32s ease, transform 0.32s ease, border-color 0.32s ease, box-shadow 0.32s ease;
            }
            .puzzle-fact-box.active {
                opacity: 1;
                transform: translateY(0);
                border-color: rgba(185, 120, 67, 0.2);
                box-shadow:
                    0 22px 54px rgba(79, 66, 58, 0.12),
                    inset 0 1px 0 rgba(255,255,255,0.98);
            }
            .puzzle-fact-label {
                margin-bottom: 10px;
                font-family: 'Inter', sans-serif;
                font-size: 0.72rem;
                font-weight: 700;
                letter-spacing: 0.18em;
                text-transform: uppercase;
                color: #c47d43;
            }
            .puzzle-fact-box p {
                margin: 0;
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
                font-size: 0.92rem;
                line-height: 1.76;
                color: #5f5753;
            }
            .puzzle-complete-banner {
                width: min(100%, 540px);
                margin-top: 6px;
            }
            .puzzle-complete-banner.show {
                margin-top: 8px;
            }

            /* Keep the heading anchored while the fact card changes height. */
            @media (min-width: 961px) {
                .puzzle-layout { align-items: start; }
                .puzzle-copy {
                    align-self: start;
                    padding-top: 58px;
                }
            }

            @media (max-width: 768px) {
                .hero-title,
                .section-title,
                .puzzle-section .section-title,
                .capsule-section .section-title,
                .love-notes-copy .section-title,
                .numerology-copy .section-title,
                .friend-marquee-title,
                .nam-title,
                .quote-wordmark {
                    max-width: 100%;
                    white-space: normal;
                    overflow-wrap: anywhere;
                    letter-spacing: 0;
                }

                .hero-title {
                    width: min(100%, 350px);
                    max-width: 100%;
                    line-height: 1.04;
                }

                .puzzle-section .section-title,
                .capsule-section .section-title,
                .love-notes-copy .section-title,
                .numerology-copy .section-title {
                    font-size: clamp(2.8rem, 14vw, 4.4rem);
                    line-height: 1;
                }
            }
        </style>
        @include('partials.google-analytics')
    </head>
        <body>
        <main class="page">
            <section class="hero-section">
                <div class="hero-media">
                    <video autoplay loop muted playsinline preload="auto" class="hero-video-bg">
                        <source src="{{ secure_asset('tfunnie_hero_clip_0103_0125.mp4') }}" type="video/mp4">
                    </video>
                    <div class="video-overlay"></div>
                </div>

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

                <div class="hero-content">
                    <div class="hero-wordmark">
                        <p class="hero-kicker">Welcome to</p>
                        <h1 class="hero-title">
                            <span class="hero-title-line">TFUNNIE</span>
                            <span class="hero-title-line">World</span>
                        </h1>
                    </div>
                </div>
            </section>

            <!-- Childhood Memory Puzzle Section -->
            <section class="content-section puzzle-section reveal-on-scroll">
                <div class="puzzle-layout">
                    <div class="puzzle-copy">
                        <div class="puzzle-header">
                            <p class="puzzle-kicker">Things You Wouldn’t Guess</p>
                            <h2 class="section-title">About Me</h2>
                        </div>
                        <div class="puzzle-container">
                            <p class="puzzle-intro">Click a piece to reveal a fact.</p>
                        </div>
                    </div>

                    <div class="puzzle-visual">
                        <div class="puzzle-stage">
                            <div class="puzzle-board">
                                <div class="puzzle-piece" data-index="0" style="background-position: 0% 0%;" onclick="clickPiece(this)"><div class="piece-overlay">?</div></div>
                                <div class="puzzle-piece" data-index="1" style="background-position: 50% 0%;" onclick="clickPiece(this)"><div class="piece-overlay">?</div></div>
                                <div class="puzzle-piece" data-index="2" style="background-position: 100% 0%;" onclick="clickPiece(this)"><div class="piece-overlay">?</div></div>
                                <div class="puzzle-piece" data-index="3" style="background-position: 0% 50%;" onclick="clickPiece(this)"><div class="piece-overlay">?</div></div>
                                <div class="puzzle-piece" data-index="4" style="background-position: 50% 50%;" onclick="clickPiece(this)"><div class="piece-overlay">?</div></div>
                                <div class="puzzle-piece" data-index="5" style="background-position: 100% 50%;" onclick="clickPiece(this)"><div class="piece-overlay">?</div></div>
                                <div class="puzzle-piece" data-index="6" style="background-position: 0% 100%;" onclick="clickPiece(this)"><div class="piece-overlay">?</div></div>
                                <div class="puzzle-piece" data-index="7" style="background-position: 50% 100%;" onclick="clickPiece(this)"><div class="piece-overlay">?</div></div>
                                <div class="puzzle-piece" data-index="8" style="background-position: 100% 100%;" onclick="clickPiece(this)"><div class="piece-overlay">?</div></div>
                            </div>

                            <div id="puzzle-facts-list" class="puzzle-facts-list" aria-live="polite"></div>

                            <div id="puzzle-complete-banner" class="puzzle-complete-banner">
                                <h3>All Facts Unlocked!</h3>
                                <p>(nhớ giữ bí mật nhaaaa)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Name Surprise Section -->
            <section class="content-section capsule-section reveal-on-scroll">
                <div class="capsule-inner">
                    <div class="capsule-copy">
                        <p class="capsule-kicker">{{ $content['section_kicker'] ?? 'Name check' }}</p>
                        <h2 class="section-title">{{ $content['section_title'] ?? 'Do We Know Each Other?' }}</h2>
                        <p class="capsule-intro">{{ $content['section_intro'] ?? 'Search your name and see a little surprise...' }}</p>
                    </div>

                    <div class="capsule-container">
                        <div class="capsule-input-row">
                            <input type="text" id="capsule-input" placeholder="Type your name..." autocomplete="off">
                            <button id="capsule-btn" onclick="unlockCapsule()">Open letter</button>
                        </div>
                    </div>
                </div>
                <div class="capsule-results">
                    <div id="capsule-feedback" aria-live="polite"></div>
                </div>
            </section>

            <!-- Homie Love Notes Section -->
            <section class="content-section love-notes-section reveal-on-scroll">
                <div class="love-notes-layout">
                    <div class="love-notes-copy">
                        <p class="section-label">From my favorite people</p>
                        <h2 class="section-title">Homie<br>Love Notes</h2>
                        <p class="section-subtitle">A few words from the people who know my heart best.</p>
                    </div>

                    <div class="notes-grid">
                        <div class="note-card reveal-on-scroll">
                            <div class="note-header">
                                <span class="note-author">anonymous</span>
                                <span class="note-years">13 years together</span>
                            </div>
                            <p class="note-content">"Overthink a lot n quite sensitive, but... you warm my heart n light my life. U treat me like this friendship is the last thing that u'd hold on to if this sheech world were ending. luv ya mah homie"</p>
                            <div class="note-clue-content">Clue: This person owns a black cat and always orders iced peach tea with 0% sugar.</div>
                        </div>

                        <div class="note-card reveal-on-scroll delay-100">
                            <div class="note-header">
                                <span class="note-author">anonymous</span>
                                <span class="note-years">10 years together</span>
                            </div>
                            <p class="note-content">"The most amazing thing about Hà, is her passionate heart. She's incredibly kind and generous to everyone around her. Hà is someone who always stays calm and strong no matter what she's facing... she's the heart of our group."</p>
                            <div class="note-clue-content">Clue: We once got lost in Da Nang for 3 hours looking for a banh mi shop.</div>
                        </div>

                        <div class="note-card reveal-on-scroll delay-200">
                            <div class="note-header">
                                <span class="note-author">anonymous</span>
                                <span class="note-years">10 years together</span>
                            </div>
                            <p class="note-content">"This friend is super sweet to talk to... Super friendly and kind hearted. I keep all the little things she does close to heart. She's the one making me realize there's still so much to try out in life. Mad respect."</p>
                            <div class="note-clue-content">Clue: She is the only person who can match my level of overthinking.</div>
                        </div>

                        <div class="note-card reveal-on-scroll delay-300">
                            <div class="note-header">
                                <span class="note-author">anonymous</span>
                                <span class="note-years">18 years together</span>
                            </div>
                            <p class="note-content">"Ur perfect as you are."</p>
                            <div class="note-clue-content">Clue: The one who knows my kindergarten secrets. Literally witnessed my muddy playground era.</div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Replace each placeholder below with a real friend portrait when available. -->
            <section class="friend-marquee-section reveal-on-scroll" aria-labelledby="friend-marquee-title">
                <div class="friend-marquee-heading">
                    <p class="friend-marquee-kicker">The people in my little universe</p>
                    <h2 class="friend-marquee-title" id="friend-marquee-title">My little constellation</h2>
                </div>

                <div class="friend-marquee" aria-label="Friend photos moving from right to left">
                    <div class="friend-marquee-track">
                        <div class="friend-marquee-group">
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/thanh_tinh.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/ich_hai.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/hoang_nam.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/01.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/02.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/03.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/04.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/05.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/06.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/07.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/child_photo.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/09.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/10.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/13.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/16.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/17.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/18.jpg" alt="Friend photo" style="object-position: center 20%;"></div></div>
                        </div>
                        <div class="friend-marquee-group" aria-hidden="true">
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/thanh_tinh.jpg" alt=""></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/ich_hai.jpg" alt=""></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/hoang_nam.jpg" alt=""></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/01.jpg" alt=""></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/02.jpg" alt=""></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/03.jpg" alt=""></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/04.jpg" alt=""></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/05.jpg" alt=""></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/06.jpg" alt=""></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/07.jpg" alt=""></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/child_photo.jpg" alt=""></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/09.jpg" alt=""></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/10.jpg" alt=""></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/13.jpg" alt=""></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/16.jpg" alt=""></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/17.jpg" alt=""></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/18.jpg" alt="" style="object-position: center 20%;"></div></div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Numerology -->
            <section class="content-section numerology-section reveal-on-scroll">
                <div class="numerology-layout">
                    <div class="numerology-copy">
                        <p class="section-label">Numerology Lookup</p>
                        <h2 class="section-title">Life Path<br>Numbers</h2>
                        <p class="section-subtitle">Enter your full name and birth date to quickly read your Life Path, name number, personal year, core profile, and peaks.</p>
                    </div>

                    <div class="numerology-panel">
                        <div class="numerology-container">
                            <div class="numerology-inputs">
                                <div class="numerology-field"><label for="num-name">FULL NAME</label><input type="text" id="num-name" placeholder="Type ur full name..." autocomplete="off"></div>
                                <div class="numerology-field"><label for="num-dob">DATE OF BIRTH</label><input type="date" id="num-dob"></div>
                            </div>
                            <button class="numerology-btn" onclick="calculateNumerology()">Look up now</button>
                        </div>
                    </div>
                </div>

                <!-- Results: full-width below the layout -->
                <div class="num-report" id="numerology-report">
                    <div class="num-grid">
                        <div class="num-card"><h5>Con Số Chủ Đạo</h5><div class="num-value" id="ruling-num-val">-</div><p id="ruling-num-desc">Chỉ số nền tảng được tính từ ngày tháng năm sinh dương lịch.</p></div>
                        <div class="num-card"><h5>Số Biểu Đạt</h5><div class="num-value" id="destiny-num-val">-</div><p id="destiny-num-desc">Chỉ số từ họ tên đầy đủ, thể hiện thế mạnh và năng lực biểu đạt ra bên ngoài.</p></div>
                        <div class="num-card"><h5 id="year-label">Năm Cá Nhân</h5><div class="num-value" id="year-num-val">-</div><p id="year-num-desc">Tiêu điểm chính và bài học tương ứng của năm hiện tại.</p></div>
                    </div>
                    <div class="numerology-reading" id="numerology-reading"></div>
                    <div class="birth-chart-card" id="birth-chart-card"></div>
                    <div class="pinnacles-container">
                        <h5>Bản đồ đỉnh cao cuộc đời</h5>
                        <div class="pinnacles-grid">
                            <div class="pinnacle-item"><div class="pinnacle-age" id="pin-age-1">Đỉnh 1 (Tuổi -)</div><div class="pinnacle-num" id="pin-val-1">-</div></div>
                            <div class="pinnacle-item"><div class="pinnacle-age" id="pin-age-2">Đỉnh 2 (Tuổi -)</div><div class="pinnacle-num" id="pin-val-2">-</div></div>
                            <div class="pinnacle-item"><div class="pinnacle-age" id="pin-age-3">Đỉnh 3 (Tuổi -)</div><div class="pinnacle-num" id="pin-val-3">-</div></div>
                            <div class="pinnacle-item"><div class="pinnacle-age" id="pin-age-4">Đỉnh 4 (Tuổi -)</div><div class="pinnacle-num" id="pin-val-4">-</div></div>
                        </div>
                    </div>
                    <div class="pinnacles-explainer" id="pinnacles-explainer">
                        <h5>Chi tiết từng đỉnh cao</h5>
                        <p class="pinnacles-explainer-intro">Mỗi đỉnh cao là một chặng đường phát triển. Dưới đây là phần diễn giải tính chất của từng đỉnh Kim tự tháp dựa trên nội dung trong sách.</p>
                        <div class="pinnacles-detail-grid" id="pinnacles-detail-grid">
                            <article class="pinnacle-detail-card" id="pinnacle-detail-1"></article>
                            <article class="pinnacle-detail-card" id="pinnacle-detail-2"></article>
                            <article class="pinnacle-detail-card" id="pinnacle-detail-3"></article>
                            <article class="pinnacle-detail-card" id="pinnacle-detail-4"></article>
                        </div>
                    </div>
                    <div class="numerology-note" id="numerology-note">
                        <strong>Lưu ý</strong>
                        Làm cái này hơi khó với Hà, nên Hà vẫn đang cố gắng tối ưu (khi rảnh), nên nếu Hà chưa rảnh, mnguoi cứ inbox, Hà sẽ giải đáp những con số của mọi người nhíeee, cheerssssss
                        <span>Nguồn tham khảo: Thay đổi cuộc sống với Nhân số học - Lê Đỗ Quỳnh Hương.</span>
                    </div>
                </div>
            </section>

            <!-- Poetic Quote -->
            <section class="poetic-quote reveal-on-scroll">
                <blockquote>Please uplift people around you. Make them seen. Make them heard. Include them. Love them. Just do it. Later, people die.</blockquote>
            </section>

            <div class="wordmark">TFUNNIE</div>

            <footer class="footer-raw-bottom">
                <div class="footer-left-raw"><span>© 2026 KhanhHa</span><span>•</span><span>Based in Da Nang, Vietnam</span></div>
                <div class="footer-right-raw"><a href="/about">About</a><a href="#" onclick="showFamilyComingSoon(event)">Family</a></div>
            </footer>
        </main>
        <script>
            // Childhood Puzzle Game Logic
            const puzzleFacts = [
                "Lúc mới sinh mẹ tính đặt tên mình là Hạ chứ không phải Hà, nhưng mà ba mình tên là Đại ^^",
                "Mình từng suýt 'chuyển kiếp' ở công viên nước Suối Tiên vì bị kẹt trong một ống trượt tối và rất nhỏ. Sự sống sót của mình là kỳ tích đối với các cô chú nhân viên ở đó luôn 🫣",
                "Lúc bé xíu mình từng bị một con khỉ bế lên rồi bỏ chạy. Có cái chú đó chú phải làm phép và nói tiếng gì ấy thì nó mới chịu thả mình xuống 🥲😳🐒",
                "Hồi nhỏ mình đi mẫu giáo và bị trả về vì khóc quá to ☺️ mẹ phải năn nỉ cô giáo nhận lại 🙂, và giờ mình gọi cô ấy là mẹ luôn, mẹ Nga 💕",
                "Website này tự tay mình edit, design và build hehehe",
                "Năm 23 tuổi, mỗi tháng mình bán hơn 200 đơn sticker online cho học sinh cấp 1 và cấp 2.",
                "Năm 13 tuổi, mình từng khởi nghiệp bằng cách vay tiền mua đồ online rồi bán lại giá gấp đôi. Kết quả là phá sản, và nhà mình phải đứng ra giải quyết =))))",
                "Công việc hiện tại của mình liên quan đến đúng hai ngành mà trước đây mình từng CƯƠNG QUYẾT, CHIẾN ĐẤU, CAM KẾT sẽ không bao giờ đụng đến 🙂‍↔️🙂‍↔️🙂‍↔️",
                "Lớp 4 mình từng bị 'quýnh lộn nhầm' vì một bạn không hề quen nhận kèo 'quýnh lộn giùm' nhưng quýnh nhầm người ☺️ . Sau này tụi mình còn học chung lớp cấp 3 và là hàng xóm của nhau 🌝"
            ];

            let solvedPieces = 0;
            const totalPieces = 9;

            function clickPiece(piece) {
                if (piece.classList.contains('solved')) return;
                const index = parseInt(piece.getAttribute('data-index'));
                piece.classList.add('solved');
                solvedPieces++;
                const factsList = document.getElementById('puzzle-facts-list');
                if (factsList) {
                    factsList.innerHTML = `
                        <article class="puzzle-fact-box">
                        <div class="puzzle-fact-label">Fact ${String(index + 1).padStart(2, '0')}</div>
                        <p>${puzzleFacts[index]}</p>
                        </article>
                    `;
                    const factCard = factsList.firstElementChild;
                    requestAnimationFrame(() => factCard.classList.add('active'));
                }
                if (solvedPieces === totalPieces) {
                    document.querySelector('.puzzle-board').classList.add('solved');
                    document.getElementById('puzzle-complete-banner').classList.add('show');
                }
            }

            // Vibe / Mood Selector Logic
            function setVibe(vibe, btn) {
                document.body.className = '';
                if (vibe !== 'cozy') document.body.classList.add('vibe-' + vibe);
                document.querySelectorAll('.vibe-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
            }

            // Homie Clue Decoders
            function toggleClue(btn) {
                const content = btn.nextElementSibling;
                const isActive = content.classList.contains('active');
                document.querySelectorAll('.note-clue-content').forEach(c => c.classList.remove('active'));
                if (!isActive) content.classList.add('active');
            }

            function normalizeLookup(value) {
                return String(value || '')
                    .toLowerCase()
                    .normalize('NFD')
                    .replace(/[\u0300-\u036f]/g, '')
                    .replace(/\s+/g, ' ')
                    .trim();
            }

            function compactLookup(value) {
                return normalizeLookup(value).replace(/\s+/g, '');
            }

            function matchesAnyAlias(query, aliases) {
                const normalizedQuery = normalizeLookup(query);
                const compactQuery = compactLookup(query);
                if (!normalizedQuery) return false;

                return aliases.some((alias) => {
                    const normalizedAlias = normalizeLookup(alias);
                    const compactAlias = compactLookup(alias);
                    if (normalizedAlias === normalizedQuery || compactAlias === compactQuery) return true;
                    const aliasWords = ` ${normalizedAlias} `;
                    const queryWords = ` ${normalizedQuery} `;
                    return aliasWords.includes(queryWords) || queryWords.includes(aliasWords);
                });
            }

            const LETTER_DATA = @json($content['letters'] ?? []);

            function escapeLetterHtml(value) {
                const div = document.createElement('div');
                div.textContent = value || '';
                return div.innerHTML;
            }

            function renderLetterBody(value) {
                return String(value || '')
                    .split(/\n\s*\n/)
                    .map((paragraph) => paragraph.trim())
                    .filter(Boolean)
                    .map((paragraph) => `<p>${escapeLetterHtml(paragraph)}</p>`)
                    .join('');
            }

            function renderLetterCard(person) {
                const accent = [@json($content['letter_accent'] ?? '#ecdcc2'), '#fff2df'];
                const base = '#fffaf4';
                const letter = document.createElement('article');
                letter.className = 'letter-shell';
                letter.dataset.gender = person.gender;
                letter.style.setProperty('--letter-accent', accent[0]);
                letter.style.setProperty('--letter-base', base);
                letter.innerHTML = `
                    <div class="letter-envelope">
                        <div class="letter-flap"></div>
                        <div class="letter-paper">
                            <div class="letter-content-block">
                                <div class="letter-meta">
                                    <strong>Matched letter</strong>
                                    <span>${person.gender === 'female' ? 'Light tone' : 'Soft tone'}</span>
                                </div>
                                <div class="letter-body">${renderLetterBody(person.body)}</div>
                            </div>
                        </div>
                    </div>
                `;
                requestAnimationFrame(() => {
                    letter.classList.add('is-flap-open');
                    setTimeout(() => letter.classList.add('is-open'), 260);
                });
                return letter;
            }

            function unlockCapsule() {
                const input = document.getElementById('capsule-input');
                const feedback = document.getElementById('capsule-feedback');
                const key = normalizeLookup(input.value);
                feedback.innerHTML = '';
                if (!key) {
                    feedback.innerHTML = '<div class="letter-empty">Type a name, full name, or nickname to open the letter.</div>';
                    return;
                }
                const found = LETTER_DATA.find((person) => matchesAnyAlias(key, person.aliases));
                if (!found) {
                    feedback.innerHTML = '<div class="letter-empty">No match yet. Try another nickname or full name.</div>';
                    return;
                }
                feedback.appendChild(renderLetterCard(found));
                input.value = '';
            }

            // Numerology Calculator Logic
            // Knowledge source: "Thay doi cuoc song voi Nhan so hoc" - Le Do Quynh Huong.
            const NUMEROLOGY_KNOWLEDGE = {
                core: {
                    2: { title: "Con Số Chủ Đạo 2", essence: "Số 2 là nhóm nhạy cảm, trực giác tốt, tận tụy và giàu tinh thần hỗ trợ. Họ thường phát huy tốt khi được cộng tác với người hoặc tổ chức biết trân trọng sự bền bỉ, tinh tế và lòng trung thành của họ.", strengths: ["trực giác", "tận tụy", "hòa giải"], lesson: "Khuynh hướng cần khắc phục của số 2 là dễ bất an khi bị ép nhịp quá nhanh, hoặc dựa quá nhiều vào lý trí mà bỏ qua trực giác.", action: "Hãy phát triển lòng tự tin, kiểm soát cảm xúc và chọn môi trường biết tôn trọng nhịp độ tự nhiên của bạn.", report: { archetype: "NGƯỜI HỖ TRỢ", highlights: ["Nhạy cảm, đáng tin cậy, giàu lòng trắc ẩn và ít bị cái tôi chi phối.", "Có khả năng hòa giải, làm việc nhóm và hỗ trợ người lãnh đạo hoặc tập thể.", "Có tố chất nghệ thuật, đặc biệt khi cảm xúc được dẫn dắt bằng trực giác."], development: ["Rèn sự tự tin thay vì chỉ đứng sau hỗ trợ người khác.", "Học cách kiểm soát cảm xúc và dùng trực giác như một năng lực thật.", "Phát triển thêm trí nhớ, suy luận và khả năng biểu đạt để củng cố lòng tự trọng."], career: "Phù hợp với vai trò trợ lý, giáo dục, thiện nguyện, ngoại giao, hoạt động xã hội, thư ký hoặc các nhóm nghệ thuật.", summary: "Số 2 là người hỗ trợ tinh tế, đáng tin và có trực giác tốt. Khi biết trân trọng năng lực của mình, họ đem lại sự hòa hợp rất lớn cho tập thể." } },
                    3: { title: "Con Số Chủ Đạo 3", essence: "Số 3 nhấn mạnh tư duy, trí nhớ, phân tích và khả năng lên kế hoạch. Họ thường nhanh trí, hài hước, hoạt bát và dễ tạo sức hút trong giao tiếp.", strengths: ["tư duy", "hài hước", "lên kế hoạch"], lesson: "Khuynh hướng cần khắc phục của số 3 là dễ phê bình, thiếu kiên nhẫn hoặc trở nên trịch thượng với người không theo kịp tốc độ suy nghĩ của mình.", action: "Hãy phát triển khả năng cảm nhận cảm xúc, hạn chế chỉ trích và dùng trí tuệ để nâng đỡ thay vì gây áp lực.", report: { archetype: "NGƯỜI TƯ DUY", purpose: ["Người Số 3 có mục đích sống gắn với năng lực tư duy. Việc hiểu cuộc sống, phát triển cá tính và đóng góp cho đời thường đi qua trí nhớ, phân tích, suy luận, lên kế hoạch và khả năng nhìn vấn đề bằng đầu óc linh hoạt.", "Những đóng góp nổi bật của nhóm này thường không nằm ở sức mạnh thể chất hay cảm xúc thuần túy, mà ở cách họ dùng trí não để tổ chức ý tưởng, đánh giá tình huống và tìm ra hướng xử lý."], optimal: ["Khi người Số 3 thật sự tập trung, tốc độ suy nghĩ của họ có thể rất nhanh. Sự nhanh nhạy này cũng dễ biểu hiện thành khiếu hài hước, khiến họ trở thành người đồng hành thông minh, sinh động và có sức hút.", "Họ thường biểu đạt bản thân thuận lợi qua kênh tư duy hơn là qua cảm xúc hoặc hành động cụ thể. Vì vậy, môi trường tốt nhất là nơi họ được suy nghĩ, nói, viết, phân tích và dùng trí tuệ một cách tích cực."], highlights: ["Đầu óc nhanh nhạy, giỏi suy nghĩ, đánh giá, ghi nhớ và lên kế hoạch.", "Có óc hài hước thông minh, dễ nổi bật trong công việc, các buổi gặp gỡ và môi trường xã hội.", "Có thể rất thu hút bên ngoài, nhưng với người thân lâu dài lại dễ trở nên phê bình hoặc khó tính nếu không tự quan sát.", "Thường thích giúp người khác khi người đó có khả năng tư duy tương đồng và sẵn sàng hợp tác."], challenges: ["Khi sống kém tích cực, người Số 3 dễ tạo cảm giác trịch thượng, gia trưởng hoặc thích chỉ đạo.", "Vì suy nghĩ nhanh, họ có thể thiếu kiên nhẫn với người chậm hơn và dễ phê bình khả năng tư duy của người khác.", "Nếu thói quen xét nét đi vào gia đình hoặc quan hệ thân mật, người thân có thể thấy mệt mỏi, bị áp lực hoặc tổn thương."], development: ["Người Số 3 cần học cách cảm nhận cảm xúc của người khác, nhất là trong các mối quan hệ thân thiết.", "Khi hiểu rằng trải nghiệm nào cũng đem lại bài học, họ sẽ bớt phán xét và phát triển bản thân tốt hơn.", "Họ nên hạn chế phê bình, thay vào đó dùng sự kiên cường và trí tuệ để đem lại năng lượng tươi mới.", "Số 3 cũng hưởng lợi khi mở rộng cách biểu đạt: vận dụng trực giác nhiều hơn, sống thực tế hơn và đem sự tích cực về cả đời sống tại nhà."], career: "Phù hợp với những công việc liên quan đến trí não như khoa học, kế toán, quản trị kinh doanh, lập trình, phân tích hệ thống, nghiên cứu. Ngoài ra, họ cũng có thể có năng khiếu trong viết lách, diễn xuất hoặc phê bình nghệ thuật.", summary: "Số 3 có đầu óc nhanh nhạy, giỏi đánh giá, suy nghĩ và lên kế hoạch. Họ có óc hài hước thông minh, nhưng cần kiểm soát mặt phê bình và thiếu kiên nhẫn để các mối quan hệ không bị tổn thương." } },
                    4: { title: "Con Số Chủ Đạo 4", essence: "Số 4 thuộc nhóm thực tế, thực hành, thích nguyên tắc và có khả năng tổ chức. Họ thường tiến lên bằng sự bền bỉ, chính xác và tinh thần bắt tay vào việc.", strengths: ["thực tế", "nguyên tắc", "khéo tay"], lesson: "Khuynh hướng cần khắc phục của số 4 là dễ chìm trong công việc, lệch về vật chất hoặc mất cân bằng giữa trách nhiệm và đời sống gia đình.", action: "Hãy học thư giãn, phát triển trí não và trực giác để cân bằng phần thực tế với phần tinh thần.", report: { archetype: "NGƯỜI THỰC HÀNH", highlights: ["Thực tế, chuộng chuẩn mực, đáng tin và thích làm hơn là nói.", "Phù hợp với việc cần kỹ năng, tổ chức, độ chính xác và sự kiên nhẫn.", "Có thể rất khéo tay, yêu vận động hoặc có năng lực trong các lĩnh vực vật chất cụ thể."], development: ["Đừng để công việc và vật chất lấn át đời sống cân bằng.", "Cần học thư giãn, thiền định hoặc những hoạt động giúp mở rộng trực giác.", "Giữ tính chính trực cao, đặc biệt khi làm việc với tài chính hoặc lợi ích vật chất."], career: "Phù hợp với kỹ thuật, thủ công, quản lý, kinh tế, y khoa, vật lý trị liệu, thể thao, làm vườn, mỹ thuật ứng dụng hoặc các lĩnh vực cần tay nghề.", summary: "Số 4 là người thực tế, chuẩn mực và bền bỉ. Khi biết cân bằng, họ xây được nền móng rất chắc cho đời sống." } },
                    5: { title: "Con Số Chủ Đạo 5", essence: "Số 5 cần tự do biểu đạt, đặc biệt ở tầng cảm xúc. Họ nhạy cảm, có trực giác tốt, giàu yêu thương và thường không hợp với môi trường quá gò bó.", strengths: ["tự do", "cảm xúc", "diễn đạt"], lesson: "Khuynh hướng cần khắc phục của số 5 là dễ thấy bị trói buộc, khó chịu với kỷ luật cứng và có thể mắc lỗi khi không chú ý chi tiết.", action: "Hãy tìm tự do trong biểu đạt sáng tạo, đồng thời rèn sự tập trung để tự do không biến thành phản ứng bốc đồng.", report: { archetype: "NGƯỜI TỰ DO", highlights: ["Có nhu cầu mạnh về tự do, biểu đạt cảm xúc và trải nghiệm.", "Trực giác tốt, cảm xúc sâu và có lòng trắc ẩn.", "Có thể có năng khiếu diễn xuất, nói, viết, âm nhạc hoặc các hình thức biểu đạt chuyên nghiệp."], development: ["Nhận ra tự do quan trọng nhất là tự do biểu đạt, không nhất thiết là thoát khỏi mọi ràng buộc bên ngoài.", "Rèn sự chú ý vào chi tiết và trách nhiệm trong công việc.", "Dùng nghệ thuật, thủ công, âm nhạc hoặc viết lách để giữ cân bằng cảm xúc."], career: "Phù hợp với các công việc linh hoạt, không gò bó giờ giấc quá cứng, đặc biệt trong truyền thông, biểu diễn, nghệ thuật, bán hàng hoặc những vai trò cần giao tiếp.", summary: "Số 5 yêu tự do và cần được biểu đạt. Khi biết kiểm soát cảm xúc, họ có thể lan tỏa tình yêu thương và sức sống rất mạnh." } },
                    6: { title: "Con Số Chủ Đạo 6", essence: "Số 6 có tiềm năng sáng tạo mạnh, giàu tình thương và hướng về gia đình. Khi tích cực, họ sáng tạo, đáng tin và thích chăm sóc; khi tiêu cực, họ dễ lo lắng hoặc than trách.", strengths: ["sáng tạo", "gia đình", "trách nhiệm"], lesson: "Khuynh hướng cần khắc phục của số 6 là lo lắng triền miên, bất an, đổ lỗi hoặc để cảm xúc tiêu cực làm hao năng lượng.", action: "Hãy chọn thái độ tích cực, nuôi dưỡng sáng tạo và giữ sự bình yên trong gia đình lẫn nội tâm.", report: { archetype: "NGƯỜI SÁNG TẠO", highlights: ["Có khả năng sáng tạo, thích quan tâm, chăm sóc và hướng về mái ấm.", "Rất ghét bất công, giàu lòng trắc ẩn và có nhu cầu tạo sự bình yên.", "Khi tích cực, họ có thể tỏa sáng trong nhiều lĩnh vực cần lòng tin và trách nhiệm."], development: ["Chuyển lo lắng thành hành động sáng tạo cụ thể.", "Tránh than vãn, đổ lỗi hoặc để sự bất an chi phối các mối quan hệ.", "Cân bằng giữa chăm sóc gia đình và phát triển năng lực riêng."], career: "Phù hợp với những công việc cần sáng tạo, trách nhiệm, niềm tin, chăm sóc con người, giáo dục, nghệ thuật, thiết kế hoặc các vai trò gắn với gia đình/cộng đồng.", summary: "Số 6 mang năng lượng sáng tạo và yêu thương. Khi giữ thái độ tích cực, họ tạo được sự ấm áp và giá trị bền vững cho người xung quanh." } },
                    7: { title: "Con Số Chủ Đạo 7", essence: "Số 7 học qua trải nghiệm trực tiếp, thử thách và những bài học thực tế. Họ có nghị lực, nhu cầu tự tìm hiểu, và thường trưởng thành sâu sắc sau các mất mát hoặc hy sinh.", strengths: ["trải nghiệm", "nghị lực", "triết lý"], lesson: "Khuynh hướng cần khắc phục của số 7 là nổi loạn, khó nghe lời khuyên, dễ chọn sai người hoặc phải học chậm vì muốn tự trải nghiệm mọi thứ.", action: "Hãy rút bài học từ trải nghiệm, phát triển kỷ luật bản thân và dùng hiểu biết của mình để hướng dẫn người khác.", report: { archetype: "NGƯỜI TRẢI NGHIỆM", highlights: ["Có khả năng học hỏi qua trải nghiệm cá nhân hơn là qua lý thuyết suông.", "Năng động, có nghị lực và thường được đời dạy bằng các bài học rõ ràng.", "Khi trưởng thành, có thể trở thành người truyền đạt kinh nghiệm, triết lý sống hoặc hướng dẫn thực tế."], development: ["Đón nhận lời khuyên phù hợp thay vì chỉ học bằng va vấp.", "Cẩn trọng trong việc nhìn người và chọn môi trường.", "Biến mất mát hoặc thử thách thành sự khôn ngoan, không thành cay đắng."], career: "Phù hợp với ngành luật, giảng dạy, trị liệu tự nhiên, yoga, hướng dẫn phát triển cá nhân, các lĩnh vực cần kinh nghiệm thực tế và khả năng truyền đạt.", summary: "Số 7 là người học bằng trải nghiệm. Khi đi qua thử thách với ý thức, họ có thể trở thành người hướng dẫn rất có chiều sâu." } },
                    8: { title: "Con Số Chủ Đạo 8", essence: "Số 8 coi trọng sự độc lập, tự tin và khả năng gánh vác. Họ thường đáng tin, có tố chất quản lý, nhưng không phải lúc nào cũng dễ biểu đạt cảm xúc.", strengths: ["độc lập", "quản lý", "đáng tin"], lesson: "Khuynh hướng cần khắc phục của số 8 là che giấu cảm xúc, hiểu lầm sự tách biệt là độc lập, hoặc khó giao tiếp với người thân.", action: "Hãy học biểu đạt cảm xúc, phát triển trí tuệ và dùng sự độc lập như nền tảng để đóng góp.", report: { archetype: "NGƯỜI ĐỘC LẬP", highlights: ["Độc lập, tự tin, đáng tin và có thể là chỗ dựa cho người khác.", "Có khả năng gánh vác vai trò quản lý hoặc trách nhiệm lớn.", "Có lòng trắc ẩn và sự cảm thông, dù đôi khi không biểu hiện ra ngoài rõ ràng."], development: ["Rèn khả năng bày tỏ cảm xúc để các mối quan hệ bớt xa cách.", "Đừng xây tường cách ly quanh mình rồi gọi đó là độc lập.", "Phát triển trí tuệ và sự khôn ngoan để sức mạnh cá nhân được dùng đúng hướng."], career: "Phù hợp với lãnh đạo, quản lý, điều hành, kinh doanh, các vai trò cần trách nhiệm, tính độc lập và sự đáng tin.", summary: "Số 8 có sức mạnh độc lập và năng lực gánh vác. Khi học được cách biểu đạt cảm xúc, họ trở nên vừa vững vừa gần." } },
                    9: { title: "Con Số Chủ Đạo 9", essence: "Số 9 đặt yếu tố con người lên hàng đầu, có trách nhiệm, lý tưởng và khuynh hướng phục vụ cộng đồng. Họ thường mang tham vọng, hoài bão và mong muốn nâng cao đời sống người khác.", strengths: ["trách nhiệm", "lý tưởng", "nhân văn"], lesson: "Khuynh hướng cần khắc phục của số 9 là lý tưởng hóa, thiếu kiên nhẫn, thiếu kiên định hoặc khó phân biệt ai thật sự cần giúp.", action: "Hãy phát triển trực giác, trí tuệ, sự kiên nhẫn và ranh giới để lòng tốt đi cùng hiệu quả.", report: { archetype: "NGƯỜI NHÂN VĂN", highlights: ["Có tinh thần trách nhiệm, lý tưởng và mong muốn phục vụ con người.", "Thường vui nhất trong môi trường nhân văn, giáo dục, cộng đồng hoặc nghệ thuật.", "Có thể hào phóng và sẵn sàng hỗ trợ người khác bằng tiền bạc, thời gian hoặc công sức."], development: ["Rèn khả năng nhìn người để không bị lợi dụng lòng tốt.", "Phát triển tính kiên nhẫn, sự kiên định và trí tuệ thực tế.", "Giữ lý tưởng lớn nhưng tránh tham vọng tư lợi hoặc kỳ vọng quá mức."], career: "Phù hợp với giáo dục, hoạt động xã hội, nghệ thuật, diễn xuất, nhân văn, thiện nguyện hoặc các công việc nâng cao đời sống cộng đồng.", summary: "Số 9 là người có trách nhiệm và lý tưởng nhân văn. Khi biết phân biệt và kiên định, họ có thể tạo ảnh hưởng tốt đẹp rất rộng." } },
                    10: { title: "Con Số Chủ Đạo 10", essence: "Số 10 mang tính linh hoạt, thích ứng, tự tin và thường dễ được yêu mến. Họ có sự vui vẻ lan tỏa, nhưng cần tránh sống hời hợt hoặc ngủ quên trong sự thoải mái.", strengths: ["tự tin", "linh hoạt", "thích ứng"], lesson: "Khuynh hướng cần khắc phục của số 10 là áp chế người khác, thiếu kỷ luật, biếng nhác hoặc lãng phí thời gian vào điều không quan trọng.", action: "Hãy phát triển kỷ luật, thiền định, lòng trắc ẩn và khả năng phân biệt điều đáng theo đuổi.", report: { archetype: "NGƯỜI LINH HOẠT", highlights: ["Tự tin, hòa nhã, thông minh, vui vẻ và thích nghi tốt.", "Có sự tinh tế, dễ được yêu mến và có thể có năng khiếu trong nghệ thuật hoặc bán hàng.", "Khi nhận thức sâu hơn, có thể trở thành người dẫn đầu nhờ khả năng vượt khó."], development: ["Kiểm soát cái tôi và tránh áp chế người khác.", "Rèn kỷ luật để không trượt vào sự thoải mái tầm thường.", "Học cách phân biệt việc quan trọng và không quan trọng để dùng thời gian đúng chỗ."], career: "Phù hợp với thể thao, giải trí, thiết kế, trang trí nội thất, dệt may, thực phẩm, bán hàng, kinh doanh, quy hoạch, kiến trúc hoặc địa ốc.", summary: "Số 10 tự tin, linh hoạt và dễ tạo thiện cảm. Khi có kỷ luật và chiều sâu, họ phát huy rất mạnh trong đời sống thực tế." } },
                    11: { title: "Con Số Chủ Đạo 11", essence: "Số 11 có trường năng lượng tâm linh mạnh, trực giác cao và khả năng phát triển nhận thức sâu. Họ yêu vẻ đẹp, sự tinh tế, văn hóa và các giá trị có chiều sâu.", strengths: ["tâm linh", "trực giác", "trắc ẩn"], lesson: "Khuynh hướng cần khắc phục của số 11 là bị lôi kéo bởi vật chất, trở nên lạnh nhạt hoặc xa rời lý tưởng bên trong.", action: "Hãy lắng nghe trực giác, giữ chính trực, cân bằng đời sống vật chất với lý tưởng tinh thần và học cách đón nhận hỗ trợ.", report: { archetype: "NGƯỜI TRỰC GIÁC", highlights: ["Nhạy cảm, giàu cảm xúc, trung thực, công tâm và có lòng trắc ẩn.", "Có trực giác chính xác, động lực rõ khi theo đuổi mục tiêu tinh thần hoặc tâm linh.", "Yêu sự tinh tế, vẻ đẹp, văn hóa và các giá trị sâu sắc."], development: ["Cân bằng lý tưởng tinh thần với đời sống vật chất thực tế.", "Đừng để mong muốn được công nhận hoặc tưởng thưởng lấn át trực giác.", "Rèn phán đoán, nghị lực, cân bằng cuộc sống và khả năng nhận sự giúp đỡ."], career: "Phù hợp với giáo dục, hoạt động xã hội, lãnh đạo tinh thần, huấn luyện phát triển cá nhân, văn hóa, biểu diễn, thiết kế hoặc phát minh.", summary: "Số 11 mang trực giác và vốn tâm linh mạnh. Khi sống đúng lý tưởng và có nền thực tế, họ có thể nâng đỡ nhận thức của nhiều người." } },
                    22: { title: "Con Số Chủ Đạo 22/4", essence: "Số 22/4 được sách gọi là con số vua, có tiềm năng rất lớn và trách nhiệm cao với con người. Họ hội tụ trực giác, tính thực tế và khả năng dẫn dắt khi nhận thức được sức mạnh của mình.", strengths: ["lãnh đạo", "trực giác", "thực tế"], lesson: "Khuynh hướng cần khắc phục của số 22/4 là bị cuốn vào vật chất, ám ảnh thành tích, cô độc hoặc kiểm soát cảm xúc quá mức.", action: "Hãy học cả đời, cân bằng làm việc với giải trí, dùng nghệ thuật để mở cảm xúc và giữ mối quan tâm đến phúc lợi con người.", report: { archetype: "NGƯỜI KIẾN THIẾT", highlights: ["Có tiềm năng rất lớn, trực giác cao, thực tế và khả năng chịu trách nhiệm mạnh.", "Thường phù hợp với vai trò định hướng, lãnh đạo hoặc làm việc ở hậu trường cho các mục tiêu lớn.", "Khi tích cực, có thể thành công trong nhiều lĩnh vực và tạo lợi ích cho nhiều người."], development: ["Cần nền giáo dục tốt, học hỏi liên tục và môi trường không quá trói buộc.", "Cân bằng công việc với gia đình, giải trí và sở thích cá nhân.", "Dùng nghệ thuật, âm nhạc, nhảy múa, viết lách hoặc hội họa để cải thiện biểu đạt cảm xúc."], career: "Phù hợp với lãnh đạo tổ chức, văn hóa, nghệ thuật, viết lách, chính trị, cải thiện hiệu suất, hoạt động nhân văn, công nghệ thông tin hoặc giáo dục.", summary: "Số 22/4 là con số có trách nhiệm lớn. Khi nhận ra sức mạnh và giữ lòng nhân ái, họ có thể xây dựng những điều vượt khỏi giới hạn thông thường." } }
                },
                personalYears: {
                    1: "Năm thứ nhất đi sau giai đoạn thay đổi của năm thứ chín, nên năng lượng chính là điều chỉnh mạnh mẽ và tạo nền mới cho bản thân. Đây là lúc con người dễ nhận ra mình cần khác đi, tự tin hơn và chủ động hơn. Những thói quen cũ, cách sống cũ hoặc cách phản ứng cũ có thể được thay bằng một lối vận hành mới, nhưng quá trình đó đòi hỏi sự kiên trì chứ không chỉ là một quyết định nhất thời.",
                    2: "Năm thứ hai không phải năm của những biến động lớn bên ngoài, mà nghiêng về phát triển nội tâm, cảm xúc, trực giác và sự chia sẻ. Năng lượng của năm này làm con người cảm nhận đời sống tinh tế hơn, học cách kiểm soát cảm xúc để hành động chủ động thay vì phản ứng bị động. Đây cũng là năm của hợp tác, chấp nhận, yêu thương và sự bình yên bên trong.",
                    3: "Năm thứ ba tập trung vào sự mở mang tâm trí. Dưới tác động của năm này, khả năng quan sát, học hỏi, ghi nhớ và suy nghĩ có cơ hội được mài giũa. Một số người sẽ học qua trường lớp, một số khác mở rộng hiểu biết bằng việc đi xa, trải nghiệm, gặp người mới hoặc tìm hiểu các triết lý sống. Năm này cũng cần niềm vui, bạn bè và sự hài hước để giữ đời sống cân bằng.",
                    4: "Năm thứ tư là một điểm trũng trong chu kỳ, nhưng không mang nghĩa xấu. Đây là năm của củng cố, ổn định và tái tạo nội lực sau các giai đoạn phát triển trước đó. Các yếu tố vật chất, cơ thể, cảm xúc và nếp sống thực tế được đặt lên bàn để sắp xếp lại. Nếu cố thúc ép thay đổi lớn hoặc mở rộng quá nhanh, con người dễ rơi vào căng thẳng, bế tắc, tổn hao sức khỏe hoặc tài chính.",
                    5: "Năm thứ năm mở ra năng lượng tự do, đặc biệt là tự do biểu đạt cảm xúc và tinh thần. Sau giai đoạn củng cố của năm thứ tư, con người bắt đầu cảm thấy nhu cầu thoát khỏi những bó buộc không còn phù hợp, tìm lại không gian sống rộng hơn hoặc một cách biểu đạt mới. Năng lượng này có thể đi qua nghệ thuật, công việc mới, chuyển dịch nơi ở hoặc thay đổi cách nhìn về nhu cầu thật của mình.",
                    6: "Năm thứ sáu là một đỉnh nhỏ của chu kỳ, tập trung vào sáng tạo, gia đình và các mối quan hệ cá nhân. Những dự án sáng tạo hoặc những việc nhằm nâng cao chất lượng sống có nhiều cơ hội phát triển nếu được đặt trên nền tảng tích cực. Đây cũng là năm con người đối diện rõ hơn với sự chân thành, phẩm giá, trách nhiệm và các vấn đề trong quan hệ thân thiết.",
                    7: "Năm thứ bảy là một năm trũng khác, dành cho việc tập trung, nhìn lại và học từ những trải nghiệm đã qua. Năng lượng của năm này không ưu tiên mở rộng mạnh về tài chính hay công việc, mà hướng về sự ổn định và hiểu sâu hơn về cuộc đời mình. Các thử thách, mất mát hoặc va chạm nếu xuất hiện thường mang ý nghĩa đánh thức, giúp con người điều chỉnh lại lối sống và mức độ nhận thức.",
                    8: "Năm thứ tám đưa năng lượng đi lên sau một năm củng cố âm thầm. Đây là năm của độc lập, trí tuệ và cơ hội, khi con người có thể thấy rõ hơn mình đã trưởng thành ra sao trong khả năng kiểm soát cảm xúc và hành động chủ động. Với một số người, năm này đem lại cải thiện về tài chính; với người khác, đó là sự vững vàng tinh thần và khả năng sống độc lập hơn.",
                    9: "Năm thứ chín là đỉnh điểm thay đổi của chu kỳ, khép lại vòng cũ và chuẩn bị cho vòng mới. Nhiều thay đổi có thể diễn ra âm thầm trước khi trở nên rõ ràng: chuyển nhà, đổi việc, thay đổi quan hệ, có bạn bè mới, kết thúc những mối liên hệ không còn phù hợp, trả nợ cũ hoặc hóa giải bất hòa. Đây cũng là năm nhấn mạnh trách nhiệm với con người, lòng bao dung và khả năng buông những điều đã qua."
                },
                pinnacles: {
                    1: { summary: "Đỉnh số 1 chỉ xuất hiện ở hai Kim tự tháp đầu tiên. Đây là giai đoạn nhấn mạnh nỗ lực cá nhân, khả năng biểu đạt cá nhân và sự tách khỏi những mối liên hệ thiếu hòa hợp. Những ràng buộc từng làm chậm quá trình phát triển có thể thay đổi hình thức, chuyển sang trạng thái mới hoặc kết thúc. Khi cá tính trở nên rõ hơn, cách một người nêu ý kiến và đứng trong các mối quan hệ cũng trở nên mạnh mẽ hơn. Hướng phát triển của giai đoạn này vẫn cần được đọc cùng Con số chủ đạo và các yếu tố trong biểu đồ ngày sinh." },
                    2: { summary: "Đỉnh số 2 mở ra một giai đoạn trong đó giá trị tinh thần, trực giác và cảm xúc bắt đầu rõ hơn trong đời sống. Sự phát triển vật chất thường không phải trọng tâm nổi bật của giai đoạn này, vì năng lượng của số 2 nghiêng về phần bên trong. Nếu một người cố tìm thành tựu bên ngoài bằng mọi giá, họ dễ gặp cảm giác chậm, bức bối hoặc mâu thuẫn. Khi được tiếp nhận đúng, giai đoạn này giúp con người tăng độ nhạy cảm, phát triển nhận thức và chuẩn bị cho những đỉnh sau." },
                    3: { summary: "Đỉnh số 3 là giai đoạn mở mang trí tuệ. Sự học hỏi, phân tích, đánh giá và khả năng nhìn rộng hơn được kích hoạt mạnh. Một số người sẽ được thôi thúc đi xa, nhưng sự dịch chuyển này không chỉ là du lịch mà còn là cách mở rộng tầm mắt và kiến thức. Nếu trí não phát triển theo hướng tích cực, giai đoạn này giúp một người hiểu thêm về đời sống và bản thân. Nếu lệch hướng, năng lượng số 3 có thể trở thành thói chỉ trích, đòi hỏi hoặc khiến người khác khó tiếp nhận." },
                    4: { summary: "Đỉnh số 4 báo hiệu sự gia tăng sức mạnh vật chất và thực tế. Với người sẵn sàng làm việc chăm chỉ, có động cơ rõ ràng và biết dấn thân vào việc cụ thể, đây là giai đoạn có thể gặt hái thành quả. Tuy nhiên, số 4 cũng kiểm tra động cơ bên trong. Nếu mục tiêu bị thúc đẩy bởi tham vọng vị kỷ, hám danh hoặc lợi ích thuần vật chất, áp lực có thể dồn lên hệ thần kinh, sức khỏe và cảm giác ổn định. Giai đoạn này đòi hỏi sự thực tế đi cùng tính chính trực." },
                    5: { summary: "Đỉnh số 5 liên quan mạnh đến trạng thái cảm xúc, tự do cá nhân và khả năng kiểm soát phản ứng bản năng. Khi đi đúng hướng, giai đoạn này đưa một người đến sự thấu hiểu đời sống sâu hơn, từ đó có cảm giác tự do bên trong rõ hơn. Áp lực tinh thần có thể xuất hiện để giúp con người rèn khả năng kiểm soát cảm xúc và bớt phản ứng theo bản năng trước hoàn cảnh. Khi góc nhìn cân bằng hơn, những lo lắng cũ về an toàn hoặc tài chính cũng có thể giảm xuống." },
                    6: { summary: "Đỉnh số 6 đem đến sự phát triển mạnh của lực sáng tạo, đồng thời gắn với gia đình, mái ấm và các mối quan hệ thân thiết. Với người có mức độ trưởng thành cao, đây có thể là lúc họ cảm nhận rõ hơn vai trò của mình trong một bức tranh rộng lớn hơn. Với nhiều người, giai đoạn này xoay quanh nhu cầu xây dựng một mái ấm bình yên hoặc củng cố đời sống gia đình. Nếu để lo lắng, vội vã hoặc cảm xúc chi phối, các quyết định trong quan hệ và gia đình có thể tạo ra bài học tổn thương." },
                    7: { summary: "Đỉnh số 7 thường đem lại nhiều thay đổi đáng chú ý thông qua trải nghiệm thực tế. Đây là giai đoạn con người được thúc đẩy chia sẻ những điều đã học được, bởi quá trình truyền đạt cũng chính là một cách học sâu hơn. Những bài học trong giai đoạn này có thể không nhẹ, nhưng chúng giúp một người khám phá giá trị tiềm ẩn bên trong. Khi đủ trưởng thành, họ có thể trở thành người hướng dẫn trong các lĩnh vực liên quan đến phát triển con người, trị liệu tự nhiên, nghệ thuật, yoga hoặc nhận thức tinh thần." },
                    8: { summary: "Đỉnh số 8 là giai đoạn có sức bật, nhấn mạnh sự độc lập. Cách năng lượng này biểu hiện sẽ khác nhau tùy Con số chủ đạo. Những người thuộc nhóm số chẵn thường dễ phát triển theo hướng tài chính hoặc thương mại khi hoạt động độc lập; nhóm số lẻ thường dễ đi theo nghệ thuật hoặc nhân văn. Tuy nhiên, sức mạnh số 8 cần được dùng tích cực. Nếu bị kéo bởi đấu đá cá nhân, cái nhìn hạn hẹp hoặc nhu cầu tách biệt quá mức, sự độc lập có thể biến thành xa cách với môi trường xung quanh." },
                    9: { summary: "Đỉnh số 9 mở ra một giai đoạn mang tính nhân văn, phục vụ và trách nhiệm với người khác. Năng lượng này đòi hỏi khả năng dùng trí não để phân tích nhu cầu thật, đánh giá lại các mối quan hệ và nhìn rõ môi trường xung quanh. Nhiều người có thể cần thời gian, sự giúp đỡ hoặc năng lượng của bạn, nhưng không phải ai cũng thật sự cần. Giai đoạn này thường đi cùng những thay đổi lớn như chuyển nhà, đổi công việc, có quan hệ mới hoặc kết thúc những mối liên hệ không còn phù hợp." },
                    10: { summary: "Đỉnh số 10 chỉ xuất hiện ở Kim tự tháp thứ ba hoặc thứ tư, khi một người đã đi qua đủ trải nghiệm để đạt mức trưởng thành cao hơn. Năng lượng số 10 nói về khả năng hiểu nhu cầu của người khác trong những giai đoạn điều chỉnh quan trọng. Hiểu biết này không đến từ lý thuyết thuần túy mà từ trải nghiệm sống và các bài học đã tích lũy. Với những người đã đủ chín chắn, đây là giai đoạn có ý nghĩa trong việc hướng dẫn, nâng đỡ và khuyến khích người khác vượt qua thử thách." },
                    11: { summary: "Đỉnh số 11 cũng chỉ xuất hiện ở Kim tự tháp thứ ba hoặc thứ tư. Đây là giai đoạn đòi hỏi mức trưởng thành cao và thường gắn với một trách nhiệm tinh thần nào đó. Năng lượng này phát triển trực giác mạnh, khiến những hành động có cảm hứng và chiều sâu dễ trở thành hiện thực hơn. Để khai thác tốt giai đoạn này, con người cần nền tảng của lòng trắc ẩn, sự hài hòa, tính chính trực và đời sống nội tâm đủ ổn định. Trách nhiệm của số 11 không vượt quá khả năng thật, nhưng cần được tiếp nhận bằng ý thức." }
                },
                pinnacleIntro: "Theo sách, các con số ở đỉnh Kim tự tháp bổ sung thông tin cho Con số chủ đạo và cho thấy tính chất nổi bật của từng chặng trưởng thành."
            };

            function calculateNumerology() {
                const nameInput = document.getElementById('num-name').value.trim();
                const dobInput = document.getElementById('num-dob').value;
                if (!nameInput || !dobInput) { alert('Please enter your full name and date of birth.'); return; }
                const dobParts = dobInput.split('-');
                const year = dobParts[0], month = dobParts[1], day = dobParts[2];
                let rulingNum = calculateRulingNumber(year, month, day);
                const currentYear = new Date().getFullYear();
                let personalYearNum = calculatePersonalYear(currentYear, month, day);
                const destinyNum = calculateDestinyNumber(nameInput);
                const soulUrgeNum = calculateSoulUrgeNumber(nameInput);
                const dVal = reduceDatePart(parseInt(day, 10)), mVal = reduceDatePart(parseInt(month, 10)), yVal = reduceDatePart(getRawDigitSum(year));
                const p1 = reducePinnacleNumber(dVal + mVal), p2 = reducePinnacleNumber(dVal + yVal);
                const p3 = reducePinnacleNumber(p1 + p2, true), p4 = reducePinnacleNumber(mVal + yVal, true);
                const rulingBase = rulingNum === 22 ? 4 : rulingNum;
                const p1Age = 36 - rulingBase, p2Age = p1Age + 9, p3Age = p2Age + 9, p4Age = p3Age + 9;
                const core = NUMEROLOGY_KNOWLEDGE.core[rulingNum];
                const dayNumber = reduceNumber(parseInt(day, 10), true);
                document.getElementById('year-label').innerText = `${currentYear} · Năm cá nhân`;
                animateCountUp(document.getElementById('ruling-num-val'), formatNumberLabel(rulingNum));
                document.getElementById('ruling-num-desc').innerText = core ? core.essence : "Con số này được luận giải theo hệ Nhân số học Pythagoras trong sách.";
                animateCountUp(document.getElementById('destiny-num-val'), String(destinyNum));
                document.getElementById('destiny-num-desc').innerText = "Chỉ số từ họ tên đầy đủ, thể hiện thế mạnh và năng lực biểu đạt ra bên ngoài.";
                animateCountUp(document.getElementById('year-num-val'), String(personalYearNum));
                document.getElementById('year-num-desc').innerText = NUMEROLOGY_KNOWLEDGE.personalYears[personalYearNum] || "Năng lượng của chu kỳ năm hiện tại.";
                renderMainReading({ rulingNum, personalYearNum, core, currentYear });
                renderCoreProfile({ rulingNum, destinyNum, soulUrgeNum, personalYearNum, currentYear });
                document.getElementById('pin-age-1').innerText = `Đỉnh 1 · Tuổi ${p1Age}`; animateCountUp(document.getElementById('pin-val-1'), formatNumberLabel(p1));
                document.getElementById('pin-age-2').innerText = `Đỉnh 2 · Tuổi ${p2Age}`; animateCountUp(document.getElementById('pin-val-2'), formatNumberLabel(p2));
                document.getElementById('pin-age-3').innerText = `Đỉnh 3 · Tuổi ${p3Age}`; animateCountUp(document.getElementById('pin-val-3'), formatNumberLabel(p3));
                document.getElementById('pin-age-4').innerText = `Đỉnh 4 · Tuổi ${p4Age}`; animateCountUp(document.getElementById('pin-val-4'), formatNumberLabel(p4));
                renderPinnacleDetail(1, `tuổi ${p1Age}`, p1);
                renderPinnacleDetail(2, `tuổi ${p2Age}`, p2);
                renderPinnacleDetail(3, `tuổi ${p3Age}`, p3);
                renderPinnacleDetail(4, `tuổi ${p4Age}`, p4);
                const note = document.getElementById('numerology-note');
                if (note) note.style.display = 'block';
                const report = document.getElementById('numerology-report');
                report.style.display = 'none';
                void report.offsetHeight;
                report.style.display = 'flex';
            }

            function getRawDigitSum(str) { let sum = 0; for (let char of String(str)) { if (!isNaN(char)) sum += parseInt(char); } return sum; }
            function getDigitSum(str, allowMaster) { return reduceNumber(getRawDigitSum(str), allowMaster); }
            function reduceNumber(num, allowMaster) { while (num > 9) { if (allowMaster && (num === 11 || num === 22)) return num; let sum = 0; for (let d of num.toString()) sum += parseInt(d); num = sum; } return num; }
            function reduceToSingleDigit(num) { while (num > 9) { let sum = 0; for (let d of num.toString()) sum += parseInt(d); num = sum; } return num; }
            function reduceMainNumber(num) {
                if (num === 22) return 22;
                while (num > 11) {
                    let sum = 0;
                    for (let d of num.toString()) sum += parseInt(d);
                    num = sum;
                }
                return num;
            }
            function reduceDatePart(num) {
                return reduceToSingleDigit(num);
            }
            function calculateRulingNumber(year, month, day) {
                return reduceMainNumber(getRawDigitSum(`${day}${month}${year}`));
            }
            function calculatePersonalYear(currentYear, month, day) {
                return reduceNumber(getRawDigitSum(currentYear) + reduceToSingleDigit(parseInt(month, 10)) + reduceToSingleDigit(parseInt(day, 10)), false);
            }
            function reducePinnacleNumber(num, allowLateMaster = false) {
                if (allowLateMaster && (num === 10 || num === 11)) return num;
                while (num > 11) {
                    let sum = 0;
                    for (let d of num.toString()) sum += parseInt(d);
                    num = sum;
                }
                if (!allowLateMaster) return reduceToSingleDigit(num);
                return num;
            }
            function calculateDestinyNumber(name) {
                const valMap = { a:1,j:1,s:1, b:2,k:2,t:2, c:3,l:3,u:3, d:4,m:4,v:4, e:5,n:5,w:5, f:6,o:6,x:6, g:7,p:7,y:7, h:8,q:8,z:8, i:9,r:9 };
                const normalized = name.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
                let totalSum = 0; for (let char of normalized) { if (valMap[char]) totalSum += valMap[char]; }
                return reduceNumber(totalSum, true);
            }
            function calculateSoulUrgeNumber(name) {
                const valMap = { a:1, e:5, i:9, o:6, u:3 };
                const normalized = name.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
                let totalSum = 0; for (let char of normalized) { if (valMap[char]) totalSum += valMap[char]; }
                return reduceNumber(totalSum, true);
            }
            function formatNumberLabel(num) {
                return num === 22 ? "22/4" : String(num);
            }

            function animateCountUp(el, finalText) {
                if (!el) return;
                const num = parseInt(finalText);
                if (isNaN(num) || num > 22 || num < 1) { el.innerText = finalText; return; }
                let current = 0;
                const duration = 700;
                const start = performance.now();
                function tick(now) {
                    const t = Math.min((now - start) / duration, 1);
                    const ease = 1 - Math.pow(1 - t, 3);
                    current = Math.round(ease * num);
                    el.innerText = t >= 1 ? finalText : String(current);
                    if (t < 1) requestAnimationFrame(tick);
                }
                requestAnimationFrame(tick);
            }

            function getLifePathReport(num, core) {
                const report = core?.report || {
                    archetype: "CHỦ ĐỀ CỐT LÕI",
                    highlights: [core ? core.essence : "Con số này được luận giải theo hệ Nhân số học Pythagoras trong sách."],
                    development: [core ? core.action : "Hãy đọc chỉ số này như một gợi ý tự khám phá, không phải kết luận cố định."],
                    career: "",
                    summary: core ? core.essence : "Đây là phần luận giải tham khảo cho Con số chủ đạo của bạn."
                };
                return {
                    purpose: report.purpose || [core?.essence || report.summary],
                    optimal: report.optimal || [core?.action || report.summary],
                    highlights: report.highlights || [],
                    challenges: report.challenges || [core?.lesson || ""].filter(Boolean),
                    development: report.development || [],
                    career: report.career || "Sách khuyến nghị đọc nghề nghiệp cùng Con số chủ đạo, bối cảnh sống và mức độ phát triển cá nhân.",
                    summary: report.summary || core?.essence || ""
                };
            }

            function renderReportList(items) {
                return (items || []).map((item) => `<p>${item}</p>`).join("");
            }

            function renderMainReading({ rulingNum, personalYearNum, core, currentYear }) {
                const strengths = core ? core.strengths.map((item) => `<span class="reading-pill">${item}</span>`).join("") : "";
                const lifePathReport = getLifePathReport(rulingNum, core);
                document.getElementById('numerology-reading').innerHTML = `
                    <h5>Báo cáo chỉ số chính</h5>
                    <div class="reading-section">
                        <div class="reading-kicker">CON SỐ CHỦ ĐẠO: ${formatNumberLabel(rulingNum)}</div>
                        <p>${core ? core.essence : "Con số này được luận giải theo hệ Nhân số học Pythagoras trong sách."}</p>
                        <div class="reading-pill-row">${strengths}</div>
                    </div>
                    <div class="reading-section">
                        <div class="reading-kicker">MỤC ĐÍCH SỐNG</div>
                        ${renderReportList(lifePathReport.purpose)}
                    </div>
                    <div class="reading-section">
                        <div class="reading-kicker">ĐIỀU KIỆN PHÁT TRIỂN TỐI ƯU</div>
                        ${renderReportList(lifePathReport.optimal)}
                    </div>
                    <div class="reading-section">
                        <div class="reading-kicker">ĐẶC ĐIỂM NỔI BẬT</div>
                        ${renderReportList(lifePathReport.highlights)}
                    </div>
                    <div class="reading-section">
                        <div class="reading-kicker">KHUYNH HƯỚNG CẦN KHẮC PHỤC</div>
                        ${renderReportList(lifePathReport.challenges)}
                    </div>
                    <div class="reading-section">
                        <div class="reading-kicker">HƯỚNG PHÁT TRIỂN</div>
                        ${renderReportList(lifePathReport.development)}
                    </div>
                    <div class="reading-section">
                        <div class="reading-kicker">NGHỀ NGHIỆP PHÙ HỢP</div>
                        <p>${lifePathReport.career}</p>
                    </div>
                    <div class="reading-section">
                        <div class="reading-kicker">TÓM LẠI</div>
                        <p>${lifePathReport.summary}</p>
                    </div>
                    <div class="reading-section">
                        <div class="reading-kicker">NĂM CÁ NHÂN ${currentYear}: SỐ ${personalYearNum}</div>
                        <p>${NUMEROLOGY_KNOWLEDGE.personalYears[personalYearNum]}</p>
                    </div>
                `;
            }

            function renderCoreProfile({ rulingNum, destinyNum, soulUrgeNum, personalYearNum, currentYear }) {
                const profileCells = [
                    { label: "Chủ Đạo", value: formatNumberLabel(rulingNum), copy: "trục chính của bản thân" },
                    { label: "Số Biểu Đạt", value: formatNumberLabel(destinyNum), copy: "năng lực, thế mạnh thể hiện ra ngoài" },
                    { label: "Khao Khát Nội Tâm", value: formatNumberLabel(soulUrgeNum), copy: "động lực, mong muốn thầm kín" },
                    { label: `Năm ${currentYear}`, value: personalYearNum, copy: "tiêu điểm chu kỳ hiện tại" }
                ].map((item) => `
                    <div class="chart-cell">
                        <span><strong>${item.value}</strong>${item.label}<small>${item.copy}</small></span>
                    </div>
                `).join("");
                document.getElementById('birth-chart-card').innerHTML = `
                    <h5>Hồ sơ cốt lõi</h5>
                    <div class="birth-chart-layout">
                        <div class="birth-chart-grid">${profileCells}</div>
                    </div>
                `;
            }

            function getPinnacleExplanation(num) {
                const pinnacle = NUMEROLOGY_KNOWLEDGE.pinnacles[num] || NUMEROLOGY_KNOWLEDGE.pinnacles[reduceToSingleDigit(num)];
                if (pinnacle) {
                    return {
                        summary: `Đỉnh cao này mang năng lượng số ${formatNumberLabel(num)}. ${NUMEROLOGY_KNOWLEDGE.pinnacleIntro} ${pinnacle.summary}`,
                    };
                }
                const core = NUMEROLOGY_KNOWLEDGE.core[num] || NUMEROLOGY_KNOWLEDGE.core[reduceToSingleDigit(num)];
                if (core) {
                    return {
                        summary: `Đỉnh cao này mang năng lượng số ${formatNumberLabel(num)}. ${NUMEROLOGY_KNOWLEDGE.pinnacleIntro} Trong giai đoạn này, chủ đề ${core.title} trở thành môi trường phát triển chính: ${core.essence}`,
                    };
                }
                return {
                    summary: `Đỉnh cao này mang năng lượng số ${formatNumberLabel(num)}. ${NUMEROLOGY_KNOWLEDGE.pinnacleIntro}`,
                };
            }

            function renderPinnacleDetail(slot, ageLabel, num) {
                const el = document.getElementById(`pinnacle-detail-${slot}`);
                if (!el) return;
                const detail = getPinnacleExplanation(num);
                el.innerHTML = `
                    <div class="pinnacle-detail-kicker">Đỉnh cao số ${formatNumberLabel(num)} · Đỉnh ${slot} · ${ageLabel}</div>
                    <p class="pinnacle-detail-summary">${detail.summary}</p>
                `;
            }

            // Sparkle Cursor Effect
            document.addEventListener('mousemove', (e) => {
                if (Math.random() > 0.2) return;
                const sparkle = document.createElement('div');
                sparkle.className = 'sparkle';
                sparkle.style.left = `${e.pageX - 5}px`;
                sparkle.style.top = `${e.pageY - 5}px`;
                const scale = 0.5 + Math.random() * 0.8;
                const rotate = Math.random() * 360;
                sparkle.style.transform = `scale(${scale}) rotate(${rotate}deg)`;
                document.body.appendChild(sparkle);
                setTimeout(() => sparkle.remove(), 800);
            });

            // Scroll Reveal Observer
            document.addEventListener('DOMContentLoaded', () => {
                const revealElements = document.querySelectorAll('.reveal-on-scroll');
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('revealed');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
                revealElements.forEach(el => observer.observe(el));

                document.getElementById('capsule-input')?.addEventListener('keypress', (e) => {
                    if (e.key === 'Enter') unlockCapsule();
                });
            });
        </script>
    </body>
</html>
