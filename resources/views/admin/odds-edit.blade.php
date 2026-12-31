<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Odds</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css">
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
            padding: 6px 12px;
            font-size: 13px;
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
            margin: 0 0 12px;
            font-size: 17px;
            font-weight: 600;
        }
        .upload-row {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .upload-row input[type="file"] {
            flex: 1;
            min-width: 240px;
            padding: 10px 12px;
            border: 1px dashed #cfc6ba;
            border-radius: 10px;
            background: #fbf9f6;
            font-size: 14px;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 16px;
        }
        .card {
            border: 1px solid var(--line);
            border-radius: 14px;
            overflow: hidden;
            background: #fffaf4;
            display: flex;
            flex-direction: column;
        }
        .card-media {
            width: 100%;
            aspect-ratio: 4 / 3;
            background: #111;
            overflow: hidden;
        }
        .card-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .card-foot {
            padding: 10px 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
        .card-meta {
            font-size: 12px;
            color: var(--muted);
        }
        .empty {
            color: var(--muted);
            font-size: 14px;
            margin: 8px 0 0;
        }
        .crop-wrap {
            display: none;
            margin-top: 16px;
        }
        .crop-wrap.is-active {
            display: block;
        }
        .crop-box {
            width: 100%;
            max-height: 460px;
            background: #111;
            border-radius: 12px;
            overflow: hidden;
        }
        .crop-box img {
            display: block;
            max-width: 100%;
        }
        .crop-hint {
            margin: 8px 0 0;
            font-size: 13px;
            color: var(--muted);
        }
    </style>
</head>
<body>
<div class="wrap">
    <div class="topbar">
        <h1>Odds Gallery</h1>
        <div class="actions">
            <a class="btn secondary" href="{{ route('admin.tfunnie.edit') }}">Letters</a>
            <a class="btn secondary" href="{{ route('admin.constellation.edit') }}">Constellation</a>
            <a class="btn secondary" href="{{ route('admin.wrap2026.edit') }}">2026 Archive</a>
            <a class="btn secondary" href="/odds" target="_blank" rel="noreferrer">Open /odds</a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="btn" type="submit">Logout</button>
            </form>
        </div>
    </div>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <div class="panel">
        <h2>Upload photo (Step 1: Mobile 9:16 &rarr; Step 2: Desktop 16:9)</h2>
        <form id="odds-upload-form" method="POST" action="{{ route('admin.odds.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="upload-row">
                <input id="odds-file-input" type="file" accept="image/*" required>
                <button id="odds-next-btn" class="btn secondary" type="button" style="display:none;">Next: Crop Desktop (16:9) &rarr;</button>
                <button id="odds-back-btn" class="btn secondary" type="button" style="display:none;">&larr; Back to Mobile</button>
                <button id="odds-upload-btn" class="btn" type="submit" style="display:none;">Upload Both</button>
            </div>
            <input type="file" id="mobile-photo-field" name="mobile_photo" style="display:none;">
            <input type="file" id="desktop-photo-field" name="desktop_photo" style="display:none;">
            <div class="crop-wrap" id="crop-wrap">
                <p class="crop-hint" id="crop-step-label" style="margin:0 0 10px; font-weight:600; color:#221d18;">Step 1 / 2: Crop for Mobile (9:16)</p>
                <div class="crop-box">
                    <img id="crop-image" src="" alt="Crop preview">
                </div>
                <p class="crop-hint">Drag or scroll to adjust inside the fixed frame.</p>
            </div>
        </form>
    </div>

    <div class="panel">
        <h2>Overview ({{ count($photos) }})</h2>
        @if (empty($photos))
            <p class="empty">No photos uploaded yet. /odds is currently showing 2 sample photos.</p>
        @else
            <div class="grid">
                @foreach ($photos as $index => $photo)
                    <div class="card">
                        <div class="card-media">
                            <img src="{{ $photo['path'] }}" alt="Odds photo {{ $index + 1 }}" loading="lazy">
                        </div>
                        <div class="card-foot">
                            <span class="card-meta">#{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }} &middot; {{ $photo['uploaded_at'] ?? '' }}</span>
                            <form method="POST" action="{{ route('admin.odds.destroy') }}" onsubmit="return confirm('Delete this photo?')">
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
<script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.js"></script>
<script>
let cropper = null;
let mobileBlob = null;
let currentObjUrl = null;
const fileInput = document.getElementById('odds-file-input');
const cropWrap = document.getElementById('crop-wrap');
const cropImg = document.getElementById('crop-image');
const stepLabel = document.getElementById('crop-step-label');
const nextBtn = document.getElementById('odds-next-btn');
const backBtn = document.getElementById('odds-back-btn');
const uploadBtn = document.getElementById('odds-upload-btn');
const mobileField = document.getElementById('mobile-photo-field');
const desktopField = document.getElementById('desktop-photo-field');

function initCropper(ratio) {
    if (cropper) cropper.destroy();
    cropper = new Cropper(cropImg, {
        aspectRatio: ratio,
        viewMode: 1,
        dragMode: 'move',
        autoCropArea: 1,
        cropBoxResizable: false,
        cropBoxMovable: false,
        background: false,
    });
}

function showMobileStep() {
    stepLabel.textContent = 'Step 1 / 2: Crop for Mobile (9:16)';
    nextBtn.style.display = 'inline-flex';
    backBtn.style.display = 'none';
    uploadBtn.style.display = 'none';
    initCropper(9 / 16);
}

function showDesktopStep() {
    stepLabel.textContent = 'Step 2 / 2: Crop for Desktop (16:9)';
    nextBtn.style.display = 'none';
    backBtn.style.display = 'inline-flex';
    uploadBtn.style.display = 'inline-flex';
    initCropper(16 / 9);
}

fileInput?.addEventListener('change', () => {
    const file = fileInput.files?.[0];
    mobileBlob = null;
    if (!file) {
        cropWrap?.classList.remove('is-active');
        nextBtn.style.display = 'none';
        backBtn.style.display = 'none';
        uploadBtn.style.display = 'none';
        if (cropper) { cropper.destroy(); cropper = null; }
        return;
    }
    if (currentObjUrl) URL.revokeObjectURL(currentObjUrl);
    currentObjUrl = URL.createObjectURL(file);
    cropImg.src = currentObjUrl;
    cropWrap?.classList.add('is-active');
    showMobileStep();
});

nextBtn?.addEventListener('click', () => {
    if (!cropper) return;
    nextBtn.disabled = true;
    cropper.getCroppedCanvas({ width: 1080, height: 1920 }).toBlob((blob) => {
        mobileBlob = blob;
        nextBtn.disabled = false;
        showDesktopStep();
    }, 'image/jpeg', 0.9);
});

backBtn?.addEventListener('click', () => {
    showMobileStep();
});

document.getElementById('odds-upload-form')?.addEventListener('submit', (e) => {
    e.preventDefault();
    if (!cropper || !mobileBlob) return;
    uploadBtn.disabled = true;
    uploadBtn.textContent = 'Uploading...';

    cropper.getCroppedCanvas({ width: 2560, height: 1440 }).toBlob((desktopBlob) => {
        if (!desktopBlob) return;
        const dtMobile = new DataTransfer();
        dtMobile.items.add(new File([mobileBlob], 'mobile.jpg', { type: 'image/jpeg' }));
        mobileField.files = dtMobile.files;

        const dtDesktop = new DataTransfer();
        dtDesktop.items.add(new File([desktopBlob], 'desktop.jpg', { type: 'image/jpeg' }));
        desktopField.files = dtDesktop.files;

        e.target.submit();
    }, 'image/jpeg', 0.9);
});
</script>
</body>
</html>
