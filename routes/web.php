<?php

use Illuminate\Support\Facades\Route;
use App\Models\SiteContent;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\ConstellationController;
use App\Http\Controllers\TfunnieContentController;
use App\Http\Controllers\Wrap2026Controller;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/work', function () {
    return view('work');
});

Route::get('/odds', function () {
    $record = SiteContent::where('slug', 'tfunnie-odds')->first();
    $photos = $record?->payload['photos'] ?? [];

    return view('odds', compact('photos'));
});

Route::get('/odds-media/{filename}', function (string $filename) {
    $safe = basename($filename);
    $candidates = [
        storage_path('app/public/odds-media/' . $safe),
        public_path('odds-media/' . $safe),
    ];
    if (!empty($_SERVER['DOCUMENT_ROOT'])) {
        $candidates[] = rtrim($_SERVER['DOCUMENT_ROOT'], '/') . '/odds-media/' . $safe;
    }
    foreach ($candidates as $path) {
        if (is_file($path)) {
            return response()->file($path);
        }
    }
    abort(404);
});

Route::get('/wrap2026-media/{filename}', function (string $filename) {
    $safe = basename($filename);
    $candidates = [
        storage_path('app/public/wrap2026-media/' . $safe),
        public_path('wrap2026-media/' . $safe),
    ];
    if (!empty($_SERVER['DOCUMENT_ROOT'])) {
        $candidates[] = rtrim($_SERVER['DOCUMENT_ROOT'], '/') . '/wrap2026-media/' . $safe;
    }
    foreach ($candidates as $path) {
        if (is_file($path)) {
            return response()->file($path);
        }
    }
    abort(404);
});

Route::get('/constellation-media/{filename}', function (string $filename) {
    $safe = basename($filename);
    $candidates = [
        storage_path('app/public/constellation-media/' . $safe),
        public_path('constellation-media/' . $safe),
    ];
    if (!empty($_SERVER['DOCUMENT_ROOT'])) {
        $candidates[] = rtrim($_SERVER['DOCUMENT_ROOT'], '/') . '/constellation-media/' . $safe;
    }
    foreach ($candidates as $path) {
        if (is_file($path)) {
            return response()->file($path);
        }
    }
    abort(404);
});

Route::get('/family', function () {
    return redirect('/about/khanhha');
});

Route::get('/about', function () {
    return redirect('/about/khanhha');
});

Route::get('/about/khanhha', function () {
    return view('about_khanhha');
});

Route::get('/about/tfunnie', function () {
    $defaults = app(TfunnieContentController::class)->defaults();
    $record = SiteContent::where('slug', 'tfunnie-about')->first();
    $content = array_replace($defaults, $record?->payload ?? []);
    $wrapMoments = app(Wrap2026Controller::class)->getPublicMoments();
    $constellationPhotos = app(ConstellationController::class)->getPublicPhotos();

    return view('about_tfunnie', compact('content', 'wrapMoments', 'constellationPhotos'));
});


Route::get('/admin/login', [AdminAuthController::class, 'create'])->name('login');
Route::post('/admin/login', [AdminAuthController::class, 'store'])->name('admin.login.store');

