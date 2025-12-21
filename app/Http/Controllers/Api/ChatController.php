<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ChatMessage;
use Carbon\Carbon;

class ChatController extends Controller
{
    // ===============================
    // Fetch Messages
    // ===============================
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

    // ===============================
    // Send Message
    // ===============================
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
            'sender' => $request->sender,
            'text' => $request->text,
            'seen' => false,
            'timestamp' => Carbon::now()->toDateTimeString(),
        ];

        $chat->messages = json_encode($messages);
        $chat->save();

        return response()->json([
            'success' => true,
            'messages' => $messages
        ]);
    }

    // ===============================
    // Conversations List (Messages Page)
    // ===============================
    public function conversations(Request $request)
    {
        $request->validate([
            'user_id' => 'required'
        ]);

        $userId = $request->user_id;

        $chats = ChatMessage::where('user_id', $userId)->get();

        $data = $chats->map(function ($chat) {
            $messages = json_decode($chat->messages, true) ?? [];

            // unseen astrologer messages
            $unseenCount = collect($messages)->where(
                fn($m) => $m['sender'] === 'astrologer' && empty($m['seen'])
            )->count();

            $lastMessage = end($messages);

            return [
                'astrologer_id' => $chat->astrologer_id,
                'last_message' => $lastMessage['text'] ?? '',
                'unseen_count' => $unseenCount,
                'updated_at' => $chat->updated_at,
            ];
        })
            // 🔥 WhatsApp style sorting
            ->sortByDesc('unseen_count')
            ->sortByDesc('updated_at')
            ->values();

        return response()->json($data);
    }


    // ===============================
    // Navbar Unseen Count
    // ===============================
    public function unseenCount(Request $request)
    {
        $request->validate([
            'user_id' => 'required'
        ]);

        $count = 0;

        $chats = ChatMessage::where('user_id', $request->user_id)->get();

        foreach ($chats as $chat) {
            $messages = json_decode($chat->messages, true) ?? [];

            foreach ($messages as $msg) {
                if ($msg['sender'] === 'astrologer' && empty($msg['seen'])) {
                    $count++;
                }
            }
        }

        return response()->json(['count' => $count]);
    }


    // ===============================
    // Mark Messages As Seen
    // ===============================
    public function markSeen(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'astrologer_id' => 'required'
        ]);

        $chat = ChatMessage::where('user_id', $request->user_id)
            ->where('astrologer_id', $request->astrologer_id)
            ->first();

        if (!$chat) {
            return response()->json(['success' => true]);
        }

        $messages = json_decode($chat->messages, true) ?? [];

        foreach ($messages as &$msg) {
            if ($msg['sender'] === 'astrologer') {
                $msg['seen'] = true;
            }
        }

        $chat->messages = json_encode($messages);
        $chat->save();

        return response()->json(['success' => true]);
    }
}
