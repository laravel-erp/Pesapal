<?php

use Illuminate\Support\Facades\Route;
use Knox\Pesapal\PesapalAPIController;

Route::get('pesapal-callback', [PesapalAPIController::class, 'handleCallback'])->name('pesapal-callback');
Route::get('pesapal-ipn', [PesapalAPIController::class, 'handleIPN'])->name('pesapal-ipn');
