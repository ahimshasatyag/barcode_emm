<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarcodeController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

Route::get('/barcode', [BarcodeController::class, 'index'])->name('barcode.list');
Route::get('/barcode/create', [BarcodeController::class, 'create'])->name('barcode.create');
Route::post('/barcode', [BarcodeController::class, 'store'])->name('barcode.store');
Route::get('/barcode/generate', function () {
    return view('barcode.barcodegenerate');
})->name('barcode.generate');
Route::post('/barcode/generate', function (Request $request) {
    return redirect()->route('barcode.create', ['sn' => $request->input('sn')]);
});
Route::get('/barcode/products', [BarcodeController::class, 'products'])->name('barcode.products');
Route::get('/barcode/locations', [BarcodeController::class, 'locations'])->name('barcode.locations');
