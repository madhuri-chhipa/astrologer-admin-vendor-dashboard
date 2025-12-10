<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ChatMessage;
use Carbon\Carbon;

class ChatController extends Controller
{
    // Fetch Messages
    public function fetchMessages(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'astrologer_id' => 'required',
        ]);

        $chat = ChatMessage::where('user_id', $request->user_id)
            ->where('astrologer_id', $request->astrologer_id)
            ->first();

        return response()->json([
            'success' => true,
            'messages' => $chat ? json_decode($chat->messages, true) : []
        ]);
    }

    // Save Message
    public function sendMessage(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'astrologer_id' => 'required',
            'sender' => 'required|in:user,astrologer',
            'text' => 'required|string'
        ]);

        $chat = ChatMessage::firstOrCreate([
            'user_id' => $request->user_id,
            'astrologer_id' => $request->astrologer_id
        ], [
            'messages' => json_encode([])
        ]);

        $messages = json_decode($chat->messages, true);

        $messages[] = [
            "sender" => $request->sender,
            "text" => $request->text,
            "timestamp" => Carbon::now()->toDateTimeString(),
        ];

        $chat->messages = json_encode($messages);
        $chat->save();

        return response()->json([
            'success' => true,
            'messages' => $messages
        ]);
    }
}
