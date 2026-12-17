<?php

use Illuminate\Support\Facades\Route;
use Leantime\Domain\Somoy\Controllers\SelfRegistration;

Route::get('/auth/login/register', [SelfRegistration::class, 'get'])->name('somoy.register');
Route::post('/auth/login/register', [SelfRegistration::class, 'post']);
