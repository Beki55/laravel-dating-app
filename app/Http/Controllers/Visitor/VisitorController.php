<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use App\Models\Visitor;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class VisitorController extends Controller
{
    public function index(Request $request)
    {
        $visitors = $request->user()->visitors()
            ->with('visitorUser.photos')
            ->orderBy('visited_at', 'desc')
            ->paginate(20);

        return response()->json($visitors);
    }

    public function profileVisitors(Request $request)
    {
        $visitors = $request->user()->visitors()
            ->with('visitorUser.photos')
            ->orderBy('visited_at', 'desc')
            ->paginate(20);

        return response()->json($visitors);
    }

    public function trackVisit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'visited_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $visitor = $request->user();
        $visitedId = $request->visited_id;

        if ($visitor->id === $visitedId) {
            return response()->json(['message' => 'Cannot visit your own profile'], 422);
        }

        // Don't track if visitor is incognito
        if ($visitor->is_incognito) {
            return response()->json(['message' => 'Visit not tracked (incognito mode)']);
        }

        // Create or update visit record
        $visit = Visitor::updateOrCreate(
            [
                'visitor_id' => $visitor->id,
                'visited_id' => $visitedId,
            ],
            [
                'visited_at' => now(),
            ]
        );

        // Create notification for profile owner
        Notification::create([
            'user_id' => $visitedId,
            'title' => 'Profile View',
            'content' => $visitor->name . ' viewed your profile',
            'type' => 'profile_view',
            'data' => json_encode(['visitor_id' => $visitor->id]),
        ]);

        return response()->json(['message' => 'Visit tracked successfully']);
    }

    public function stats(Request $request)
    {
        $user = $request->user();
        
        $totalVisitors = $user->visitors()->count();
        $uniqueVisitors = $user->visitors()->distinct('visitor_id')->count('visitor_id');
        $recentVisitors = $user->visitors()->where('visited_at', '>', now()->subDays(7))->count();
        $profileViews = $user->visitedProfiles()->count();

        return response()->json([
            'total_visitors' => $totalVisitors,
            'unique_visitors' => $uniqueVisitors,
            'recent_visitors' => $recentVisitors,
            'profile_views' => $profileViews,
        ]);
    }

    public function clearHistory(Request $request)
    {
        $request->user()->visitors()->delete();

        return response()->json(['message' => 'Visitor history cleared successfully']);
    }
}
