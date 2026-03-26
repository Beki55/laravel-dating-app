<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\EmailVerification;
use App\Services\EmailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * @OA\Post(
     *      path="/auth/register",
     *      summary="Register a new user",
     *      tags={"Authentication"},
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(
     *              required={"name","email","password","password_confirmation","birth_date","gender"},
     *              @OA\Property(property="name", type="string", example="John Doe"),
     *              @OA\Property(property="email", type="string", format="email", example="john@example.com"),
     *              @OA\Property(property="password", type="string", format="password", example="password123"),
     *              @OA\Property(property="password_confirmation", type="string", format="password", example="password123"),
     *              @OA\Property(property="phone", type="string", example="+1234567890"),
     *              @OA\Property(property="birth_date", type="string", format="date", example="1990-01-01"),
     *              @OA\Property(property="gender", type="string", enum={"male","female","other"}, example="male")
     *          )
     *      ),
     *      @OA\Response(
     *          response=201,
     *          description="User registered successfully",
     *          @OA\JsonContent(
     *              @OA\Property(property="user", type="object"),
     *              @OA\Property(property="token", type="string", example="1|abc123..."),
     *              @OA\Property(property="token_type", type="string", example="Bearer")
     *          )
     *      ),
     *      @OA\Response(
     *          response=422,
     *          description="Validation error"
     *      )
     * )
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'birth_date' => 'required|date|before:today',
            'gender' => 'required|in:male,female,other',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Generate OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = now()->addMinutes(10);

        // Clean up any existing OTPs for this email
        EmailVerification::where('email', $request->email)->delete();

        // Store OTP
        EmailVerification::create([
            'email' => $request->email,
            'otp' => $otp,
            'expires_at' => $expiresAt,
            'registration_data' => $request->only(['name', 'email', 'password', 'phone', 'birth_date', 'gender']),
        ]);

        // Send OTP email
        $emailSent = EmailService::sendOtp($request->email, $otp);

        $response = [
            'message' => $emailSent ? 'OTP sent to your email. Please verify to complete registration.' : 'Email sending failed. Please use the OTP below to verify.',
            'email' => $request->email,
        ];

        // Always include OTP for testing (remove this in production)
        $response['otp'] = $otp;
        $response['note'] = 'Testing mode: OTP included. In production, this will be sent via email.';

        return response()->json($response);
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json(['message' => 'Invalid login credentials'], 401);
        }

        $user = User::where('email', $request->email)->first();
        
        // Check if user is verified
        if (!$user->is_verified) {
            Auth::logout();
            return response()->json(['message' => 'Please verify your email before logging in'], 403);
        }
        
        $user->update(['last_active' => now()]);
        
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Successfully logged out']);
    }

    public function me(Request $request)
    {
        return response()->json($request->user());
    }

    public function refresh(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        $token = $request->user()->createToken('auth_token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    public function forgotPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $token = Str::random(60);
        
        // This would typically send an email with the reset token
        // For now, we'll just return success
        
        return response()->json(['message' => 'Password reset email sent']);
    }

    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users',
            'token' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // This would typically verify the token and reset the password
        // For now, we'll just return success
        
        return response()->json(['message' => 'Password reset successfully']);
    }

    public function verifyEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'otp' => 'required|string|size:6',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Find valid OTP record
        $emailVerification = EmailVerification::where('email', $request->email)
            ->where('otp', $request->otp)
            ->where('verified', false)
            ->where('expires_at', '>', now())
            ->first();

        if (!$emailVerification) {
            return response()->json(['message' => 'Invalid or expired OTP'], 400);
        }

        // Mark OTP as verified
        $emailVerification->update(['verified' => true]);

        // Check if user exists
        $user = User::where('email', $request->email)->first();
        
        if (!$user && $emailVerification->registration_data) {
            // Create new user from registration data
            $registrationData = $emailVerification->registration_data;
            $user = User::create([
                'name' => $registrationData['name'],
                'email' => $registrationData['email'],
                'password' => Hash::make($registrationData['password']),
                'phone' => $registrationData['phone'],
                'birth_date' => $registrationData['birth_date'],
                'gender' => $registrationData['gender'],
                'is_verified' => true,
            ]);
        } elseif ($user) {
            // Mark existing user as verified
            $user->update(['is_verified' => true]);
        }

        // Generate auth token
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Email verified successfully',
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer',
        ]);
    }

    public function resendVerification(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Check if there's pending registration data or existing user
        $hasPendingRegistration = session()->has('registration_data');
        $user = User::where('email', $request->email)->first();

        if (!$hasPendingRegistration && !$user) {
            return response()->json(['message' => 'No pending registration found for this email'], 404);
        }

        // Generate new OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = now()->addMinutes(10);

        // Clean up existing OTPs
        EmailVerification::where('email', $request->email)->delete();

        // Store new OTP
        EmailVerification::create([
            'email' => $request->email,
            'otp' => $otp,
            'expires_at' => $expiresAt,
        ]);

        // Send OTP email
        $emailSent = EmailService::sendOtp($request->email, $otp);

        $response = [
            'message' => $emailSent ? 'OTP resent to your email' : 'Email sending failed. Please use the OTP below to verify.',
        ];

        // Always include OTP for testing (remove this in production)
        $response['otp'] = $otp;
        $response['note'] = 'Testing mode: OTP included. In production, this will be sent via email.';

        return response()->json($response);
    }
}
