<?php

namespace App\Http\Controllers\Message;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\DatingMatch;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class MessageController extends Controller
{
    public function conversations(Request $request)
    {
        $matches = DatingMatch::where(function ($query) use ($request) {
            $query->where('user1_id', $request->user()->id)
                ->orWhere('user2_id', $request->user()->id);
        })
        ->with(['user1.photos', 'user2.photos'])
        ->with(['messages' => function ($query) {
            $query->orderBy('created_at', 'desc')->limit(1);
        }])
        ->orderBy('matched_at', 'desc')
        ->get();

        $conversations = $matches->map(function ($match) use ($request) {
            $matchedUser = $match->user1_id === $request->user()->id ? $match->user2 : $match->user1;
            $lastMessage = $match->messages->first();
            
            return [
                'match_id' => $match->id,
                'matched_user' => $matchedUser,
                'last_message' => $lastMessage,
                'unread_count' => Message::where('match_id', $match->id)
                    ->where('receiver_id', $request->user()->id)
                    ->where('is_read', false)
                    ->count(),
                'matched_at' => $match->matched_at,
            ];
        });

        return response()->json($conversations);
    }

    public function conversation(Request $request, DatingMatch $match)
    {
        if ($match->user1_id !== $request->user()->id && $match->user2_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $messages = Message::where('match_id', $match->id)
            ->with('sender.photos')
            ->orderBy('created_at', 'asc')
            ->paginate(50);

        // Mark messages as read
        Message::where('match_id', $match->id)
            ->where('receiver_id', $request->user()->id)
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return response()->json($messages);
    }

    public function send(Request $request, DatingMatch $match)
    {
        if ($match->user1_id !== $request->user()->id && $match->user2_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'content' => 'required|string|max:1000',
            'type' => 'sometimes|in:text,image,gif',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $receiverId = $match->user1_id === $request->user()->id ? $match->user2_id : $match->user1_id;

        $message = Message::create([
            'sender_id' => $request->user()->id,
            'receiver_id' => $receiverId,
            'match_id' => $match->id,
            'content' => $request->content,
            'type' => $request->type ?? 'text',
        ]);

        // Create notification for receiver
        Notification::create([
            'user_id' => $receiverId,
            'title' => 'New Message',
            'content' => $request->user()->name . ' sent you a message',
            'type' => 'new_message',
            'data' => json_encode([
                'message_id' => $message->id,
                'match_id' => $match->id,
                'sender_id' => $request->user()->id,
            ]),
        ]);

        return response()->json($message->load('sender.photos'));
    }

    public function markAsRead(Request $request, Message $message)
    {
        if ($message->receiver_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $message->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        return response()->json($message);
    }

    public function delete(Request $request, Message $message)
    {
        if ($message->sender_id !== $request->user()->id && $message->receiver_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $message->delete();

        return response()->json(['message' => 'Message deleted successfully']);
    }

    public function unreadCount(Request $request)
    {
        $count = Message::where('receiver_id', $request->user()->id)
            ->where('is_read', false)
            ->count();

        return response()->json(['count' => $count]);
    }

    public function typing(Request $request, DatingMatch $match)
    {
        if ($match->user1_id !== $request->user()->id && $match->user2_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // This would typically broadcast via WebSocket
        // For now, we'll just return success
        
        return response()->json(['message' => 'Typing indicator sent']);
    }
}
