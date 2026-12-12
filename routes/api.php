<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MidtransWebhookController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/midtrans/notification', [
    MidtransWebhookController::class,
    'handle',
])->name('midtrans.notification');

Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'API Pasarku berhasil dijalankan!',
    ]);
});
