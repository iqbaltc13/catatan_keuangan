<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TelegramMessageController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;

use Illuminate\Support\Facades\Route;

Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'index')->name('login')->middleware('guest');
    Route::post('/login', 'login')->name('login.login')->middleware(['guest', 'throttle:10,1']);
    Route::post('/logout', 'logout')->name('logout');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::controller(TransactionController::class)->group( function() {
        Route::get('/transaksi', 'index')->name('transaksi');
        Route::get('/transaksi/create', 'create')->name('transaksi.create');
        Route::post('/transaksi', 'store')->name('transaksi.store');
        Route::get('/transaksi/import', 'import')->name('transaksi.import');
        Route::post('/transaksi/import', 'importStore')->name('transaksi.importStore');
        Route::get('/transaksi/template', 'template')->name('transaksi.template');

        Route::get('/transaksi/{id}/edit', 'edit')->name('transaksi.edit');
        Route::patch('/transaksi/{id}', 'update')->name('transaksi.update');
        Route::delete('/transaksi/{id}', 'destroy')->name('transaksi.destroy');
    });
    Route::controller(ReportController::class)->prefix('laporan')->group(function () {
        Route::get('/harian', 'harian')->name('laporan.harian');
        Route::get('/bulanan', 'bulanan')->name('laporan.bulanan');
        Route::get('/tahunan', 'tahunan')->name('laporan.tahunan');
    });

    // Chat mentah Telegram
    Route::prefix('telegram-messages')->name('telegram-messages.')->controller(TelegramMessageController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('parse-pending', 'parsePending')->name('parse-pending');
        Route::get('{message}/preview', 'preview')->name('preview');
        Route::post('{message}/parse', 'parse')->name('parse');
        Route::post('{message}/ignore', 'ignore')->name('ignore');
        Route::get('{message}/edit', 'edit')->name('edit');
        Route::patch('{message}', 'update')->name('update');
        Route::post('{message}/reset', 'reset')->name('reset');
        Route::post('{message}/preview-text', 'previewText')->name('preview-text');
    });


    foreach (['account' => AccountController::class, 'category' => CategoryController::class] as $name => $controller) {
        Route::controller($controller)->group(function () use ($name) {
            Route::get("/{$name}", 'index')->name($name);
            Route::get("/{$name}/create", 'create')->name("{$name}.create");
            Route::post("/{$name}", 'store')->name("{$name}.store");
            Route::get("/{$name}/{id}/edit", 'edit')->name("{$name}.edit");
            Route::patch("/{$name}/{id}", 'update')->name("{$name}.update");
            Route::delete("/{$name}/{id}", 'destroy')->name("{$name}.destroy");
        });
    }

    Route::middleware('admin')->controller(UserController::class)->group(function () {
        Route::get('/users', 'index')->name('users');
        Route::get('/users/create', 'create')->name('users.create');
        Route::post('/users', 'store')->name('users.store');
        Route::get('/users/{id}/edit', 'edit')->name('users.edit');
        Route::patch('/users/{id}', 'update')->name('users.update');
        Route::delete('/users/{id}', 'destroy')->name('users.destroy');
    });



});
