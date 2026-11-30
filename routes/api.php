<?php

// Butuh: php artisan install:api   (Laravel 11+). URL: POST /api/telegram/webhook
use App\Http\Controllers\Telegram\WebhookController;
use Illuminate\Support\Facades\Route;

Route::post('/telegram/webhook', WebhookController::class)->middleware('throttle:120,1');
