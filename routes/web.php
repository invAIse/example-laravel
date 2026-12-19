<?php

// invAIse SDK example routes (invaise #764).
use App\Http\Controllers\InvaiseExampleController;
use App\Http\Controllers\InvaiseWebhookController;
use Illuminate\Support\Facades\Route;

Route::get('/', [InvaiseExampleController::class, 'index']);
Route::post('/checkout', [InvaiseExampleController::class, 'checkout']);
Route::post('/license', [InvaiseExampleController::class, 'license']);

// The webhook URL to enter under Product line -> Webhook: https://<your app>/invaise/webhook
// The middleware refuses requests without a valid signature (400).
Route::post('/invaise/webhook', InvaiseWebhookController::class)->middleware('invaise.webhook');
