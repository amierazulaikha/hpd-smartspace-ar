<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\RoomController;
use App\Http\Controllers\API\EquipmentController;

Route::get('/rooms', [RoomController::class, 'index']);
Route::get('/rooms/{id}', [RoomController::class, 'show']);
Route::get('/rooms/code/{room_code}', [RoomController::class, 'showByCode']);

Route::get('/equipment', [EquipmentController::class, 'index']);
