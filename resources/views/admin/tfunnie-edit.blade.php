<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TFUNNIE Admin</title>
    <style>
        :root {
            --bg: #f5f1ea;
            --panel: #fffdf9;
            --ink: #2f2622;
            --muted: #786b61;
            --line: rgba(47,38,34,0.10);
            --accent: #033859;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Inter, system-ui, sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at top left, rgba(255, 214, 193, 0.45), transparent 30%),
                radial-gradient(circle at 80% 12%, rgba(197, 206, 234, 0.42), transparent 24%),
                var(--bg);
        }
        .wrap { max-width: 1320px; margin: 0 auto; padding: 28px 20px 64px; }
        .hero { display: flex; justify-content: space-between; align-items: flex-start; gap: 20px; margin-bottom: 20px; }
        .hero h1 { margin: 0; font-size: clamp(2rem, 4vw, 3rem); line-height: 1; }
        .hero p { margin: 8px 0 0; color: var(--muted); line-height: 1.6; }
        .btn {
            appearance: none; border: 0; border-radius: 999px; padding: 12px 18px;
            background: var(--accent); color: #fff; font-weight: 700; cursor: pointer;
        }
        .btn.secondary { background: #2f2622; text-decoration: none; display: inline-flex; align-items: center; justify-content: center; }
        .layout { display: grid; grid-template-columns: 280px minmax(0, 1.1fr) minmax(320px, 0.9fr); gap: 20px; align-items: start; }
        .panel { background: var(--panel); border: 1px solid var(--line); border-radius: 26px; box-shadow: 0 18px 60px rgba(47,38,34,0.07); }
        .panel.pad { padding: 20px; }
        .sticky { position: sticky; top: 18px; }
        .search { width: 100%; border: 1px solid rgba(47,38,34,0.14); border-radius: 14px; padding: 12px 14px; font: inherit; }
        .name-list { display: grid; gap: 8px; margin-top: 14px; max-height: calc(100vh - 170px); overflow: auto; padding-right: 4px; }
        .name-item {
            width: 100%; text-align: left; border: 1px solid transparent; background: #f8f3ed; color: var(--ink);
            border-radius: 16px; padding: 12px 14px; cursor: pointer;
        }
        .name-item.active { border-color: rgba(3,56,89,0.18); background: rgba(3,56,89,0.08); }
        .name-item strong { display: block; font-size: 0.98rem; }
        .name-item span { display: block; margin-top: 4px; font-size: 0.85rem; color: var(--muted); }
        .editor { display: grid; gap: 16px; }
        .editor-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; }
        .badge {
            display: inline-flex; align-items: center; gap: 8px; padding: 8px 12px; border-radius: 999px;
            background: rgba(3,56,89,0.08); color: #033859; font-size: 0.84rem; font-weight: 700;
        }
        .group { display: grid; gap: 8px; }
        .group label {
            font-size: 0.8rem; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; color: var(--muted);
        }
        input, textarea, select {
            width: 100%; border: 1px solid rgba(47,38,34,0.14); border-radius: 16px; padding: 12px 14px;
            font: inherit; color: var(--ink); background: #fff;
        }
        textarea { min-height: 120px; resize: vertical; }
        .two { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
        .overview { display: grid; gap: 10px; margin-top: 16px; }
        .overview-card {
            padding: 14px 16px; border-radius: 16px; background: #f9f4ed; border: 1px solid rgba(47,38,34,0.08);
        }
        .overview-card strong { display: block; margin-bottom: 4px; }
        .hint { color: var(--muted); font-size: 0.92rem; line-height: 1.55; }
        .status { margin: 0 0 16px; color: #16794c; font-weight: 600; }
        .content-editor { display: none; }
        .content-editor.active { display: grid; gap: 16px; }
        @media (max-width: 1120px) { .layout { grid-template-columns: 1fr; } .sticky { position: static; } }
        @media (max-width: 720px) { .hero { flex-direction: column; } .two { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<div class="wrap">
    <div class="hero">
        <div>
            <h1>TFUNNIE Admin</h1>
            <p>Search the names, jump to one entry, and edit only the content you need.</p>
        </div>
        <div style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
            <a class="btn secondary" href="{{ route('admin.constellation.edit') }}">Constellation</a>
            <a class="btn secondary" href="{{ route('admin.wrap2026.edit') }}">2026 Archive</a>
            <a class="btn secondary" href="{{ route('admin.odds.edit') }}">Manage Odds</a>
            <a class="btn secondary" href="/about/tfunnie" target="_blank" rel="noreferrer">Open page</a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="btn" type="submit">Logout</button>
            </form>
        </div>
    </div>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.tfunnie.update') }}">
        @csrf
        <input type="hidden" id="csrf-token" value="{{ csrf_token() }}">
        <div class="layout">
            <aside class="panel pad sticky">
                <div class="group">
                    <label>Search names</label>
                    <input id="letter-search" class="search" type="search" placeholder="Type a name...">
                </div>
                <div class="group" style="margin-top:14px;">
                    <label>Jump to</label>
                    <select id="letter-jump">
                        <option value="">Choose a name</option>
                        @foreach ($payload['letters'] as $index => $letter)
                            <option value="{{ $index }}">{{ $letter['name'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="name-list" id="name-list">
                    @foreach ($payload['letters'] as $index => $letter)
                        <button
                            type="button"
                            class="name-item {{ $loop->first ? 'active' : '' }}"
                            data-name-item
                            data-index="{{ $index }}"
                            data-search="{{ \Illuminate\Support\Str::lower(\Illuminate\Support\Str::ascii($letter['name'] . ' ' . implode(' ', $letter['aliases']))) }}"
                        >
                            <strong>{{ $letter['name'] }}</strong>
                            <span>{{ implode(', ', array_slice($letter['aliases'], 0, 2)) }}</span>
                        </button>
                    @endforeach
                </div>
                <div style="margin-top:14px; display:flex; gap:10px;">
                    <button class="btn" type="button" id="add-name-btn">Add name</button>
                </div>
            </aside>

            <section class="panel pad editor">
                <div class="editor-head">
                    <div>
                        <div class="badge">Selected letter</div>
                        <h2 id="selected-title" style="margin:10px 0 0;">{{ $payload['letters'][0]['name'] ?? 'No name' }}</h2>
                        <div class="hint">Edit the selected entry. Content is the only body field you need to touch.</div>
                    </div>
                    <div class="badge">{{ count($payload['letters']) }} total</div>
                </div>

                <div class="group">
                    <label>Section kicker</label>
                    <input name="section_kicker" value="{{ old('section_kicker', $payload['section_kicker']) }}">
                </div>
                <div class="group">
                    <label>Section title</label>
                    <input name="section_title" value="{{ old('section_title', $payload['section_title']) }}">
                </div>
                <div class="group">
                    <label>Section intro</label>
                    <textarea name="section_intro">{{ old('section_intro', $payload['section_intro']) }}</textarea>
                </div>
                <div class="two">
                    <div class="group">
                        <label>Letter accent</label>
                        <input name="letter_accent" value="{{ old('letter_accent', $payload['letter_accent']) }}">
                    </div>
                    <div class="group">
                        <label>Letter base</label>
                        <input name="letter_base" value="{{ old('letter_base', $payload['letter_base']) }}">
                    </div>
                </div>

                <div id="editor-root">
                    @foreach ($payload['letters'] as $index => $letter)
                        <div class="content-editor {{ $loop->first ? 'active' : '' }}" data-editor data-index="{{ $index }}">
                            <div class="panel pad" style="background:#fffaf4;">
                                <div class="two">
                                    <div class="group">
                                        <label>Name</label>
                                        <input data-field="name" name="letters[{{ $index }}][name]" value="{{ old("letters.$index.name", $letter['name']) }}">
                                    </div>
                                    <div class="group">
                                        <label>Gender</label>
                                        <select data-field="gender" name="letters[{{ $index }}][gender]">
                                            <option value="female" @selected(old("letters.$index.gender", $letter['gender']) === 'female')>Female</option>
                                            <option value="male" @selected(old("letters.$index.gender", $letter['gender']) === 'male')>Male</option>
                                        </select>
                                    </div>
                                </div>
                                <input type="hidden" data-field="date" name="letters[{{ $index }}][date]" value="{{ old("letters.$index.date", $letter['date'] ?? '') }}">
                                <div class="group" style="margin-top:14px;">
                                    <label>Aliases</label>
                                    <textarea data-field="aliases" name="letters[{{ $index }}][aliases]" style="min-height:90px;">{{ old("letters.$index.aliases", implode(', ', $letter['aliases'])) }}</textarea>
                                    <div class="hint">If you leave this blank, aliases will be auto-generated from the name.</div>
                                </div>
                                <div class="group" style="margin-top:14px;">
                                    <label>Content</label>
                                    <textarea data-field="content" name="letters[{{ $index }}][content]" style="min-height:220px;">{{ old("letters.$index.content", $letter['body']) }}</textarea>
                                </div>
                                <div style="margin-top:16px; display:flex; gap:10px; flex-wrap:wrap;">
                                    <button class="btn" type="button" data-go-back>Done</button>
                                    <button class="btn" type="button" data-remove-entry>Remove name</button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div style="display:flex; gap:12px; margin-top:8px;">
                    <button class="btn" type="submit">Save changes</button>
                </div>
            </section>

            <aside class="panel pad sticky">
                <h2 style="margin:0 0 12px;">Overview</h2>
                <div class="overview">
                    @foreach ($payload['letters'] as $letter)
                        <div class="overview-card">
                            <strong>{{ $letter['name'] }}</strong>
                            <div>{{ \Illuminate\Support\Str::limit($letter['body'], 90) }}</div>
                        </div>
                    @endforeach
                </div>
            </aside>
        </div>
    </form>
</div>

<template id="entry-template">
    <div class="content-editor active" data-editor data-index="0">
        <div class="panel pad" style="background:#fffaf4;">
            <div class="two">
                <div class="group">
                    <label>Name</label>
                    <input data-field="name" name="letters[0][name]" value="">
                </div>
                <div class="group">
                    <label>Gender</label>
                    <select data-field="gender" name="letters[0][gender]">
                        <option value="female">Female</option>
                        <option value="male">Male</option>
                    </select>
                </div>
            </div>
            <input type="hidden" data-field="date" name="letters[0][date]" value="">
            <div class="group" style="margin-top:14px;">
                <label>Aliases</label>
                <textarea data-field="aliases" name="letters[0][aliases]" style="min-height:90px;"></textarea>
                <div class="hint">If you leave this blank, aliases will be auto-generated from the name.</div>
            </div>
            <div class="group" style="margin-top:14px;">
                <label>Content</label>
                <textarea data-field="content" name="letters[0][content]" style="min-height:220px;"></textarea>
            </div>
            <div style="margin-top:16px; display:flex; gap:10px; flex-wrap:wrap;">
                <button class="btn" type="button" data-go-back>Done</button>
                <button class="btn" type="button" data-remove-entry>Remove name</button>
            </div>
        </div>
    </div>
</template>

<script>
    const nameItems = [...document.querySelectorAll('[data-name-item]')];
    const editors = [...document.querySelectorAll('[data-editor]')];
    const search = document.getElementById('letter-search');
    const jump = document.getElementById('letter-jump');
    const addBtn = document.getElementById('add-name-btn');
    const selectedTitle = document.getElementById('selected-title');
    const editorRoot = document.getElementById('editor-root');
    const template = document.getElementById('entry-template');

    function normalize(value) {
        return String(value || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/[^\p{L}\p{N}\s]/gu, ' ')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function aliasesFromName(name) {
        const ascii = normalize(name);
        if (!ascii) return '';
        const compact = ascii.replace(/\s+/g, '');
        const parts = ascii.split(' ').filter(Boolean);
        const last = parts[parts.length - 1] || ascii;
        return [ascii, compact, last].filter((item, index, arr) => item && arr.indexOf(item) === index).join(', ');
    }

    function setActive(index) {
        nameItems.forEach((item) => item.classList.toggle('active', item.dataset.index === String(index)));
        editors.forEach((editor) => editor.classList.toggle('active', editor.dataset.index === String(index)));
        const current = nameItems.find((item) => item.dataset.index === String(index));
        selectedTitle.textContent = current?.querySelector('strong')?.textContent || 'New name';
        jump.value = String(index);
    }

    function reindex() {
        [...document.querySelectorAll('[data-editor]')].forEach((editor, index) => {
            editor.dataset.index = index;
            editor.querySelectorAll('[data-field]').forEach((field) => {
                field.name = `letters[${index}][${field.dataset.field}]`;
            });
            const item = nameItems[index];
            if (item) {
                item.dataset.index = index;
                item.querySelector('strong').textContent = editor.querySelector('[data-field="name"]').value || `Letter ${index + 1}`;
                item.querySelector('span').textContent = editor.querySelector('[data-field="aliases"]').value.split(',').slice(0, 2).join(', ');
                item.dataset.search = normalize(item.querySelector('strong').textContent + ' ' + item.querySelector('span').textContent);
            }
        });
    }

    function wire(editor) {
        const name = editor.querySelector('[data-field="name"]');
        const aliases = editor.querySelector('[data-field="aliases"]');
        const content = editor.querySelector('[data-field="content"]');
        const goBack = editor.querySelector('[data-go-back]');
        const remove = editor.querySelector('[data-remove-entry]');

        const syncLabel = () => {
            const index = editor.dataset.index;
            const item = nameItems.find((el) => el.dataset.index === index);
            if (item) {
                item.querySelector('strong').textContent = name.value || `Letter ${Number(index) + 1}`;
                item.querySelector('span').textContent = aliases.value.split(',').slice(0, 2).join(', ');
                item.dataset.search = normalize(item.querySelector('strong').textContent + ' ' + item.querySelector('span').textContent);
            }
        };

        const syncAliases = () => {
            if (!aliases.dataset.manual) aliases.value = aliasesFromName(name.value);
            syncLabel();
        };

        name.addEventListener('input', syncAliases);
        name.addEventListener('blur', syncAliases);
        aliases.addEventListener('input', () => {
            aliases.dataset.manual = '1';
            syncLabel();
        });
        content.addEventListener('input', syncLabel);

        goBack.addEventListener('click', () => {
            const index = Number(editor.dataset.index);
            const nameItem = nameItems[index];
            if (nameItem) nameItem.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });

        remove.addEventListener('click', () => {
            if (editors.length <= 1) return;
            const index = Number(editor.dataset.index);
            fetch(`{{ route('admin.tfunnie.delete-letter') }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.getElementById('csrf-token').value,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ index }),
            }).then(async (response) => {
                if (!response.ok) throw new Error('Delete failed');
                editor.remove();
                nameItems[index]?.remove();
                nameItems.splice(index, 1);
                editors.splice(index, 1);
                refresh();
                const nextIndex = Math.max(0, index - 1);
                if (editors[nextIndex]) {
                    setActive(nextIndex);
                } else if (editors[0]) {
                    setActive(0);
                }
            }).catch(() => {
                alert('Delete failed. Please try again.');
            });
        });

        syncAliases();
    }

    function refresh() {
        [...document.querySelectorAll('[data-editor]')].forEach((editor, index) => {
            editor.dataset.index = index;
            editor.querySelectorAll('[data-field]').forEach((field) => {
                field.name = `letters[${index}][${field.dataset.field}]`;
            });
            const nameItem = nameItems[index];
            if (nameItem) {
                nameItem.dataset.index = index;
            }
        });
        nameItems.forEach((item, index) => {
            item.dataset.index = index;
        });
    }

    nameItems.forEach((item) => {
        item.addEventListener('click', () => setActive(item.dataset.index));
    });

    editors.forEach(wire);

    search.addEventListener('input', () => {
        const q = normalize(search.value);
        nameItems.forEach((item) => {
            const match = !q || normalize(item.dataset.search).includes(q);
            item.style.display = match ? '' : 'none';
        });
    });

    jump.addEventListener('change', () => {
        if (jump.value === '') return;
        setActive(jump.value);
        const target = editors.find((editor) => editor.dataset.index === jump.value);
        target?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    addBtn.addEventListener('click', () => {
        const index = editors.length;
        const clone = template.content.firstElementChild.cloneNode(true);
        clone.dataset.index = index;
        clone.querySelectorAll('[data-field]').forEach((field) => {
            field.name = `letters[${index}][${field.dataset.field}]`;
            if (field.dataset.field === 'gender') field.value = 'female';
            else field.value = '';
        });
        editorRoot.appendChild(clone);

        const item = document.createElement('button');
        item.type = 'button';
        item.className = 'name-item';
        item.dataset.nameItem = '';
        item.dataset.index = index;
        item.dataset.search = '';
        item.innerHTML = `<strong>New name</strong><span></span>`;
        item.addEventListener('click', () => setActive(item.dataset.index));
        document.getElementById('name-list').appendChild(item);
        nameItems.push(item);
        editors.push(clone);
        wire(clone);
        refresh();
        setActive(index);
        clone.querySelector('[data-field="name"]').focus();
    });

    document.querySelector('form').addEventListener('submit', () => {
        refresh();
        editors.forEach((editor) => {
            const name = editor.querySelector('[data-field="name"]');
            const aliases = editor.querySelector('[data-field="aliases"]');
            if (!aliases.value.trim()) aliases.value = aliasesFromName(name.value);
        });
    });
</script>
</body>
</html>
