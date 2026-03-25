<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user()->load('photos');
        return response()->json($user);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'bio' => 'nullable|string|max:500',
            'location' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'max_distance' => 'nullable|integer|min:1|max:500',
            'age_preference' => 'nullable|in:all,18-25,26-35,36-45,46+',
            'gender_preference' => 'nullable|in:all,male,female,other',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user->update($request->only([
            'name', 'bio', 'location', 'latitude', 'longitude',
            'max_distance', 'age_preference', 'gender_preference'
        ]));

        return response()->json($user->load('photos'));
    }

    public function uploadPhoto(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_main' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $request->user();
        
        if ($user->photos()->count() >= 6) {
            return response()->json(['message' => 'Maximum 6 photos allowed'], 422);
        }

        $path = $request->file('photo')->store('photos', 'public');
        
        $photo = $user->photos()->create([
            'path' => $path,
            'is_main' => $request->is_main ?? false,
            'order' => $user->photos()->count(),
        ]);

        if ($request->is_main) {
            $user->photos()->where('id', '!=', $photo->id)->update(['is_main' => false]);
        }

        return response()->json($photo);
    }

    public function deletePhoto(Request $request, Photo $photo)
    {
        if ($photo->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($photo->is_main && $photo->user->photos()->count() > 1) {
            return response()->json(['message' => 'Cannot delete main photo'], 422);
        }

        Storage::disk('public')->delete($photo->path);
        $photo->delete();

        return response()->json(['message' => 'Photo deleted successfully']);
    }

    public function setMainPhoto(Request $request, Photo $photo)
    {
        if ($photo->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $photo->user->photos()->update(['is_main' => false]);
        $photo->update(['is_main' => true]);

        return response()->json($photo);
    }

    public function getPreferences(Request $request)
    {
        $user = $request->user();
        return response()->json([
            'max_distance' => $user->max_distance,
            'age_preference' => $user->age_preference,
            'gender_preference' => $user->gender_preference,
        ]);
    }

    public function updatePreferences(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'max_distance' => 'required|integer|min:1|max:500',
            'age_preference' => 'required|in:all,18-25,26-35,36-45,46+',
            'gender_preference' => 'required|in:all,male,female,other',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $request->user()->update($request->only([
            'max_distance', 'age_preference', 'gender_preference'
        ]));

        return response()->json(['message' => 'Preferences updated successfully']);
    }

    public function discover(Request $request)
    {
        $user = $request->user();
        
        $query = User::where('id', '!=', $user->id)
            ->where('is_active', true)
            ->where('is_verified', true)
            ->whereDoesntHave('swipesGiven', function ($query) use ($user) {
                $query->where('swiper_id', $user->id);
            })
            ->whereDoesntHave('swipesReceived', function ($query) use ($user) {
                $query->where('swiped_id', $user->id);
            });

        // Apply gender preference
        if ($user->gender_preference !== 'all') {
            $query->where('gender', $user->gender_preference);
        }

        // Apply age preference
        if ($user->age_preference !== 'all') {
            $ageRanges = [
                '18-25' => [18, 25],
                '26-35' => [26, 35],
                '36-45' => [36, 45],
                '46+' => [46, 100],
            ];
            
            if (isset($ageRanges[$user->age_preference])) {
                $range = $ageRanges[$user->age_preference];
                $query->whereRaw("TIMESTAMPDIFF(YEAR, birth_date, CURDATE()) BETWEEN ? AND ?", $range);
            }
        }

        // Apply distance preference (simplified - you'd use proper geolocation in production)
        if ($user->latitude && $user->longitude) {
            $query->whereRaw('(6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) <= ?', [
                $user->latitude, $user->longitude, $user->latitude, $user->max_distance
            ]);
        }

        $profiles = $query->with('photos')->inRandomOrder()->paginate(20);

        return response()->json($profiles);
    }

    public function viewProfile(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return response()->json(['message' => 'Cannot view your own profile'], 422);
        }

        // Track profile visit if not incognito
        if (!$request->user()->is_incognito) {
            $request->user()->visitedProfiles()->updateOrCreate(
                ['visited_id' => $user->id],
                ['visited_at' => now()]
            );
        }

        return response()->json($user->load('photos'));
    }
}
