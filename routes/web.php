<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\LayupController;
use App\Http\Controllers\LayerController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
Route::get('/suppliers', [SupplierController::class, 'index'])
    ->middleware('auth')
    ->name('suppliers.index');

Route::post('/suppliers', [SupplierController::class, 'store'])
    ->middleware('auth')
    ->name('suppliers.store');

Route::get('/suppliers/{supplier}', [SupplierController::class, 'show'])
    ->middleware('auth')
    ->name('suppliers.show');
Route::get('/layups/{cltLayup}', [LayupController::class, 'show'])
    ->middleware('auth')
    ->name('layups.show');

Route::put('/suppliers/{supplier}', [SupplierController::class, 'update'])
    ->middleware('auth')
    ->name('suppliers.update');

Route::delete('/suppliers/{supplier}', [SupplierController::class, 'destroy'])
    ->middleware('auth')
    ->name('suppliers.destroy');
Route::post('/suppliers/import', [SupplierController::class, 'import'])
    ->middleware('auth')
    ->name('suppliers.import');

Route::get('/suppliers/{id}/export', [SupplierController::class, 'export'])
    ->middleware('auth')
    ->name('suppliers.export');
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/suppliers/{supplier}/detail', [SupplierController::class, 'detail'])
    ->middleware('auth')
    ->name('suppliers.detail');
Route::post('/suppliers/{supplier}/layups', [SupplierController::class, 'storeLayup'])
    ->name('layups.store');
Route::delete('/layups/{cltLayup}', [LayupController::class, 'destroy'])
    ->name('layups.destroy');
Route::put('/layups/{cltLayup}', [LayupController::class, 'update'])
    ->name('layups.update');
Route::get('/layups/{cltLayup}', [LayupController::class, 'show'])
    ->middleware('auth')
    ->name('layups.show');
Route::post('/layups/{layup}/layers', [LayerController::class, 'store'])
    ->name('layers.store');

Route::put('/layers/{layer}', [LayerController::class, 'update'])
    ->name('layers.update');

Route::delete('/layers/{layer}', [LayerController::class, 'destroy'])
    ->name('layers.destroy');
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/conflicts', function () {
    return view('conflicts', [
        'conflict' => [],
        'conflicts' => []
    ]);
});

require __DIR__.'/auth.php';
