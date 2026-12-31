<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Constellation</title>
    <style>
        :root {
            --bg: #f6f3ee;
            --panel: #ffffff;
            --ink: #221d18;
            --muted: #6e655c;
            --line: #e4ddd3;
            --accent: #221d18;
            --danger: #b42318;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--bg);
            color: var(--ink);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            line-height: 1.5;
        }
        .wrap {
            max-width: 1120px;
            margin: 0 auto;
            padding: 28px 20px 64px;
        }
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }
        .topbar h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 16px;
            border-radius: 10px;
            border: 1px solid var(--accent);
            background: var(--accent);
            color: #fff;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
        }
        .btn.secondary {
            background: #fff;
            color: var(--ink);
            border-color: var(--line);
        }
        .btn.danger {
            background: #fff;
            color: var(--danger);
            border-color: #f3c6c2;
            padding: 5px 10px;
            font-size: 12px;
            border-radius: 8px;
        }
        .btn.danger:hover {
            background: #fef3f2;
        }
        .status {
            padding: 12px 16px;
            border-radius: 12px;
            background: #ecfdf3;
            border: 1px solid #abefc6;
            color: #067647;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .error {
            padding: 12px 16px;
            border-radius: 12px;
            background: #fef3f2;
            border: 1px solid #fecdca;
            color: #b42318;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .panel {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 22px;
            margin-bottom: 24px;
        }
        .panel h2 {
            margin: 0 0 14px;
            font-size: 17px;
            font-weight: 600;
        }
        .form-grid {
            display: grid;
            gap: 14px;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 220px auto;
            gap: 12px;
            align-items: end;
        }
        .field {
            display: grid;
            gap: 6px;
        }
        .field label {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--muted);
        }
        input[type="file"],
        select,
        textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--line);
            border-radius: 10px;
            font: inherit;
            font-size: 14px;
            background: #fff;
            color: var(--ink);
        }
        textarea {
            min-height: 78px;
            resize: vertical;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(190px, 1fr));
            gap: 16px;
        }
        .card {
            border: 1px solid var(--line);
            border-radius: 14px;
            overflow: hidden;
            background: #fcfaf7;
            display: flex;
            flex-direction: column;
            transition: opacity 0.2s ease, transform 0.15s ease;
            cursor: grab;
        }
        .card.is-dragging {
            opacity: 0.4;
            transform: scale(0.97);
        }
        .card.is-drop-target {
            outline: 2px solid #16794c;
            outline-offset: 2px;
        }
        .top-btn {
            position: absolute;
            top: 8px;
            right: 8px;
            padding: 3px 8px;
            border-radius: 999px;
            border: none;
            background: rgba(15, 15, 18, 0.78);
            color: #fff;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
        }
        .top-btn:hover {
            background: #16794c;
        }
        .card.is-hidden {
            opacity: 0.52;
            border-style: dashed;
        }
        .thumb {
            position: relative;
            aspect-ratio: 4 / 5;
            background: #141418;
            overflow: hidden;
        }
        .thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .thumb-badge {
            position: absolute;
            top: 8px;
            left: 8px;
            padding: 2px 8px;
            border-radius: 999px;
            background: rgba(15, 15, 18, 0.78);
            color: #fff;
            font-size: 11px;
            font-weight: 600;
        }
        .card-foot {
            padding: 10px 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
        .switch-wrap {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            user-select: none;
            font-size: 12px;
            font-weight: 500;
            color: var(--ink);
        }
        .switch {
            position: relative;
            display: inline-block;
            width: 36px;
            height: 20px;
        }
        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        .switch-slider {
            position: absolute;
            inset: 0;
            background: #d3cbc0;
            border-radius: 999px;
            transition: background 0.2s ease;
        }
        .switch-slider::before {
            content: "";
            position: absolute;
            width: 14px;
            height: 14px;
            left: 3px;
            top: 3px;
            background: #fff;
            border-radius: 50%;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
            transition: transform 0.2s ease;
        }
        .switch input:checked + .switch-slider {
            background: #16794c;
        }
        .switch input:checked + .switch-slider::before {
            transform: translateX(16px);
        }
        .hint {
            font-size: 12px;
            color: var(--muted);
        }
        @media (max-width: 720px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<div class="wrap">
    @php
        $visibleCount = count(array_filter($photos, fn ($p) => empty($p['hidden'])));
    @endphp
    <div class="topbar">
        <h1>Constellation (<span id="visible-count">{{ $visibleCount }}</span> visible / <span id="total-count">{{ count($photos) }}</span> total)</h1>
        <div class="actions">
            <a class="btn secondary" href="{{ route('admin.tfunnie.edit') }}">TFUNNIE Letters</a>
            <a class="btn secondary" href="{{ route('admin.wrap2026.edit') }}">2026 Archive</a>
            <a class="btn secondary" href="{{ route('admin.odds.edit') }}">Manage Odds</a>
            <a class="btn secondary" href="/about/tfunnie#friend-marquee-title" target="_blank" rel="noreferrer">Open page</a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="btn secondary" type="submit">Logout</button>
            </form>
        </div>
    </div>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="panel">
        <h2>Add Photos</h2>
        <form class="form-grid" method="POST" action="{{ route('admin.constellation.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-row">
                <div class="field">
                    <label>Upload Photos (can select multiple)</label>
                    <input type="file" name="photos[]" accept="image/*" multiple>
                </div>
                <div class="field">
                    <label>Position</label>
                    <select name="position">
                        <option value="top">Add to start</option>
                        <option value="bottom">Add to end</option>
                    </select>
                </div>
                <button class="btn" type="submit">Add Photos</button>
            </div>
            <div class="field">
                <label>Or Paste Image URLs (one link per line)</label>
                <textarea name="image_urls" placeholder="https://example.com/photo1.jpg&#10;https://example.com/photo2.jpg"></textarea>
            </div>
        </form>
    </div>

    <div class="panel">
        <h2>All Constellation Photos <span class="hint" style="font-weight:400; margin-left:6px;">(kéo thả để đổi thứ tự hoặc bấm "Top" để đưa lên đầu)</span></h2>
        @if (empty($photos))
            <p class="hint">No photos yet. Upload or paste links above!</p>
        @else
            <div class="grid" id="constellation-grid">
                @foreach ($photos as $index => $photo)
                    @php
                        $num = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
                        $isHidden = !empty($photo['hidden']);
                    @endphp
                    <div class="card {{ $isHidden ? 'is-hidden' : '' }}" draggable="true" data-id="{{ $photo['id'] }}">
                        <div class="thumb">
                            <img src="{{ $photo['src'] ?? '' }}" alt="Photo {{ $num }}" loading="lazy" @if (!empty($photo['pos'])) style="object-position: {{ $photo['pos'] }};" @endif>
                            <span class="thumb-badge" data-badge>#{{ $num }}</span>
                            <button type="button" class="top-btn" data-move-top title="Đưa lên đầu">↑ Top</button>
                        </div>
                        <div class="card-foot">
                            <label class="switch-wrap" title="Show or hide on public page">
                                <span class="switch">
                                    <input type="checkbox" class="visibility-toggle" data-id="{{ $photo['id'] }}" @checked(!$isHidden)>
                                    <span class="switch-slider"></span>
                                </span>
                                <span data-switch-label>{{ $isHidden ? 'Hidden' : 'Visible' }}</span>
                            </label>
                            <form method="POST" action="{{ route('admin.constellation.destroy') }}" onsubmit="return confirm('Delete photo #{{ $num }}?');">
                                @csrf
                                <input type="hidden" name="id" value="{{ $photo['id'] }}">
                                <button class="btn danger" type="submit">Delete</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
<script>
    (function () {
        const csrfToken = @json(csrf_token());
        const toggleUrl = @json(route('admin.constellation.toggle'));
        const reorderUrl = @json(route('admin.constellation.reorder'));
        const visibleCountEl = document.getElementById('visible-count');
        const totalCountEl = document.getElementById('total-count');
        const grid = document.getElementById('constellation-grid');

        const refreshBadgesAndSave = async () => {
            if (!grid) return;
            const cards = Array.from(grid.querySelectorAll('.card'));
            const ids = cards.map((card, idx) => {
                const badge = card.querySelector('[data-badge]');
                if (badge) badge.textContent = '#' + String(idx + 1).padStart(2, '0');
                return card.dataset.id;
            });
            try {
                await fetch(reorderUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ ids }),
                });
            } catch (e) {
                alert('Không thể lưu thứ tự, vui lòng thử lại.');
            }
        };

        if (grid) {
            let draggedCard = null;

            grid.addEventListener('dragstart', (e) => {
                const card = e.target.closest('.card');
                if (!card) return;
                draggedCard = card;
                card.classList.add('is-dragging');
                e.dataTransfer.effectAllowed = 'move';
            });

            grid.addEventListener('dragend', () => {
                if (draggedCard) draggedCard.classList.remove('is-dragging');
                grid.querySelectorAll('.is-drop-target').forEach((el) => el.classList.remove('is-drop-target'));
                draggedCard = null;
            });

            grid.addEventListener('dragover', (e) => {
                e.preventDefault();
                const target = e.target.closest('.card');
                if (!target || !draggedCard || target === draggedCard) return;
                grid.querySelectorAll('.is-drop-target').forEach((el) => el.classList.remove('is-drop-target'));
                target.classList.add('is-drop-target');
            });

            grid.addEventListener('drop', (e) => {
                e.preventDefault();
                const target = e.target.closest('.card');
                if (!target || !draggedCard || target === draggedCard) return;
                const cards = Array.from(grid.querySelectorAll('.card'));
                const draggedIdx = cards.indexOf(draggedCard);
                const targetIdx = cards.indexOf(target);
                if (draggedIdx < targetIdx) {
                    target.after(draggedCard);
                } else {
                    target.before(draggedCard);
                }
                target.classList.remove('is-drop-target');
                refreshBadgesAndSave();
            });

            grid.querySelectorAll('[data-move-top]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const card = btn.closest('.card');
                    if (!card) return;
                    grid.prepend(card);
                    refreshBadgesAndSave();
                });
            });
        }

        document.querySelectorAll('.visibility-toggle').forEach((checkbox) => {
            checkbox.addEventListener('change', async () => {
                const card = checkbox.closest('.card');
                const label = checkbox.closest('.switch-wrap')?.querySelector('[data-switch-label]');
                const id = checkbox.dataset.id;

                checkbox.disabled = true;
                try {
                    const res = await fetch(toggleUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({ id }),
                    });
                    if (!res.ok) throw new Error('Request failed');
                    const data = await res.json();
                    const isHidden = Boolean(data.hidden);

                    checkbox.checked = !isHidden;
                    card?.classList.toggle('is-hidden', isHidden);
                    if (label) label.textContent = isHidden ? 'Hidden' : 'Visible';
                    if (visibleCountEl && typeof data.visibleCount === 'number') {
                        visibleCountEl.textContent = String(data.visibleCount);
                    }
                    if (totalCountEl && typeof data.totalCount === 'number') {
                        totalCountEl.textContent = String(data.totalCount);
                    }
                } catch (e) {
                    checkbox.checked = !checkbox.checked;
                    alert('Không thể cập nhật trạng thái, vui lòng thử lại.');
                } finally {
                    checkbox.disabled = false;
                }
            });
        });
    })();
</script>
</body>
</html>
