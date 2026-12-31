<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - 2026 Archive</title>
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
        .btn.small {
            padding: 6px 11px;
            font-size: 13px;
            border-radius: 8px;
        }
        .btn.danger {
            background: #fff;
            color: var(--danger);
            border-color: #f3c6c2;
            padding: 6px 12px;
            font-size: 13px;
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
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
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
        input[type="text"],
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
            min-height: 84px;
            resize: vertical;
        }
        .moments-list {
            display: grid;
            gap: 16px;
        }
        .moment-card {
            display: grid;
            grid-template-columns: 180px minmax(0, 1fr);
            gap: 18px;
            padding: 16px;
            border: 1px solid var(--line);
            border-radius: 14px;
            background: #fcfaf7;
            align-items: start;
        }
        .moment-card.is-hidden {
            opacity: 0.62;
            border-style: dashed;
        }
        .status-pill {
            display: inline-flex;
            align-items: center;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            margin-left: 8px;
            background: #f3e8d8;
            color: #7a4b14;
        }
        .status-pill.is-none {
            display: none;
        }
        .switch-wrap {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            user-select: none;
            font-size: 13px;
            font-weight: 500;
            color: var(--ink);
            margin-right: 4px;
        }
        .switch {
            position: relative;
            display: inline-block;
            width: 40px;
            height: 22px;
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
            width: 16px;
            height: 16px;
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
            transform: translateX(18px);
        }
        .switch input:disabled + .switch-slider {
            opacity: 0.6;
        }
        .moment-media {
            position: relative;
            width: 180px;
            aspect-ratio: 3 / 4;
            border-radius: 10px;
            overflow: hidden;
            background: #141418;
            border: 1px solid var(--line);
        }
        .moment-media img,
        .moment-media video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .moment-media.is-contain img,
        .moment-media.is-contain video {
            object-fit: contain;
        }
        .moment-badge {
            position: absolute;
            top: 8px;
            left: 8px;
            padding: 3px 8px;
            border-radius: 999px;
            background: rgba(15, 15, 18, 0.78);
            color: #fff;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.04em;
        }
        .moment-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }
        .moment-title {
            font-weight: 600;
            font-size: 15px;
        }
        .moment-tools {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }
        .hint {
            font-size: 12px;
            color: var(--muted);
        }
        @media (max-width: 780px) {
            .moment-card {
                grid-template-columns: 1fr;
            }
            .moment-media {
                width: 100%;
                max-width: 240px;
            }
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<div class="wrap">
    @php
        $visibleCount = count(array_filter($moments, fn ($m) => empty($m['hidden'])));
    @endphp
    <div class="topbar">
        <h1>2026 Archive (<span id="visible-count">{{ $visibleCount }}</span> visible / <span id="total-count">{{ count($moments) }}</span> total)</h1>
        <div class="actions">
            <a class="btn secondary" href="{{ route('admin.tfunnie.edit') }}">TFUNNIE Letters</a>
            <a class="btn secondary" href="{{ route('admin.constellation.edit') }}">Constellation</a>
            <a class="btn secondary" href="{{ route('admin.odds.edit') }}">Manage Odds</a>
            <a class="btn secondary" href="/about/tfunnie#wrap-2026" target="_blank" rel="noreferrer">Open page</a>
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
        <h2>Add New Moment</h2>
        <form class="form-grid" method="POST" action="{{ route('admin.wrap2026.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-row">
                <div class="field">
                    <label>Photo or Video (max 25MB)</label>
                    <input type="file" name="media" accept="image/*,video/mp4,video/webm,video/quicktime" required>
                </div>
                <div class="field">
                    <label>Image Fit</label>
                    <select name="fit">
                        <option value="cover">Cover (fill card)</option>
                        <option value="contain">Contain (fit full photo)</option>
                    </select>
                </div>
                <div class="field">
                    <label>Position</label>
                    <select name="position">
                        <option value="bottom">Add to end (last)</option>
                        <option value="top">Add to start (Moment 01)</option>
                    </select>
                </div>
            </div>
            <div class="field">
                <label>Note / Caption</label>
                <textarea name="note" placeholder="Write a memory note..."></textarea>
            </div>
            <div class="form-row">
                <div class="field">
                    <label>Spotify Track Link or ID (optional)</label>
                    <input type="text" name="spotifyTrackId" placeholder="e.g. 3qhlB30KknSejmIvZZLjOD or Spotify URL">
                </div>
                <div class="field">
                    <label>Card Background Color (optional)</label>
                    <input type="text" name="bg" placeholder="e.g. #240000">
                </div>
                <div class="field" style="align-self: end;">
                    <button class="btn" type="submit">Add Moment</button>
                </div>
            </div>
        </form>
    </div>

    <div class="panel">
        <h2>All Moments</h2>
        @if (empty($moments))
            <p class="hint">No moments yet. Add one above!</p>
        @else
            <div class="moments-list">
                @foreach ($moments as $index => $moment)
                    @php
                        $num = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
                        $total = str_pad((string) count($moments), 2, '0', STR_PAD_LEFT);
                        $isVideo = ($moment['type'] ?? 'image') === 'video';
                        $isContain = ($moment['fit'] ?? 'cover') === 'contain';
                        $isHidden = !empty($moment['hidden']);
                    @endphp
                    <div class="moment-card {{ $isHidden ? 'is-hidden' : '' }}">
                        <div class="moment-media {{ $isContain ? 'is-contain' : '' }}" @if (!empty($moment['bg'])) style="background: {{ $moment['bg'] }};" @endif>
                            @if ($isVideo)
                                <video src="{{ $moment['video'] ?? '' }}" muted loop playsinline controls preload="metadata"></video>
                            @else
                                <img src="{{ $moment['img'] ?? '' }}" alt="Moment {{ $num }}" loading="lazy">
                            @endif
                            <span class="moment-badge">{{ $num }} / {{ $total }}</span>
                        </div>

                        <div>
                            <div class="moment-head">
                                <div class="moment-title">
                                    Moment {{ $num }}
                                    <span class="status-pill {{ $isHidden ? '' : 'is-none' }}" data-hidden-pill>Hidden</span>
                                </div>
                                <div class="moment-tools">
                                    <label class="switch-wrap" title="Show or hide on public page">
                                        <span class="switch">
                                            <input type="checkbox" class="visibility-toggle" data-id="{{ $moment['id'] }}" @checked(!$isHidden)>
                                            <span class="switch-slider"></span>
                                        </span>
                                        <span data-switch-label>{{ $isHidden ? 'Hidden' : 'Visible' }}</span>
                                    </label>
                                    @if ($index > 0)
                                        <form method="POST" action="{{ route('admin.wrap2026.move') }}">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $moment['id'] }}">
                                            <input type="hidden" name="direction" value="up">
                                            <button class="btn secondary small" type="submit">↑ Up</button>
                                        </form>
                                    @endif
                                    @if ($index < count($moments) - 1)
                                        <form method="POST" action="{{ route('admin.wrap2026.move') }}">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $moment['id'] }}">
                                            <input type="hidden" name="direction" value="down">
                                            <button class="btn secondary small" type="submit">↓ Down</button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('admin.wrap2026.destroy') }}" onsubmit="return confirm('Delete Moment {{ $num }}?');">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $moment['id'] }}">
                                        <button class="btn danger" type="submit">Delete</button>
                                    </form>
                                </div>
                            </div>

                            <form class="form-grid" method="POST" action="{{ route('admin.wrap2026.update') }}" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="id" value="{{ $moment['id'] }}">

                                <div class="field">
                                    <label>Note</label>
                                    <textarea name="note">{{ $moment['note'] ?? '' }}</textarea>
                                </div>

                                <div class="form-row">
                                    <div class="field">
                                        <label>Replace Photo / Video</label>
                                        <input type="file" name="media" accept="image/*,video/mp4,video/webm,video/quicktime">
                                    </div>
                                    <div class="field">
                                        <label>Image Fit</label>
                                        <select name="fit">
                                            <option value="cover" @selected(($moment['fit'] ?? 'cover') === 'cover')>Cover</option>
                                            <option value="contain" @selected(($moment['fit'] ?? 'cover') === 'contain')>Contain</option>
                                        </select>
                                    </div>
                                    <div class="field">
                                        <label>Spotify Track ID</label>
                                        <input type="text" name="spotifyTrackId" value="{{ $moment['spotifyTrackId'] ?? '' }}" placeholder="Optional">
                                    </div>
                                </div>

                                <div class="form-row" style="grid-template-columns: 1fr auto; align-items: end;">
                                    <div class="field">
                                        <label>Card Background (optional)</label>
                                        <input type="text" name="bg" value="{{ $moment['bg'] ?? '' }}" placeholder="e.g. #240000">
                                    </div>
                                    <button class="btn small" type="submit" style="padding: 10px 18px;">Save</button>
                                </div>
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
        const toggleUrl = @json(route('admin.wrap2026.toggle'));
        const visibleCountEl = document.getElementById('visible-count');
        const totalCountEl = document.getElementById('total-count');

        document.querySelectorAll('.visibility-toggle').forEach((checkbox) => {
            checkbox.addEventListener('change', async () => {
                const card = checkbox.closest('.moment-card');
                const pill = card?.querySelector('[data-hidden-pill]');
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
                    pill?.classList.toggle('is-none', !isHidden);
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
