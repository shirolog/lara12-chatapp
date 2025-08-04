<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Message extends Model
{
    use HasFactory;

    protected $table = 'chat_messages';

    protected $fillable = [

        'chat_room_id',
        'nickname',
        'message',
    ];

    // chatRoomとのリレーション関係
    
    public function chatRoom() {

        return $this->belongsTo(ChatRoom::class);
    }
}
