<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="TFUNNIE - A quiet personal space for gentle thoughts, letters to the future, and memories.">

        <title>TFUNNIE - About</title>

        @fonts

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600&family=Instrument+Serif:ital@0;1&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@300;400;500;600&family=Quicksand:wght@600&display=swap" rel="stylesheet">

        <style>
            * { box-sizing: border-box; margin: 0; padding: 0; }

            :root {
                --lumen: 0;
            }

            html {
                background-color: #07080b;
            }

            html,
            body {
                max-width: 100%;
                min-height: 100%;
            }

            body {
                margin: 0;
                font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
                background: #07080b;
                color: #ffffff;
                overflow-x: clip;
                -webkit-font-smoothing: antialiased;
                -moz-osx-font-smoothing: grayscale;
            }

            /* ─── Disney Fairytale Scroll Illumination & Celestial Canvas ─── */
            .scroll-lumen-bg {
                position: fixed;
                inset: 0;
                z-index: 0;
                pointer-events: none;
                background: #07080b;
            }

            .scroll-lumen-bg::before {
                content: '';
                position: absolute;
                inset: 0;
                background: linear-gradient(
                    180deg,
                    #0b0e19 0%,
                    #141830 42%,
                    #221f3a 76%,
                    #31263d 100%
                );
                opacity: var(--lumen);
                will-change: opacity;
            }

            .scroll-lumen-bg::after {
                content: '';
                position: absolute;
                inset: 0;
                background:
                    radial-gradient(
                        ellipse 95% 68% at 50% 98%,
                        rgba(255, 208, 122, 0.36) 0%,
                        rgba(255, 232, 186, 0.16) 40%,
                        transparent 74%
                    ),
                    radial-gradient(
                        ellipse 80% 55% at 76% 32%,
                        rgba(255, 224, 174, 0.12) 0%,
                        transparent 64%
                    ),
                    radial-gradient(
                        ellipse 75% 55% at 22% 58%,
                        rgba(186, 152, 240, 0.11) 0%,
                        transparent 66%
                    );
                opacity: var(--lumen);
                will-change: opacity;
            }

            .magic-sky-canvas {
                position: fixed;
                inset: 0;
                width: 100%;
                height: 100%;
                z-index: 1;
                pointer-events: none;
                opacity: calc(0.18 + var(--lumen) * 0.82);
            }

            /* ─── Page Container ─── */
            .page {
                position: relative;
                z-index: 2;
                width: 100%;
                margin: 0 auto;
                padding: 0 clamp(24px, 5rem, 88px);
                background: transparent;
            }

            /* ─── Hero Video ─── */
            .hero-section {
                position: relative;
                width: 100vw;
                min-height: 100svh;
                margin-left: calc(50% - 50vw);
                margin-right: calc(50% - 50vw);
                overflow: hidden;
                display: flex;
                flex-direction: column;
                justify-content: center;
                padding: 120px clamp(24px, 5rem, 88px) 96px;
                background: #0b0d10;
            }

            .hero-media {
                position: absolute;
                inset: 0;
                z-index: 1;
                overflow: hidden;
                pointer-events: none;
            }

            .hero-video-bg {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
                object-position: center;
                filter: brightness(1.18) contrast(1.03) saturate(1.06);
                pointer-events: none;
                user-select: none;
            }

            .video-overlay {
                position: absolute;
                inset: 0;
                z-index: 2;
                pointer-events: none;
                background:
                    linear-gradient(90deg, rgba(8, 10, 14, 0.42) 0%, rgba(8, 10, 14, 0.14) 50%, rgba(8, 10, 14, 0.04) 100%),
                    linear-gradient(180deg, rgba(8, 10, 14, 0.28) 0%, rgba(8, 10, 14, 0.02) 45%, rgba(8, 10, 14, 0.42) 100%);
            }

            /* ─── Header ─── */
            .main-header {
                position: absolute;
                top: 32px;
                left: 0;
                right: 0;
                z-index: 20;
                display: flex;
                align-items: center;
                justify-content: space-between;
                width: 100%;
                padding: 0 clamp(24px, 5rem, 88px);
                background: transparent;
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
                text-shadow: 0 2px 14px rgba(0, 0, 0, 0.35);
                transition: opacity 0.25s ease;
            }

            .logo:hover { opacity: 0.82; }

            .nav-links {
                display: flex;
                align-items: center;
                gap: 28px;
            }

            .nav-link {
                text-decoration: none;
                font-family: 'Inter', sans-serif;
                font-size: 11.5px;
                color: rgba(255, 255, 255, 0.86);
                font-weight: 500;
                text-transform: uppercase;
                letter-spacing: 0.14em;
                position: relative;
                padding: 4px 0;
                text-shadow: 0 2px 14px rgba(0, 0, 0, 0.35);
                transition: color 0.25s ease;
            }

            .nav-link:hover { color: #ffffff; }

            .nav-link::after {
                content: '';
                position: absolute;
                bottom: 0;
                left: 0;
                width: 100%;
                height: 1px;
                background: #ffffff;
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
                color: #ffffff;
            }

            /* ─── Hero Typography ─── */
            .hero-content {
                position: relative;
                z-index: 10;
                width: min(100%, 1100px);
                margin: 0 auto;
                display: flex;
                flex-direction: column;
                align-items: flex-start;
            }

            .hero-wordmark {
                max-width: 780px;
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                gap: 14px;
            }

            .hero-kicker {
                margin: 0;
                font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
                font-size: 11px;
                font-weight: 400;
                letter-spacing: 0.18em;
                text-transform: uppercase;
                color: rgba(255, 255, 255, 0.8);
                text-shadow: 0 2px 14px rgba(0, 0, 0, 0.45);
            }

            .hero-title {
                margin: 0;
                font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
                font-weight: 300;
                font-size: clamp(2.85rem, 6.2vw, 5.1rem);
                line-height: 1.03;
                letter-spacing: -0.03em;
                color: #ffffff;
                text-shadow: 0 8px 32px rgba(0, 0, 0, 0.45);
            }

            .hero-title-line {
                display: block;
                opacity: 0;
                transform: translateY(18px);
                animation: heroLineReveal 1.1s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            }

            .hero-title-line:last-child {
                color: #f0c37e;
                animation-delay: 0.18s;
            }

            @keyframes heroLineReveal {
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            /* ─── Shared Editorial Section Tokens ─── */
            .content-section {
                position: relative;
                width: 100vw;
                margin-left: calc(50% - 50vw);
                margin-right: calc(50% - 50vw);
                padding: 0 clamp(24px, 5rem, 88px);
                background: transparent;
            }

            .content-section:nth-of-type(even) {
                background: transparent;
            }

            .section-frame {
                width: min(100%, 1100px);
                margin: 0 auto;
                padding: clamp(64px, 8vw, 96px) 0;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
                border-bottom-color: rgba(248, 222, 178, calc(0.10 + var(--lumen) * 0.14));
                box-sizing: border-box;
            }

            .puzzle-section .section-frame {
                border-top: 1px solid rgba(255, 255, 255, 0.1);
            }

            .puzzle-section {
                padding-top: clamp(48px, 6vw, 76px);
            }

            .section-kicker,
            .puzzle-kicker,
            .capsule-kicker,
            .section-label,
            .friend-marquee-kicker {
                display: block;
                font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
                font-size: 11px;
                font-weight: 400;
                letter-spacing: 0.16em;
                text-transform: uppercase;
                color: rgba(255, 255, 255, 0.58);
                margin-bottom: 18px;
            }

            .section-title,
            .friend-marquee-title {
                font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
                font-size: clamp(2.15rem, 4.2vw, 3.45rem);
                font-weight: 300;
                line-height: 1.08;
                letter-spacing: -0.03em;
                color: #ffffff;
                margin: 0 0 20px;
            }

            .section-subtitle,
            .puzzle-intro,
            .capsule-intro {
                font-family: 'Inter', sans-serif;
                font-size: clamp(0.95rem, 1.1vw, 1.05rem);
                font-weight: 400;
                line-height: 1.7;
                color: rgba(255, 255, 255, 0.76);
                margin: 0;
                max-width: 460px;
            }

            /* ─── 01 · Puzzle Section ─── */
            .puzzle-layout {
                display: grid;
                grid-template-columns: minmax(280px, 460px) minmax(0, 400px);
                justify-content: space-between;
                gap: clamp(36px, 5vw, 72px);
                align-items: start;
            }

            .puzzle-copy {
                padding-top: 8px;
                display: flex;
                flex-direction: column;
                align-items: flex-start;
            }

            .puzzle-visual {
                display: flex;
                flex-direction: column;
                align-items: flex-end;
            }

            .puzzle-stage {
                width: min(100%, 400px);
            }

            .puzzle-board {
                width: 400px;
                height: 400px;
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                grid-template-rows: repeat(3, 1fr);
                gap: 4px;
                padding: 8px;
                border-radius: 14px;
                background: rgba(255, 255, 255, 0.02);
                border: 1px solid rgba(255, 255, 255, 0.12);
                box-shadow: 0 28px 70px rgba(0, 0, 0, 0.55);
                overflow: hidden;
                transition: gap 0.5s ease, padding 0.5s ease, background 0.5s ease, border-color 0.4s ease;
            }

            .puzzle-board.solved {
                gap: 0 !important;
                padding: 0 !important;
                background: transparent !important;
                border-color: rgba(240, 195, 126, 0.35);
            }

            .puzzle-piece {
                position: relative;
                background-image: url('/child_photo.png');
                background-size: 400px 400px;
                background-repeat: no-repeat;
                cursor: pointer;
                border-radius: 8px;
                overflow: hidden;
                transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.25s ease;
            }

            .puzzle-piece:hover {
                transform: translateY(-2px);
                z-index: 10;
                box-shadow: 0 10px 24px rgba(0, 0, 0, 0.45);
            }

            .puzzle-piece.solved {
                filter: none !important;
                cursor: default;
                transform: none !important;
                box-shadow: none !important;
                border-radius: 0;
            }

            .piece-overlay {
                position: absolute;
                inset: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                background: linear-gradient(145deg, rgba(22, 27, 36, 0.94), rgba(11, 14, 20, 0.97));
                border: 1px solid rgba(255, 255, 255, 0.08);
                border-radius: inherit;
                font-family: 'JetBrains Mono', monospace;
                color: rgba(255, 255, 255, 0.44);
                font-size: 11px;
                letter-spacing: 0.16em;
                font-weight: 500;
                transition: opacity 0.4s ease, color 0.25s ease, border-color 0.25s ease, background 0.25s ease;
            }

            .puzzle-piece:hover .piece-overlay {
                color: #f0c37e;
                border-color: rgba(240, 195, 126, 0.45);
                background: linear-gradient(145deg, rgba(28, 34, 46, 0.92), rgba(14, 18, 26, 0.96));
            }

            .puzzle-piece.solved .piece-overlay {
                opacity: 0;
                pointer-events: none;
            }

            .puzzle-facts-list {
                width: 100%;
                margin-top: 32px;
            }

            .puzzle-fact-box {
                width: 100%;
                padding: 20px 0 0;
                border-top: 1px solid rgba(255, 255, 255, 0.14);
                background: transparent;
                text-align: left;
                opacity: 0;
                transform: translateY(6px);
                transition: opacity 0.3s ease, transform 0.3s ease, border-color 0.3s ease;
            }

            .puzzle-fact-box.active {
                opacity: 1;
                transform: translateY(0);
                border-top-color: rgba(240, 195, 126, 0.55);
            }

            .puzzle-fact-label {
                font-family: 'JetBrains Mono', monospace;
                font-size: 10.5px;
                font-weight: 500;
                letter-spacing: 0.16em;
                text-transform: uppercase;
                color: #f0c37e;
                margin-bottom: 12px;
            }

            .puzzle-fact-box p {
                margin: 0;
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
                font-size: 0.94rem;
                line-height: 1.75;
                color: rgba(255, 255, 255, 0.84);
            }

            .puzzle-complete-banner {
                max-height: 0;
                opacity: 0;
                overflow: hidden;
                width: 100%;
                margin-top: 0;
                background: rgba(255, 255, 255, 0.025);
                border: 1px solid rgba(255, 255, 255, 0.1);
                border-top: 1px solid rgba(240, 195, 126, 0.5);
                border-radius: 12px;
                padding: 0 20px;
                text-align: left;
                transition: max-height 0.5s ease, opacity 0.5s ease, padding 0.5s ease, margin 0.5s ease;
            }

            .puzzle-complete-banner.show {
                max-height: 160px;
                opacity: 1;
                padding: 16px 20px;
                margin-top: 20px;
            }

            .puzzle-complete-banner h3 {
                font-family: 'Plus Jakarta Sans', sans-serif;
                font-weight: 500;
                color: #f7d89c;
                margin-bottom: 4px;
                font-size: 1.05rem;
            }

            .puzzle-complete-banner p {
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
                font-size: 0.88rem;
                color: rgba(255, 255, 255, 0.72);
                line-height: 1.6;
            }

            /* ─── 02 · Name Check / Capsule Section ─── */
            .capsule-inner {
                display: grid;
                grid-template-columns: minmax(260px, 420px) minmax(0, 580px);
                gap: clamp(32px, 5vw, 68px);
                align-items: start;
                justify-content: space-between;
            }

            .capsule-container {
                padding: 24px 0 0;
                border-top: 1px solid rgba(255, 255, 255, 0.14);
                background: transparent;
            }

            .capsule-input-label {
                display: block;
                font-family: 'JetBrains Mono', monospace;
                font-size: 10.5px;
                letter-spacing: 0.16em;
                text-transform: uppercase;
                color: rgba(255, 255, 255, 0.42);
                margin-bottom: 14px;
            }

            .capsule-input-row {
                display: flex;
                gap: 10px;
                width: 100%;
            }

            #capsule-input {
                flex: 1;
                padding: 14px 22px;
                border-radius: 9999px;
                border: 1px solid rgba(255, 255, 255, 0.14);
                background: rgba(255, 255, 255, 0.03);
                font-family: 'Inter', sans-serif;
                font-size: 0.94rem;
                color: #ffffff;
                outline: none;
                transition: border-color 0.25s ease, background-color 0.25s ease;
            }

            #capsule-input::placeholder {
                color: rgba(255, 255, 255, 0.34);
            }

            #capsule-input:focus {
                border-color: rgba(240, 195, 126, 0.6);
                background: rgba(255, 255, 255, 0.05);
            }

            #capsule-btn {
                background: #ffffff;
                color: #07080b;
                border: none;
                padding: 0 26px;
                border-radius: 9999px;
                font-family: 'JetBrains Mono', monospace;
                font-size: 11px;
                font-weight: 500;
                letter-spacing: 0.14em;
                text-transform: uppercase;
                cursor: pointer;
                white-space: nowrap;
                transition: background-color 0.25s ease, transform 0.2s ease;
            }

            #capsule-btn:hover {
                background: #f0c37e;
                transform: translateY(-1px);
            }

            .capsule-results {
                width: 100%;
                margin-top: 32px;
            }

            #capsule-feedback {
                width: 100%;
            }

            .letter-empty {
                padding: 20px 0;
                border-top: 1px solid rgba(255, 255, 255, 0.12);
                border-bottom: 1px solid rgba(255, 255, 255, 0.12);
                color: rgba(255, 255, 255, 0.58);
                font-family: 'JetBrains Mono', monospace;
                font-size: 11.5px;
                letter-spacing: 0.06em;
                text-align: left;
            }

            .letter-shell {
                position: relative;
                overflow: hidden;
                width: 100%;
                border-radius: 16px;
                background: radial-gradient(ellipse 80% 50% at 85% 10%, rgba(28, 36, 48, 0.5) 0%, #0d1016 70%, #090b0f 100%);
                border: 1px solid rgba(255, 255, 255, 0.12);
                border-top: 2px solid #f0c37e;
                box-shadow: 0 28px 80px rgba(0, 0, 0, 0.55);
                animation: letterShellEnter 0.55s cubic-bezier(0.16, 1, 0.3, 1) both;
            }

            .letter-shell::before,
            .letter-flap {
                display: none;
            }

            .letter-envelope {
                position: relative;
            }

            .letter-paper {
                position: relative;
                z-index: 2;
                padding: clamp(28px, 4.5vw, 48px) clamp(24px, 5vw, 56px);
                transform: translateY(14px);
                opacity: 0;
                transition: transform 0.45s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.3s ease;
            }

            .letter-shell.is-open .letter-paper {
                transform: translateY(0);
                opacity: 1;
            }

            .letter-meta {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
                padding-bottom: 18px;
                margin-bottom: 24px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
                font-family: 'JetBrains Mono', monospace;
                font-size: 10.5px;
                letter-spacing: 0.16em;
                text-transform: uppercase;
                color: rgba(255, 255, 255, 0.45);
            }

            .letter-meta strong {
                font-weight: 500;
                color: #f0c37e;
            }

            .letter-body {
                max-width: 68ch;
                margin: 0;
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
                font-size: 0.94rem;
                font-weight: 400;
                line-height: 1.85;
                color: rgba(255, 255, 255, 0.84);
                text-align: left;
            }

            .letter-body p { margin: 0; }
            .letter-body p + p { margin-top: 20px; }

            @keyframes letterShellEnter {
                from { opacity: 0; transform: translateY(16px) scale(0.98); }
                to { opacity: 1; transform: translateY(0) scale(1); }
            }

            /* ─── 03 · Homie Love Notes ─── */
            .love-notes-layout {
                display: grid;
                grid-template-columns: minmax(250px, 340px) minmax(0, 1fr);
                gap: clamp(36px, 5vw, 68px);
                align-items: start;
            }

            .love-notes-copy {
                position: sticky;
                top: 96px;
            }

            .notes-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: clamp(28px, 3.5vw, 44px) clamp(28px, 4vw, 48px);
                align-items: start;
                counter-reset: love-note;
            }

            .note-card {
                counter-increment: love-note;
                background: transparent;
                border: none;
                border-top: 1px solid rgba(255, 255, 255, 0.14);
                border-radius: 0;
                padding: 22px 0 8px;
                display: flex;
                flex-direction: column;
                gap: 16px;
                position: relative;
                transition: border-color 0.25s ease;
            }

            .note-card:hover {
                border-top-color: rgba(240, 195, 126, 0.55);
            }

            .note-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 12px;
            }

            .note-author {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                font-family: 'JetBrains Mono', monospace;
                font-weight: 500;
                font-size: 10.5px;
                letter-spacing: 0.16em;
                text-transform: uppercase;
                color: rgba(255, 255, 255, 0.48);
                transition: color 0.25s ease;
            }

            .note-author::before {
                content: "0" counter(love-note);
                color: #f0c37e;
            }

            .note-card:hover .note-author {
                color: rgba(255, 255, 255, 0.82);
            }

            .note-years {
                font-family: 'JetBrains Mono', monospace;
                font-size: 10.5px;
                letter-spacing: 0.08em;
                color: rgba(255, 255, 255, 0.36);
                text-align: right;
            }

            .note-content {
                font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
                font-weight: 300;
                font-size: 1.02rem;
                line-height: 1.7;
                color: rgba(255, 255, 255, 0.86);
            }

            /* ─── 04 · Constellation Marquee ─── */
            .friend-marquee-section {
                position: relative;
                width: 100vw;
                margin-left: calc(50% - 50vw);
                margin-right: calc(50% - 50vw);
                padding: clamp(64px, 8vw, 96px) 0;
                overflow: hidden;
                background: transparent;
            }

            .friend-marquee-heading {
                width: min(100%, 1100px);
                margin: 0 auto 40px;
                padding: 0 clamp(24px, 5rem, 88px);
                box-sizing: content-box;
            }

            @media (min-width: 1280px) {
                .friend-marquee-heading {
                    padding: 0;
                }
            }

            .friend-marquee {
                width: 100%;
                overflow: hidden;
                padding: 16px 0 28px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
                -webkit-mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
                mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent);
            }

            .friend-marquee-track {
                display: flex;
                width: max-content;
                animation: friendMarquee 36s linear infinite;
                will-change: transform;
            }

            .friend-marquee:hover .friend-marquee-track {
                animation-play-state: paused;
            }

            .friend-marquee-group {
                display: flex;
                align-items: center;
                gap: 22px;
                padding-right: 22px;
            }

            .friend-orbit-card {
                position: relative;
                flex: 0 0 auto;
                width: 176px;
                padding: 6px;
                border-radius: 14px;
                background: rgba(255, 255, 255, 0.025);
                border: 1px solid rgba(255, 255, 255, 0.1);
                transition: border-color 0.3s ease, transform 0.3s ease;
            }

            .friend-orbit-card:hover {
                border-color: rgba(240, 195, 126, 0.5);
                transform: translateY(-3px);
            }

            .friend-face-placeholder {
                position: relative;
                display: block;
                width: 162px;
                aspect-ratio: 1 / 1.15;
                overflow: hidden;
                border-radius: 10px;
                background: #0d1118;
            }

            .friend-face-placeholder.has-photo img {
                display: block;
                width: 100%;
                height: 100%;
                object-fit: cover;
                filter: grayscale(22%) contrast(1.04);
                transition: filter 0.35s ease, transform 0.35s ease;
            }

            .friend-orbit-card:hover .friend-face-placeholder.has-photo img {
                filter: grayscale(0%) contrast(1.04);
                transform: scale(1.03);
            }

            .friend-face-placeholder.has-photo::after {
                content: '';
                position: absolute;
                inset: 0;
                border-radius: inherit;
                background: linear-gradient(180deg, transparent 58%, rgba(7, 8, 11, 0.5) 100%);
                pointer-events: none;
            }

            @keyframes friendMarquee {
                from { transform: translate3d(0, 0, 0); }
                to { transform: translate3d(-50%, 0, 0); }
            }

            /* ─── 05 · Numerology Lookup ─── */
            .numerology-layout {
                display: grid;
                grid-template-columns: minmax(260px, 400px) minmax(0, 1fr);
                gap: clamp(36px, 5vw, 68px);
                align-items: start;
            }

            .numerology-panel {
                padding: 32px;
                border-radius: 16px;
                background: rgba(255, 255, 255, 0.03);
                border: 1px solid rgba(255, 255, 255, 0.1);
            }

            .numerology-container {
                display: flex;
                flex-direction: column;
                gap: 20px;
            }

            .numerology-inputs {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 16px;
            }

            .numerology-field {
                display: flex;
                flex-direction: column;
                gap: 8px;
            }

            .numerology-field label {
                font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
                font-size: 11px;
                font-weight: 600;
                letter-spacing: 0.1em;
                color: #f7d89c;
                text-transform: uppercase;
            }

            .numerology-field input {
                padding: 13px 15px;
                border-radius: 10px;
                border: 1px solid rgba(255, 255, 255, 0.14);
                background: rgba(7, 8, 11, 0.75);
                color: #ffffff;
                font-family: 'Inter', sans-serif;
                font-size: 0.94rem;
                color-scheme: dark;
                outline: none;
                transition: border-color 0.25s ease, box-shadow 0.25s ease;
            }

            .numerology-field input::placeholder {
                color: rgba(255, 255, 255, 0.36);
            }

            .numerology-field input:focus {
                border-color: #f0c37e;
                box-shadow: 0 0 0 3px rgba(240, 195, 126, 0.12);
            }

            .numerology-btn {
                background: #ffffff;
                color: #090b0f;
                border: none;
                padding: 13px 26px;
                border-radius: 10px;
                font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
                font-size: 0.92rem;
                font-weight: 600;
                cursor: pointer;
                align-self: flex-start;
                transition: background-color 0.25s ease, transform 0.2s ease;
            }

            .numerology-btn:hover {
                background: #f0c37e;
                transform: translateY(-1px);
            }

            .num-report {
                display: none;
                flex-direction: column;
                gap: 24px;
                width: 100%;
                margin-top: 40px;
                padding: clamp(24px, 4vw, 40px);
                background: rgba(255, 255, 255, 0.025);
                border: 1px solid rgba(255, 255, 255, 0.1);
                border-radius: 18px;
                animation: numReportEntrance 0.55s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            }

            @keyframes numReportEntrance {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }

            .num-grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 16px;
            }

            .num-card {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 12px;
                padding: 24px 18px;
                border-radius: 14px;
                background: rgba(7, 8, 11, 0.55);
                border: 1px solid rgba(255, 255, 255, 0.09);
                text-align: center;
            }

            .num-card h5 {
                font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
                font-size: 11px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.1em;
                color: #f7d89c;
                margin: 0;
            }

            .num-value {
                display: grid;
                place-items: center;
                width: 68px;
                height: 68px;
                border-radius: 50%;
                background: rgba(240, 195, 126, 0.08);
                border: 1px solid rgba(240, 195, 126, 0.28);
                font-family: 'Plus Jakarta Sans', sans-serif;
                font-size: 2rem;
                font-weight: 300;
                color: #f0c37e;
                line-height: 1;
            }

            .num-card p {
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
                font-size: 0.82rem;
                line-height: 1.58;
                color: rgba(255, 255, 255, 0.64);
                margin: 0;
                max-width: 24ch;
            }

            .numerology-reading,
            .birth-chart-card,
            .pinnacles-container,
            .pinnacles-explainer {
                padding: 24px;
                border-radius: 14px;
                background: rgba(7, 8, 11, 0.55);
                border: 1px solid rgba(255, 255, 255, 0.09);
                text-align: left;
            }

            .numerology-reading {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 14px;
            }

            .numerology-reading h5,
            .birth-chart-card h5,
            .pinnacles-container h5,
            .pinnacles-explainer h5 {
                grid-column: 1 / -1;
                margin: 0 0 14px;
                font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
                font-size: 11.5px;
                font-weight: 600;
                color: #f7d89c;
                letter-spacing: 0.1em;
                text-transform: uppercase;
            }

            .numerology-reading h5 {
                margin-bottom: 4px;
            }

            .reading-section {
                display: flex;
                flex-direction: column;
                gap: 10px;
                padding: 16px 16px 16px 20px;
                border-radius: 12px;
                background: rgba(255, 255, 255, 0.025);
                border: 1px solid rgba(255, 255, 255, 0.08);
                position: relative;
            }

            .reading-section::before {
                content: '';
                position: absolute;
                left: 0;
                top: 12px;
                bottom: 12px;
                width: 2px;
                background: #f0c37e;
                border-radius: 2px;
            }

            .reading-kicker {
                font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
                font-size: 11px;
                font-weight: 600;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                color: #f7d89c;
            }

            .numerology-reading p {
                margin: 0;
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
                font-size: 0.86rem;
                line-height: 1.68;
                color: rgba(255, 255, 255, 0.78);
            }

            .reading-pill-row {
                display: flex;
                flex-wrap: wrap;
                gap: 6px;
                margin-top: 4px;
            }

            .reading-pill {
                display: inline-flex;
                align-items: center;
                padding: 5px 12px;
                border-radius: 999px;
                background: rgba(240, 195, 126, 0.1);
                border: 1px solid rgba(240, 195, 126, 0.25);
                color: #f7d89c;
                font-size: 0.72rem;
                font-weight: 600;
                letter-spacing: 0.04em;
                text-transform: uppercase;
            }

            .birth-chart-grid {
                display: grid;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 12px;
            }

            .chart-cell {
                border-radius: 12px;
                border: 1px solid rgba(255, 255, 255, 0.08);
                background: rgba(255, 255, 255, 0.025);
                padding: 16px 12px;
                text-align: center;
                color: rgba(255, 255, 255, 0.85);
                font-size: 0.82rem;
                line-height: 1.3;
            }

            .chart-cell strong {
                display: block;
                font-family: 'Plus Jakarta Sans', sans-serif;
                font-size: 1.85rem;
                font-weight: 300;
                color: #f0c37e;
                margin-bottom: 4px;
            }

            .chart-cell small {
                display: block;
                margin-top: 6px;
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
                font-size: 0.72rem;
                line-height: 1.35;
                color: rgba(255, 255, 255, 0.5);
            }

            .pinnacles-grid {
                display: grid;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 12px;
            }

            .pinnacle-item {
                background: rgba(255, 255, 255, 0.025);
                border: 1px solid rgba(255, 255, 255, 0.08);
                border-top: 2px solid rgba(240, 195, 126, 0.5);
                border-radius: 12px;
                padding: 18px 14px;
                text-align: center;
            }

            .pinnacle-age {
                font-family: 'JetBrains Mono', monospace;
                font-size: 11px;
                color: rgba(255, 255, 255, 0.52);
                margin-bottom: 8px;
            }

            .pinnacle-num {
                font-family: 'Plus Jakarta Sans', sans-serif;
                font-size: 1.9rem;
                font-weight: 300;
                color: #f0c37e;
                line-height: 1;
            }

            .pinnacles-explainer-intro {
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
                font-size: 0.86rem;
                line-height: 1.65;
                color: rgba(255, 255, 255, 0.62);
                margin: 0 0 18px;
                max-width: 68ch;
            }

            .pinnacles-detail-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 14px;
            }

            .pinnacle-detail-card {
                background: rgba(255, 255, 255, 0.025);
                border: 1px solid rgba(255, 255, 255, 0.08);
                border-radius: 12px;
                padding: 18px 20px;
            }

            .pinnacle-detail-kicker {
                font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
                font-size: 11px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.08em;
                color: #f7d89c;
                margin-bottom: 10px;
            }

            .pinnacle-detail-summary {
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
                font-size: 0.85rem;
                line-height: 1.68;
                color: rgba(255, 255, 255, 0.76);
                margin: 0;
            }

            .numerology-note {
                display: none;
                padding: 18px 20px;
                border-radius: 12px;
                border: 1px solid rgba(240, 195, 126, 0.22);
                background: rgba(240, 195, 126, 0.06);
                color: rgba(255, 255, 255, 0.78);
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
                font-size: 0.86rem;
                line-height: 1.65;
            }

            .numerology-note strong {
                display: block;
                margin-bottom: 6px;
                font-size: 11px;
                letter-spacing: 0.1em;
                text-transform: uppercase;
                color: #f7d89c;
            }

            .numerology-note span {
                display: block;
                margin-top: 8px;
                font-size: 0.8rem;
                color: rgba(255, 255, 255, 0.52);
            }

            /* ─── 05 · Wrap 2026 (Sticky 3D Stacked Memory Deck) ─── */
            .wrap2026-section {
                position: relative;
                width: 100vw;
                margin-left: calc(50% - 50vw);
                margin-right: calc(50% - 50vw);
                height: 360vh;
                background: transparent;
            }

            .wrap2026-sticky {
                position: sticky;
                top: 0;
                min-height: 100svh;
                display: flex;
                flex-direction: column;
                justify-content: center;
                padding: clamp(44px, 6vh, 72px) clamp(24px, 5rem, 88px);
                border-bottom: 1px solid rgba(248, 222, 178, calc(0.10 + var(--lumen) * 0.14));
            }

            .wrap2026-frame {
                width: min(100%, 1160px);
                margin: 0 auto;
                display: flex;
                flex-direction: column;
                gap: clamp(24px, 3.5vh, 42px);
            }

            .wrap2026-top {
                display: flex;
                align-items: flex-end;
                justify-content: space-between;
                gap: 20px;
                flex-wrap: wrap;
            }

            .wrap2026-top .section-kicker {
                margin-bottom: 10px;
            }

            .wrap2026-top .section-title {
                margin-bottom: 0;
            }

            .wrap2026-hint {
                font-family: 'JetBrains Mono', monospace;
                font-size: 10.5px;
                letter-spacing: 0.16em;
                text-transform: uppercase;
                color: rgba(255, 255, 255, 0.42);
            }

            .wrap2026-stage {
                display: grid;
                grid-template-columns: 84px minmax(0, 1.15fr) minmax(260px, 370px);
                align-items: center;
                gap: clamp(20px, 3.5vw, 52px);
            }

            /* Left Vertical Timeline Ruler */
            .wrap-ruler {
                display: flex;
                flex-direction: column;
                gap: 3px;
                padding: 8px 0;
                border-left: 1px solid rgba(255, 255, 255, 0.14);
            }

            .wrap-month-tick {
                position: relative;
                display: flex;
                align-items: center;
                gap: 10px;
                background: transparent;
                border: none;
                padding: 4px 0 4px 14px;
                cursor: pointer;
                text-align: left;
                font-family: 'JetBrains Mono', monospace;
                font-size: 10px;
                letter-spacing: 0.16em;
                color: rgba(255, 255, 255, 0.34);
                transition: color 0.25s ease, transform 0.25s ease;
            }

            .wrap-month-tick::before {
                content: '';
                position: absolute;
                left: -1px;
                width: 8px;
                height: 1px;
                background: rgba(255, 255, 255, 0.22);
                transition: width 0.25s ease, background-color 0.25s ease;
            }

            .wrap-month-tick:hover {
                color: rgba(255, 255, 255, 0.8);
            }

            .wrap-month-tick.is-active {
                color: #f0c37e;
                font-weight: 500;
            }

            .wrap-month-tick.is-active::before {
                width: 14px;
                background: #f0c37e;
            }

            .wrap-tick-dot {
                width: 5px;
                height: 5px;
                border-radius: 999px;
                background: #f0c37e;
                opacity: 0;
                transform: scale(0.4);
                box-shadow: 0 0 10px rgba(240, 195, 126, 0.8);
                transition: opacity 0.25s ease, transform 0.25s ease;
            }

            .wrap-month-tick.is-active .wrap-tick-dot {
                opacity: 1;
                transform: scale(1);
            }

            /* Center 3D Tilted Stacked Deck */
            .wrap-deck-viewport {
                position: relative;
                height: clamp(400px, 52vh, 540px);
                display: flex;
                align-items: center;
                justify-content: center;
                perspective: 1200px;
                transform-style: preserve-3d;
                touch-action: pan-y;
            }

            .wrap-card {
                position: absolute;
                width: clamp(300px, 28vw, 410px);
                aspect-ratio: 4 / 5;
                border-radius: 18px;
                overflow: hidden;
                background: #0e121a;
                border: 1px solid rgba(248, 214, 152, 0.28);
                box-shadow:
                    0 32px 80px rgba(0, 0, 0, 0.72),
                    0 0 48px rgba(240, 195, 126, 0.12),
                    inset 0 1px 0 rgba(255, 255, 255, 0.16);
                cursor: pointer;
                transition:
                    transform 0.65s cubic-bezier(0.16, 1, 0.3, 1),
                    opacity 0.55s ease,
                    filter 0.55s ease,
                    border-color 0.35s ease,
                    box-shadow 0.45s ease;
                will-change: transform, opacity;
            }

            .wrap-card:hover {
                border-color: rgba(248, 214, 152, 0.62);
                box-shadow:
                    0 36px 90px rgba(0, 0, 0, 0.78),
                    0 0 64px rgba(240, 195, 126, 0.22),
                    inset 0 1px 0 rgba(255, 255, 255, 0.25);
            }

            .wrap-card.is-contain {
                background: #0b0d13;
                padding: 0;
            }

            .wrap-card.has-blur-bg::before {
                content: '';
                position: absolute;
                inset: -20px;
                background-image: var(--card-bg-img);
                background-size: cover;
                background-position: center;
                filter: blur(22px) brightness(0.42) saturate(1.08);
                transform: scale(1.08);
                z-index: 0;
                pointer-events: none;
            }

            .wrap-card.is-active {
                border-color: rgba(240, 195, 126, 0.45);
                box-shadow: 0 32px 80px rgba(0, 0, 0, 0.72), 0 0 42px rgba(240, 195, 126, 0.14);
                cursor: zoom-in;
            }

            .wrap-card img,
            .wrap-card video {
                position: relative;
                z-index: 1;
                display: block;
                width: 100%;
                height: 100%;
                object-fit: cover;
                user-select: none;
                pointer-events: none;
            }

            .wrap-card.is-contain img,
            .wrap-card.is-contain video {
                object-fit: contain;
            }

            .wrap-card-badge {
                position: absolute;
                top: 12px;
                left: 12px;
                z-index: 2;
                padding: 4px 10px;
                border-radius: 9999px;
                background: rgba(7, 8, 11, 0.72);
                backdrop-filter: blur(8px);
                border: 1px solid rgba(255, 255, 255, 0.14);
                font-family: 'JetBrains Mono', monospace;
                font-size: 10px;
                letter-spacing: 0.14em;
                text-transform: uppercase;
                color: #f0c37e;
            }

            /* Right Editorial Details Panel */
            .wrap-info {
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                transition: opacity 0.24s ease, transform 0.24s ease;
            }

            .wrap-info.is-swapping {
                opacity: 0.35;
                transform: translateY(4px);
            }

            .wrap-info-title {
                font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
                font-weight: 300;
                font-size: clamp(2rem, 3.6vw, 3rem);
                line-height: 1.06;
                letter-spacing: -0.03em;
                color: #ffffff;
                margin: 0 0 10px;
            }

            .wrap-info-date {
                font-family: 'JetBrains Mono', monospace;
                font-size: 10.5px;
                letter-spacing: 0.16em;
                text-transform: uppercase;
                color: #f0c37e;
                margin-bottom: 20px;
            }

            .wrap-info-note {
                width: 100%;
                padding: 18px 0 22px;
                border-top: 1px solid rgba(255, 255, 255, 0.12);
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
                margin: 0 0 20px;
                font-family: 'Be Vietnam Pro', 'Inter', sans-serif;
                font-size: 0.96rem;
                line-height: 1.75;
                white-space: pre-line;
                color: rgba(255, 255, 255, 0.86);
            }

            .wrap-spotify-slot {
                width: 100%;
                margin-bottom: 20px;
                display: none;
            }

            .wrap-spotify-slot.is-visible {
                display: block;
            }

            .wrap-spotify-slot iframe {
                display: block;
                width: 100%;
                height: 80px;
                border: 0;
                border-radius: 12px;
                background: rgba(12, 14, 20, 0.8);
            }

            /* Lightbox Zoom Modal for Wrap 2026 Photos */
            .wrap-lightbox {
                position: fixed;
                inset: 0;
                z-index: 9998;
                display: none;
                align-items: center;
                justify-content: center;
                padding: 24px;
                background: rgba(5, 7, 11, 0.88);
                backdrop-filter: blur(12px);
            }

            .wrap-lightbox.is-open {
                display: flex;
            }

            .wrap-lightbox-inner {
                position: relative;
                max-width: min(92vw, 540px);
                max-height: 88vh;
                border-radius: 16px;
                overflow: hidden;
                border: 1px solid rgba(255, 255, 255, 0.16);
                background: #0b0d13;
                box-shadow: 0 32px 90px rgba(0, 0, 0, 0.8);
            }

            .wrap-lightbox-inner img,
            .wrap-lightbox-inner video {
                display: block;
                max-width: 100%;
                max-height: 88vh;
                width: auto;
                height: auto;
                object-fit: contain;
            }

            .wrap-lightbox-close {
                position: fixed;
                top: 22px;
                right: 24px;
                width: 40px;
                height: 40px;
                border-radius: 9999px;
                border: 1px solid rgba(255, 255, 255, 0.2);
                background: rgba(12, 15, 22, 0.85);
                color: #ffffff;
                font-size: 20px;
                line-height: 1;
                cursor: pointer;
                display: grid;
                place-items: center;
                transition: border-color 0.25s ease, color 0.25s ease;
            }

            .wrap-lightbox-close:hover {
                border-color: #f0c37e;
                color: #f0c37e;
            }

            .wrap-nav-controls {
                display: flex;
                align-items: center;
                gap: 10px;
            }

            .wrap-nav-btn {
                padding: 9px 16px;
                border-radius: 9999px;
                border: 1px solid rgba(255, 255, 255, 0.14);
                background: rgba(255, 255, 255, 0.03);
                color: rgba(255, 255, 255, 0.82);
                font-family: 'JetBrains Mono', monospace;
                font-size: 10.5px;
                letter-spacing: 0.12em;
                text-transform: uppercase;
                cursor: pointer;
                transition: border-color 0.25s ease, color 0.25s ease, background-color 0.25s ease;
            }

            .wrap-nav-btn:hover {
                border-color: rgba(240, 195, 126, 0.55);
                color: #f0c37e;
                background: rgba(240, 195, 126, 0.06);
            }

            .wrap-progress-bar {
                width: min(220px, 60%);
                height: 2px;
                margin: 4px auto 0;
                border-radius: 999px;
                background: rgba(255, 255, 255, 0.14);
                overflow: hidden;
            }

            .wrap-progress-fill {
                height: 100%;
                width: 8.333%;
                background: #f0c37e;
                box-shadow: 0 0 12px rgba(240, 195, 126, 0.65);
                transition: width 0.25s ease;
            }

            @media (max-width: 960px) {
                .wrap2026-section {
                    height: 300vh;
                }

                .wrap2026-stage {
                    grid-template-columns: 1fr;
                    gap: 24px;
                }

                .wrap-ruler {
                    flex-direction: row;
                    overflow-x: auto;
                    border-left: none;
                    border-bottom: 1px solid rgba(255, 255, 255, 0.12);
                    padding: 0 0 10px;
                    gap: 6px;
                    scrollbar-width: none;
                }

                .wrap-ruler::-webkit-scrollbar {
                    display: none;
                }

                .wrap-month-tick {
                    padding: 6px 10px;
                    flex-shrink: 0;
                }

                .wrap-month-tick::before {
                    display: none;
                }

                .wrap-section {
                    height: auto !important;
                    min-height: 0 !important;
                }

                .wrap-sticky {
                    position: relative !important;
                    top: auto !important;
                    height: auto !important;
                    padding: 48px 0;
                }

                .wrap-deck-viewport {
                    height: 305px;
                }

                .wrap-card {
                    width: 210px;
                }
            }

            /* ─── 06 · Poetic Quote & Footer ─── */
            .poetic-quote {
                width: 100vw;
                margin-left: calc(50% - 50vw);
                margin-right: calc(50% - 50vw);
                padding: clamp(64px, 8vw, 96px) clamp(24px, 5rem, 88px) 32px;
                background: transparent;
                text-align: left;
            }

            .poetic-quote-inner {
                width: min(100%, 1100px);
                margin: 0 auto;
                padding-bottom: clamp(48px, 6vw, 72px);
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            }

            .poetic-quote blockquote {
                font-family: 'Instrument Serif', Georgia, serif;
                font-style: italic;
                font-size: clamp(1.6rem, 2.75vw, 2.55rem);
                line-height: 1.38;
                letter-spacing: -0.015em;
                color: rgba(255, 255, 255, 0.92);
                text-shadow: 0 0 calc(var(--lumen) * 32px) rgba(255, 222, 162, calc(var(--lumen) * 0.34));
                max-width: 960px;
                text-wrap: balance;
                margin: 0;
            }

            .quote-phrase {
                white-space: nowrap;
            }

            .footer-raw-bottom {
                width: min(100%, 1100px);
                margin: 0 auto;
                padding: 0 0 48px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 16px;
                font-family: 'JetBrains Mono', monospace;
                font-size: 11px;
                letter-spacing: 0.12em;
                text-transform: uppercase;
                color: rgba(255, 255, 255, 0.45);
            }

            .footer-left-raw {
                display: flex;
                align-items: center;
                gap: 12px;
                flex-wrap: wrap;
            }

            .footer-right-raw {
                display: flex;
                align-items: center;
                gap: 24px;
            }

            .footer-right-raw a {
                color: rgba(255, 255, 255, 0.62);
                text-decoration: none;
                transition: color 0.25s ease;
            }

            .footer-right-raw a:hover {
                color: #f0c37e;
            }

            .family-soon-card {
                color: rgba(255, 255, 255, 0.85);
                text-shadow: 0 4px 14px rgba(0, 0, 0, 0.6);
            }

            /* ─── Scroll Reveal & Sparkle ─── */
            .reveal-on-scroll {
                opacity: 0;
                transform: translateY(24px);
                transition: opacity 0.9s cubic-bezier(0.16, 1, 0.3, 1), transform 0.9s cubic-bezier(0.16, 1, 0.3, 1);
            }

            .reveal-on-scroll.revealed {
                opacity: 1;
                transform: translateY(0);
            }

            .delay-100 { transition-delay: 100ms; }
            .delay-200 { transition-delay: 200ms; }
            .delay-300 { transition-delay: 300ms; }

            .sparkle {
                position: absolute;
                width: 8px;
                height: 8px;
                background: #f0c37e;
                pointer-events: none;
                z-index: 9999;
                opacity: 0.7;
                clip-path: polygon(50% 0%, 61% 35%, 98% 35%, 68% 57%, 79% 91%, 50% 70%, 21% 91%, 32% 57%, 2% 35%, 39% 35%);
                animation: fadeSparkle 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            }

            @keyframes fadeSparkle {
                0% { transform: translateY(0) scale(1) rotate(0deg); opacity: 0.7; }
                100% { transform: translateY(-36px) scale(0.1) rotate(180deg); opacity: 0; }
            }

            /* ─── Responsive ─── */
            @media (max-width: 960px) {
                .puzzle-layout,
                .capsule-inner,
                .love-notes-layout,
                .numerology-layout {
                    grid-template-columns: 1fr;
                    gap: 36px;
                }

                .love-notes-copy {
                    position: relative;
                    top: auto;
                }

                .puzzle-visual {
                    align-items: flex-start;
                }

                .numerology-reading {
                    grid-template-columns: 1fr 1fr;
                }

                .birth-chart-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }
            }

            @media (max-width: 768px) {
                .page {
                    padding: 0 20px;
                }

                .main-header {
                    top: 20px;
                    padding: 0 20px;
                }

                .hero-section {
                    padding: 112px 20px 72px;
                }

                .content-section,
                .poetic-quote {
                    padding-left: 20px;
                    padding-right: 20px;
                }

                .quote-break {
                    display: none;
                }

                .section-frame {
                    padding: 48px 0;
                }

                .friend-marquee-section {
                    padding: 48px 0 0;
                }

                .friend-marquee-heading {
                    padding: 0 20px;
                    margin-bottom: 24px;
                }

                .puzzle-board {
                    width: 310px;
                    height: 310px;
                }

                .puzzle-piece {
                    background-size: 310px 310px;
                }

                .notes-grid,
                .num-grid,
                .numerology-reading,
                .pinnacles-detail-grid,
                .numerology-inputs {
                    grid-template-columns: 1fr;
                }

                .pinnacles-grid {
                    grid-template-columns: repeat(2, minmax(0, 1fr));
                }

                .capsule-input-row {
                    flex-direction: column;
                }

                #capsule-btn {
                    min-height: 46px;
                }

                .footer-raw-bottom {
                    flex-direction: column;
                    align-items: flex-start;
                }
            }

            @media (max-width: 350px) {
                .puzzle-board { width: 270px; height: 270px; }
                .puzzle-piece { background-size: 270px 270px; }
            }
        </style>
        @include('partials.google-analytics')
    </head>
    <body>
        <div class="scroll-lumen-bg" aria-hidden="true"></div>
        <canvas class="magic-sky-canvas" id="magic-sky-canvas" aria-hidden="true"></canvas>
        <main class="page">
            <!-- Hero -->
            <section class="hero-section">
                <div class="hero-media">
                    <video autoplay loop muted playsinline preload="auto" class="hero-video-bg">
                        <source src="/tfunnie_hero_clip_0103_0125.mp4" type="video/mp4">
                    </video>
                    <div class="video-overlay"></div>
                </div>

                <header class="main-header">
                    <a href="/" class="logo">takhanhha</a>
                    <nav class="nav-links">
                        <a href="/about" class="nav-link active">ABOUT</a>
                        <a href="#" class="nav-link" onclick="showFamilyComingSoon(event)">FAMILY</a>
                    </nav>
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

            <!-- 01 · Childhood Memory Puzzle Section -->
            <section class="content-section puzzle-section reveal-on-scroll">
                <div class="section-frame">
                    <div class="puzzle-layout">
                        <div class="puzzle-copy">
                            <p class="puzzle-kicker">01 &middot; Things You Wouldn’t Guess</p>
                            <h2 class="section-title">About Me.</h2>
                            <p class="puzzle-intro">Click a piece to reveal a fact.</p>

                            <div id="puzzle-facts-list" class="puzzle-facts-list" aria-live="polite"></div>

                            <div id="puzzle-complete-banner" class="puzzle-complete-banner">
                                <h3>All Facts Unlocked.</h3>
                                <p>(nhớ giữ bí mật nhaaaa)</p>
                            </div>
                        </div>

                        <div class="puzzle-visual">
                            <div class="puzzle-stage">
                                <div class="puzzle-board">
                                    <div class="puzzle-piece" data-index="0" style="background-position: 0% 0%;" onclick="clickPiece(this)"><div class="piece-overlay"></div></div>
                                    <div class="puzzle-piece" data-index="1" style="background-position: 50% 0%;" onclick="clickPiece(this)"><div class="piece-overlay"></div></div>
                                    <div class="puzzle-piece" data-index="2" style="background-position: 100% 0%;" onclick="clickPiece(this)"><div class="piece-overlay"></div></div>
                                    <div class="puzzle-piece" data-index="3" style="background-position: 0% 50%;" onclick="clickPiece(this)"><div class="piece-overlay"></div></div>
                                    <div class="puzzle-piece" data-index="4" style="background-position: 50% 50%;" onclick="clickPiece(this)"><div class="piece-overlay"></div></div>
                                    <div class="puzzle-piece" data-index="5" style="background-position: 100% 50%;" onclick="clickPiece(this)"><div class="piece-overlay"></div></div>
                                    <div class="puzzle-piece" data-index="6" style="background-position: 0% 100%;" onclick="clickPiece(this)"><div class="piece-overlay"></div></div>
                                    <div class="puzzle-piece" data-index="7" style="background-position: 50% 100%;" onclick="clickPiece(this)"><div class="piece-overlay"></div></div>
                                    <div class="puzzle-piece" data-index="8" style="background-position: 100% 100%;" onclick="clickPiece(this)"><div class="piece-overlay"></div></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 02 · Name Surprise Section -->
            <section class="content-section capsule-section reveal-on-scroll">
                <div class="section-frame">
                    <div class="capsule-inner">
                        <div class="capsule-copy">
                            <p class="capsule-kicker">02 &middot; {{ $content['section_kicker'] ?? 'Name check' }}</p>
                            <h2 class="section-title">{{ $content['section_title'] ?? 'Do We Know Each Other?' }}</h2>
                            <p class="capsule-intro">{{ $content['section_intro'] ?? 'Search your name and see a little surprise...' }}</p>
                        </div>

                        <div class="capsule-container">
                            <span class="capsule-input-label">Enter first name or nickname</span>
                            <div class="capsule-input-row">
                                <input type="text" id="capsule-input" placeholder="Type your name..." autocomplete="off">
                                <button id="capsule-btn" onclick="unlockCapsule()">Open letter &#8599;</button>
                            </div>
                        </div>
                    </div>
                    <div class="capsule-results">
                        <div id="capsule-feedback" aria-live="polite"></div>
                    </div>
                </div>
            </section>

            <!-- 03 · Homie Love Notes Section -->
            <section class="content-section love-notes-section reveal-on-scroll">
                <div class="section-frame">
                    <div class="love-notes-layout">
                        <div class="love-notes-copy">
                            <p class="section-label">03 &middot; From my favorite people</p>
                            <h2 class="section-title">Homie<br>Love Notes.</h2>
                            <p class="section-subtitle">A few words from the people who know my heart best.</p>
                        </div>

                        <div class="notes-grid">
                            <div class="note-card reveal-on-scroll">
                                <div class="note-header">
                                    <span class="note-author">anonymous</span>
                                    <span class="note-years">13 years together</span>
                                </div>
                                <p class="note-content">"Overthink a lot n quite sensitive, but... you warm my heart n light my life. U treat me like this friendship is the last thing that u'd hold on to if this sheech world were ending. luv ya mah homie"</p>
                            </div>

                            <div class="note-card reveal-on-scroll delay-100">
                                <div class="note-header">
                                    <span class="note-author">anonymous</span>
                                    <span class="note-years">10 years together</span>
                                </div>
                                <p class="note-content">"The most amazing thing about Hà, is her passionate heart. She's incredibly kind and generous to everyone around her. Hà is someone who always stays calm and strong no matter what she's facing... she's the heart of our group."</p>
                            </div>

                            <div class="note-card reveal-on-scroll delay-200">
                                <div class="note-header">
                                    <span class="note-author">anonymous</span>
                                    <span class="note-years">10 years together</span>
                                </div>
                                <p class="note-content">"This friend is super sweet to talk to... Super friendly and kind hearted. I keep all the little things she does close to heart. She's the one making me realize there's still so much to try out in life. Mad respect."</p>
                            </div>

                            <div class="note-card reveal-on-scroll delay-300">
                                <div class="note-header">
                                    <span class="note-author">anonymous</span>
                                    <span class="note-years">18 years together</span>
                                </div>
                                <p class="note-content">"Ur perfect as you are."</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 04 · Constellation Marquee -->
            <section class="friend-marquee-section reveal-on-scroll" aria-labelledby="friend-marquee-title">
                <div class="friend-marquee-heading">
                    <p class="friend-marquee-kicker">04 &middot; The people in my little universe</p>
                    <h2 class="friend-marquee-title" id="friend-marquee-title">My little constellation.</h2>
                </div>

                <div class="friend-marquee" aria-label="Friend photos moving from right to left">
                    <div class="friend-marquee-track">
                        <div class="friend-marquee-group">
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/thanh_tinh.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c1.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c2.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c3.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c4.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c5.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c6.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c7.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c8.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c9.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c10.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c11.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c13.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c14.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c15.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c16.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c17.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c18.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c19.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c20.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c13.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c14.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c15.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c16.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c17.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c18.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c19.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c20.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c1.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c2.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c3.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c4.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c5.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c6.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c7.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c8.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c9.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c10.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c11.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c13.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c14.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c15.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c16.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c17.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c18.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c19.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c20.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c13.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c14.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c15.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c16.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c17.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c18.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c19.jpg" alt="Friend photo"></div></div>
                            <div class="friend-orbit-card"><div class="friend-face-placeholder has-photo"><img src="/constellation/c20.jpg" alt="Friend photo"></div></div>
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

            {{-- 05 · Numerology (temporarily hidden)
            <section class="content-section numerology-section reveal-on-scroll">
                <div class="section-frame">
                    <div class="numerology-layout">
                        <div class="numerology-copy">
                            <p class="section-label">05 &middot; Numerology Lookup</p>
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
                </div>
            </section>
            --}}

            <!-- 05 · Wrap 2026 -->
            <section class="wrap2026-section" id="wrap-2026" aria-label="Wrap 2026 timeline">
                <div class="wrap2026-sticky">
                    <div class="wrap2026-frame">
                        <div class="wrap2026-top">
                            <div>
                                <span class="section-kicker">05 &middot; 2026 Rewind</span>
                                <h2 class="section-title">Wrap 2026.</h2>
                            </div>
                            <span class="wrap2026-hint">Scroll or click to flip moments</span>
                        </div>

                        <div class="wrap2026-stage">
                            <nav class="wrap-ruler" id="wrap-ruler" aria-label="2026 moments"></nav>

                            <div class="wrap-deck-viewport" id="wrap-deck"></div>

                            <div class="wrap-info" id="wrap-info">
                                <h3 class="wrap-info-title" id="wrap-info-title">Moment 01</h3>
                                <div class="wrap-info-date" id="wrap-info-date">2026 ARCHIVE &middot; 01 / 16</div>
                                <p class="wrap-info-note" id="wrap-info-note">I chose to open 2026 with a photo of my &lsquo;lil baby sis&rsquo;, a reminder of the genuine love I gave and received at the start of the year.</p>
                                <div class="wrap-spotify-slot" id="wrap-spotify-slot"></div>
                                <div class="wrap-nav-controls">
                                    <button type="button" class="wrap-nav-btn" id="wrap-prev-btn">&larr; Prev</button>
                                    <button type="button" class="wrap-nav-btn" id="wrap-next-btn">Next &rarr;</button>
                                </div>
                            </div>
                        </div>

                        <div class="wrap-progress-bar" aria-hidden="true">
                            <div class="wrap-progress-fill" id="wrap-progress-fill"></div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="wrap-lightbox" id="wrap-lightbox" role="dialog" aria-modal="true" aria-label="Full photo preview">
                <button type="button" class="wrap-lightbox-close" id="wrap-lightbox-close" aria-label="Close preview">&times;</button>
                <div class="wrap-lightbox-inner">
                    <img id="wrap-lightbox-img" src="" alt="Wrap 2026 memory">
                    <video id="wrap-lightbox-video" controls playsinline loop style="display: none;"></video>
                </div>
            </div>

            <!-- 06 · Poetic Quote -->
            <section class="poetic-quote reveal-on-scroll">
                <div class="poetic-quote-inner">
                    <span class="section-kicker">06 &middot; High on life</span>
                    <blockquote>
                        Please uplift people around you.<br class="quote-break">
                        Make them seen. Make them heard. Include them. Love them.<br class="quote-break">
                        <span class="quote-phrase">Just do it.</span> <span class="quote-phrase">Later, people die.</span>
                    </blockquote>
                </div>
            </section>

            <footer class="footer-raw-bottom">
                <div class="footer-left-raw"><span>&copy; 2026 KhanhHa</span><span>&middot;</span><span>Based in Da Nang, Vietnam</span></div>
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
                "Năm lớp 12, mình là đứa đầu tiên bị hạnh kiểm khá để làm gương cho trường - vì đem đồ ăn (xoài lắc) vào lớp",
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
                                    <strong>Matched Dispatch</strong>
                                    <span>Private Archive</span>
                                </div>
                                <div class="letter-body">${renderLetterBody(person.body)}</div>
                            </div>
                        </div>
                    </div>
                `;
                requestAnimationFrame(() => {
                    letter.classList.add('is-open');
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

                // ─── 05 · Wrap 2026 Sticky 3D Deck ───
                const WRAP_2026_MONTHS = [
                    { code: 'JAN', month: 'January', title: 'January', date: '01 JAN 2026 · 01:26 AM', note: "I chose to open 2026 with a pic of my 'lil baby sis', a reminder of the genuine love i gave and received at the start of the yr.", img: '/wrap2026/01.jpg?v=2', fit: 'contain' },
                    { code: 'JAN', month: 'January', title: 'January', date: 'JAN 2026 · 02 / 02', note: "I thought love wasn't that hard, so I got a little greedy and asked Ông Táo for both love and career success this year (heheeeeeee)", img: '/wrap2026/01-2.jpg?v=3', fit: 'contain', bg: '#240000' },
                    { code: 'FEB', month: 'February', title: 'February', date: 'FEB 2026 · CHAPTER 02', note: "So busy that I only had the last two days of the year to get things ready. But if 2027 could be just as busy, I'd happily sign up for it again (điêu đó)", img: '/wrap2026/02.jpg?v=2', fit: 'contain' },
                    { code: 'MAR', month: 'March', title: 'March', date: 'MAR 2026 · CHAPTER 03', note: '', img: '/wrap2026/03.jpg', fit: 'cover', spotifyTrackId: '3qhlB30KknSejmIvZZLjOD' },
                    { code: 'APR', month: 'April', title: 'April', date: 'APR 2026 · CHAPTER 04', note: "my four little ones. i teach them english for free, ngl i stress them out a lot tho. if u ask them who they're most scared of in the family rn, it's def me.\na little flex, this is one of my biggest wins in 2026. they knew zero english at first, and now they're picking it up so fast and doing great!\nso proud of u guys, hehe 💚", img: '/wrap2026/04.jpg', fit: 'cover' },
                    { code: 'MAY', month: 'May', title: 'May', date: 'MAY 2026 · CHAPTER 05', note: 'Về quê - my ABSOLUTE favorite part of 2026', img: '/wrap2026/05.jpg', fit: 'cover' },
                    { code: 'JUN', month: 'June', title: 'June', date: 'JUN 2026 · CHAPTER 06', note: "Actually: 'Vẫn như lúc trước, nhưng KIÊN CƯỜNG hơn'", img: '/wrap2026/06.jpg', fit: 'cover' },
                    { code: 'JUL', month: 'July', title: 'July', date: 'JUL 2026 · CHAPTER 07', note: 'Off social for a bitttttt, cuz I gotta focus on what I need to do', img: '/wrap2026/07.jpg', fit: 'cover' },
                    { code: 'AUG', month: 'August', title: 'August', date: 'AUG 2026 · CHAPTER 08', note: "no pics cuz i didn't take any, but met up w my mentor way more this yr than before.\n\nanh Thắng, a big bro, teacher, fairy godfather, whatever u wanna call him. thank god for him tbh, made my year so so so much lighter.\n\nwe didn't even work on any projects together and he never gave me a straight answer, just small hints so i could figure it out myself. so lucky, i'm actually so so so lucky and superrrrrrrrrr grateful.", img: '/wrap2026/08.jpg', fit: 'cover' },
                    { code: 'SEP', month: 'September', title: 'September', date: 'SEP 2026 · CHAPTER 09', note: 'unlocked a new friendship this year, truly appreciate it', img: '/wrap2026/09.jpg', fit: 'cover' },
                    { code: 'OCT', month: 'October', title: 'October', date: 'OCT 2026 · CHAPTER 10', note: 'probably the last time all 4 of us hang out together this year', img: '/wrap2026/10.jpg', fit: 'cover' },
                    { code: 'NOV', month: 'November', title: 'November', date: 'NOV 2026 · CHAPTER 11', note: "being around these kids is such a fun highlight of my yr. they're super smart, kind, nice, and literally work hard play hard", img: '/wrap2026/11.jpg', fit: 'cover' },
                    { code: 'DEC', month: 'December', title: 'December', date: 'DEC 2026 · 01 / 04', note: "just the queen of working at 'cà phê cóc'. Fa has her grade 10 exam this yr so she goes to extra classes all the time. i drive her every day, so i just sit at random street coffee shops nearby to work. pretty sure i've tried every cà phê cóc in DN this year 🌝", img: '/wrap2026/12.jpg', fit: 'cover' },
                    { code: 'DEC', month: 'December', title: 'December', date: 'DEC 2026 · 02 / 04', note: "when they were super stressed, i was just as stressed cuz i was studying for the high school exam w them ((=  and once again, i gotta admit u guys are actually so 'BÁ KHÍ'", img: '/wrap2026/12-2.jpg', fit: 'cover' },
                    { code: 'DEC', month: 'December', title: 'December', date: 'DEC 2026 · 03 / 04', note: "when i fell into the sea, the first thing they asked was 'where's the paddle Ha, dont lose it or we gotta pay for it' =)) (jk, cuz im the one who's gonna leave them out in the ocean lol)", img: '/wrap2026/12-3.jpg', fit: 'cover' },
                    { code: 'DEC', month: 'December', title: 'December', date: 'DEC 2026 · 04 / 04', note: "idk how to explain it, but i got super stressed for no reason, maybe cuz i was too busy, or life was too peaceful for too long until i couldn't take it anymore. tbh it was a really hard time to get through, even tho nothing bad happened before that. felt like i was getting depressed. ugh thinking back still makes it hard to breathe, even now, i close my eyes and still feel it.", img: '/wrap2026/12-4.jpg', fit: 'cover' },
                    { code: 'DEC', month: 'December', title: 'December', date: 'DEC 2026', note: 'i love watching fireworks, wanna watch together?', video: '/wrap2026/fireworks.mp4', type: 'video', fit: 'cover' },
                    { code: 'DEC', month: 'December', title: 'December', date: 'DEC 2026', note: "what pulled me outta my depression is going back to my dad's hometown", img: '/wrap2026/19.jpg', fit: 'cover' },
                    { code: 'DEC', month: 'December', title: 'December', date: 'DEC 2026', note: "u guys are gonna see me at the pub way more than at my desk, and stepping outta the house at 10 pm instead of having to be home by 10, well...", img: '/wrap2026/20.jpg', fit: 'cover' },
                    { code: 'DEC', month: 'December', title: 'December', date: 'DEC 2026', note: "honoring my ancestors every year. i pray for a lot of things, but what matters most is just wishing them peace.", img: '/wrap2026/21.jpg', fit: 'cover' },
                    { code: 'DEC', month: 'December', title: 'December', date: 'DEC 2026', note: "tbh this was the year i traveled the most, waking up in a new hotel every night, and i kinda love this hobby 🌝", img: '/wrap2026/22.jpg', fit: 'cover' },
                    { code: 'DEC', month: 'December', title: 'December', date: 'DEC 2026', note: "yep, nothing boosts my mood like watching sports. i look up to them so much, really hoping to see them in person next year.", img: '/wrap2026/23.jpg', fit: 'cover' },
                    { code: 'DEC', month: 'December', title: 'December', date: 'DEC 2026', note: "using my 'con gái mẹ Thuý' privilege to experience things only she can give. i met real life superheroes who don't wear capes\n(no pics btw, cuz i never take photos during important moments anyway .-.)", img: '/wrap2026/24.jpg', fit: 'cover' },
                    { code: 'DEC', month: 'December', title: 'December', date: 'DEC 2026', note: "my first collab project ever. tbh, this idea came to me while i was driving (always hehe), then i felt this sudden urge to start right away. and luckily, the person i wanted to team up with said yes, such a crazy year.", img: '/wrap2026/25.jpg', fit: 'cover' },
                    { code: 'DEC', month: 'December', title: 'December', date: 'DEC 2026', note: "hangout with my boss's wife, yep, i'm just that loved 💕", img: '/wrap2026/26.jpg', fit: 'cover' },
                    { code: 'DEC', month: 'December', title: 'December', date: 'DEC 2026', note: "one thing on my wish list was learning the piano to play for the kids, and i acutally did itttt", img: '/wrap2026/27.jpg', fit: 'cover' },
                    { code: 'DEC', month: 'December', title: 'December', date: 'DEC 2026', note: "somehow all the friends i made this year are from different countries, so many fun stories to tell", img: '/wrap2026/28.jpg', fit: 'cover' },
                    { code: 'DEC', month: 'December', title: 'December', date: 'DEC 2026', note: "my hero", img: '/wrap2026/29.jpg', fit: 'cover' },
                    { code: 'DEC', month: 'December', title: 'December', date: 'DEC 2026', note: "got my project to top 1 on gg job postings, plus a few other achievements, yupp. whenever my mood drops, they lift me right back up", img: '/wrap2026/30.jpg', fit: 'cover' },
                    { code: 'DEC', month: 'December', title: 'December', date: 'DEC 2026', note: "with my crazy schedule where day and night don't even matter anymore, health is definitely the top priority. i finally accepted eating more to have the strength to fight through it, and honestly, my mom's cooking is just so so so sooooo good.", img: '/wrap2026/31.jpg', fit: 'cover' },
                    { code: 'DEC', month: 'December', title: 'December', date: 'DEC 2026', note: "well, there's still a lot to wrap up, but this year has been crazily busy for me. what i did best was definitely being 'con gái lớn mẹ Thuý', stepping into mom's shoes and handling everything she used to do, for her, and for our family while chasing my own goals side by side. so well, it was hectic for sure, but so worth it. i did things i never thought i could, and i've already mapped out a super clear plan for next year. gotta remind myself that no effort goes without results, and no sacrifice ever comes easy.\ntoo proud of you khanh ha, you did a really really really amazing year again.", img: '/wrap2026/32.jpg', fit: 'cover' },
                    { code: 'DEC', month: 'December', title: 'December', date: 'DEC 2026', note: "my first collab project ever. tbh, this idea came to me while i was driving (always hehe), then i felt this sudden urge to start right away. and luckily, the person i wanted to team up with said yes, such a crazy year.", img: '/wrap2026/25.jpg', fit: 'cover' },
                    { code: 'DEC', month: 'December', title: 'December', date: 'DEC 2026', note: "hangout with my boss's wife, yep, i'm just that loved 💕", img: '/wrap2026/26.jpg', fit: 'cover' },
                    { code: 'DEC', month: 'December', title: 'December', date: 'DEC 2026', note: "one thing on my wish list was learning the piano to play for the kids, and i acutally did itttt", img: '/wrap2026/27.jpg', fit: 'cover' },
                    { code: 'DEC', month: 'December', title: 'December', date: 'DEC 2026', note: "somehow all the friends i made this year are from different countries, so many fun stories to tell", img: '/wrap2026/28.jpg', fit: 'cover' },
                    { code: 'DEC', month: 'December', title: 'December', date: 'DEC 2026', note: "my hero", img: '/wrap2026/29.jpg', fit: 'cover' },
                    { code: 'DEC', month: 'December', title: 'December', date: 'DEC 2026', note: "got my project to top 1 on gg job postings, plus a few other achievements, yupp. whenever my mood drops, they lift me right back up", img: '/wrap2026/30.jpg', fit: 'cover' },
                    { code: 'DEC', month: 'December', title: 'December', date: 'DEC 2026', note: "with my crazy schedule where day and night don't even matter anymore, health is definitely the top priority. i finally accepted eating more to have the strength to fight through it, and honestly, my mom's cooking is just so so so sooooo good.", img: '/wrap2026/31.jpg', fit: 'cover' },
                    { code: 'DEC', month: 'December', title: 'December', date: 'DEC 2026', note: "well, there's still a lot to wrap up, but this year has been crazily busy for me. what i did best was definitely being 'con gái lớn mẹ Thuý', stepping into mom's shoes and handling everything she used to do, for her, and for our family while chasing my own goals side by side. so well, it was hectic for sure, but so worth it. i did things i never thought i could, and i've already mapped out a super clear plan for next year. gotta remind myself that no effort goes without results, and no sacrifice ever comes easy.\ntoo proud of you khanh ha, you did a really really really amazing year again.", img: '/wrap2026/32.jpg', fit: 'cover' },
                ];

                const wrapSection = document.getElementById('wrap-2026');
                const wrapRuler = document.getElementById('wrap-ruler');
                const wrapDeck = document.getElementById('wrap-deck');
                const wrapInfo = document.getElementById('wrap-info');
                const wrapInfoTitle = document.getElementById('wrap-info-title');
                const wrapInfoDate = document.getElementById('wrap-info-date');
                const wrapInfoNote = document.getElementById('wrap-info-note');
                const wrapSpotifySlot = document.getElementById('wrap-spotify-slot');
                const wrapProgressFill = document.getElementById('wrap-progress-fill');
                const wrapPrevBtn = document.getElementById('wrap-prev-btn');
                const wrapNextBtn = document.getElementById('wrap-next-btn');
                const wrapLightbox = document.getElementById('wrap-lightbox');
                const wrapLightboxImg = document.getElementById('wrap-lightbox-img');
                const wrapLightboxVideo = document.getElementById('wrap-lightbox-video');
                const wrapLightboxClose = document.getElementById('wrap-lightbox-close');

                if (wrapSection && wrapRuler && wrapDeck) {
                    let activeWrapIndex = 0;

                    const closeWrapLightbox = () => {
                        wrapLightbox?.classList.remove('is-open');
                        if (wrapLightboxVideo) {
                            wrapLightboxVideo.pause();
                            wrapLightboxVideo.removeAttribute('src');
                            wrapLightboxVideo.load();
                        }
                    };
                    const openWrapLightbox = (item) => {
                        if (!wrapLightbox) return;
                        if (item.type === 'video' && wrapLightboxVideo) {
                            if (wrapLightboxImg) wrapLightboxImg.style.display = 'none';
                            wrapLightboxVideo.style.display = 'block';
                            wrapLightboxVideo.src = item.video;
                            wrapLightboxVideo.play().catch(() => {});
                        } else if (wrapLightboxImg) {
                            if (wrapLightboxVideo) {
                                wrapLightboxVideo.pause();
                                wrapLightboxVideo.style.display = 'none';
                            }
                            wrapLightboxImg.style.display = 'block';
                            wrapLightboxImg.src = item.img;
                            wrapLightboxImg.alt = `${item.month} 2026`;
                        }
                        wrapLightbox.classList.add('is-open');
                    };

                    wrapLightboxClose?.addEventListener('click', closeWrapLightbox);
                    wrapLightbox?.addEventListener('click', (e) => {
                        if (e.target === wrapLightbox) closeWrapLightbox();
                    });
                    document.addEventListener('keydown', (e) => {
                        if (e.key === 'Escape') closeWrapLightbox();
                    });

                    const totalMoments = WRAP_2026_MONTHS.length;
                    const pad2 = (n) => String(n).padStart(2, '0');

                    const tickButtons = WRAP_2026_MONTHS.map((_, idx) => {
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'wrap-month-tick';
                        btn.setAttribute('aria-label', `Moment ${pad2(idx + 1)}`);
                        btn.innerHTML = `<span class="wrap-tick-dot"></span><span>${pad2(idx + 1)}</span>`;
                        btn.addEventListener('click', () => scrollToWrapMonth(idx));
                        wrapRuler.appendChild(btn);
                        return btn;
                    });

                    const cardNodes = WRAP_2026_MONTHS.map((item, idx) => {
                        const card = document.createElement('div');
                        card.className = `wrap-card${item.fit === 'contain' ? ' is-contain' : ''}`;
                        if (item.bg) {
                            card.style.background = item.bg;
                        } else if (item.fit === 'contain') {
                            card.classList.add('has-blur-bg');
                            card.style.setProperty('--card-bg-img', `url("${item.img}")`);
                        }
                        const mediaHtml = item.type === 'video'
                            ? `<video src="${item.video}" autoplay loop muted playsinline preload="metadata"></video>`
                            : `<img src="${item.img}" alt="2026 moment ${pad2(idx + 1)}" decoding="async"${item.pos ? ` style="object-position: ${item.pos};"` : ''}>`;
                        card.innerHTML = `
                            ${mediaHtml}
                            <span class="wrap-card-badge">${pad2(idx + 1)} / ${pad2(totalMoments)}</span>
                        `;
                        card.addEventListener('click', () => {
                            if (idx !== activeWrapIndex) {
                                scrollToWrapMonth(idx);
                            } else {
                                openWrapLightbox(item);
                            }
                        });
                        wrapDeck.appendChild(card);
                        return card;
                    });

                    const updateWrapStage = (index, rawProgress = null) => {
                        activeWrapIndex = Math.max(0, Math.min(WRAP_2026_MONTHS.length - 1, index));
                        const isMobile = window.innerWidth <= 960;

                        cardNodes.forEach((card, i) => {
                            const delta = i - activeWrapIndex;
                            const absDelta = Math.abs(delta);
                            card.classList.toggle('is-active', delta === 0);
                            const vid = card.querySelector('video');
                            if (vid) {
                                if (delta === 0) vid.play().catch(() => {});
                                else vid.pause();
                            }

                            if (absDelta > 4) {
                                card.style.opacity = '0';
                                card.style.pointerEvents = 'none';
                                card.style.transform = `translate3d(${delta * 40}px, ${delta * -12}px, -420px) scale(0.65)`;
                                return;
                            }

                            const xStep = isMobile ? 28 : 48;
                            const yStep = isMobile ? -10 : -18;
                            const zStep = isMobile ? 65 : 95;
                            const scale = Math.max(0.66, 1 - absDelta * 0.085);
                            const rotateY = isMobile ? -8 : -14;

                            card.style.zIndex = String(30 - absDelta);
                            card.style.opacity = String(Math.max(0.14, 1 - absDelta * 0.23));
                            card.style.filter = `brightness(${Math.max(0.32, 1 - absDelta * 0.22)})`;
                            card.style.pointerEvents = absDelta <= 3 ? 'auto' : 'none';
                            card.style.transform = `translate3d(${delta * xStep}px, ${delta * yStep}px, ${-absDelta * zStep}px) rotateY(${rotateY}deg) scale(${scale})`;
                        });

                        const current = WRAP_2026_MONTHS[activeWrapIndex];
                        const numLabel = pad2(activeWrapIndex + 1);

                        tickButtons.forEach((btn, i) => {
                            btn.classList.toggle('is-active', i === activeWrapIndex);
                        });
                        if (wrapInfoTitle) wrapInfoTitle.textContent = `Moment ${numLabel}`;
                        if (wrapInfoDate) wrapInfoDate.textContent = `2026 ARCHIVE · ${numLabel} / ${pad2(totalMoments)}`;
                        if (wrapInfoNote) {
                            wrapInfoNote.textContent = current.note || '';
                            wrapInfoNote.style.display = current.note ? '' : 'none';
                        }

                        if (wrapSpotifySlot) {
                            const nextTrack = current.spotifyTrackId || '';
                            if (nextTrack) {
                                if (wrapSpotifySlot.dataset.trackId !== nextTrack) {
                                    wrapSpotifySlot.dataset.trackId = nextTrack;
                                    wrapSpotifySlot.innerHTML = `<iframe src="https://open.spotify.com/embed/track/${nextTrack}?utm_source=generator&theme=0" allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" loading="lazy" title="Spotify preview"></iframe>`;
                                }
                                wrapSpotifySlot.classList.add('is-visible');
                            } else {
                                wrapSpotifySlot.classList.remove('is-visible');
                                wrapSpotifySlot.dataset.trackId = '';
                                wrapSpotifySlot.innerHTML = '';
                            }
                        }

                        if (wrapProgressFill) {
                            const pct = rawProgress !== null
                                ? Math.max(8.33, rawProgress * 100)
                                : ((activeWrapIndex + 1) / WRAP_2026_MONTHS.length) * 100;
                            wrapProgressFill.style.width = `${pct.toFixed(2)}%`;
                        }
                    };

                    let isProgrammaticWrapScroll = false;
                    let wrapLockTimer = null;

                    function scrollToWrapMonth(idx) {
                        const targetIdx = Math.max(0, Math.min(WRAP_2026_MONTHS.length - 1, idx));
                        isProgrammaticWrapScroll = true;
                        clearTimeout(wrapLockTimer);
                        wrapLockTimer = setTimeout(() => {
                            isProgrammaticWrapScroll = false;
                        }, 650);

                        const ratio = targetIdx / (WRAP_2026_MONTHS.length - 1);
                        updateWrapStage(targetIdx, ratio);

                        if (window.innerWidth <= 900) return;

                        const sectionTop = wrapSection.getBoundingClientRect().top + window.scrollY;
                        const maxTravel = Math.max(1, wrapSection.offsetHeight - window.innerHeight);
                        const targetY = sectionTop + ratio * maxTravel;
                        window.scrollTo({ top: targetY, behavior: 'smooth' });
                    }

                    const syncWrapWithScroll = () => {
                        if (window.innerWidth <= 900) return;
                        if (isProgrammaticWrapScroll) return;
                        const rect = wrapSection.getBoundingClientRect();
                        const maxTravel = Math.max(1, wrapSection.offsetHeight - window.innerHeight);
                        const scrolled = Math.min(maxTravel, Math.max(0, -rect.top));
                        const progress = scrolled / maxTravel;
                        const nextIndex = Math.round(progress * (WRAP_2026_MONTHS.length - 1));
                        if (nextIndex !== activeWrapIndex) {
                            updateWrapStage(nextIndex, progress);
                        } else if (wrapProgressFill) {
                            const pct = Math.max(8.33, progress * 100);
                            wrapProgressFill.style.width = `${pct.toFixed(2)}%`;
                        }
                    };

                    updateWrapStage(0, 0);
                    window.addEventListener('scroll', syncWrapWithScroll, { passive: true });
                    window.addEventListener('resize', () => updateWrapStage(activeWrapIndex), { passive: true });

                    wrapPrevBtn?.addEventListener('click', () => scrollToWrapMonth(activeWrapIndex - 1));
                    wrapNextBtn?.addEventListener('click', () => scrollToWrapMonth(activeWrapIndex + 1));

                    let touchStartX = null;
                    wrapDeck.addEventListener('touchstart', (e) => {
                        touchStartX = e.touches[0]?.clientX ?? null;
                    }, { passive: true });
                    wrapDeck.addEventListener('touchend', (e) => {
                        if (touchStartX === null) return;
                        const dx = (e.changedTouches[0]?.clientX ?? touchStartX) - touchStartX;
                        touchStartX = null;
                        if (Math.abs(dx) > 36) {
                            scrollToWrapMonth(activeWrapIndex + (dx < 0 ? 1 : -1));
                        }
                    }, { passive: true });
                }

                // Scroll-driven fairytale illumination (--lumen: 0 -> 1) + floating golden lanterns & starlight
                let targetLumen = 0;
                let currentLumen = 0;
                const computeTargetLumen = () => {
                    const maxScroll = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
                    const raw = Math.min(1, Math.max(0, window.scrollY / maxScroll));
                    targetLumen = Math.min(1, Math.pow(raw, 0.65));
                };
                computeTargetLumen();
                currentLumen = targetLumen;
                document.documentElement.style.setProperty('--lumen', currentLumen.toFixed(4));
                window.addEventListener('scroll', computeTargetLumen, { passive: true });
                window.addEventListener('resize', computeTargetLumen, { passive: true });

                const canvas = document.getElementById('magic-sky-canvas');
                const ctx = canvas?.getContext('2d');
                if (canvas && ctx) {
                    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                    let width = 0;
                    let height = 0;
                    let dpr = 1;

                    const resizeCanvas = () => {
                        dpr = Math.min(window.devicePixelRatio || 1, 2);
                        width = window.innerWidth;
                        height = window.innerHeight;
                        canvas.width = Math.floor(width * dpr);
                        canvas.height = Math.floor(height * dpr);
                        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
                    };
                    resizeCanvas();
                    window.addEventListener('resize', resizeCanvas, { passive: true });

                    const stars = Array.from({ length: 42 }, (_, i) => ({
                        x: Math.random(),
                        y: Math.random() * 0.88,
                        size: i % 6 === 0 ? 3.2 + Math.random() * 2.2 : 0.8 + Math.random() * 1.4,
                        isDiamond: i % 6 === 0,
                        phase: Math.random() * Math.PI * 2,
                        speed: 0.7 + Math.random() * 1.3,
                        warm: i % 3 !== 0,
                    }));

                    const lanterns = Array.from({ length: 24 }, (_, i) => {
                        const depth = 0.3 + Math.random() * 0.7;
                        return {
                            x: Math.random(),
                            y: Math.random(),
                            depth,
                            w: (8 + Math.random() * 10) * depth,
                            h: (12 + Math.random() * 14) * depth,
                            vy: (0.012 + Math.random() * 0.018) * depth,
                            swayAmp: 0.008 + Math.random() * 0.014,
                            swaySpeed: 0.4 + Math.random() * 0.7,
                            phase: Math.random() * Math.PI * 2,
                            threshold: (i / 24) * 0.72,
                        };
                    });

                    const drawDiamondStar = (x, y, r, alpha, warm) => {
                        ctx.save();
                        ctx.translate(x, y);
                        ctx.fillStyle = warm
                            ? `rgba(255, 228, 168, ${alpha})`
                            : `rgba(255, 255, 255, ${alpha})`;
                        ctx.beginPath();
                        ctx.moveTo(0, -r * 2.1);
                        ctx.quadraticCurveTo(0, 0, r * 2.1, 0);
                        ctx.quadraticCurveTo(0, 0, 0, r * 2.1);
                        ctx.quadraticCurveTo(0, 0, -r * 2.1, 0);
                        ctx.quadraticCurveTo(0, 0, 0, -r * 2.1);
                        ctx.fill();
                        ctx.restore();
                    };

                    const drawLantern = (l, t, activeStrength) => {
                        const px = (l.x + Math.sin(t * l.swaySpeed + l.phase) * l.swayAmp) * width;
                        const py = l.y * height;
                        const glowRadius = l.h * 3.2;

                        const halo = ctx.createRadialGradient(px, py, 0, px, py, glowRadius);
                        halo.addColorStop(0, `rgba(255, 232, 168, ${0.42 * activeStrength})`);
                        halo.addColorStop(0.35, `rgba(248, 186, 92, ${0.2 * activeStrength})`);
                        halo.addColorStop(1, 'rgba(240, 160, 60, 0)');
                        ctx.fillStyle = halo;
                        ctx.beginPath();
                        ctx.arc(px, py, glowRadius, 0, Math.PI * 2);
                        ctx.fill();

                        const lw = l.w;
                        const lh = l.h;
                        const bodyGrad = ctx.createLinearGradient(px, py - lh / 2, px, py + lh / 2);
                        bodyGrad.addColorStop(0, `rgba(246, 178, 86, ${0.58 * activeStrength})`);
                        bodyGrad.addColorStop(0.55, `rgba(255, 224, 152, ${0.78 * activeStrength})`);
                        bodyGrad.addColorStop(1, `rgba(255, 248, 214, ${0.9 * activeStrength})`);

                        ctx.save();
                        ctx.beginPath();
                        if (ctx.roundRect) {
                            ctx.roundRect(px - lw / 2, py - lh / 2, lw, lh, Math.min(4, lw * 0.28));
                        } else {
                            ctx.rect(px - lw / 2, py - lh / 2, lw, lh);
                        }
                        ctx.fillStyle = bodyGrad;
                        ctx.fill();
                        ctx.restore();
                    };

                    let lastTime = performance.now();
                    const renderSky = (now) => {
                        const dt = Math.min(0.05, (now - lastTime) / 1000);
                        lastTime = now;
                        const t = now / 1000;

                        if (Math.abs(targetLumen - currentLumen) > 0.0005) {
                            currentLumen += (targetLumen - currentLumen) * 0.12;
                            document.documentElement.style.setProperty('--lumen', currentLumen.toFixed(4));
                        }

                        ctx.clearRect(0, 0, width, height);

                        // Gentle twinkling fairy-tale starlight
                        const starVisibility = 0.2 + currentLumen * 0.8;
                        for (const s of stars) {
                            const pulse = reducedMotion ? 0.75 : 0.45 + 0.55 * Math.sin(t * s.speed + s.phase);
                            const alpha = Math.min(0.85, pulse * starVisibility * (s.isDiamond ? 0.85 : 0.55));
                            const sx = s.x * width;
                            const sy = s.y * height;
                            if (s.isDiamond) {
                                drawDiamondStar(sx, sy, s.size, alpha, s.warm);
                            } else {
                                ctx.fillStyle = s.warm
                                    ? `rgba(255, 232, 180, ${alpha})`
                                    : `rgba(235, 242, 255, ${alpha})`;
                                ctx.beginPath();
                                ctx.arc(sx, sy, s.size, 0, Math.PI * 2);
                                ctx.fill();
                            }
                        }

                        // Floating Tangled-inspired golden lanterns awakening as you scroll down
                        for (const l of lanterns) {
                            if (!reducedMotion) {
                                l.y -= l.vy * dt;
                                if (l.y < -0.1) {
                                    l.y = 1.08;
                                    l.x = Math.random();
                                }
                            }
                            const unlock = Math.min(1, Math.max(0, (currentLumen - l.threshold) / 0.32));
                            if (unlock > 0.01) {
                                const twinkle = reducedMotion ? 1 : 0.88 + 0.12 * Math.sin(t * 1.4 + l.phase);
                                drawLantern(l, t, unlock * l.depth * twinkle * 0.9);
                            }
                        }

                        if (!reducedMotion) {
                            requestAnimationFrame(renderSky);
                        }
                    };

                    if (reducedMotion) {
                        renderSky(performance.now());
                    } else {
                        requestAnimationFrame(renderSky);
                    }
                }
            });
        </script>
    </body>
</html>
