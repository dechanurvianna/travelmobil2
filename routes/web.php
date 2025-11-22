<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\frontend\HomeFrontendController;

Route::get('/', [HomeFrontendController::class, 'index'])->name('home');
