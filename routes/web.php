<?php

use App\Http\Controllers\ChatRoomController;
use App\Http\Controllers\MessageController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', 'chat_rooms');

Route::get('/chat_rooms', [ChatRoomController::class, 'index'])->name('chat_rooms.index');
Route::post('/chat_rooms', [ChatRoomController::class, 'store'])->name('chat_rooms.store');
Route::get('/chat_rooms/{chatRoom}', [ChatRoomController::class, 'show'])->name('chat_rooms.show');

Route::post('/messages', [MessageController::class, 'store'])->name('messages.store');
Route::get('/messages/{chatRoom}', [MessageController::class, 'index'])->name('messages.index');