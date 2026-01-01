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
    // public function conversations(Request $request)
    // {
    //     $request->validate([
    //         'user_id' => 'required'
    //     ]);

    //     $userId = $request->user_id;

    //     $chats = ChatMessage::where('user_id', $userId)
    //         ->with('astrologer:id,first_name,last_name,profile_photo')
    //         ->get();

    //     $data = $chats->map(function ($chat) {
    //         $messages = json_decode($chat->messages, true) ?? [];

    //         $unseenCount = collect($messages)->where(
    //             fn ($m) => $m['sender'] === 'astrologer' && empty($m['seen'])
    //         )->count();

    //         $lastMessage = end($messages);

    //         return [
    //             'astrologer_id'   => $chat->astrologer_id,
    //             'astrologer_name' => $chat->astrologer
    //                 ? $chat->astrologer->first_name . ' ' . $chat->astrologer->last_name
    //                 : '',
    //             'profile_photo'   => $chat->astrologer->profile_photo ?? null,
    //             'last_message'    => $lastMessage['text'] ?? '',
    //             'unseen_count'    => $unseenCount,
    //             'updated_at'      => $chat->updated_at,
    //         ];
    //     })
    //     ->sortByDesc('unseen_count')
    //     ->sortByDesc('updated_at')
    //     ->values();

    //     return response()->json($data);
    // }

    public function conversations(Request $request)
    {
        $request->validate([
            'viewer_id' => 'required',
            'viewer_type' => 'required|in:user,astrologer'
        ]);

        if ($request->viewer_type === 'user') {
            $chats = ChatMessage::where('user_id', $request->viewer_id)
                ->with('astrologer:id,first_name,last_name,profile_photo')
                ->get();
        } else {
            $chats = ChatMessage::where('astrologer_id', $request->viewer_id)
                ->with('user:id,first_name,last_name,profile_photo')
                ->get();
        }

        $data = $chats->map(function ($chat) use ($request) {
            $messages = json_decode($chat->messages, true) ?? [];

            $unseenCount = collect($messages)->where(fn ($m) =>
                $m['sender'] !== $request->viewer_type && empty($m['seen'])
            )->count();

            $lastMessage = end($messages);

            return [
                'user_id'       => $chat->user_id,
                'astrologer_id' => $chat->astrologer_id,
                'name'          => $request->viewer_type === 'user'
                    ? optional($chat->astrologer)->first_name . ' ' . optional($chat->astrologer)->last_name
                    : optional($chat->user)->first_name . ' ' . optional($chat->user)->last_name,
                'profile_photo' => $request->viewer_type === 'user'
                    ? $chat->astrologer->profile_photo ?? null
                    : $chat->user->profile_photo ?? null,
                'last_message'  => $lastMessage['text'] ?? '',
                'unseen_count'  => $unseenCount,
                'updated_at'    => $chat->updated_at,
            ];
        })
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
            'viewer_id'   => 'required',
            'viewer_type' => 'required|in:user,astrologer'
        ]);

        $count = 0;

        $chats = $request->viewer_type === 'user'
            ? ChatMessage::where('user_id', $request->viewer_id)->get()
            : ChatMessage::where('astrologer_id', $request->viewer_id)->get();

        foreach ($chats as $chat) {
            $messages = json_decode($chat->messages, true) ?? [];

            foreach ($messages as $msg) {
                if (
                    $msg['sender'] !== $request->viewer_type &&
                    empty($msg['seen'])
                ) {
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
            'viewer_type' => 'required|in:user,astrologer',
            'user_id' => 'required',
            'astrologer_id' => 'required',
        ]);

        $chat = ChatMessage::where('user_id', $request->user_id)
            ->where('astrologer_id', $request->astrologer_id)
            ->first();

        if (!$chat) {
            return response()->json(['success' => true]);
        }

        $messages = json_decode($chat->messages, true) ?? [];

        foreach ($messages as &$msg) {
            if ($msg['sender'] !== $request->viewer_type) {
                $msg['seen'] = true;
            }
        }

        $chat->messages = json_encode($messages);
        $chat->save();

        return response()->json(['success' => true]);
    }
}
