<?php

namespace App\Http\Controllers;

use App\Models\ChatRoom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class chatRoomController extends Controller
{
    public function index() {

        $ChatRooms = chatRoom::all();

        return view('chat_rooms.index', compact('ChatRooms'));
    }

    public function store(Request $request) {

        $validator = Validator::make($request->all(),[

            'name' => 'required|string|max:255'
        ]);

        if($validator->fails()) {

            return redirect()->back()->withInput()->withErrors($validator);
        }

        $ChatRoom = new ChatRoom();

        $ChatRoom->name = $request->input('name');
        $ChatRoom->save();

        return redirect()->route('chat_rooms.index', compact('ChatRoom'));
    }

    public function show(ChatRoom $ChatRoom) {

        return view('chat_rooms.show', compact('ChatRoom'));
    }
}
