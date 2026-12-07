<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="KhanhHa — growth marketer, builder, and occasional overthinker based in Da Nang.">

    <title>About Khanh Ha</title>

    @fonts

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&family=Outfit:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600&family=Instrument+Serif:ital@0;1&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&family=Quicksand:wght@600&display=swap');

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            background-color: #07080b;
        }

        body {
            margin: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #07080b;
            color: #ffffff;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        html,
        body {
            max-width: 100%;
            min-height: 100%;
        }

        /* ─── Fixed Background ─── */
        .fixed-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: 1;
            background: #07080b;
            overflow: hidden;
            pointer-events: none;
        }

        .indochine-glow-1,
        .indochine-glow-2 {
            display: none;
        }

        /* ─── Page Container ─── */
        .page {
            position: relative;
            z-index: 10;
            width: 100%;
            margin: 0 auto;
            padding: 0 clamp(24px, 5rem, 88px) 0;
            min-height: 100vh;
            background: transparent;
        }

        @media (max-width: 768px) {
            .page {
                padding: 0 20px 0;
            }
        }

        /* ─── Header ─── */
        .main-header {
            position: absolute;
            top: 32px;
            left: 0;
            right: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            z-index: 20;
            margin-bottom: 0;
            padding: 0 clamp(24px, 5rem, 88px);
            background: transparent;
            opacity: 0;
            transform: translateY(-10px);
            animation: headerReveal 1s cubic-bezier(0.16, 1, 0.3, 1) 0.2s forwards;
        }

        @keyframes headerReveal {
            to {
                opacity: 1;
                transform: translateY(0);
            }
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

        .logo:hover {
            opacity: 0.82;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        @media (max-width: 768px) {
            .nav-links {
                display: flex;
                gap: 20px;
            }
        }

        .nav-link {
            text-decoration: none;
            font-family: 'Inter', sans-serif;
            font-size: 11.5px;
            color: rgba(255, 255, 255, 0.78);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            position: relative;
            padding: 4px 0;
            transition: color 0.25s ease;
            text-shadow: 0 2px 14px rgba(0, 0, 0, 0.35);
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
            background: #ffffff;
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .nav-link:hover::after {
            transform: scaleX(1);
            transform-origin: left;
        }

        .nav-link.active {
            font-weight: 600;
            color: #ffffff;
        }

        .nav-link.active::after {
            transform: scaleX(1);
        }

        .btn-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #121212;
            color: #fff;
            text-decoration: none;
            border-radius: 9999px;
            font-size: 14px;
            font-weight: 500;
            padding: 10px 24px;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            border: 1px solid transparent;
        }

        .btn-pill:hover {
            background: #2a2a2a;
            transform: translateY(-1px);
        }

        /* ─── Content Container ─── */
        .content-wrap {
            background: transparent;
            backdrop-filter: none;
            -webkit-backdrop-filter: none;
            border-radius: 0;
            width: 100%;
            position: relative;
            z-index: 20;
            box-shadow: none;
        }

        .page-inner {
            width: 100%;
            margin: 0 auto;
            padding: 0;
        }

        @media (max-width: 768px) {
            .page-inner {
                width: calc(100vw - 40px);
                max-width: calc(100vw - 40px);
                padding: 0;
            }
        }

        /* ─── Hero Section ─── */
        .hero-section {
            position: relative;
            min-height: 100svh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            width: 100vw;
            margin-left: calc(50% - 50vw);
            margin-right: calc(50% - 50vw);
            padding: 120px clamp(24px, 5rem, 88px) 96px;
            text-align: left;
            background: #0b0d10;
            overflow: hidden;
        }

        .hero-media {
            position: absolute;
            inset: 0;
            z-index: 1;
            pointer-events: none;
            overflow: hidden;
        }

        .hero-bg-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            transform: scale(1.03);
            user-select: none;
            -webkit-user-drag: none;
        }

        .hero-scrim {
            position: absolute;
            inset: 0;
            background:
                linear-gradient(90deg, rgba(8, 10, 14, 0.8) 0%, rgba(8, 10, 14, 0.58) 54%, rgba(8, 10, 14, 0.34) 100%),
                linear-gradient(180deg, rgba(8, 10, 14, 0.56) 0%, rgba(8, 10, 14, 0.16) 42%, rgba(8, 10, 14, 0.62) 100%);
        }

        .hero-inner {
            position: relative;
            z-index: 10;
            width: min(100%, 1100px);
            margin: 0 auto;
            box-sizing: border-box;
        }

        .hero-eyebrow {
            display: none;
        }

        .hero-title {
            font-family: 'Plus Jakarta Sans', 'Outfit', 'Inter', sans-serif;
            font-size: clamp(2.25rem, 4.7vw, 4.15rem);
            font-weight: 300;
            line-height: 1.08;
            letter-spacing: -0.03em;
            color: #ffffff;
            margin-bottom: 24px;
            max-width: 880px;
            text-shadow: 0 8px 32px rgba(0, 0, 0, 0.45);
        }

        .hero-title-line {
            display: block;
        }

        .hero-title-accent {
            color: #f0c37e;
        }

        .hero-desc {
            font-family: 'Inter', sans-serif;
            font-size: clamp(0.98rem, 1.25vw, 1.12rem);
            font-weight: 400;
            line-height: 1.65;
            letter-spacing: -0.005em;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 0;
            width: 100%;
            max-width: 540px;
            text-shadow: 0 4px 18px rgba(0, 0, 0, 0.45);
        }

        .hero-meta {
            display: flex;
            flex-direction: column;
            gap: 12px;
            border-top: 1px solid rgba(0, 0, 0, 0.06);
            padding-top: 36px;
            width: 100%;
            max-width: 760px;
        }

        .post-hero-band {
            width: 100vw;
            margin-left: calc(50% - 50vw);
            margin-right: calc(50% - 50vw);
            background: transparent;
        }

        .about-section,
        .edu-section,
        .philosophy-section,
        .testimonials-section,
        .wordmark {
            max-width: 1100px;
            margin-left: auto;
            margin-right: auto;
        }

        .about-section {
            max-width: none;
            margin-left: 0;
            margin-right: 0;
        }

        @media (max-width: 768px) {
            .main-header {
                top: 20px;
                width: 100%;
                max-width: none;
                padding: 0 20px;
            }

            .hero-section {
                min-height: 100svh;
                padding: 112px 20px 72px;
                width: 100vw;
                max-width: none;
            }

            .hero-title {
                font-size: clamp(2rem, 8.5vw, 2.8rem);
                max-width: 100%;
                white-space: normal;
            }

            .hero-title-line {
                display: block;
            }

            .hero-inner {
                width: 100%;
            }

            .about-section {
                min-height: auto;
                padding: 48px 20px;
            }

            .about-grid {
                gap: 32px;
                padding: 48px 0;
            }

            .about-copy {
                justify-self: start;
                text-align: left;
            }

            .about-title {
                font-size: clamp(2rem, 8.5vw, 2.75rem);
                white-space: normal;
            }

            .about-text {
                max-width: 100%;
                margin-left: 0;
            }

            .hero-desc,
            .hero-meta,
            .meta-row {
                width: 100%;
                max-width: 100%;
                overflow-wrap: break-word;
            }

            .meta-row {
                display: block;
            }

            .meta-label {
                display: block;
                margin-bottom: 4px;
            }
        }

        @media (max-width: 420px) {
            .about-section {
                padding: 64px 20px 72px;
            }

            .page-inner {
                width: 100%;
                max-width: 100%;
            }
        }

        @media (max-width: 374px) {

            .page-inner,
            .hero-desc,
            .hero-meta {
                width: 100%;
                max-width: 100%;
            }
        }

        .meta-row {
            font-size: 17px;
            line-height: 1.55;
            color: #555;
        }

        .meta-label {
            font-weight: 600;
            color: #111;
            margin-right: 4px;
        }

        /* ─── Perspective / About Section ─── */
        .about-section {
            width: 100vw;
            margin-left: calc(50% - 50vw);
            margin-right: calc(50% - 50vw);
            min-height: auto;
            display: flex;
            align-items: center;
            padding: clamp(56px, 7vw, 88px) clamp(24px, 5rem, 88px) 0;
            background: radial-gradient(ellipse 80% 70% at 68% 45%, #111821 0%, #090b0f 75%, #07080b 100%);
        }

        .about-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: clamp(36px, 5vw, 64px);
            align-items: start;
            width: min(100%, 1100px);
            margin: 0 auto;
            padding: clamp(64px, 8vw, 96px) 0;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            box-sizing: border-box;
        }

        .about-copy {
            justify-self: start;
            text-align: left;
            width: min(100%, 760px);
        }

        @media (max-width: 900px) {
            .about-grid {
                gap: 40px;
            }

            .about-copy {
                justify-self: start;
                text-align: left;
                width: 100%;
            }
        }

        .about-kicker {
            display: block;
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11px;
            font-weight: 400;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.45);
            margin-bottom: 18px;
        }

        .about-title {
            font-family: 'Plus Jakarta Sans', 'Outfit', 'Inter', sans-serif;
            font-size: clamp(2.15rem, 4.2vw, 3.45rem);
            font-weight: 300;
            color: #ffffff;
            line-height: 1.08;
            letter-spacing: -0.03em;
            white-space: normal;
            text-align: left;
            margin-bottom: 30px;
        }

        .about-text {
            max-width: 720px;
            margin-left: 0;
        }

        .about-lead {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-size: clamp(1.08rem, 1.55vw, 1.35rem);
            font-weight: 300;
            line-height: 1.55;
            letter-spacing: -0.01em;
            color: rgba(255, 255, 255, 0.88);
            margin-bottom: 24px;
        }

        .about-body {
            font-family: 'Inter', sans-serif;
            font-size: clamp(0.9rem, 1.02vw, 0.96rem);
            font-weight: 400;
            line-height: 1.7;
            color: rgba(255, 255, 255, 0.56);
            max-width: 650px;
            margin-bottom: 0;
        }

        /* ─── 02 · Professional Focus Section ─── */
        .focus-section {
            width: 100vw;
            margin-left: calc(50% - 50vw);
            margin-right: calc(50% - 50vw);
            padding: 0 clamp(24px, 5rem, 88px) 0;
            background: radial-gradient(ellipse 75% 65% at 30% 55%, #10161e 0%, #090b0f 75%, #07080b 100%);
        }

        .focus-inner {
            width: min(100%, 1100px);
            margin: 0 auto;
            padding: clamp(64px, 8vw, 96px) 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            box-sizing: border-box;
        }

        .focus-copy {
            width: min(100%, 780px);
        }

        .focus-title {
            font-family: 'Plus Jakarta Sans', 'Outfit', 'Inter', sans-serif;
            font-size: clamp(2.15rem, 4.2vw, 3.45rem);
            font-weight: 300;
            color: #ffffff;
            line-height: 1.08;
            letter-spacing: -0.03em;
            margin-bottom: 36px;
        }

        .focus-projects {
            list-style: none;
            padding: 0;
            margin: 0;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        .focus-project-item {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 20px;
            padding: 17px 14px;
            margin: 0 -14px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 10px;
            cursor: pointer;
            transition: background-color 0.25s ease, border-color 0.25s ease;
        }

        .focus-project-item:hover,
        .focus-project-item:focus-visible {
            background: rgba(255, 255, 255, 0.04);
            outline: none;
        }

        .focus-project-main {
            display: flex;
            align-items: baseline;
            gap: 16px;
            min-width: 0;
            flex-wrap: wrap;
        }

        .focus-project-num {
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11px;
            letter-spacing: 0.12em;
            color: rgba(255, 255, 255, 0.34);
            flex-shrink: 0;
        }

        .focus-project-text {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-size: clamp(0.98rem, 1.25vw, 1.08rem);
            line-height: 1.5;
            color: rgba(255, 255, 255, 0.9);
        }

        .focus-project-name {
            font-weight: 500;
            color: #ffffff;
            transition: color 0.25s ease;
        }

        .focus-project-role {
            font-weight: 300;
            color: rgba(255, 255, 255, 0.54);
        }

        .focus-project-arrow {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.36);
            flex-shrink: 0;
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), color 0.25s ease;
        }

        .focus-project-item:hover .focus-project-name,
        .focus-project-item:focus-visible .focus-project-name {
            color: #f0c37e;
        }

        .focus-project-item:hover .focus-project-arrow,
        .focus-project-item:focus-visible .focus-project-arrow {
            color: #f0c37e;
            transform: translate(2px, -2px);
        }

        .focus-subblock {
            margin-top: 56px;
            max-width: 720px;
        }

        .focus-subtitle {
            font-family: 'Plus Jakarta Sans', 'Outfit', 'Inter', sans-serif;
            font-size: clamp(1.55rem, 2.5vw, 2.1rem);
            font-weight: 300;
            color: #ffffff;
            line-height: 1.15;
            letter-spacing: -0.025em;
            margin-bottom: 22px;
        }

        .focus-subblock .about-body+.about-body {
            margin-top: 18px;
        }

        @media (max-width: 768px) {
            .focus-section {
                padding: 0 20px;
            }

            .focus-inner {
                padding: 48px 0;
            }

            .focus-title {
                font-size: clamp(2rem, 8.5vw, 2.75rem);
                margin-bottom: 28px;
            }

            .focus-project-item {
                padding: 15px 10px;
                margin: 0 -10px;
                gap: 12px;
            }

            .focus-project-main {
                gap: 10px;
            }
        }

        /* ─── 03 · Foundations Section ─── */
        .foundations-section {
            width: 100vw;
            margin-left: calc(50% - 50vw);
            margin-right: calc(50% - 50vw);
            padding: 0 clamp(24px, 5rem, 88px) 0;
            background: radial-gradient(ellipse 75% 65% at 70% 50%, #10161e 0%, #090b0f 75%, #07080b 100%);
        }

        .foundations-inner {
            width: min(100%, 1100px);
            margin: 0 auto;
            padding: clamp(64px, 8vw, 96px) 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            box-sizing: border-box;
        }

        .foundations-copy {
            width: min(100%, 720px);
        }

        .foundations-title {
            font-family: 'Plus Jakarta Sans', 'Outfit', 'Inter', sans-serif;
            font-size: clamp(2.15rem, 4.2vw, 3.45rem);
            font-weight: 300;
            color: #ffffff;
            line-height: 1.08;
            letter-spacing: -0.03em;
            margin-bottom: 32px;
        }

        .foundations-body {
            font-family: 'Inter', 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(0.95rem, 1.1vw, 1.03rem);
            font-weight: 400;
            line-height: 1.72;
            color: rgba(255, 255, 255, 0.72);
            max-width: 680px;
            margin-bottom: 0;
        }

        .foundations-body+.foundations-body {
            margin-top: 22px;
        }

        @media (max-width: 768px) {
            .foundations-section {
                padding: 0 20px;
            }

            .foundations-inner {
                padding: 48px 0;
            }

            .foundations-title {
                font-size: clamp(2rem, 8.5vw, 2.75rem);
                margin-bottom: 24px;
            }
        }

        /* ─── 04 · Ethos Section ─── */
        .ethos-section {
            width: 100vw;
            margin-left: calc(50% - 50vw);
            margin-right: calc(50% - 50vw);
            padding: 0 clamp(24px, 5rem, 88px) 0;
            background: radial-gradient(ellipse 75% 65% at 32% 50%, #10161e 0%, #090b0f 75%, #07080b 100%);
        }

        .ethos-inner {
            width: min(100%, 1100px);
            margin: 0 auto;
            padding: clamp(64px, 8vw, 96px) 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            box-sizing: border-box;
        }

        .ethos-title {
            font-family: 'Plus Jakarta Sans', 'Outfit', 'Inter', sans-serif;
            font-size: clamp(2.15rem, 4.2vw, 3.45rem);
            font-weight: 300;
            color: #ffffff;
            line-height: 1.08;
            letter-spacing: -0.03em;
            margin-bottom: 44px;
        }

        .ethos-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: clamp(28px, 4vw, 48px);
        }

        .ethos-item {
            border-top: 1px solid rgba(255, 255, 255, 0.12);
            padding-top: 22px;
            transition: border-color 0.25s ease;
        }

        .ethos-item:hover {
            border-top-color: rgba(240, 195, 126, 0.55);
        }

        .ethos-num {
            display: block;
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 10.5px;
            letter-spacing: 0.16em;
            color: rgba(255, 255, 255, 0.38);
            margin-bottom: 14px;
        }

        .ethos-name {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-size: 1.08rem;
            font-weight: 500;
            color: #ffffff;
            letter-spacing: -0.01em;
            margin-bottom: 12px;
        }

        .ethos-desc {
            font-family: 'Inter', sans-serif;
            font-size: 0.92rem;
            font-weight: 400;
            line-height: 1.68;
            color: rgba(255, 255, 255, 0.56);
            margin: 0;
        }

        @media (max-width: 900px) {
            .ethos-grid {
                grid-template-columns: 1fr;
                gap: 32px;
            }
        }

        @media (max-width: 768px) {
            .ethos-section {
                padding: 0 20px 0;
            }

            .ethos-inner {
                padding: 48px 0;
            }

            .ethos-title {
                font-size: clamp(2rem, 8.5vw, 2.75rem);
                margin-bottom: 32px;
            }
        }

        /* ─── 05 · Elsewhere / Find Me Section ─── */
        .findme-section {
            width: 100vw;
            margin-left: calc(50% - 50vw);
            margin-right: calc(50% - 50vw);
            padding: 0 clamp(24px, 5rem, 88px) clamp(56px, 7vw, 88px);
            background: radial-gradient(ellipse 75% 65% at 68% 50%, #10161e 0%, #090b0f 75%, #07080b 100%);
        }

        .findme-inner {
            width: min(100%, 1100px);
            margin: 0 auto;
            padding: clamp(64px, 8vw, 96px) 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            box-sizing: border-box;
        }

        .findme-title {
            font-family: 'Plus Jakarta Sans', 'Outfit', 'Inter', sans-serif;
            font-size: clamp(2.15rem, 4.2vw, 3.45rem);
            font-weight: 300;
            color: #ffffff;
            line-height: 1.08;
            letter-spacing: -0.03em;
            margin-bottom: 40px;
        }

        .findme-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px clamp(28px, 4vw, 48px);
        }

        .findme-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 20px 12px;
            margin: 0 -12px;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 10px;
            text-decoration: none;
            transition: background-color 0.25s ease, border-color 0.25s ease;
        }

        .findme-link:hover,
        .findme-link:focus-visible {
            background: rgba(255, 255, 255, 0.04);
            outline: none;
        }

        .findme-left {
            display: flex;
            align-items: center;
            gap: 16px;
            min-width: 0;
        }

        .findme-icon {
            width: 22px;
            height: 22px;
            color: rgba(255, 255, 255, 0.72);
            flex-shrink: 0;
            transition: color 0.25s ease;
        }

        .findme-meta {
            display: flex;
            flex-direction: column;
            gap: 3px;
            min-width: 0;
        }

        .findme-label {
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #ffffff;
            transition: color 0.25s ease;
        }

        .findme-handle {
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11.5px;
            font-weight: 400;
            color: rgba(255, 255, 255, 0.48);
            overflow-wrap: anywhere;
        }

        .findme-arrow {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.36);
            flex-shrink: 0;
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), color 0.25s ease;
        }

        .findme-link:hover .findme-label,
        .findme-link:focus-visible .findme-label,
        .findme-link:hover .findme-icon,
        .findme-link:focus-visible .findme-icon,
        .findme-link:hover .findme-arrow,
        .findme-link:focus-visible .findme-arrow {
            color: #f0c37e;
        }

        .findme-link:hover .findme-arrow,
        .findme-link:focus-visible .findme-arrow {
            transform: translate(2px, -2px);
        }

        @media (max-width: 768px) {
            .findme-section {
                padding: 0 20px 48px;
            }

            .findme-inner {
                padding: 48px 0;
            }

            .findme-title {
                font-size: clamp(2rem, 8.5vw, 2.75rem);
                margin-bottom: 28px;
            }

            .findme-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }
        }

        /* ─── Education & Specialties ─── */
        .edu-section {
            padding: 56px 0 92px;
            border-top: 1px solid rgba(0, 0, 0, 0.04);
        }

        .split-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1.1fr);
            gap: clamp(36px, 5vw, 80px);
            width: min(100%, 1100px);
            margin: 0 auto;
            padding: 0;
            box-sizing: border-box;
            align-items: start;
        }

        .split-grid>div {
            min-width: 0;
        }

        @media (max-width: 991px) {
            .split-grid {
                grid-template-columns: 1fr;
                gap: 48px;
                padding: 0 clamp(24px, 5rem, 88px);
            }

            .expertise-column {
                max-width: none;
                justify-self: stretch;
            }

            .expertise-column .section-heading {
                font-size: 2.8rem;
                line-height: 1;
            }

            .specialties {
                grid-template-columns: 1fr;
                gap: 0;
            }
        }

        .section-label {
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: #bfa175;
            margin-bottom: 12px;
            display: block;
        }

        .section-heading {
            font-family: 'Instrument Serif', Georgia, serif;
            font-size: clamp(2rem, 4vw, 2.8rem);
            font-weight: 400;
            color: #111;
            margin-bottom: 40px;
            line-height: 1.15;
            letter-spacing: -0.02em;
        }

        .section-heading.emphasis {
            font-style: italic;
            color: #425c38;
        }

        .expertise-column {
            width: 100%;
            max-width: 380px;
            justify-self: end;
        }

        .expertise-intro {
            margin-bottom: 34px;
        }

        .expertise-column .section-label,
        .expertise-column .section-heading {
            text-align: left;
        }

        .expertise-column .section-heading {
            font-size: clamp(2rem, 4vw, 2.8rem);
            line-height: 1.15;
            margin-bottom: 0;
        }

        /* Timeline */
        .timeline {
            display: flex;
            flex-direction: column;
            gap: 0;
            position: relative;
        }

        .timeline-item {
            display: flex;
            gap: 24px;
            align-items: center;
            padding: 20px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.04);
            transition: all 0.3s ease;
        }

        .timeline-item:hover {
            padding-left: 8px;
        }

        .timeline-item:last-child {
            border-bottom: none;
        }

        .timeline-date {
            font-size: 12px;
            font-weight: 600;
            color: #bfa175;
            min-width: 100px;
            letter-spacing: 0.05em;
        }

        .timeline-text h3 {
            font-family: 'Instrument Serif', Georgia, serif;
            font-size: clamp(1.2rem, 2.5vw, 1.5rem);
            font-weight: 400;
            color: #111;
            margin: 0;
            transition: color 0.3s;
        }

        .timeline-item:hover .timeline-text h3 {
            color: #425c38;
        }

        /* Specialties */
        .specialties {
            display: flex;
            flex-direction: column;
            gap: 0;
            align-self: stretch;
            margin-left: auto;
        }

        .specialty-item {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            align-items: start;
            padding: 24px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.04);
            transition: all 0.3s ease;
        }

        .specialty-item:hover {
            padding-left: 8px;
        }

        .specialty-item:last-child {
            border-bottom: none;
        }

        .specialty-num {
            font-family: 'Instrument Serif', Georgia, serif;
            font-size: 2.5rem;
            font-weight: 400;
            font-style: italic;
            color: #bfa175;
            line-height: 1;
            min-width: 48px;
            transition: transform 0.3s;
        }

        .specialty-item:hover .specialty-num {
            transform: scale(1.05);
        }

        .specialty-content {
            flex: 1;
            width: auto;
            margin-left: 0;
            text-align: left;
        }

        .specialty-content h3 {
            font-size: 16px;
            font-weight: 600;
            color: #111;
            margin-bottom: 8px;
            transition: color 0.3s;
            text-align: left;
        }

        .specialty-item:hover .specialty-content h3 {
            color: #bfa175;
        }

        .specialty-content ul {
            margin: 0;
            padding: 0;
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 4px;
            align-items: flex-start;
        }

        .specialty-content li {
            font-size: 14px;
            color: #666;
            line-height: 1.5;
            padding-left: 14px;
            position: relative;
            text-align: left;
        }

        .specialty-content li::before {
            content: "•";
            position: absolute;
            left: 0;
            color: #bfa175;
        }

        /* ─── Recent Work ─── */
        .work-section {
            position: relative;
            width: 100vw;
            margin-left: calc(50% - 50vw);
            margin-right: calc(50% - 50vw);
            min-height: 100svh;
            display: flex;
            align-items: center;
            padding: 100px 0;
            background: #121613;
            isolation: isolate;
        }

        .work-section::before {
            content: '';
            position: absolute;
            top: 0;
            bottom: 0;
            left: calc(50% - 50vw);
            right: calc(50% - 50vw);
            background: #121613;
            z-index: -1;
        }

        .work-inner {
            width: 100%;
            max-width: none;
            margin: 0 auto;
            padding: 0;
            box-sizing: border-box;
        }

        .work-section .section-header {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: end;
            width: 100%;
            margin: 0 auto 56px;
            padding: 0 clamp(24px, 5rem, 88px);
            box-sizing: border-box;
        }

        .work-section h2 {
            grid-column: 2;
            justify-self: center;
            font-family: 'Instrument Serif', Georgia, serif;
            font-size: clamp(3rem, 5vw, 4.6rem);
            font-weight: 400;
            color: #faf9f6;
            margin: 0;
            line-height: 1.02;
            text-align: center;
            white-space: nowrap;
        }

        .slider-controls {
            grid-column: 3;
            justify-self: end;
            display: flex;
            gap: 12px;
        }

        .slider-btn {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: transparent;
            border: 1.5px solid rgba(250, 249, 246, 0.2);
            color: #faf9f6;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            padding: 0;
        }

        .slider-btn svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
        }

        .slider-btn:hover {
            background: #faf9f6;
            color: #121613;
            border-color: #faf9f6;
            transform: scale(1.05);
        }

        .slider-wrapper {
            position: relative;
            width: 100%;
            overflow: visible;
        }

        .work-slider {
            display: flex;
            gap: 28px;
            overflow-x: auto;
            scroll-behavior: smooth;
            width: 100%;
            padding: 20px clamp(24px, 5rem, 88px) 40px;
            box-sizing: border-box;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }

        .work-slider::-webkit-scrollbar {
            display: none;
        }

        .work-card {
            flex: 0 0 clamp(360px, 28vw, 500px);
            display: flex;
            flex-direction: column;
            gap: 14px;
            cursor: pointer;
            text-decoration: none;
        }

        .work-card-img {
            position: relative;
            width: 100%;
            aspect-ratio: 1.5;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: space-between;
            padding: 28px;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 16px 34px rgba(0, 0, 0, 0.10);
            background: linear-gradient(180deg, #fbf9f3 0%, #f6f1e7 100%);
            border: 1px solid rgba(16, 21, 18, 0.045);
            transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .work-card-img::before {
            content: '';
            position: absolute;
            top: -42px;
            right: -34px;
            width: 170px;
            height: 170px;
            border-radius: 50%;
            border: 1px solid rgba(31, 41, 34, 0.06);
        }

        .work-card-img::after {
            content: '';
            position: absolute;
            inset: 14px;
            border-radius: 14px;
            border: 1px solid rgba(255, 255, 255, 0.62);
            pointer-events: none;
        }

        .work-card-top,
        .work-card-bottom {
            position: relative;
            z-index: 1;
            width: 100%;
        }

        .work-card-top {
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-width: 72%;
        }

        .work-card-kicker {
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: rgba(31, 41, 34, 0.38);
        }

        .work-card-platform {
            display: block;
            text-align: left;
            font-family: 'Outfit', 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: clamp(1rem, 1.15vw, 1.08rem);
            font-weight: 400;
            line-height: 1.35;
            color: #3a423d;
            letter-spacing: -0.01em;
            text-wrap: balance;
        }

        .work-card-platform--compact {
            font-size: clamp(0.95rem, 1.02vw, 1rem);
            line-height: 1.32;
        }

        .work-card-rule {
            display: block;
            width: 76px;
            height: 1px;
            margin-bottom: 18px;
            background: rgba(31, 41, 34, 0.10);
        }

        .work-card-title {
            font-family: 'Instrument Serif', Georgia, serif;
            font-size: clamp(2.2rem, 2.6vw, 3rem);
            font-weight: 400;
            color: #232823;
            margin: 0;
            line-height: 0.96;
            letter-spacing: -0.04em;
            max-width: 78%;
        }

        .work-card-index {
            position: absolute;
            top: 20px;
            right: 26px;
            z-index: 0;
            font-family: 'Instrument Serif', Georgia, serif;
            font-size: clamp(3.6rem, 4.6vw, 5rem);
            line-height: 1;
            color: rgba(24, 33, 27, 0.05);
        }

        .work-card:hover .work-card-img {
            transform: translateY(-4px);
        }

        .work-card:hover .work-card-title {
            color: #425c38;
        }

        @media (max-width: 600px) {
            .work-inner {
                padding: 0;
            }

            .work-section .section-header {
                width: 100%;
                padding: 0 20px;
                grid-template-columns: 1fr;
                justify-items: center;
            }

            .work-section h2 {
                grid-column: auto;
                white-space: normal;
            }

            .work-slider {
                gap: 16px;
                padding: 20px 20px 40px;
            }

            .work-card {
                flex: 0 0 280px;
            }

            .work-card-img {
                padding: 22px;
            }

            .work-card-top {
                max-width: 80%;
            }

            .work-card-platform {
                font-size: 0.95rem;
            }

            .work-card-platform--compact {
                font-size: 0.88rem;
            }

            .work-card-title {
                max-width: 88%;
                font-size: 2rem;
            }

            .work-card-index {
                top: 18px;
                right: 20px;
                font-size: 3.3rem;
            }

            .slider-controls {
                display: none;
            }

            .work-section {
                padding: 60px 0;
            }
        }

        /* ─── Philosophy ─── */
        .philosophy-section {
            padding: 100px 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .philosophy-section h2 {
            font-family: 'Instrument Serif', Georgia, serif;
            font-size: clamp(2rem, 4vw, 2.8rem);
            font-weight: 400;
            color: #111;
            margin-bottom: 8px;
        }

        .philosophy-section .section-sub {
            font-size: 15px;
            color: #888;
            margin-bottom: 48px;
        }

        .philosophy-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            width: 100%;
        }

        @media (max-width: 900px) {
            .philosophy-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }

        .philosophy-card {
            display: flex;
            flex-direction: column;
            padding: 40px 32px;
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 24px;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .philosophy-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.04);
            border-color: rgba(191, 161, 117, 0.3);
        }

        .philosophy-num {
            font-family: 'Instrument Serif', Georgia, serif;
            font-style: italic;
            font-size: 2.2rem;
            color: #bfa175;
            margin-bottom: 20px;
            line-height: 1;
        }

        .philosophy-card h3 {
            font-size: 17px;
            font-weight: 600;
            color: #111;
            margin-bottom: 12px;
            letter-spacing: -0.01em;
        }

        .philosophy-card p {
            font-size: 14px;
            color: #666;
            line-height: 1.65;
            margin: 0;
        }

        /* ─── Testimonials ─── */
        .testimonials-section {
            padding: 100px 32px;
            border-top: 1px solid rgba(0, 0, 0, 0.04);
        }

        .testimonials-section h2 {
            font-family: 'Instrument Serif', Georgia, serif;
            font-size: clamp(2rem, 4vw, 2.8rem);
            font-weight: 400;
            color: #111;
            text-align: center;
            margin-bottom: 60px;
        }

        .testimonial-list {
            display: flex;
            flex-direction: column;
            gap: 60px;
        }

        .testimonial-item {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 48px;
            align-items: start;
            padding-bottom: 48px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.06);
        }

        .testimonial-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        @media (max-width: 900px) {
            .testimonial-item {
                grid-template-columns: 1fr;
                gap: 20px;
            }
        }

        @media (max-width: 768px) {
            .testimonials-section {
                padding: 72px 24px;
            }
        }

        .testimonial-author h3 {
            font-size: 13px;
            font-weight: 700;
            color: #111;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 4px;
        }

        .testimonial-author p {
            font-size: 12px;
            color: #888;
            line-height: 1.5;
        }

        .testimonial-quote p {
            font-family: 'Instrument Serif', Georgia, serif;
            font-style: italic;
            font-size: clamp(1rem, 2vw, 1.25rem);
            line-height: 1.65;
            color: #333;
        }

        /* ─── Wordmark ─── */
        .wordmark {
            width: 100vw;
            margin-left: calc(50% - 50vw);
            margin-right: calc(50% - 50vw);
            max-width: none;
            background: #07080b;
            text-align: center;
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-size: clamp(72px, 16vw, 240px);
            line-height: 0.82;
            letter-spacing: -0.03em;
            font-weight: 300;
            color: rgba(255, 255, 255, 0.055);
            user-select: none;
            margin-top: 0;
            margin-bottom: 0;
            padding: 72px 24px 56px;
            cursor: pointer;
            transition: all 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .wordmark:hover {
            color: rgba(255, 255, 255, 0.12);
            letter-spacing: 0em;
        }

        .family-soon-card {
            color: rgba(255, 255, 255, 0.85);
            text-shadow: 0 4px 14px rgba(0, 0, 0, 0.6);
        }

        /* ─── Case Study Modal ─── */
        .cs-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: 2500;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.4s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cs-modal.active {
            opacity: 1;
            pointer-events: auto;
        }

        .cs-modal-backdrop {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(4, 6, 9, 0.72);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
        }

        .cs-modal-wrapper {
            position: relative;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 24px;
            box-sizing: border-box;
            z-index: 2;
        }

        .cs-modal-card {
            background: radial-gradient(ellipse 80% 50% at 85% 10%, rgba(28, 36, 48, 0.55) 0%, #0d1016 65%, #090b0f 100%);
            width: min(860px, calc(100vw - 48px));
            max-height: 88vh;
            border-radius: 20px;
            padding: 46px 46px 42px;
            position: relative;
            box-shadow: 0 32px 100px rgba(0, 0, 0, 0.65), inset 0 1px 0 rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.1);
            overflow-y: auto;
            box-sizing: border-box;
            transform: translateY(30px);
            transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .cs-modal-card {
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, 0.22) transparent;
        }

        .cs-modal-card::-webkit-scrollbar {
            width: 4px;
        }

        .cs-modal-card::-webkit-scrollbar-track {
            background: transparent;
            margin: 12px 0;
        }

        .cs-modal-card::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.22);
            border-radius: 999px;
            min-height: 40px;
        }

        .cs-modal-card::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.38);
        }

        .cs-modal.active .cs-modal-card {
            transform: translateY(0);
        }

        .cs-modal-close {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.14);
            background: rgba(255, 255, 255, 0.06);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            z-index: 10;
            padding: 0;
            backdrop-filter: blur(8px);
        }

        .cs-modal-close svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
        }

        .cs-modal-close:hover {
            transform: rotate(90deg) scale(1.05);
            background: #ffffff;
            color: #090b0f;
        }

        .cs-modal-header {
            display: flex;
            flex-direction: column;
            gap: 20px;
            align-items: flex-start;
            padding-bottom: 26px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 30px;
        }

        .cs-modal-heading {
            min-width: 0;
        }

        .cs-modal-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            width: 100%;
        }

        .cs-modal-brand {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-size: 11.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: rgba(255, 255, 255, 0.56);
            display: block;
            margin-bottom: 14px;
        }

        .cs-modal-title {
            font-family: 'Plus Jakarta Sans', 'Outfit', 'Inter', sans-serif;
            font-size: clamp(30px, 3.8vw, 48px);
            font-weight: 300;
            color: #ffffff;
            line-height: 1.06;
            letter-spacing: -0.03em;
            margin: 0;
            max-width: 22ch;
        }

        .cs-modal-subtitle-line {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-size: 12px;
            font-weight: 600;
            color: #f7d89c;
            letter-spacing: 0.08em;
            margin-top: 16px;
            text-transform: uppercase;
        }

        .cs-meta-panel {
            align-self: flex-start;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            gap: 14px;
            padding: 0;
            background: transparent;
            border: none;
            border-radius: 0;
            width: 100%;
        }

        .cs-meta-item {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .cs-meta-item h3 {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-size: 11.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #f7d89c;
            margin: 0;
        }

        .cs-meta-value {
            font-size: clamp(0.92rem, 0.9vw, 0.98rem);
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.82);
            letter-spacing: -0.01em;
            font-weight: 400;
        }

        .cs-meta-value--muted {
            color: rgba(255, 255, 255, 0.68);
        }

        .cs-meta-value--muted a {
            color: #f0c37e;
            text-decoration: none;
            border-bottom: 1px solid rgba(240, 195, 126, 0.35);
            transition: color 0.2s ease, border-color 0.2s ease;
        }

        .cs-meta-value--muted a:hover {
            color: #ffffff;
            border-bottom-color: #ffffff;
        }

        .cs-modal-grid {
            display: flex;
            flex-direction: column;
            gap: 24px;
            align-items: start;
        }

        @media (max-width: 860px) {
            .cs-modal-wrapper {
                padding: 16px;
            }

            .cs-modal-card {
                padding: 28px 18px 24px;
                max-height: 92vh;
                border-radius: 18px;
            }

            .cs-modal-header {
                gap: 20px;
                padding-bottom: 20px;
                margin-bottom: 24px;
            }

            .cs-modal-topbar {
                align-items: flex-start;
            }

            .cs-modal-title {
                max-width: none;
            }

            .cs-meta-panel {
                width: 100%;
            }

            .cs-modal-grid {
                gap: 22px;
            }
        }

        .cs-section {
            display: flex;
            flex-direction: column;
            gap: 14px;
            padding-top: 22px;
            border-top: 1px solid rgba(255, 255, 255, 0.09);
        }

        .cs-section h3 {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-size: 11.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #f7d89c;
            margin: 0;
        }

        .cs-section p,
        .cs-text-content {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: clamp(0.95rem, 0.9vw, 1.02rem);
            line-height: 1.8;
            color: rgba(255, 255, 255, 0.78);
            letter-spacing: -0.01em;
            margin: 0;
            max-width: 100%;
        }

        .cs-text-content p+p {
            margin-top: 18px;
        }

        .cs-list-content {
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: 14px;
            list-style: none;
            padding: 0;
        }

        .cs-list-content li {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: clamp(0.92rem, 0.88vw, 0.98rem);
            line-height: 1.72;
            color: rgba(255, 255, 255, 0.78);
            padding-left: 20px;
            position: relative;
        }

        .cs-list-content li::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0.72em;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #f0c37e;
            transform: translateY(-50%);
        }

        .cs-list-content li strong {
            color: #ffffff;
        }

        .cs-text-content a,
        .cs-list-content a {
            color: #f0c37e;
            text-decoration: none;
            border-bottom: 1px solid rgba(240, 195, 126, 0.35);
            transition: border-color 0.2s ease, color 0.2s ease;
        }

        .cs-text-content a:hover,
        .cs-list-content a:hover {
            color: #ffffff;
            border-bottom-color: #ffffff;
        }

        .cs-section:first-child {
            padding-top: 0;
            border-top: none;
        }

        /* ─── Scroll Reveal ─── */
        .reveal-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 1s cubic-bezier(0.16, 1, 0.3, 1), transform 1s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .reveal-on-scroll.revealed {
            opacity: 1;
            transform: translateY(0);
        }

        .delay-100 {
            transition-delay: 100ms;
        }

        .delay-200 {
            transition-delay: 200ms;
        }

        .delay-300 {
            transition-delay: 300ms;
        }

        .delay-400 {
            transition-delay: 400ms;
        }

        /* ─── Sparkle Cursor ─── */
        .sparkle {
            position: absolute;
            width: 10px;
            height: 10px;
            background: #bfa175;
            pointer-events: none;
            z-index: 9999;
            opacity: 0.8;
            clip-path: polygon(50% 0%, 61% 35%, 98% 35%, 68% 57%, 79% 91%, 50% 70%, 21% 91%, 32% 57%, 2% 35%, 39% 35%);
            animation: fadeSparkle 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes fadeSparkle {
            0% {
                transform: translateY(0) scale(1) rotate(0deg);
                opacity: 0.8;
            }

            100% {
                transform: translateY(-40px) scale(0.1) rotate(180deg);
                opacity: 0;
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
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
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

        @media (max-width: 768px) {

            .origin-title,
            .experience-title,
            .section-title,
            .quote-wordmark {
                max-width: 100%;
                white-space: normal;
                overflow-wrap: anywhere;
                letter-spacing: 0;
            }

            .origin-title,
            .experience-title {
                font-size: clamp(2.45rem, 13vw, 4rem);
                line-height: 1.06;
            }

            .main-header {
                gap: 12px 16px;
            }
        }
    </style>
    @include('partials.google-analytics')
</head>

<body>
    <!-- Fixed Parallax Background Overlay -->
    <div class="fixed-background">
        <div class="indochine-glow-1"></div>
        <div class="indochine-glow-2"></div>
    </div>

    <main class="page">
        <div class="content-wrap">
            <div class="page-inner">
                <!-- Hero -->
                <section class="hero-section">
                    <div class="hero-media">
                        <img src="https://images.squarespace-cdn.com/content/v1/59fb80cfe9bfdf847e5a5ec4/1585184598302-APJO4FBMZRWLBUT8EEZB/1-2.jpg"
                            class="hero-bg-img" alt="Night architectural hallway with cyan and amber light"
                            draggable="false">
                        <div class="hero-scrim"></div>
                    </div>

                    <!-- Header -->
                    <header class="main-header">
                        <a href="/" class="logo">takhanhha</a>
                        <nav class="nav-links">
                            <a href="/about" class="nav-link active">ABOUT</a>
                            <a href="#" class="nav-link" onclick="showFamilyComingSoon(event)">FAMILY</a>
                        </nav>
                    </header>

                    <div class="hero-inner">
                        <h1 class="hero-title reveal-on-scroll delay-100">
                            <span class="hero-title-line">My focus is digital strategy</span>
                            <span class="hero-title-line hero-title-accent">and intelligent systems.</span>
                        </h1>
                        <p class="hero-desc reveal-on-scroll delay-200">
                            I'm Khanh Ha. My interests lie somewhere between human behaviour, technology and the way
                            things work.
                        </p>
                    </div>
                </section>

                <div class="post-hero-band">
                    <!-- Perspective -->
                    <section class="about-section">
                        <div class="about-grid">
                            <div class="about-copy reveal-on-scroll">
                                <span class="about-kicker">01 &middot; PERSPECTIVE</span>
                                <h2 class="about-title">Understanding people.</h2>
                                <div class="about-text">
                                    <p class="about-lead">I'm curious about how people think, what shapes their
                                        decisions and how better systems can make that journey simpler.</p>
                                    <p class="about-body">My work spans branding and portfolio development,
                                        marketplaces, education, tourism and AI automation. Across these areas, I focus
                                        on how businesses connect with people and how technology can improve the
                                        customer journey.</p>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Professional Focus -->
                    <section class="focus-section" id="professional-focus">
                        <div class="focus-inner">
                            <div class="focus-copy reveal-on-scroll">
                                <span class="about-kicker">02 &middot; PROFESSIONAL FOCUS</span>
                                <h2 class="focus-title">Things I've been part of.</h2>

                                <ul class="focus-projects">
                                    <li class="focus-project-item" data-case="recruitment-platforms" role="button"
                                        tabindex="0" aria-label="Open case study: Niche Recruitment Marketplaces">
                                        <div class="focus-project-main">
                                            <span class="focus-project-num">01</span>
                                            <span class="focus-project-text">
                                                <span class="focus-project-name">Niche Recruitment Marketplaces</span>
                                            </span>
                                        </div>
                                        <span class="focus-project-arrow" aria-hidden="true">&#8599;</span>
                                    </li>
                                    <li class="focus-project-item" data-case="mental-model-ai" role="button"
                                        tabindex="0"
                                        aria-label="Open case study: Clearer Thinking for Hard Decisions">
                                        <div class="focus-project-main">
                                            <span class="focus-project-num">02</span>
                                            <span class="focus-project-text">
                                                <span class="focus-project-name">Clearer Thinking for Hard Decisions</span>
                                            </span>
                                        </div>
                                        <span class="focus-project-arrow" aria-hidden="true">&#8599;</span>
                                    </li>
                                    <li class="focus-project-item" data-case="courseventure" role="button" tabindex="0"
                                        aria-label="Open case study: Hybrid Adventure Course Marketplace">
                                        <div class="focus-project-main">
                                            <span class="focus-project-num">03</span>
                                            <span class="focus-project-text">
                                                <span class="focus-project-name">Hybrid Adventure Course
                                                    Marketplace</span>
                                            </span>
                                        </div>
                                        <span class="focus-project-arrow" aria-hidden="true">&#8599;</span>
                                    </li>
                                    <li class="focus-project-item" data-case="fridayboard" role="button" tabindex="0"
                                        aria-label="Open case study: AI-Led Expert Booking">
                                        <div class="focus-project-main">
                                            <span class="focus-project-num">04</span>
                                            <span class="focus-project-text">
                                                <span class="focus-project-name">AI-Led Expert Booking</span>
                                            </span>
                                        </div>
                                        <span class="focus-project-arrow" aria-hidden="true">&#8599;</span>
                                    </li>
                                    <li class="focus-project-item" data-case="kelbin" role="button" tabindex="0"
                                        aria-label="Open case study: AI Website Builder Platform">
                                        <div class="focus-project-main">
                                            <span class="focus-project-num">05</span>
                                            <span class="focus-project-text">
                                                <span class="focus-project-name">AI Website Builder Platform</span>
                                            </span>
                                        </div>
                                        <span class="focus-project-arrow" aria-hidden="true">&#8599;</span>
                                    </li>
                                    <li class="focus-project-item" data-case="moatbrain" role="button" tabindex="0"
                                        aria-label="Open case study: AI Investment Intelligence Platform">
                                        <div class="focus-project-main">
                                            <span class="focus-project-num">06</span>
                                            <span class="focus-project-text">
                                                <span class="focus-project-name">AI Investment Intelligence
                                                    Platform</span>
                                            </span>
                                        </div>
                                        <span class="focus-project-arrow" aria-hidden="true">&#8599;</span>
                                    </li>
                                    <li class="focus-project-item" data-case="private-holidays" role="button"
                                        tabindex="0" aria-label="Open case study: Private &amp; Small-Group Holidays">
                                        <div class="focus-project-main">
                                            <span class="focus-project-num">07</span>
                                            <span class="focus-project-text">
                                                <span class="focus-project-name">Private &amp; Small-Group
                                                    Holidays</span>
                                            </span>
                                        </div>
                                        <span class="focus-project-arrow" aria-hidden="true">&#8599;</span>
                                    </li>
                                    <li class="focus-project-item" data-case="golf-passage" role="button" tabindex="0"
                                        aria-label="Open case study: Hosted &amp; Private Golf Passages">
                                        <div class="focus-project-main">
                                            <span class="focus-project-num">08</span>
                                            <span class="focus-project-text">
                                                <span class="focus-project-name">Hosted &amp; Private Golf
                                                    Passages</span>
                                            </span>
                                        </div>
                                        <span class="focus-project-arrow" aria-hidden="true">&#8599;</span>
                                    </li>
                                    <li class="focus-project-item" data-case="cinevietnam" role="button" tabindex="0"
                                        aria-label="Open case study: Films, Filmmakers and Box Office Platform">
                                        <div class="focus-project-main">
                                            <span class="focus-project-num">09</span>
                                            <span class="focus-project-text">
                                                <span class="focus-project-name">Films, Filmmakers and Box Office
                                                    Platform</span>
                                            </span>
                                        </div>
                                        <span class="focus-project-arrow" aria-hidden="true">&#8599;</span>
                                    </li>
                                    <li class="focus-project-item" data-case="vietnam-sourcing" role="button"
                                        tabindex="0"
                                        aria-label="Open case study: Tungsten Alloy Parts &amp; Supplier Network">
                                        <div class="focus-project-main">
                                            <span class="focus-project-num">10</span>
                                            <span class="focus-project-text">
                                                <span class="focus-project-name">Tungsten Alloy Parts &amp; Supplier
                                                    Network</span>
                                            </span>
                                        </div>
                                        <span class="focus-project-arrow" aria-hidden="true">&#8599;</span>
                                    </li>
                                </ul>

                                <div class="focus-subblock">
                                    <h3 class="focus-subtitle">What I focus on.</h3>
                                    <p class="about-lead">My work spans the digital business lifecycle, from market
                                        intelligence and customer behaviour to acquisition, conversion and retention.
                                    </p>
                                    <p class="about-body">Through marketplace strategy, customer experience and process
                                        optimization, I connect research with strategy, strategy with execution, and
                                        performance with continuous improvement.</p>
                                </div>
                            </div>
                    </section>

                    <!-- Foundations -->
                    <section class="foundations-section" id="foundations">
                        <div class="foundations-inner">
                            <div class="foundations-copy reveal-on-scroll">
                                <span class="about-kicker">03 &middot; FOUNDATIONS</span>
                                <h2 class="foundations-title">Business and technology</h2>
                                <p class="foundations-body">I studied International Business at FPT University, Danang,
                                    Vietnam. I began my career in marketing at a Vietnamese startup, spending two years
                                    in the local market before moving into the Australian startup ecosystem, where my
                                    current work spans digital strategy, platform development and business growth.</p>
                                <p class="foundations-body">Alongside my professional work, I build ventures of my own,
                                    driven by the belief that a good business begins with a meaningful problem and
                                    creates value beyond its commercial success.</p>
                            </div>
                        </div>
                    </section>

                    <!-- Ethos -->
                    <section class="ethos-section" id="ethos">
                        <div class="ethos-inner">
                            <div class="reveal-on-scroll">
                                <span class="about-kicker">04 &middot; ETHOS</span>
                                <h2 class="ethos-title">What I stand for</h2>
                            </div>
                            <div class="ethos-grid">
                                <div class="ethos-item reveal-on-scroll">
                                    <span class="ethos-num">01</span>
                                    <h3 class="ethos-name">Be kind</h3>
                                    <p class="ethos-desc">Good work begins with understanding people. I listen
                                        carefully, communicate clearly, and create experiences that respect users,
                                        partners, and everyone involved in the process.</p>
                                </div>
                                <div class="ethos-item reveal-on-scroll delay-100">
                                    <span class="ethos-num">02</span>
                                    <h3 class="ethos-name">Be humble</h3>
                                    <p class="ethos-desc">There is always more to learn. I welcome feedback, stay open
                                        to different perspectives, and use what I learn to make better decisions.</p>
                                </div>
                                <div class="ethos-item reveal-on-scroll delay-200">
                                    <span class="ethos-num">03</span>
                                    <h3 class="ethos-name">Be generous</h3>
                                    <p class="ethos-desc">I believe in sharing knowledge, ideas, and opportunities. I
                                        support the people I work with and contribute wherever I can add value.</p>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Find Me -->
                    <section class="findme-section" id="find-me">
                        <div class="findme-inner">
                            <div class="reveal-on-scroll">
                                <span class="about-kicker">05 &middot; ELSEWHERE</span>
                                <h2 class="findme-title">Find me</h2>
                            </div>
                            <div class="findme-grid reveal-on-scroll delay-100">
                                <a href="https://vsco.co/ranne217" target="_blank" rel="noopener noreferrer"
                                    class="findme-link" aria-label="VSCO profile: vsco.co/ranne217">
                                    <div class="findme-left">
                                        <svg class="findme-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.6" aria-hidden="true">
                                            <circle cx="12" cy="12" r="9"></circle>
                                            <circle cx="12" cy="12" r="4.5"></circle>
                                            <line x1="12" y1="3" x2="12" y2="7.5"></line>
                                            <line x1="12" y1="16.5" x2="12" y2="21"></line>
                                            <line x1="3" y1="12" x2="7.5" y2="12"></line>
                                            <line x1="16.5" y1="12" x2="21" y2="12"></line>
                                        </svg>
                                        <div class="findme-meta">
                                            <span class="findme-label">VSCO</span>
                                            <span class="findme-handle">vsco.co/ranne217</span>
                                        </div>
                                    </div>
                                    <span class="findme-arrow" aria-hidden="true">&#8599;</span>
                                </a>
                                <a href="https://www.instagram.com/t.khanhhaa/" target="_blank"
                                    rel="noopener noreferrer" class="findme-link"
                                    aria-label="Instagram profile: @t.khanhhaa">
                                    <div class="findme-left">
                                        <svg class="findme-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"
                                            aria-hidden="true">
                                            <rect x="3" y="3" width="18" height="18" rx="5"></rect>
                                            <circle cx="12" cy="12" r="4"></circle>
                                            <circle cx="17.5" cy="6.5" r="0.8" fill="currentColor" stroke="none">
                                            </circle>
                                        </svg>
                                        <div class="findme-meta">
                                            <span class="findme-label">INSTAGRAM</span>
                                            <span class="findme-handle">@t.khanhhaa</span>
                                        </div>
                                    </div>
                                    <span class="findme-arrow" aria-hidden="true">&#8599;</span>
                                </a>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </main>

    <!-- Case Study Modal -->
    <div id="case-study-modal" class="cs-modal">
        <div class="cs-modal-backdrop"></div>
        <div class="cs-modal-wrapper">
            <div class="cs-modal-card">
                <button class="cs-modal-close" aria-label="Close">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
                <div class="cs-modal-header">
                    <div class="cs-modal-topbar">
                        <div class="cs-modal-heading">
                            <span class="cs-modal-brand">KhanhHa</span>
                            <h1 class="cs-modal-title" id="cs-title">Case Study</h1>
                            <p class="cs-modal-subtitle-line" id="cs-subtitle"></p>
                        </div>
                    </div>
                    <div class="cs-meta-panel">
                        <div class="cs-meta-item">
                            <h3 id="cs-meta-label">Role</h3>
                            <div id="cs-collaborators" class="cs-meta-value cs-meta-value--muted"></div>
                        </div>
                    </div>
                </div>
                <div class="cs-modal-grid">
                    <div class="cs-section cs-problem">
                        <h3>Client Problem</h3>
                        <div id="cs-problem" class="cs-text-content"></div>
                    </div>
                    <div class="cs-section cs-methodology">
                        <h3>The Methodology</h3>
                        <ul id="cs-methodology" class="cs-list-content"></ul>
                    </div>
                    <div class="cs-section cs-outcomes">
                        <h3>The Outcomes</h3>
                        <div id="cs-outcomes" class="cs-text-content"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Scroll Reveal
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

            // Slider Navigation
            const prevBtn = document.querySelector('.prev-btn');
            const nextBtn = document.querySelector('.next-btn');
            const slider = document.querySelector('.work-slider');
            if (slider) {
                if (nextBtn) {
                    nextBtn.addEventListener('click', () => {
                        const cardWidth = slider.querySelector('.work-card')?.offsetWidth || 400;
                        const isAtEnd = slider.scrollLeft + slider.clientWidth >= slider.scrollWidth - 30;
                        if (isAtEnd) slider.scrollTo({ left: 0, behavior: 'smooth' });
                        else slider.scrollBy({ left: cardWidth + 28, behavior: 'smooth' });
                    });
                }
                if (prevBtn) {
                    prevBtn.addEventListener('click', () => {
                        const cardWidth = slider.querySelector('.work-card')?.offsetWidth || 400;
                        const isAtStart = slider.scrollLeft <= 10;
                        if (isAtStart) slider.scrollTo({ left: slider.scrollWidth, behavior: 'smooth' });
                        else slider.scrollBy({ left: -(cardWidth + 28), behavior: 'smooth' });
                    });
                }
            }

            // Case Study Modal
            const modal = document.getElementById('case-study-modal');
            const modalClose = modal?.querySelector('.cs-modal-close');
            const modalBackdrop = modal?.querySelector('.cs-modal-backdrop');
            const modalWrapper = modal?.querySelector('.cs-modal-wrapper');
            const caseCards = document.querySelectorAll('[data-case]');

            const caseStudies = {
                'recruitment-platforms': {
                    brand: 'Vieclamdulich, Tuyengiaovien & Getteachingjobs',
                    title: 'Niche Recruitment Marketplaces',
                    subtitle: '',
                    metaLabel: 'Role',
                    problem: '<p>Recruitment is not just about reaching more people. It is also about building trust.</p><p>Employers need a simple way to post jobs and reach the right candidates. Candidates, on the other hand, need clear and reliable information before they feel confident applying.</p><p>The goal was to bring both sides together: build a strong pool of quality jobs for candidates while helping employers connect with qualified people.</p>',
                    methodology: [
                        '<strong>Better data and automation:</strong> Use automation to collect and manage job data, while keeping quality standards in place.',
                        '<strong>A simpler user journey:</strong> Remove unnecessary steps from the recruitment process. Employers can post jobs and candidates can apply without creating an account, making the process faster and easier.',
                        '<strong>Trust and privacy:</strong> Create an experience where both employers and candidates can connect with confidence, with clear information and privacy built into the process.'
                    ],
                    outcomes: '<p>The platforms have grown into some of the largest job databases in their respective niches in Vietnam, with a strong volume of opportunities across the tourism and education sectors.</p><p>As the platforms have grown, the focus has remained the same: maintain job quality, keep the experience simple, and make recruitment more useful for both employers and candidates.</p><p><span style="font-weight: 600;">I believe a business model does not need to be new to create something valuable. Sometimes, improving the experience, changing the approach, and delivering a better result is enough to raise the standard.</span></p>',
                    collaborators: 'Founder of Vieclamdulich, Tuyengiaovien &amp; Getteachingjobs'
                },
                'mental-model-ai': {
                    brand: 'MentalModelHub',
                    title: 'MentalModelHub',
                    subtitle: 'Evidence-Based Decision Support & Cognitive Frameworks',
                    problem: '<p>Making good decisions is difficult when there is too much information and no clear way to evaluate it.</p><p>The challenge was to build an assistant that could help decision-makers and investors look at complex situations from different angles, recognise potential bias, and turn information into practical next steps.</p>',
                    methodology: [
                        '<strong>Reliable data and expert sources:</strong> Built automated processes to collect and organise global news and trusted expert content, giving the model stronger information to work with.',
                        '<strong>Reasoning and quality testing:</strong> Tested how the assistant handled context, different perspectives, and common thinking errors to improve the quality and consistency of its responses.',
                        '<strong>Clear product experiences:</strong> Turned complex logic into simple features, including perspective simulations, daily news analysis, and real-world decision quizzes.',
                        '<strong>Growth and engagement:</strong> Developed pitch materials and automated email journeys to support fundraising, user engagement, and retention.'
                    ],
                    outcomes: '<p>The platform gives users practical ways to improve how they think and make decisions. They can explore situations from different perspectives, analyse current events through mental models, and test their judgment with real-world scenarios.</p><p>The result is more than a place to consume information. It is a practical tool designed to help people <strong>think more clearly, consider different perspectives, and make better decisions.</strong></p>',
                    collaborators: 'Strategy Analysis, AI Workflow Automation, Product Marketing'
                },
                'courseventure': {
                    brand: 'CourseVenture',
                    title: 'Hybrid Adventure Course Marketplace',
                    subtitle: 'AI-Powered Course & Experience Platform',
                    metaLabel: 'Role',
                    problem: '<p>Most learning platforms are built for either online courses or simple class bookings. But learning does not always happen behind a screen.</p><p>Some courses involve travel, real locations, local support, and many practical details that need to come together. The challenge was to build one platform that could support both online learning and real-world learning experiences, without making the process complicated for instructors, students, or operators.</p>',
                    methodology: [
                        '<strong>Online and offline learning:</strong> Built a marketplace where instructors can offer online courses, in-person courses, and short-term learning experiences across different countries.',
                        '<strong>AI-assisted course creation:</strong> Designed a simpler way for instructors to build their courses. They can provide basic information, professional profiles, documents, or videos, and use AI to help organise their knowledge into a clear course offering.',
                        '<strong>Clear roles for every user:</strong> Created dedicated journeys for instructors, students, and operators. Instructors manage their courses and pricing, students discover and book experiences, while operators coordinate the practical side of offline learning.',
                        '<strong>Offline course operations:</strong> Structured workflows for details such as locations, transportation, food, visa support, and other arrangements, with AI helping operators manage the process more efficiently.',
                        '<strong>Simple user experience:</strong> Worked across the key UX/UI flows to keep course creation straightforward, booking trustworthy, and offline operations easy to manage.',
                        '<strong>Platform management:</strong> Supported admin workflows for managing users, courses, bookings, and operations across both online and offline experiences.',
                        '<strong>Product positioning:</strong> Helped turn a complex platform model into a clear story that connects education, travel, real-world experiences, and AI.'
                    ],
                    outcomes: '<p>CourseVenture brings online learning and real-world experiences into one platform. Instructors have a simpler way to turn their knowledge into courses, students have more ways to learn, and operators have a structured way to manage everything that happens behind an offline experience.</p>',
                    collaborators: 'Automation &amp; UX Flow, Product Marketing'
                },
                'fridayboard': {
                    brand: 'FRIDAYBOARD',
                    title: 'AI-Led Expert Booking',
                    subtitle: 'AI Expert Booking Platform',
                    metaLabel: 'Role',
                    problem: '<p>Most expert booking platforms ask users to choose an expert based on a profile alone. But a profile does not always tell you whether someone understands your problem or is the right person to help.</p><p>The goal was to create a better way to discover and book experts in Australia. Users can ask questions first, learn from an AI agent trained on the expert&rsquo;s knowledge, and make a more informed decision before booking.</p>',
                    methodology: [
                        '<strong>Expert knowledge and data:</strong> Brought together information from multiple sources to build a stronger knowledge base for each expert and support more useful AI conversations.',
                        '<strong>AI before booking:</strong> Designed an experience where users can ask an expert&rsquo;s AI agent questions before deciding to book, with answers based on the expert&rsquo;s actual knowledge, background, and experience.',
                        '<strong>Simple booking journey:</strong> Worked across the UX/UI flows to make expert discovery, conversations, and booking clear and easy for users, while keeping the process simple for experts.',
                        '<strong>Email and lead journey:</strong> Developed automated email flows to support users from initial discovery through to booking, with communication designed to be useful rather than overly sales-focused.',
                        '<strong>Product story and fundraising:</strong> Helped shape the product positioning and pitch materials, presenting FRIDAYBOARD as more than a booking platform &mdash; connecting expert knowledge, AI, and real conversations in one experience.'
                    ],
                    outcomes: '<p>FRIDAYBOARD gives people more context before choosing an expert. Instead of relying only on profiles, users can ask questions, understand how an expert thinks, and decide whether they are the right fit before booking.</p><p>For experts, it creates a way to share their knowledge and demonstrate their value without having to personally handle every initial conversation.</p>',
                    collaborators: 'Automation &amp; UX Flow, Product Marketing'
                },
                'kelbin': {
                    brand: 'Kelbin',
                    title: 'AI Website Builder Platform',
                    subtitle: 'AI Website Builder Platform',
                    metaLabel: 'Role',
                    problem: '<p>Most website builders focus on getting a website online. But once the site is live, businesses still need to understand who is visiting, what they are looking for, and when someone is ready to take the next step.</p><p>The goal was to make website building simple while giving each site a more active role in the customer journey. Visitors can get answers through AI, their level of interest can be identified, and the website owner can join the conversation when it matters.</p>',
                    methodology: [
                        '<strong>AI-assisted website building:</strong> Supported and tested a workflow where users can start with a template and use AI to make changes, reducing the need for coding or design experience.',
                        '<strong>UX/UI testing:</strong> Reviewed the full website-building journey from a user&rsquo;s perspective, testing both functionality and usability to identify bugs, unclear interactions, and areas that could be simplified.',
                        '<strong>AI chatbot:</strong> Helped test an AI chatbot trained on content provided by the website owner. Visitors can ask questions and receive answers based on the business, its services, and its own knowledge.',
                        '<strong>Lead qualification:</strong> Tested how visitor activity and conversations are used to identify intent and classify leads as hot, warm, or cold, helping owners understand which visitors may be ready to take action.',
                        '<strong>Live conversations:</strong> Tested the handoff from AI to a real person. When a visitor is actively engaging with the site, the owner can be notified and join the conversation directly.',
                        '<strong>Product communication:</strong> Contributed to pitch decks and product materials, turning technical features into a clearer story around website building, lead generation, and customer conversations.'
                    ],
                    outcomes: '<p>Kelbin turns a website into more than a collection of pages. AI can answer initial questions, lead qualification helps identify interested visitors, and business owners can step into conversations when human interaction is needed.</p><p>The result is a website that does more than present information. It helps businesses <strong>understand their visitors, respond at the right time, and turn interest into real conversations.</strong></p>',
                    collaborators: 'Product Marketing &amp; UX QA'
                },
                'moatbrain': {
                    brand: 'MoatBrain',
                    title: 'AI Investment Intelligence Platform',
                    subtitle: 'AI Investment Intelligence Platform',
                    metaLabel: 'Role',
                    problem: '<p>Investors have access to more information than ever, but having more data does not always lead to better decisions.</p><p>Financial reports, company updates, market data, management changes, news, and portfolio information often live in different places. Investors still need to connect that information, understand what actually matters, and decide whether their original investment thesis still holds.</p><p>The goal was to create an AI-powered investment platform that brings these signals together and helps investors research companies, evaluate opportunities, understand risks, and make more informed investment decisions.</p>',
                    methodology: [
                        '<strong>Investment data strategy:</strong> Researched the information MoatBrain needs to understand a company, including financial performance, SEC filings, market data, management and governance, insider activity, company updates, and other supporting evidence.',
                        '<strong>Competitor research:</strong> Analysed investment research, thesis tracking, portfolio monitoring, and decision-journal platforms to understand how they work, what data they use, where they are strong, and where MoatBrain could offer a better experience.',
                        '<strong>Data source &amp; integration research:</strong> Evaluated public sources, APIs, and data providers to determine what MoatBrain should build, buy, or integrate, with a focus on data quality, cost, access, and long-term reliability.',
                        '<strong>AI investment workflow:</strong> Helped structure how AI could support the investment journey — from researching a company and reviewing its financial position to analysing valuation, identifying risks, and challenging an investment thesis.',
                        '<strong>Thesis &amp; portfolio monitoring:</strong> Explored how the platform could connect new company events and financial changes back to an investor&rsquo;s original thesis, assumptions, and risks, helping users understand when something important has changed.',
                        '<strong>Product and data roadmap:</strong> Turned research into practical recommendations for what data and capabilities should be prioritised, how they fit into the product workflow, and what should be developed first.'
                    ],
                    outcomes: '<p>MoatBrain is designed to bring investment research, company analysis, personal investment reasoning, and ongoing monitoring into one connected experience.</p><p>Instead of simply giving users financial data or an AI-generated stock recommendation, the platform is designed to show the information behind an investment case, help users question their assumptions, monitor what changes over time, and learn from previous decisions.</p><p>The result is an AI investment tool that supports the full journey from <strong>research &rarr; analysis &rarr; decision &rarr; monitoring &rarr; learning.</strong></p>',
                    collaborators: 'Product Research &amp; Data Strategy'
                },
                'private-holidays': {
                    brand: 'Vietnam Tour Operator',
                    title: 'Private & Small-Group Holidays',
                    subtitle: 'Tour Operator for Vietnam, Cambodia, Laos and Thailand',
                    metaLabel: 'Role',
                    problem: '<p>Traditional group tours often leave travellers with limited flexibility over their itineraries, accommodation and pace of travel. Coordinating a holiday across multiple countries can also mean dealing with different operators, inconsistent service and fragmented local support.</p><p>The goal was to develop a more personalised approach to travel &mdash; private and small-group holidays planned by local specialists, with flexible itineraries, dedicated guides and drivers, and consistent support throughout the journey.</p>',
                    methodology: [
                        '<strong>Market and product positioning:</strong> Shaped the product around private and small-group travel, focusing on flexibility, local expertise and personalised experiences as alternatives to conventional group tours.',
                        '<strong>Pricing and commercial analysis:</strong> Analysed public RACK rates against supplier NET rates, reviewing currency, taxes, service inclusions, rate validity, and cancellation and payment terms to establish a reliable pricing foundation.',
                        '<strong>Product and booking journey:</strong> Reviewed and tested the end-to-end booking flow, from initial enquiry and quotation to deposit and final payment, identifying opportunities to improve clarity and reduce friction.',
                        '<strong>Cross-market consistency:</strong> Supported a unified product offering across Vietnam, Cambodia, Laos and Thailand, connecting local expertise with consistent service delivery and customer communication.',
                        '<strong>Branding and product communication:</strong> Developed product messaging, brand descriptions and social profiles around a clear proposition &mdash; personalised holidays, planned by locals and delivered by one team on the ground.'
                    ],
                    outcomes: '<p>Vietnam Tour Operator offers a more flexible and personal approach to travelling across Southeast Asia. Rather than adapting to a predetermined itinerary, travellers can shape their holidays around their preferences, with dedicated guides, drivers and local support throughout.</p><p>From a business perspective, the project establishes a more consistent foundation for pricing, product positioning and booking operations across four destinations, bringing local expertise and commercial strategy together under one unified travel offering.</p>',
                    collaborators: 'Data Analysis &amp; Product Marketing'
                },
                'golf-passage': {
                    brand: 'The Golf Passage',
                    title: 'Hosted & Private Golf Passages',
                    subtitle: 'Vietnam Golf Travel & Hospitality',
                    metaLabel: 'Role',
                    problem: '<p>Vietnam&rsquo;s golf travel market offers a wide range of packages, but differences in courses, accommodation, inclusions, pricing and booking policies make direct comparisons difficult. Arranging tee times, hotels, caddies and transfers independently adds further complexity to the travel experience.</p><p>The goal was to develop a more structured approach to golf travel in Vietnam, combining championship courses, quality accommodation and coordinated services into hosted and private passages, supported by transparent, commercially validated pricing.</p>',
                    methodology: [
                        '<strong>Competitive intelligence:</strong> Conducted detailed competitor research across itineraries, golf courses, accommodation, inclusions, exclusions, booking policies and pricing. Developed a standardised comparison framework to evaluate Golf Passage&rsquo;s positioning against existing market offerings.',
                        '<strong>Pricing and commercial analysis:</strong> Assessed proposed package prices against supplier RACK rates, reviewing currency, taxes, service inclusions, rate validity and contractual terms. Pricing remains provisional pending verification against DMC NET rates.',
                        '<strong>Product strategy and differentiation:</strong> Structured the product portfolio around different travel durations and formats, including extended hosted passages, shorter weekend experiences and private passages, addressing different group preferences and travel needs.',
                        '<strong>Market segmentation and audience research:</strong> Researched existing travelling golf communities, identifying group characteristics, travel motivations, organisers and decision-making structures to inform customer segmentation and future acquisition strategies.',
                        '<strong>Brand positioning and product communication:</strong> Developed a consistent Vietnam-wide positioning across brand messaging and social profiles, centred on championship golf courses, hosted and private experiences, and coordinated travel arrangements.'
                    ],
                    outcomes: '<p>The Golf Passage is designed to simplify golf travel in Vietnam through a more structured and transparent product offering. Golfers can choose between hosted and private passages, with courses, accommodation, tee times, caddies and private transfers arranged within a single experience.</p><p>From a business perspective, the project establishes a research-driven foundation for product differentiation, pricing validation, audience segmentation and market positioning, supporting more informed commercial decisions ahead of launch.</p>',
                    collaborators: 'Data Analysis &amp; Product Marketing'
                },
                'cinevietnam': {
                    brand: 'CineVietnam',
                    title: 'Films, Filmmakers and Box Office Platform',
                    subtitle: 'Vietnamese Cinema Discovery & Box Office Intelligence',
                    metaLabel: 'Role',
                    problem: '<p>Information about Vietnamese cinema remains fragmented across multiple sources, making it difficult for audiences to discover films, explore filmmakers and track box office performance. Incomplete film records, missing visual assets and inconsistent cast information further affect the reliability of available data.</p><p>The goal was to establish a centralised, bilingual platform for Vietnamese cinema, bringing together film discovery, industry profiles and box office intelligence while enabling industry professionals to claim and correct their own records.</p>',
                    methodology: [
                        '<strong>Platform functionality and user experience:</strong> Evaluated the public-facing platform across film discovery, upcoming releases, news, spotlight features and box office rankings, ensuring a consistent experience across English and Vietnamese.',
                        '<strong>Content curation and data integrity:</strong> Reviewed curated film collections for relevance, accuracy and differentiation. Assessed filmmaker profiles, credit information and the profile-claiming journey.',
                        '<strong>Catalogue and administrative testing:</strong> Conducted detailed QA across an administrative catalogue of 524 films, covering search, filtering, sorting, cast synchronisation, visual assets, save functionality and dashboard behaviour.',
                        '<strong>Bilingual content quality assurance:</strong> Reviewed content presentation and functionality across both language versions, identifying inconsistencies, incomplete records and missing visual assets.',
                        '<strong>Technical documentation and development coordination:</strong> Translated QA findings into structured, evidence-based fix briefs, supported by screenshots and reproducible scenarios, enabling developers to address issues without disrupting existing functionality.'
                    ],
                    outcomes: '<p>CineVietnam provides a centralised destination for discovering Vietnamese cinema, connecting audiences with films, filmmakers, industry news and box office performance. Its bilingual approach makes Vietnamese cinema more accessible to both domestic and international audiences.</p><p>From a product perspective, the QA process established a clearer foundation for data integrity, content consistency and platform reliability. Identified issues were translated into actionable development requirements, supporting a more accurate and dependable platform for audiences and industry professionals.</p>',
                    collaborators: 'QA Testing, Content QA &amp; Fix Briefs'
                    collaborators: 'Data Analysis &amp; Product Marketing'
                },
                'vietnam-sourcing': {
                    brand: 'Vietnam Sourcing & Supply Network',
                    title: 'Tungsten Alloy Parts & Supplier Network',
                    subtitle: 'Vietnam Supplier Network & Tungsten Alloys',
                    metaLabel: 'Role',
                    problem: '<p>Sourcing from Vietnam presents a fundamental challenge for international buyers: identifying reliable suppliers with the capabilities to meet specific product requirements. Limited visibility into supplier credibility and manufacturing capabilities makes informed sourcing decisions difficult.</p><p>This challenge becomes more significant for specialist products such as tungsten alloy parts, where material composition, dimensional accuracy and technical specifications are critical. The goal was to establish a trust-led sourcing proposition, supported by a specialist product offering that demonstrates its practical application.</p>',
                    methodology: [
                        '<strong>Supplier research and positioning:</strong> Defined Vietnam Supplier Network around supplier credibility, manufacturing capabilities and buyer requirements, prioritising relevance and reliability over the volume of supplier listings.',
                        '<strong>Specialist product research:</strong> Focused Tungsten Alloys on specification-driven sourcing, where material requirements, dimensions and technical accuracy form the basis of the product offering.',
                        '<strong>Complementary brand strategy:</strong> Positioned the two brands to serve distinct but connected purposes &mdash; Vietnam Supplier Network provides access to trusted suppliers, while Tungsten Alloys demonstrates the sourcing model through a specialist product category.',
                        '<strong>Value proposition and brand communication:</strong> Developed concise, differentiated messaging for both brands, communicating supplier trust and specification-driven sourcing without unnecessary complexity.'
                    ],
                    outcomes: '<p>Vietnam Supplier Network and Tungsten Alloys establish a complementary approach to sourcing from Vietnam, addressing two fundamental buyer concerns: supplier reliability and product suitability.</p><p>From a commercial perspective, the project creates a foundation for broader supplier discovery while demonstrating the sourcing proposition through a focused product category. Together, the brands connect international buyer requirements with Vietnamese manufacturing capabilities through a clear, trust-led positioning.</p>',
                    collaborators: 'Data Analysis &amp; Product Marketing'
                }
            };
            if (modal) {
                function openCase(key) {
                    const data = caseStudies[key];
                    if (!data) return;
                    const labelSet = { collaborators: 'Role', problem: 'THE PROBLEM', methodology: 'The Methodology', outcomes: 'The Outcomes' };
                    const titleEl = modal.querySelector('#cs-title');
                    const brandEl = modal.querySelector('.cs-modal-brand');
                    const subtitleEl = modal.querySelector('#cs-subtitle');
                    const metaLabelEl = modal.querySelector('#cs-meta-label');
                    const problemEl = modal.querySelector('#cs-problem');
                    const methodologyEl = modal.querySelector('#cs-methodology');
                    const outcomesEl = modal.querySelector('#cs-outcomes');
                    const collaboratorsEl = modal.querySelector('#cs-collaborators');
                    if (titleEl) titleEl.textContent = data.title;
                    if (brandEl) brandEl.textContent = data.brand || data.title;
                    if (subtitleEl) {
                        subtitleEl.textContent = data.subtitle || '';
                        subtitleEl.style.display = data.subtitle ? '' : 'none';
                    }
                    if (metaLabelEl) metaLabelEl.textContent = labelSet.collaborators;
                    if (problemEl) problemEl.innerHTML = data.problem;
                    if (outcomesEl) outcomesEl.innerHTML = data.outcomes;
                    if (collaboratorsEl) collaboratorsEl.innerHTML = data.collaborators;
                    if (methodologyEl) {
                        methodologyEl.innerHTML = '';
                        data.methodology.forEach(item => {
                            const li = document.createElement('li');
                            li.innerHTML = item;
                            methodologyEl.appendChild(li);
                        });
                    }
                    modal.querySelector('.cs-problem h3').textContent = labelSet.problem;
                    modal.querySelector('.cs-methodology h3').textContent = labelSet.methodology;
                    modal.querySelector('.cs-outcomes h3').textContent = labelSet.outcomes;
                    modal.classList.add('active');
                    document.body.style.overflow = 'hidden';
                }

                function closeModal() {
                    modal.classList.remove('active');
                    document.body.style.overflow = '';
                }

                if (modalClose) modalClose.addEventListener('click', closeModal);
                if (modalBackdrop) modalBackdrop.addEventListener('click', closeModal);
                if (modalWrapper) {
                    modalWrapper.addEventListener('click', (e) => {
                        if (e.target === modalWrapper) closeModal();
                    });
                }
                slider?.addEventListener('click', (event) => {
                    const card = event.target.closest('.work-card[data-case]');
                    if (!card || !slider.contains(card)) return;
                    const key = card.dataset.case;
                    openCase(key);
                });
                caseCards.forEach(card => {
                    const key = card.dataset.case;
                    card.addEventListener('click', () => openCase(key));
                    card.addEventListener('keydown', (e) => {
                        if (e.key === 'Enter' || e.key === ' ') {
                            e.preventDefault();
                            openCase(key);
                        }
                    });
                });
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && modal.classList.contains('active')) closeModal();
                });
            }

            // Magnetic Effect
            const magneticElements = document.querySelectorAll('.slider-btn, .nav-link, .cs-modal-close, .btn-pill');
            magneticElements.forEach(el => {
                el.addEventListener('mousemove', (e) => {
                    const rect = el.getBoundingClientRect();
                    const x = e.clientX - rect.left - rect.width / 2;
                    const y = e.clientY - rect.top - rect.height / 2;
                    el.style.transform = `translate(${x * 0.25}px, ${y * 0.25}px) scale(1.05)`;
                });
                el.addEventListener('mouseleave', () => { el.style.transform = ''; });
            });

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