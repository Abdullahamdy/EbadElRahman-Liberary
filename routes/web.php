<?php

use App\Http\Controllers\Backend\BackendController;
use App\Http\Controllers\BackEnd\ManufacturingOrderController;
use App\Http\Controllers\Backend\ProductCategoriesController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\backend\RoleController;
use Illuminate\Support\Facades\Auth;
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

Route::group(['prefix' => 'admin', 'as' => 'admin.'], function () {
    Route::post('logout-user', [BackendController::class, 'logout'])->name('logout-user');
    Route::group(['middleware' => 'guest'], function () {
        Route::get('login', [BackendController::class, 'login'])->name('login');
        Route::get('forgot-password', [BackendController::class, 'forgot_password'])->name('forgot_password');
    });
    Route::group(['middleware' => ['auth']], function () {
        Route::get('/', [BackendController::class, 'index'])->name('index_route');
        Route::resource('manufacturing-order', ManufacturingOrderController::class);
        Route::resource('product_categories', ProductCategoriesController::class);
        Route::resource('products', ProductController::class);
        Route::get('index', [BackendController::class, 'index'])->name('index');
        Route::resource('roles', RoleController::class);
    });
});
Auth::routes(['verify' => true]);
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
