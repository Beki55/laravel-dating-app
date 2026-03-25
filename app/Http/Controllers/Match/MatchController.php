<?php

namespace App\Http\Controllers\Match;

use App\Http\Controllers\Controller;
use App\Models\DatingMatch;
use App\Models\User;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MatchController extends Controller
{
    public function index(Request $request)
    {
        $matches = DatingMatch::where(function ($query) use ($request) {
            $query->where('user1_id', $request->user()->id)
                ->orWhere('user2_id', $request->user()->id);
        })
        ->with(['user1.photos', 'user2.photos'])
        ->orderBy('matched_at', 'desc')
        ->paginate(20);

        // Transform matches to include the matched user
        $matches->getCollection()->transform(function ($match) use ($request) {
            $matchedUser = $match->user1_id === $request->user()->id ? $match->user2 : $match->user1;
            $match->matched_user = $matchedUser;
            unset($match->user1, $match->user2);
            return $match;
        });

        return response()->json($matches);
    }

    public function show(Request $request, DatingMatch $match)
    {
        if ($match->user1_id !== $request->user()->id && $match->user2_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $matchedUser = $match->user1_id === $request->user()->id ? $match->user2 : $match->user1;
        
        return response()->json([
            'match' => $match,
            'matched_user' => $matchedUser->load('photos'),
        ]);
    }

    public function unmatch(Request $request, DatingMatch $match)
    {
        if ($match->user1_id !== $request->user()->id && $match->user2_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $match->delete();

        return response()->json(['message' => 'Unmatched successfully']);
    }

    public function conversations(Request $request)
    {
        $matches = DatingMatch::where(function ($query) use ($request) {
            $query->where('user1_id', $request->user()->id)
                ->orWhere('user2_id', $request->user()->id);
        })
        ->with(['user1.photos', 'user2.photos', 'messages' => function ($query) {
            $query->orderBy('created_at', 'desc')->limit(1);
        }])
        ->orderBy('matched_at', 'desc')
        ->get();

        // Transform matches to include conversation details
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

    public function count(Request $request)
    {
        $count = DatingMatch::where(function ($query) use ($request) {
            $query->where('user1_id', $request->user()->id)
                ->orWhere('user2_id', $request->user()->id);
        })->count();

        return response()->json(['count' => $count]);
    }

    public function newMatches(Request $request)
    {
        $lastLogin = $request->user()->last_active ?? now()->subDay();
        
        $newMatches = DatingMatch::where(function ($query) use ($request) {
            $query->where('user1_id', $request->user()->id)
                ->orWhere('user2_id', $request->user()->id);
        })
        ->where('matched_at', '>', $lastLogin)
        ->with(['user1.photos', 'user2.photos'])
        ->orderBy('matched_at', 'desc')
        ->get();

        // Transform matches to include the matched user
        $newMatches->transform(function ($match) use ($request) {
            $matchedUser = $match->user1_id === $request->user()->id ? $match->user2 : $match->user1;
            $match->matched_user = $matchedUser;
            unset($match->user1, $match->user2);
            return $match;
        });

        return response()->json($newMatches);
    }
}
