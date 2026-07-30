<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Services\WhatsAppEngineService;
use App\Models\Device;

Route::get('/test-connect-device/{device}', function (Device $device, WhatsAppEngineService $engine) {
    return $engine->connect($device->id);
});

Route::get('/test-qr-device/{device}', function (Device $device, WhatsAppEngineService $engine) {
    return $engine->getQr($device->id);
});

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
