<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LayerController;
use App\Http\Controllers\LayupController;
use App\Http\Controllers\SupplierController;

Route::apiResource('suppliers', SupplierController::class);
Route::apiResource('suppliers.layups', LayupController::class);
Route::apiResource('layups.layers', LayerController::class);
Route::post('suppliers/import', [SupplierController::class, 'import']);
Route::get('suppliers/{id}/export', [SupplierController::class, 'export']);
Route::post('conflicts/resolve', [SupplierController::class, 'resolveConflict']);