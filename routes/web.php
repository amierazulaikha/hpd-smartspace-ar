<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EquipmentController;
use App\Http\Controllers\Admin\RoomController;
use App\Models\Room;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/ar');
});

Route::get('/ar/{room_code?}', function (?string $room_code = null) {
    $rooms = Room::where('is_active', true)->orderBy('room_name')->get();

    return view('ar', [
        'roomCode' => $room_code,
        'rooms' => $rooms,
    ]);
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('rooms', RoomController::class)->except(['show']);
        Route::resource('equipment', EquipmentController::class)->except(['show']);
    });
});
