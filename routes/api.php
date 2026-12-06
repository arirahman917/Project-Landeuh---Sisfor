<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\WhatsAppWebhookController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Rute di file ini otomatis mendapatkan prefix "/api" dan 
| TIDAK memiliki middleware CSRF, sehingga aman untuk Webhook.
|
*/

// ========================================================
// Webhook Fonnte API (Pesan Masuk + Anti-Spam Rate Limit 1 Jam)
// URL: https://landeuhvillage.com/api/webhook/fonnte
// ========================================================
Route::post('/webhook/fonnte', [WhatsAppWebhookController::class, 'handleFonnte']);

// ========================================================
// Webhook Midtrans Payment Notification
// URL: https://landeuhvillage.com/api/midtrans/notification
// ========================================================
Route::get('/midtrans/notification', function () {
    return response()->json([
        'success' => true,
        'status' => 'active',
        'supported_method' => 'POST',
        'message' => 'Endpoint webhook Midtrans aktif dan siap menerima HTTP POST notifikasi pembayaran dari Midtrans.',
    ]);
})->name('midtrans.notification.status');

Route::post('/midtrans/notification', [ReservasiController::class, 'midtransNotification'])
    ->name('midtrans.notification.api');


