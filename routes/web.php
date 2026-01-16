<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::post('/send', [UserController::class, 'sendEmail'])->name('send.email');
Route::view('/', 'index');