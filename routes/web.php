<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FarmController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\QRCodeController;
use App\Http\Controllers\ComplianceController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\AuthController;

// Landing Page (Public)
Route::get('/', function () {
    return view('landing');
})->name('landing');

// Authentication Routes (Guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout Route (Auth only)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected Routes (Auth required)
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Farms - Full CRUD
    Route::resource('farms', FarmController::class);
    
    // Documents - Full CRUD
    Route::resource('documents', DocumentController::class);
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
    
    // QR Code
    Route::get('/qrcode', [QRCodeController::class, 'index'])->name('qrcode.index');
    Route::post('/qrcode/{batch}/generate', [QRCodeController::class, 'generate'])->name('qrcode.generate');
    Route::get('/qrcode/{batch}', [QRCodeController::class, 'show'])->name('qrcode.show');
    
    // Compliance & Map
    Route::get('/compliance', [ComplianceController::class, 'index'])->name('compliance.index');
    
    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAllAsRead');
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::delete('/notifications/delete-read', [NotificationController::class, 'deleteAllRead'])->name('notifications.deleteAllRead');
    
    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.updateProfile');
    Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.updatePassword');
    Route::post('/settings/api-key', [SettingsController::class, 'generateApiKey'])->name('settings.generateApiKey');
    Route::delete('/settings/api-key', [SettingsController::class, 'deleteApiKey'])->name('settings.deleteApiKey');
});
