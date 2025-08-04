<?php

use App\Http\Controllers\chatRoomController;
use App\Http\Controllers\MessageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/chat_rooms', [chatRoomController::class, 'index'])->name('chat_rooms.index');
Route::post('/chat_rooms', [chatRoomController::class, 'store'])->name('chat_rooms.store');
Route::get('/chat_rooms/{ChatRoom}', [chatRoomController::class, 'show'])->name('chat_rooms.show');

Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
Route::get('/messages/{ChatRoom}', [chatRoomController::class, 'index'])->name('messages.index');