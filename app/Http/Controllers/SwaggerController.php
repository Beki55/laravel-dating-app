<?php

namespace App\Http\Controllers;

/**
 * @OA\Info(
 *     title="Dating App API",
 *     version="1.0.0",
 *     description="A comprehensive dating application API"
 * )
 *
 * @OA\Server(
 *     url="http://localhost:8001/api/v1"
 * )
 *
 * @OA\PathItem(
 *     path="/auth/register"
 * )
 *
 * @OA\Post(
 *     path="/auth/register",
 *     summary="Register a new user",
 *     tags={"Authentication"},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"name","email","password","password_confirmation","birth_date","gender"},
 *             @OA\Property(property="name", type="string", example="John Doe"),
 *             @OA\Property(property="email", type="string", format="email", example="john@example.com"),
 *             @OA\Property(property="password", type="string", format="password", example="password123"),
 *             @OA\Property(property="password_confirmation", type="string", format="password", example="password123"),
 *             @OA\Property(property="phone", type="string", example="+1234567890"),
 *             @OA\Property(property="birth_date", type="string", format="date", example="1990-01-01"),
 *             @OA\Property(property="gender", type="string", enum={"male","female","other"}, example="male")
 *         )
 *     ),
 *     @OA\Response(
 *         response=201,
 *         description="User registered successfully",
 *         @OA\JsonContent(
 *             @OA\Property(property="user", type="object"),
 *             @OA\Property(property="token", type="string", example="1|abc123..."),
 *             @OA\Property(property="token_type", type="string", example="Bearer")
 *         )
 *     ),
 *     @OA\Response(
 *         response=422,
 *         description="Validation error"
 *     )
 * )
 *
 * @OA\Post(
 *     path="/auth/login",
 *     summary="Login user",
 *     tags={"Authentication"},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"email","password"},
 *             @OA\Property(property="email", type="string", format="email", example="john@example.com"),
 *             @OA\Property(property="password", type="string", format="password", example="password123")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Login successful",
 *         @OA\JsonContent(
 *             @OA\Property(property="user", type="object"),
 *             @OA\Property(property="token", type="string", example="1|abc123..."),
 *             @OA\Property(property="token_type", type="string", example="Bearer")
 *         )
 *     ),
 *     @OA\Response(
 *         response=401,
 *         description="Invalid credentials"
 *     )
 * )
 *
 * @OA\Get(
 *     path="/users/discover",
 *     summary="Discover users",
 *     tags={"Users"},
 *     security={{"bearerAuth": {}}},
 *     @OA\Response(
 *         response=200,
 *         description="List of discoverable users",
 *         @OA\JsonContent(
 *             type="array",
 *             @OA\Items(type="object")
 *         )
 *     )
 * )
 *
 * @OA\Post(
 *     path="/swipes",
 *     summary="Swipe a user",
 *     tags={"Swipes"},
 *     security={{"bearerAuth": {}}},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"swiped_id","type"},
 *             @OA\Property(property="swiped_id", type="integer", example=123),
 *             @OA\Property(property="type", type="string", enum={"like","pass","super_like"}, example="like")
 *         )
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="Swipe recorded successfully",
 *         @OA\JsonContent(
 *             @OA\Property(property="swipe", type="object"),
 *             @OA\Property(property="match", type="object", nullable=true)
 *         )
 *     )
 * )
 *
 * @OA\Get(
 *     path="/matches",
 *     summary="Get user matches",
 *     tags={"Matches"},
 *     security={{"bearerAuth": {}}},
 *     @OA\Response(
 *         response=200,
 *         description="List of matches",
 *         @OA\JsonContent(
 *             type="array",
 *             @OA\Items(type="object")
 *         )
 *     )
 * )
 *
 * @OA\Get(
 *     path="/matches/conversations",
 *     summary="Get match conversations",
 *     tags={"Matches"},
 *     security={{"bearerAuth": {}}},
 *     @OA\Response(
 *         response=200,
 *         description="List of conversations",
 *         @OA\JsonContent(
 *             type="array",
 *             @OA\Items(type="object")
 *         )
 *     )
 * )
 *
 * @OA\Get(
 *     path="/messages/conversations",
 *     summary="Get message conversations",
 *     tags={"Messages"},
 *     security={{"bearerAuth": {}}},
 *     @OA\Response(
 *         response=200,
 *         description="List of conversations",
 *         @OA\JsonContent(
 *             type="array",
 *             @OA\Items(type="object")
 *         )
 *     )
 * )
 *
 * @OA\Components(
 *     @OA\SecurityScheme(
 *         securityScheme="bearerAuth",
 *         type="http",
 *         scheme="bearer",
 *         bearerFormat="JWT"
 *     )
 * )
 */
class SwaggerController extends Controller
{
    // This controller is only for Swagger documentation
}
