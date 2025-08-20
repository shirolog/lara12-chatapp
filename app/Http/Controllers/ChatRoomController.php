<?php

namespace App\Http\Controllers;

use App\Models\ChatRoom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ChatRoomController extends Controller
{
    public function index() {

        $chatRooms = chatRoom::all();

        return view('chat_rooms.index', compact('chatRooms'));
    }

    public function store(Request $request) {

        $validator = Validator::make($request->all(),[

            'name' => 'required|string|max:255'
        ]);

        if($validator->fails()) {

            return redirect()->back()->withInput()->withErrors($validator);
        }

        $chatRoom = new ChatRoom();

        $chatRoom->name = $request->input('name');
        $chatRoom->save();
        return redirect()->route('chat_rooms.index', compact('chatRoom'));
    }

    public function show(ChatRoom $chatRoom) {
        $messages = $chatRoom->messages()->get();
        return view('chat_rooms.show', compact('chatRoom', 'messages'));
    }
}
