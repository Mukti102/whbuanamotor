<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOpnameController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::group(['middleware' => 'auth', 'prefix' => '/'], function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', UserController::class);
    Route::resource('suppliers', SupplierController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
    Route::get('/products/print/pdf', [ProductController::class, 'printPdf'])->name('products.print.pdf');
    Route::post('import/products', [ProductController::class, 'import'])->name('product.import');
    Route::resource('stock_ins', StockInController::class);
    Route::get('/stock-ins/print/pdf/{id}', [StockInController::class, 'printPdf'])->name('stock_ins.print.pdf');
    Route::resource('stock_outs', StockOutController::class);
    Route::get('/stock-outs/print/pdf/{id}', [StockOutController::class, 'printPdf'])->name('stock_outs.print.pdf');
    Route::resource('stock_opnames', StockOpnameController::class);
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update');
    Route::put('profile', [ProfileController::class, 'profile'])->name('profile.update');
    Route::get('profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::group(['prefix' => 'component', 'as' => 'component.'], function () {
        Route::get('accordion', function () {
            return view('mazer.components.accordion');
        })->name('accordion');
    });
    Route::controller(ActivityLogController::class)->group(function () {
        Route::get('/logs', 'index')->name('logs.index');
        Route::delete('/logs/{id}', 'destroy')->name('logs.destroy');
        Route::delete('/logs', 'clear')->name('logs.clear'); // untuk hapus semua
    });
    // logout
    Route::post('logout', [\App\Http\Controllers\Auth\LoginController::class, 'destroy'])->name('logout');
});

require_once __DIR__ . "/auth.php";
