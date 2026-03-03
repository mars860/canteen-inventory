<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\StockEntryController;

Route::get('/', function () { return redirect()->route('products.index'); });

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
Route::get('/suppliers/{id}', [SupplierController::class, 'show'])->name('suppliers.show');

Route::get('/stock-entries/create', [StockEntryController::class, 'create'])->name('stock_entries.create');
Route::post('/stock-entries', [StockEntryController::class, 'store'])->name('stock_entries.store');