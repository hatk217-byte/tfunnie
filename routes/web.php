<?php

use Illuminate\Support\Facades\Route;
use App\Models\SiteContent;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\TfunnieContentController;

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

    return view('about_tfunnie', compact('content'));
});


Route::get('/admin/login', [AdminAuthController::class, 'create'])->name('login');
Route::post('/admin/login', [AdminAuthController::class, 'store'])->name('admin.login.store');

Route::middleware('auth')->group(function () {
    Route::post('/admin/logout', [AdminAuthController::class, 'destroy'])->name('admin.logout');
    Route::get('/admin', fn () => redirect('/admin/tfunnie'));
    Route::get('/admin/tfunnie', [TfunnieContentController::class, 'edit'])->name('admin.tfunnie.edit');
    Route::post('/admin/tfunnie', [TfunnieContentController::class, 'update'])->name('admin.tfunnie.update');
    Route::post('/admin/tfunnie/delete-letter', [TfunnieContentController::class, 'destroyLetter'])->name('admin.tfunnie.delete-letter');

    Route::get('/admin/odds', function () {
        $record = SiteContent::where('slug', 'tfunnie-odds')->first();
        $photos = $record?->payload['photos'] ?? [];

        return view('admin.odds-edit', compact('photos'));
    })->name('admin.odds.edit');

    Route::post('/admin/odds', function (\Illuminate\Http\Request $request) {
        $request->validate([
            'photos' => ['required', 'array', 'min:1'],
            'photos.*' => ['required', 'image', 'max:12288'],
        ]);

        $dir = storage_path('app/public/odds-media');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $record = SiteContent::where('slug', 'tfunnie-odds')->first();
        $photos = $record?->payload['photos'] ?? [];

        foreach ($request->file('photos') as $file) {
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = date('YmdHis') . '_' . \Illuminate\Support\Str::random(6) . '.' . $ext;
            $file->move($dir, $filename);
            $photos[] = [
                'id' => \Illuminate\Support\Str::uuid()->toString(),
                'path' => '/odds-media/' . $filename,
                'uploaded_at' => now()->format('M d, Y H:i'),
            ];
        }

        SiteContent::updateOrCreate(
            ['slug' => 'tfunnie-odds'],
            ['title' => 'TFUNNIE Odds', 'payload' => ['photos' => $photos]]
        );

        return redirect()->route('admin.odds.edit')->with('status', 'Uploaded successfully.');
    })->name('admin.odds.store');

    Route::post('/admin/odds/delete', function (\Illuminate\Http\Request $request) {
        $id = $request->input('id');
        $record = SiteContent::where('slug', 'tfunnie-odds')->first();
        $photos = $record?->payload['photos'] ?? [];

        $remaining = [];
        foreach ($photos as $photo) {
            if (($photo['id'] ?? null) === $id) {
                $safe = basename($photo['path'] ?? '');
                foreach ([storage_path('app/public/odds-media/' . $safe), public_path('odds-media/' . $safe)] as $fullPath) {
                    if (is_file($fullPath)) {
                        @unlink($fullPath);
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
