<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Odds - TaKhanhHa">
    <title>Odds - KhanhHa</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&family=Quicksand:wght@500;600&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            width: 100%;
            height: 100%;
            overflow: hidden;
            background: #07080b;
            color: #ffffff;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        .main-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 20;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 28px clamp(24px, 5rem, 88px);
            background: linear-gradient(180deg, rgba(7, 8, 11, 0.55) 0%, rgba(7, 8, 11, 0) 100%);
        }

        .logo {
            font-family: 'Quicksand', 'Inter', sans-serif;
            font-weight: 600;
            font-size: 21px;
            color: #ffffff;
            text-decoration: none;
            letter-spacing: 0.01em;
            transition: opacity 0.25s ease;
        }

        .logo:hover {
            opacity: 0.78;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-link {
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.16em;
            color: rgba(255, 255, 255, 0.72);
            text-decoration: none;
            padding-bottom: 4px;
            border-bottom: 1.5px solid transparent;
            transition: color 0.25s ease, border-color 0.25s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #ffffff;
        }

        .nav-link.active {
            border-bottom-color: #ffffff;
        }

        .odds-stage {
            position: fixed;
            inset: 0;
            width: 100vw;
            height: 100svh;
            background: #07080b;
        }

        .odds-slide {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transform: scale(1.035);
            transition:
                opacity 0.95s cubic-bezier(0.22, 1, 0.36, 1),
                transform 1.15s cubic-bezier(0.22, 1, 0.36, 1);
            pointer-events: none;
            will-change: opacity, transform;
        }

        .odds-slide.is-active {
            opacity: 1;
            transform: scale(1);
            pointer-events: auto;
            z-index: 2;
        }

        .odds-slide img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        @media (max-width: 768px) {
            .main-header {
                padding: 22px 24px;
            }
            .nav-links {
                gap: 20px;
            }
        }
    </style>
</head>
<body>
    <header class="main-header">
        <a href="/" class="logo">takhanhha</a>
        <nav class="nav-links" aria-label="Primary navigation">
            <a href="/about/khanhha" class="nav-link">WORK</a>
            <a href="/about/tfunnie" class="nav-link">LIFE</a>
            <a href="/odds" class="nav-link active">ODDS</a>
        </nav>
    </header>

    <main class="odds-stage" id="odds-stage">
        @if (!empty($photos))
            @foreach ($photos as $index => $photo)
                <section class="odds-slide {{ $index === 0 ? 'is-active' : '' }}">
                    <picture>
                        @if (!empty($photo['mobile_path']))
                            <source media="(max-width: 768px)" srcset="{{ $photo['mobile_path'] }}">
                        @endif
                        <img src="{{ $photo['path'] }}" alt="">
                    </picture>
                </section>
            @endforeach
        @else
            <section class="odds-slide is-active">
                <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=2000&q=85" alt="">
            </section>

            <section class="odds-slide">
                <img src="https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=2000&q=85" alt="">
            </section>
        @endif
    </main>

    <script>
        (function () {
            const slides = Array.from(document.querySelectorAll('.odds-slide'));
            if (slides.length <= 1) return;

            let current = 0;
            let locked = false;

            function goTo(next) {
                if (locked) return;
                const target = Math.max(0, Math.min(slides.length - 1, next));
                if (target === current) return;
                locked = true;
                slides[current].classList.remove('is-active');
                slides[target].classList.add('is-active');
                current = target;
                setTimeout(() => { locked = false; }, 850);
            }

            window.addEventListener('wheel', (e) => {
                if (Math.abs(e.deltaY) < 18) return;
                goTo(current + (e.deltaY > 0 ? 1 : -1));
            }, { passive: true });

            window.addEventListener('keydown', (e) => {
                if (e.key === 'ArrowDown' || e.key === 'PageDown' || e.key === ' ') goTo(current + 1);
                if (e.key === 'ArrowUp' || e.key === 'PageUp') goTo(current - 1);
            });

            let touchStartY = null;
            window.addEventListener('touchstart', (e) => {
                touchStartY = e.touches[0]?.clientY ?? null;
            }, { passive: true });
            window.addEventListener('touchend', (e) => {
                if (touchStartY === null) return;
                const dy = touchStartY - (e.changedTouches[0]?.clientY ?? touchStartY);
                touchStartY = null;
                if (Math.abs(dy) > 35) goTo(current + (dy > 0 ? 1 : -1));
            }, { passive: true });
        })();
    </script>
</body>
</html>