Route::middleware('auth')->group(function () {
    Route::post('/admin/logout', [AdminAuthController::class, 'destroy'])->name('admin.logout');
    Route::get('/admin', fn () => redirect('/admin/tfunnie'));
    Route::get('/admin/tfunnie', [TfunnieContentController::class, 'edit'])->name('admin.tfunnie.edit');
    Route::post('/admin/tfunnie', [TfunnieContentController::class, 'update'])->name('admin.tfunnie.update');
    Route::post('/admin/tfunnie/delete-letter', [TfunnieContentController::class, 'destroyLetter'])->name('admin.tfunnie.delete-letter');

    Route::get('/admin/wrap2026', [Wrap2026Controller::class, 'edit'])->name('admin.wrap2026.edit');
    Route::post('/admin/wrap2026', [Wrap2026Controller::class, 'store'])->name('admin.wrap2026.store');
    Route::post('/admin/wrap2026/update', [Wrap2026Controller::class, 'update'])->name('admin.wrap2026.update');
    Route::post('/admin/wrap2026/move', [Wrap2026Controller::class, 'move'])->name('admin.wrap2026.move');
    Route::post('/admin/wrap2026/toggle', [Wrap2026Controller::class, 'toggleVisibility'])->name('admin.wrap2026.toggle');
    Route::post('/admin/wrap2026/delete', [Wrap2026Controller::class, 'destroy'])->name('admin.wrap2026.destroy');

    Route::get('/admin/constellation', [ConstellationController::class, 'edit'])->name('admin.constellation.edit');
    Route::post('/admin/constellation', [ConstellationController::class, 'store'])->name('admin.constellation.store');
    Route::post('/admin/constellation/toggle', [ConstellationController::class, 'toggleVisibility'])->name('admin.constellation.toggle');
    Route::post('/admin/constellation/reorder', [ConstellationController::class, 'reorder'])->name('admin.constellation.reorder');
    Route::post('/admin/constellation/delete', [ConstellationController::class, 'destroy'])->name('admin.constellation.destroy');

    Route::get('/admin/odds', function () {
        $record = SiteContent::where('slug', 'tfunnie-odds')->first();
        $photos = $record?->payload['photos'] ?? [];

        return view('admin.odds-edit', compact('photos'));
    })->name('admin.odds.edit');

    Route::post('/admin/odds', function (\Illuminate\Http\Request $request) {
        $request->validate([
            'desktop_photo' => ['required', 'image', 'max:12288'],
            'mobile_photo' => ['required', 'image', 'max:12288'],
        ]);

        $dir = storage_path('app/public/odds-media');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $record = SiteContent::where('slug', 'tfunnie-odds')->first();
        $photos = $record?->payload['photos'] ?? [];

        $stamp = date('YmdHis') . '_' . \Illuminate\Support\Str::random(6);
        $desktopFile = $request->file('desktop_photo');
        $mobileFile = $request->file('mobile_photo');
        $desktopName = $stamp . '_desktop.jpg';
        $mobileName = $stamp . '_mobile.jpg';
        $desktopFile->move($dir, $desktopName);
        $mobileFile->move($dir, $mobileName);

        $photos[] = [
            'id' => \Illuminate\Support\Str::uuid()->toString(),
            'path' => '/odds-media/' . $desktopName,
            'mobile_path' => '/odds-media/' . $mobileName,
            'uploaded_at' => now()->format('M d, Y H:i'),
        ];

        SiteContent::updateOrCreate(
            ['slug' => 'tfunnie-odds'],
            ['title' => 'TFUNNIE Odds', 'payload' => ['photos' => $photos]]
        );

        return redirect()->route('admin.odds.edit')->with('status', 'Uploaded both Mobile (9:16) and Desktop (16:9) crops successfully.');
    })->name('admin.odds.store');

    Route::post('/admin/odds/delete', function (\Illuminate\Http\Request $request) {
        $id = $request->input('id');
        $record = SiteContent::where('slug', 'tfunnie-odds')->first();
        $photos = $record?->payload['photos'] ?? [];

        $remaining = [];
        foreach ($photos as $photo) {
            if (($photo['id'] ?? null) === $id) {
                foreach ([$photo['path'] ?? '', $photo['mobile_path'] ?? ''] as $relPath) {
                    if (!$relPath) continue;
                    $safe = basename($relPath);
                    foreach ([storage_path('app/public/odds-media/' . $safe), public_path('odds-media/' . $safe)] as $fullPath) {
                        if (is_file($fullPath)) {
                            @unlink($fullPath);
                        }
                    }
                }
                continue;
            }
            $remaining[] = $photo;
        }

        SiteContent::updateOrCreate(
            ['slug' => 'tfunnie-odds'],
            ['title' => 'TFUNNIE Odds', 'payload' => ['photos' => $remaining]]
        );

        return redirect()->route('admin.odds.edit')->with('status', 'Photo deleted.');
    })->name('admin.odds.destroy');
});

Route::get('/homie', function () {
    return view('homie');
});

Route::get('/education', function () {
    return view('education');
});

Route::get('/contact', function () {
    return redirect('/about/khanhha');
});
