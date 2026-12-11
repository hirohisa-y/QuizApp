<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('units.index');
});

Route::prefix('units')->name('units.')->group(function () {
    Route::get('/', [UnitController::class, 'index'])->name('index');
    Route::get('/create', [UnitController::class, 'create'])->name('create');
    Route::get('/edit', [UnitController::class, 'edit'])->name('edit');
    Route::get('/{a}', [UnitController::class, 'show'])->name('show');
    Route::get('/answer/{a}', [UnitController::class, 'answer'])->name('answer');
    Route::get('/result/{a}', [UnitController::class, 'result'])->name('result');
});
Route::prefix('favorites')->name('favorites.')->group(function () {
    Route::get('/', [FavoriteController::class, 'index'])->name('index');
});
Route::prefix('users')->name('users.')->group(function () {
    Route::get('/{a}', [UserController::class, 'show'])->name('show');
});