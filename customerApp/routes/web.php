<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\CustomerController;

Route::get('/customers/new', [CustomerController::class, 'new']);

Route::post('/customers/create', [CustomerController::class, 'create'])->name('customers.create');