<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ChatController extends Controller
{
    // Get list of conversations
    public function index()
    {
        $userId = Auth::id();

        // Get unique users interacted with
        $conversations = Message::where('sender_id', $userId)
            ->orWhere('receiver_id', $userId)
            ->with(['sender', 'receiver'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy(function ($message) use ($userId) {
                return $message->sender_id === $userId ? $message->receiver_id : $message->sender_id;
            })
            ->map(function ($messages) use ($userId) {
                $lastMessage = $messages->first();
                $contactId = $lastMessage->sender_id === $userId ? $lastMessage->receiver_id : $lastMessage->sender_id;
                $contact = User::find($contactId);

                return [
                    'contact' => $contact,
                    'last_message' => $lastMessage,
                    'unread_count' => $messages->where('receiver_id', $userId)->where('is_read', false)->count()
                ];
            })
            ->values(); // ✅ This ensures we return an array, not an object

        return response()->json($conversations);
    }

    // Get messages with specific user
    public function show($id)
    {
        $userId = Auth::id();

        // Mark as read
        Message::where('sender_id', $id)
            ->where('receiver_id', $userId)
            ->update(['is_read' => true]);

        $messages = Message::where(function ($query) use ($userId, $id) {
                $query->where('sender_id', $userId)->where('receiver_id', $id);
            })
            ->orWhere(function ($query) use ($userId, $id) {
                $query->where('sender_id', $id)->where('receiver_id', $userId);
            })
            ->orderBy('created_at', 'asc')
            ->get();

        return response()->json($messages);
    }

    // Send message
    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string',
        ]);

        $message = Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
        ]);

        return response()->json($message);
    }
}
