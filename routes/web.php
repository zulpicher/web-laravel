<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Services\WhatsAppEngineService;
use App\Models\Device;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ContactGroupController;
use App\Http\Controllers\ContactController;

Route::resource('contact-groups', ContactGroupController::class)->except(['show']);
Route::resource('contacts', ContactController::class)->except(['show']);

Route::middleware('auth')->group(function () {
    Route::resource('devices', DeviceController::class)->except(['show']);

    Route::post('/devices/{device}/connect', [DeviceController::class, 'connect'])->name('devices.connect');
    Route::get('/devices/{device}/qr', [DeviceController::class, 'qr'])->name('devices.qr');
    Route::get('/devices/{device}/status', [DeviceController::class, 'status'])->name('devices.status');
});

Route::get('/test-connect-device/{device}', function (Device $device, WhatsAppEngineService $engine) {
    return $engine->connect($device->id);
});

Route::get('/test-qr-device/{device}', function (Device $device, WhatsAppEngineService $engine) {
    return $engine->getQr($device->id);
});

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
