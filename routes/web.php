<?php

use Illuminate\Support\Facades\Route;
use JuggleGaming\Intellijopen\Http\Controllers\ExchangeController;

Route::post('/api/intellij-open/exchange', ExchangeController::class)
    ->middleware('throttle:10,1')
    ->name('intellij-open.exchange');
