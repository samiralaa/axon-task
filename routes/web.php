<?php

use App\Models\PhoneNumber;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\PhoneNumberController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/phone-numbers', [PhoneNumberController::class, 'index'])->name('phone-numbers.index');

