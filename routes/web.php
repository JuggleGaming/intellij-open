<?php

use Illuminate\Support\Facades\Route;
use JuggleGaming\Intellijopen\Http\Controllers\ExchangeController;
use JuggleGaming\Intellijopen\Http\Controllers\LinkController;

Route::post('/api/intellij-open/exchange', ExchangeController::class)
    ->middleware('throttle:10,1')
    ->name('intellij-open.exchange');

Route::post('/intellij-open/link', LinkController::class)
    ->middleware(['web', 'auth', 'throttle:30,1'])
    ->name('intellij-open.link');
