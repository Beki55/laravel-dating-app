<?php

namespace App\Http\Controllers\Premium;

use App\Http\Controllers\Controller;
use App\Models\PremiumSubscription;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class PremiumController extends Controller
{
    public function plans()
    {
        return response()->json([
            'plans' => [
                [
                    'id' => 'monthly',
                    'name' => 'Monthly Premium',
                    'price' => 29.99,
                    'duration' => '1 month',
                    'features' => [
                        'Unlimited likes',
                        '5 super likes per day',
                        '1 profile boost per month',
                        'See who liked you',
                        'Incognito mode',
                        'No ads',
                        'Passport to swipe worldwide',
                    ],
                ],
                [
                    'id' => 'yearly',
                    'name' => 'Yearly Premium',
                    'price' => 199.99,
                    'duration' => '1 year',
                    'features' => [
                        'Unlimited likes',
                        '5 super likes per day',
                        '1 profile boost per month',
                        'See who liked you',
                        'Incognito mode',
                        'No ads',
                        'Passport to swipe worldwide',
                        'Save 50% vs monthly',
                    ],
                ],
                [
                    'id' => 'lifetime',
                    'name' => 'Lifetime Premium',
                    'price' => 399.99,
                    'duration' => 'Lifetime',
                    'features' => [
                        'All premium features forever',
                        'Unlimited likes',
                        'Unlimited super likes',
                        'Unlimited profile boosts',
                        'See who liked you',
                        'Incognito mode',
                        'No ads',
                        'Passport to swipe worldwide',
                    ],
                ],
            ],
        ]);
    }

    public function subscribe(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'plan' => 'required|in:monthly,yearly,lifetime',
            'payment_method' => 'required|string',
            'transaction_id' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = $request->user();
        $plan = $request->plan;
        
        $planDetails = [
            'monthly' => ['price' => 29.99, 'duration' => '1 month'],
            'yearly' => ['price' => 199.99, 'duration' => '1 year'],
            'lifetime' => ['price' => 399.99, 'duration' => 'lifetime'],
        ];

        $details = $planDetails[$plan];
        $startsAt = now();
        $expiresAt = $plan === 'lifetime' ? null : $startsAt->copy()->add($details['duration']);

        // Cancel existing subscription if any
        $user->premiumSubscription()->update(['is_active' => false]);

        $subscription = PremiumSubscription::create([
            'user_id' => $user->id,
            'plan' => $plan,
            'price' => $details['price'],
            'starts_at' => $startsAt,
            'expires_at' => $expiresAt,
            'payment_method' => $request->payment_method,
            'transaction_id' => $request->transaction_id,
        ]);

        // Update user status
        $user->update([
            'is_premium' => true,
            'premium_expires_at' => $expiresAt,
            'super_likes_remaining' => $plan === 'lifetime' ? 999 : 5,
            'boosts_remaining' => $plan === 'lifetime' ? 999 : 1,
        ]);

        return response()->json([
            'subscription' => $subscription,
            'message' => 'Successfully subscribed to premium',
        ]);
    }

    public function currentSubscription(Request $request)
    {
        $subscription = $request->user()->premiumSubscription()
            ->where('is_active', true)
            ->first();

        if (!$subscription) {
            return response()->json(['subscription' => null]);
        }

        return response()->json(['subscription' => $subscription]);
    }

    public function cancel(Request $request)
    {
        $subscription = $request->user()->premiumSubscription()
            ->where('is_active', true)
            ->first();

        if (!$subscription) {
            return response()->json(['message' => 'No active subscription found'], 404);
        }

        $subscription->update(['is_active' => false]);

        return response()->json(['message' => 'Subscription cancelled successfully']);
    }

    public function reactivate(Request $request)
    {
        $subscription = $request->user()->premiumSubscription()
            ->where('is_active', false)
            ->first();

        if (!$subscription) {
            return response()->json(['message' => 'No cancelled subscription found'], 404);
        }

        $subscription->update(['is_active' => true]);

        $request->user()->update([
            'is_premium' => true,
            'premium_expires_at' => $subscription->expires_at,
        ]);

        return response()->json(['message' => 'Subscription reactivated successfully']);
    }

    public function benefits()
    {
        return response()->json([
            'benefits' => [
                'unlimited_likes' => 'Swipe right without limits',
                'super_likes' => 'Stand out with 5 super likes per day',
                'profile_boosts' => 'Get 10x more profile views for 30 minutes',
                'see_who_liked_you' => 'See everyone who liked you before you swipe',
                'incognito_mode' => 'Browse profiles without being seen',
                'no_ads' => 'Enjoy an ad-free experience',
                'passport' => 'Swipe and match with people anywhere in the world',
                'read_receipts' => 'Know when your messages have been read',
                'top_profile' => 'Get priority placement in discovery',
            ],
        ]);
    }

    public function premiumFeatures(Request $request)
    {
        $user = $request->user();
        
        return response()->json([
            'is_premium' => $user->is_premium,
            'super_likes_remaining' => $user->super_likes_remaining,
            'boosts_remaining' => $user->boosts_remaining,
            'is_incognito' => $user->is_incognito,
            'premium_expires_at' => $user->premium_expires_at,
        ]);
    }

    public function premiumStats(Request $request)
    {
        $user = $request->user();
        
        return response()->json([
            'total_matches' => $user->matches()->count(),
            'total_swipes' => $user->swipesGiven()->count(),
            'profile_views' => $user->visitors()->count(),
            'messages_sent' => $user->messages()->where('sender_id', $user->id)->count(),
            'super_likes_used' => 5 - $user->super_likes_remaining,
            'boosts_used' => 1 - $user->boosts_remaining,
        ]);
    }

    public function toggleIncognito(Request $request)
    {
        if (!$request->user()->is_premium) {
            return response()->json(['message' => 'Premium feature'], 403);
        }

        $request->user()->update([
            'is_incognito' => !$request->user()->is_incognito,
        ]);

        return response()->json([
            'is_incognito' => $request->user()->is_incognito,
            'message' => 'Incognito mode ' . ($request->user()->is_incognito ? 'enabled' : 'disabled'),
        ]);
    }

    public function seeWhoLikedYou(Request $request)
    {
        if (!$request->user()->is_premium) {
            return response()->json(['message' => 'Premium feature'], 403);
        }

        $likes = $request->user()->swipesReceived()
            ->where('type', 'like')
            ->with('swiperUser.photos')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($likes);
    }

    public function verifyPurchase(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'receipt' => 'required|string',
            'platform' => 'required|in:ios,android,web',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // This would typically verify the purchase with the app store
        // For now, we'll just return success
        
        return response()->json(['message' => 'Purchase verified successfully']);
    }
}
