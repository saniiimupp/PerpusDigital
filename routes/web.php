<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;



Route::get('/', function () {
    return view('welcome');
});

Route::resource('books', BookController::class);
Route::resource('borrows', BorrowController::class)->except(['show']);
Route::resource('members', MemberController::class);
Route::resource('categories', CategoriesController::class);
Route::get('/dashboard/admin', [DashboardController::class, 'admin'])
    ->middleware('role:admin');
Route::get('/dashboard/siswa', [DashboardController::class, 'siswa'])
    ->middleware('role:siswa');

// login
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
// register
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
// logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/catalog', [BookController::class, 'catalog'])->name('books.catalog');

