<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\ChatRoom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MessageController extends Controller
{
    public function store(Request $request) {

        $validator = Validator::make($request->all(), [

            'chat_room_id' => 'required|integer|exists:chat_rooms,id',
            'nickname' => 'required|string|max:8',
            'message' => 'required|string',
        ]);

        if($validator->fails()) {

            if($request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'errors' => $validator->errors(),
                ],422);
            }

            return redirect()->back()->withInput()->withErrors($validator);
        }

        $message = new Message();

        $message->chat_room_id = $request->input('chat_room_id');
        $message->nickname = $request->input('nickname');
        $message->message = $request->input('message');
        $message->save();

        $chatRoom = $message->chatRoom;
        
        return response()->json([
            'status' => 'success',
            'nickname' => $message->nickname,
            'message' => $message->message,
        ],200);
    }

    public function index(ChatRoom $chatRoom) {
        

        return response()->json(Message::where('chat_room_id', $chatRoom->id)->get());
    }
}
