<?php

namespace App\Http\Controllers\Swipe;

use App\Http\Controllers\Controller;
use App\Models\Swipe;
use App\Models\User;
use App\Models\DatingMatch;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class SwipeController extends Controller
{
    public function swipe(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'swiped_id' => 'required|exists:users,id',
            'type' => 'required|in:like,pass,super_like',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $swiper = $request->user();
        $swipedId = $request->swiped_id;
        $type = $request->type;

        if ($swiper->id === $swipedId) {
            return response()->json(['message' => 'Cannot swipe yourself'], 422);
        }

        // Check if already swiped
        $existingSwipe = Swipe::where('swiper_id', $swiper->id)
            ->where('swiped_id', $swipedId)
            ->first();

        if ($existingSwipe) {
            return response()->json(['message' => 'Already swiped this user'], 422);
        }

        // Handle super like limits
        if ($type === 'super_like') {
            if ($swiper->super_likes_remaining <= 0) {
                return response()->json(['message' => 'No super likes remaining'], 422);
            }
            $swiper->decrement('super_likes_remaining');
        }

        // Create the swipe
        $swipe = Swipe::create([
            'swiper_id' => $swiper->id,
            'swiped_id' => $swipedId,
            'type' => $type,
        ]);

        // Check for match
        $match = null;
        if ($type === 'like' || $type === 'super_like') {
            $reciprocalSwipe = Swipe::where('swiper_id', $swipedId)
                ->where('swiped_id', $swiper->id)
                ->whereIn('type', ['like', 'super_like'])
                ->first();

            if ($reciprocalSwipe) {
                // Create match
                $match = DatingMatch::create([
                    'user1_id' => min($swiper->id, $swipedId),
                    'user2_id' => max($swiper->id, $swipedId),
                ]);

                // Create notifications for both users
                Notification::create([
                    'user_id' => $swiper->id,
                    'title' => 'New Match!',
                    'content' => 'You matched with ' . User::find($swipedId)->name,
                    'type' => 'new_match',
                    'data' => json_encode(['match_id' => $match->id, 'user_id' => $swipedId]),
                ]);

                Notification::create([
                    'user_id' => $swipedId,
                    'title' => 'New Match!',
                    'content' => 'You matched with ' . $swiper->name,
                    'type' => 'new_match',
                    'data' => json_encode(['match_id' => $match->id, 'user_id' => $swiper->id]),
                ]);
            }
        }

        // Create notification for super like
        if ($type === 'super_like') {
            Notification::create([
                'user_id' => $swipedId,
                'title' => 'Super Like!',
                'content' => $swiper->name . ' super liked you',
                'type' => 'super_like',
                'data' => json_encode(['swiper_id' => $swiper->id]),
            ]);
        }

        return response()->json([
            'swipe' => $swipe,
            'match' => $match,
        ]);
    }

    public function history(Request $request)
    {
        $swipes = $request->user()->swipesGiven()
            ->with('swipedUser.photos')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($swipes);
    }

    public function pending(Request $request)
    {
        // Users who liked the current user but haven't been swiped yet
        $pendingSwipes = Swipe::where('swiped_id', $request->user()->id)
            ->where('type', 'like')
            ->whereDoesntHave('reciprocalSwipe', function ($query) use ($request) {
                $query->where('swiper_id', $request->user()->id);
            })
            ->with('swiperUser.photos')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($pendingSwipes);
    }

    public function undo(Request $request, Swipe $swipe)
    {
        if ($swipe->swiper_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Check if swipe is recent (within 24 hours)
        if ($swipe->created_at->diffInHours(now()) > 24) {
            return response()->json(['message' => 'Cannot undo swipe after 24 hours'], 422);
        }

        // Refund super like if applicable
        if ($swipe->type === 'super_like') {
            $request->user()->increment('super_likes_remaining');
        }

        // Check if there's a match and delete it
        $match = DatingMatch::where(function ($query) use ($swipe) {
            $query->where('user1_id', $swipe->swiper_id)
                ->where('user2_id', $swipe->swiped_id);
        })->orWhere(function ($query) use ($swipe) {
            $query->where('user1_id', $swipe->swiped_id)
                ->where('user2_id', $swipe->swiper_id);
        })->first();

        if ($match) {
            $match->delete();
            
            // Delete match notifications
            Notification::where('type', 'new_match')
                ->where(function ($query) use ($swipe) {
                    $query->where('user_id', $swipe->swiper_id)
                        ->orWhere('user_id', $swipe->swiped_id);
                })
                ->whereJsonContains('data', ['match_id' => $match->id])
                ->delete();
        }

        $swipe->delete();

        return response()->json(['message' => 'Swipe undone successfully']);
    }
}
