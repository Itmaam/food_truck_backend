<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;

use App\Enums\UserStatus;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Google\Client as GoogleClient;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;

use function Illuminate\Log\log;
use Firebase\JWT\JWT;
use Firebase\JWT\JWK;
class UserApiController extends Controller
{


    /**
     * Handle account deletion for authenticated user (soft delete using status)
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function deleteAccount(Request $request)
    {
        try {
            $user = $request->user();

            // Revoke all user tokens first
            $user->tokens()->delete();

            // Soft delete by setting status to DELETED instead of hard delete
            $user->update([
                'status' => UserStatus::DELETED->value
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Account deleted successfully'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete account',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    /**
     * Handle user login via email/password
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(Request $request)
    {
        // Validate request data
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        // Attempt authentication
        if (!Auth::attempt($request->only('email', 'password'))) {
            throw new Exception('The provided credentials are incorrect.');
        }

        // Get authenticated user
        $user = User::where('email', $request->email)->firstOrFail();

        // Check if user account is deleted
        if ($user->status === UserStatus::DELETED->value) {
            throw new Exception('This account has been deleted.');
        }

        // Check if user account is active
        if ($user->status !== UserStatus::ACTIVE->value) {
            throw new Exception('This account is not active.');
        }

        // Revoke all previous tokens (optional)
        $user->tokens()->delete();

        // Create new access token
        $token = $user->createToken('auth_token')->plainTextToken;

        // Return success response
        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'bearerToken' => $token,
            'refreshToken' => '',
            'user' => $user,

        ]);
    }

    /**
     * Handle user logout
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout(Request $request)
    {
        // Revoke the current user's token
        //$request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Successfully logged out'
        ]);
    }

    /**
     * Handle user registration via email/password
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function emailSignup(Request $request)
    {
        // Validate the request data
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => [
                'required',
                'confirmed',

            ],
        ]);

        // Return validation errors if any
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Create the user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'status' => UserStatus::ACTIVE->value
            ]);

            // Create access token
            $token = $user->createToken('auth_token')->plainTextToken;

            // Return success response
            return response()->json([
                'success' => true,
                'message' => 'User registered successfully',
                'data' => [
                    'user' => $user,
                    'access_token' => $token,
                    'token_type' => 'Bearer'
                ]
            ], 201);
        } catch (\Exception $e) {
            // Handle any exceptions
            return response()->json([
                'success' => false,
                'message' => 'Registration failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function authByGoogle(Request $request)
    {
        $idToken = $request->input('token');

        $clientId = '';
        $platform = $request->platform;
        if ($platform === 'android') {
            $clientId = env('GOOGLE_CLIENT_ID_ANDROID');
        }
        if ($platform === 'ios') {
            $clientId = env('GOOGLE_CLIENT_ID_IOS');
        }
        if ($platform === '') {
            return response()->json(['error' => 'Invalid platform'], 401);
        }

        // 1. Verify the Google ID token
        $client = new GoogleClient(['client_id' => $clientId]);
        $payload = $client->verifyIdToken($idToken);

        if (!$payload) {
            return response()->json(['error' => 'Invalid token'], 401);
        }
        // 2. Extract user data from payload
        $googleId = $payload['sub'];
        $email = $payload['email'];
        $name = $payload['name'] ?? '';
        $avatar = $payload['picture'] ?? '';

        // 3. Find or create user
        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'google_id' => $googleId,
                'name' => $name,
                'imagePath' => $avatar,
                'status' => UserStatus::ACTIVE->value,
                'email_verified_at' => Carbon::now(),
            ]
        );

        // 4. Create API token
        $token = $user->createToken('google-token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token
        ]);
    }

    public function appleLogin(Request $request)
{
    $identityToken = $request->input('identity_token');
    $authorizationCode = $request->input('authorization_code');

    if (!$identityToken) {
        return response()->json(['error' => 'Missing identity token'], 422);
    }

    // Decode JWT without verifying (to get `kid` and `alg`)
    $unverifiedHeader = json_decode(base64_decode(explode('.', $identityToken)[0]), true);
    $kid = $unverifiedHeader['kid'] ?? null;

    // Get Apple public keys
    $appleKeysResponse = Http::get('https://appleid.apple.com/auth/keys');
    $keys = $appleKeysResponse->json()['keys'];

    // Find the right key
    $publicKey = null;
    foreach ($keys as $key) {
        if ($key['kid'] === $kid) {
            $publicKey = $this->buildPublicKey($key);
            break;
        }
    }

    if (!$publicKey) {
        return response()->json(['error' => 'Invalid public key'], 400);
    }

    // Decode the token
    $decoded = JWT::decode($identityToken, $publicKey);

    // Use $decoded to get the Apple ID (sub), email, etc.
    $appleUserId = $decoded->sub;
    $email = $decoded->email ?? null;

     // 3. Find or create user
        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $request->name??'Apple User',
                'status' => UserStatus::ACTIVE->value,
                'email_verified_at' => Carbon::now(),
            ]
        );

        // 4. Create API token
        $token = $user->createToken('apple-token')->plainTextToken;

    // You can now find/create your local user and issue Sanctum token, etc.
    return response()->json([
        'apple_user_id' => $appleUserId,
        'token'=>$token,
        'email' => $email,
    ]);
}
private function buildPublicKey(array $key)
{
    $components = [
        'kty' => $key['kty'],
        'kid' => $key['kid'],
        'use' => $key['use'],
        'alg' => $key['alg'],
        'n'   => $key['n'],
        'e'   => $key['e'],
    ];

    $parsedKeys = \Firebase\JWT\JWK::parseKeySet(['keys' => [$components]]);

    // Apple keys are indexed by their 'kid' in parseKeySet result
    $kid = $key['kid'];
    if (!isset($parsedKeys[$kid])) {
        throw new \Exception("Public key for kid {$kid} not found.");
    }

    return $parsedKeys[$kid]; // This is a \Firebase\JWT\Key object, not a raw PEM string
}

}
