<?php

use App\Http\Controllers\Api\MidtransController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/midtrans/notification', [MidtransController::class, 'notificationHandler'])->name('api.midtrans.notification');
Route::get('/midtrans/snap/{order}', [MidtransController::class, 'getSnapToken'])->name('api.midtrans.snap');
