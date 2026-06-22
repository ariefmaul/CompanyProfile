<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/media/{path}', function (string $path) {
    $path = ltrim($path, '/');

    abort_unless(Storage::disk('public')->exists($path), 404);

    return response()->file(Storage::disk('public')->path($path));
})->where('path', '.*')->name('media');

Route::middleware('track.visitors')->group(function (): void {
    Route::get('/', function () {
        return view('pages.show', ['pageKey' => 'home']);
    });

    Route::get('/about', fn () => view('pages.show', ['pageKey' => 'about']))->name('about');
    Route::get('/company-history', fn () => view('pages.show', ['pageKey' => 'company-history']))->name('company-history');
    Route::get('/vision-mission', fn () => view('pages.show', ['pageKey' => 'vision-mission']))->name('vision-mission');
    Route::get('/logo-philosophy', fn () => view('pages.show', ['pageKey' => 'logo-philosophy']))->name('logo-philosophy');
    Route::get('/products', fn () => view('pages.show', ['pageKey' => 'products']))->name('products');
    Route::get('/services', fn () => view('pages.show', ['pageKey' => 'services']))->name('services');
    Route::get('/portfolio', fn () => view('pages.show', ['pageKey' => 'portfolio']))->name('portfolio');
    Route::get('/contact', fn () => view('pages.show', ['pageKey' => 'contact']))->name('contact');
});

Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified', 'role:super-admin|admin-content'])->name('dashboard');

Route::post('/contact', function (Request $request) {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:120'],
        'email' => ['required', 'email', 'max:190'],
        'message' => ['required', 'string', 'max:2000'],
    ]);

    return redirect('/contact')->with('status', 'Terima kasih! Pesan Anda telah dikirim. Kami akan menghubungi Anda secepatnya.');
})->name('contact.submit');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified', 'role:super-admin|admin-content'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('{resource}/create', [ResourceController::class, 'create'])->name('resources.create');
        Route::post('{resource}', [ResourceController::class, 'store'])->name('resources.store');
        Route::get('{resource}/{id}/edit', [ResourceController::class, 'edit'])->name('resources.edit');
        Route::put('{resource}/{id}', [ResourceController::class, 'update'])->name('resources.update');
        Route::delete('{resource}/{id}', [ResourceController::class, 'destroy'])->name('resources.destroy');
        Route::get('{resource}', [ResourceController::class, 'index'])->name('resources.index');
    });

require __DIR__.'/auth.php';
