<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\Swipe\SwipeController;
use App\Http\Controllers\Premium\PremiumController;
use App\Http\Controllers\Notification\NotificationController;
use App\Http\Controllers\Message\MessageController;
use App\Http\Controllers\Visitor\VisitorController;
use App\Http\Controllers\Boost\BoostController;
use App\Http\Controllers\Match\MatchController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::prefix('v1')->group(function () {
    
    // Authentication Routes
    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);
        Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
        Route::post('refresh', [AuthController::class, 'refresh'])->middleware('auth:sanctum');
        Route::get('me', [AuthController::class, 'me'])->middleware('auth:sanctum');
        Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
        Route::post('reset-password', [AuthController::class, 'resetPassword']);
        Route::post('verify-email', [AuthController::class, 'verifyEmail']);
        Route::post('resend-verification', [AuthController::class, 'resendVerification']);
    });

    // User Profile Routes
    Route::prefix('users')->middleware('auth:sanctum')->group(function () {
        Route::get('profile', [ProfileController::class, 'show']);
        Route::put('profile', [ProfileController::class, 'update']);
        Route::post('profile/photo', [ProfileController::class, 'uploadPhoto']);
        Route::delete('profile/photo/{photo}', [ProfileController::class, 'deletePhoto']);
        Route::post('profile/set-main-photo/{photo}', [ProfileController::class, 'setMainPhoto']);
        Route::get('profile/preferences', [ProfileController::class, 'getPreferences']);
        Route::put('profile/preferences', [ProfileController::class, 'updatePreferences']);
        Route::get('discover', [ProfileController::class, 'discover']);
        Route::get('{user}', [ProfileController::class, 'viewProfile']);
    });

    // Swipe Routes
    Route::prefix('swipes')->middleware('auth:sanctum')->group(function () {
        Route::post('/', [SwipeController::class, 'swipe']);
        Route::get('history', [SwipeController::class, 'history']);
        Route::get('pending', [SwipeController::class, 'pending']);
        Route::delete('{swipe}', [SwipeController::class, 'undo']);
    });

    // Match Routes
    Route::prefix('matches')->middleware('auth:sanctum')->group(function () {
        Route::get('/', [MatchController::class, 'index']);
        Route::get('{match}', [MatchController::class, 'show']);
        Route::post('{match}/unmatch', [MatchController::class, 'unmatch']);
        Route::get('conversations', [MatchController::class, 'conversations']);
        Route::get('count', [MatchController::class, 'count']);
        Route::get('new', [MatchController::class, 'newMatches']);
    });

    // Message Routes
    Route::prefix('messages')->middleware('auth:sanctum')->group(function () {
        Route::get('conversations', [MessageController::class, 'conversations']);
        Route::get('conversation/{match}', [MessageController::class, 'conversation']);
        Route::post('conversation/{match}', [MessageController::class, 'send']);
        Route::put('{message}/read', [MessageController::class, 'markAsRead']);
        Route::delete('{message}', [MessageController::class, 'delete']);
        Route::get('unread-count', [MessageController::class, 'unreadCount']);
        Route::post('typing/{match}', [MessageController::class, 'typing']);
    });

    // Premium Routes
    Route::prefix('premium')->middleware('auth:sanctum')->group(function () {
        Route::get('/plans', [PremiumController::class, 'plans']);
        Route::post('/subscribe', [PremiumController::class, 'subscribe']);
        Route::get('/subscription', [PremiumController::class, 'currentSubscription']);
        Route::post('/cancel', [PremiumController::class, 'cancel']);
        Route::post('/reactivate', [PremiumController::class, 'reactivate']);
        Route::get('/benefits', [PremiumController::class, 'benefits']);
        Route::post('/verify-purchase', [PremiumController::class, 'verifyPurchase']);
    });

    // Premium Users Routes
    Route::prefix('premium-users')->middleware('auth:sanctum')->group(function () {
        Route::get('/features', [PremiumController::class, 'premiumFeatures']);
        Route::get('/stats', [PremiumController::class, 'premiumStats']);
        Route::post('/incognito', [PremiumController::class, 'toggleIncognito']);
        Route::get('/see-who-liked-you', [PremiumController::class, 'seeWhoLikedYou']);
    });

    // Notification Routes
    Route::prefix('notifications')->middleware('auth:sanctum')->group(function () {
        Route::get('/', [NotificationController::class, 'index']);
        Route::post('/read-all', [NotificationController::class, 'readAll']);
        Route::put('{notification}/read', [NotificationController::class, 'markAsRead']);
        Route::delete('{notification}', [NotificationController::class, 'delete']);
        Route::get('/unread-count', [NotificationController::class, 'unreadCount']);
        Route::post('/settings', [NotificationController::class, 'updateSettings']);
        Route::get('/settings', [NotificationController::class, 'getSettings']);
    });

    // Visitor Routes
    Route::prefix('visitors')->middleware('auth:sanctum')->group(function () {
        Route::get('/', [VisitorController::class, 'index']);
        Route::get('/profile-visitors', [VisitorController::class, 'profileVisitors']);
        Route::post('/track', [VisitorController::class, 'trackVisit']);
        Route::get('/stats', [VisitorController::class, 'stats']);
        Route::delete('/clear', [VisitorController::class, 'clearHistory']);
    });

    // Boost Routes
    Route::prefix('boost')->middleware('auth:sanctum')->group(function () {
        Route::post('/activate', [BoostController::class, 'activate']);
        Route::get('/status', [BoostController::class, 'status']);
        Route::get('/history', [BoostController::class, 'history']);
        Route::get('/available', [BoostController::class, 'availableBoosts']);
        Route::post('/super-like', [BoostController::class, 'superLike']);
        Route::get('/super-likes-count', [BoostController::class, 'superLikesCount']);
    });

    // Additional Utility Routes
    Route::prefix('utility')->middleware('auth:sanctum')->group(function () {
        Route::get('/app-config', function () {
            return response()->json([
                'app_version' => config('app.version', '1.0.0'),
                'api_version' => 'v1',
                'features' => [
                    'boost' => true,
                    'premium' => true,
                    'super_likes' => true,
                    'incognito' => true,
                ]
            ]);
        });
        
        Route::post('/report-user', function (Request $request) {
            // User reporting logic
            return response()->json(['message' => 'User reported successfully']);
        });
        
        Route::post('/block-user', function (Request $request) {
            // User blocking logic
            return response()->json(['message' => 'User blocked successfully']);
        });
    });
});
