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
