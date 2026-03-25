<?php

namespace App\Http\Controllers\Boost;

use App\Http\Controllers\Controller;
use App\Models\Boost;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class BoostController extends Controller
{
    public function activate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:profile_boost,super_like',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $request->user();
        $type = $request->type;

        if ($type === 'profile_boost') {
            if ($user->boosts_remaining <= 0) {
                return response()->json(['message' => 'No boosts remaining'], 422);
            }

            // Check if user already has an active boost
            $activeBoost = Boost::where('user_id', $user->id)
                ->where('type', 'profile_boost')
                ->where('is_active', true)
                ->where('expires_at', '>', now())
                ->first();

            if ($activeBoost) {
                return response()->json(['message' => 'Boost already active'], 422);
            }

            $user->decrement('boosts_remaining');
            
            $boost = Boost::create([
                'user_id' => $user->id,
                'type' => 'profile_boost',
                'started_at' => now(),
                'expires_at' => now()->addMinutes(30),
                'is_active' => true,
            ]);

            return response()->json([
                'boost' => $boost,
                'message' => 'Profile boost activated for 30 minutes',
            ]);

        } elseif ($type === 'super_like') {
            if ($user->super_likes_remaining <= 0) {
                return response()->json(['message' => 'No super likes remaining'], 422);
            }

            // This would be handled in the swipe controller
            return response()->json(['message' => 'Use swipe endpoint to send super like']);
        }
    }

    public function status(Request $request)
    {
        $user = $request->user();
        
        $activeBoost = Boost::where('user_id', $user->id)
            ->where('is_active', true)
            ->where('expires_at', '>', now())
            ->first();

        return response()->json([
            'active_boost' => $activeBoost,
            'boosts_remaining' => $user->boosts_remaining,
            'super_likes_remaining' => $user->super_likes_remaining,
        ]);
    }

    public function history(Request $request)
    {
        $boosts = $request->user()->boosts()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($boosts);
    }

    public function availableBoosts(Request $request)
    {
        $user = $request->user();
        
        $availableBoosts = [];

        if ($user->boosts_remaining > 0) {
            $availableBoosts[] = [
                'type' => 'profile_boost',
                'name' => 'Profile Boost',
                'description' => 'Get 10x more profile views for 30 minutes',
                'remaining' => $user->boosts_remaining,
                'duration' => '30 minutes',
            ];
        }

        if ($user->super_likes_remaining > 0) {
            $availableBoosts[] = [
                'type' => 'super_like',
                'name' => 'Super Like',
                'description' => 'Let someone know you really like them',
                'remaining' => $user->super_likes_remaining,
                'duration' => 'Instant',
            ];
        }

        return response()->json($availableBoosts);
    }

    public function superLike(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'swiped_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $request->user();

        if ($user->super_likes_remaining <= 0) {
            return response()->json(['message' => 'No super likes remaining'], 422);
        }

        // This would typically be handled by the swipe controller
        // Redirecting to swipe endpoint would be better
        return response()->json(['message' => 'Use swipe endpoint with type=super_like']);
    }

    public function superLikesCount(Request $request)
    {
        return response()->json([
            'super_likes_remaining' => $request->user()->super_likes_remaining,
        ]);
    }
}
