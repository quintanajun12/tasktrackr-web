<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\UserController;

// Students (Users) — you had no CRUD for this yet
Route::resource('users', UserController::class)->except(['show']);

// Loans, nested under a user (student): /users/{user}/loans
Route::resource('users.loans', LoanController::class)
    ->shallow(); // show/edit/update/destroy use {loan} only, index/create/store keep {user}

// Payments, nested under a loan: /loans/{loan}/payments
Route::resource('loans.payments', PaymentController::class)
    ->shallow()
    ->except(['show']); // no standalone payment "show" page per spec

Route::get('/', function () {
    return view('welcome');
});
