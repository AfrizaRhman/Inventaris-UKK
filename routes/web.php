<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LendingController;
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
    return view('landingpage');
});

Route::resource('role', RoleController::class);

Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::middleware('role:admin')->group(function () {

        Route::resource('categories', CategoryController::class);

        Route::get('/items/export', [ItemController::class, 'export'])->name('items.export');

    });

    Route::middleware('role:admin,operator')->group(function () {

        Route::get('/users/export', [UserController::class, 'export'])->name('users.export');
        Route::post('/users/{id}/reset-password', [UserController::class, 'resetPassword'])->name('users.resetPassword');

        Route::resource('items', ItemController::class);
        Route::resource('users', UserController::class);

        Route::get('/items/{id}/lending', [ItemController::class, 'lendingDetail'])
            ->name('items.lendings.detail');

    });

    Route::middleware('role:operator')->group(function () {

    Route::get('/lendings/export', [LendingController::class, 'export'])->name('lendings.export');
    
        Route::resource('lendings', LendingController::class);

        Route::post('/lendings/returned/{id}', [LendingController::class,'returned'])
            ->name('lendings.returned');

    });

});