<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Pages
|--------------------------------------------------------------------------
| The home page lets you choose an activity (TFA5–TFA7).
*/
Route::get('/', [ActivityController::class, 'index'])->name('home');
Route::get('/tfa/{number}', [ActivityController::class, 'show'])
    ->whereIn('number', ['5', '6', '7'])
    ->name('tfa.show');
Route::view('/about', 'about')->name('about');

/*
|--------------------------------------------------------------------------
| Customer Accounts — TFA7
|--------------------------------------------------------------------------
*/
Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');
Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');

/*
|--------------------------------------------------------------------------
| User Accounts — TFA7
|--------------------------------------------------------------------------
*/
Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
Route::post('/users', [UserController::class, 'store'])->name('users.store');
Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
