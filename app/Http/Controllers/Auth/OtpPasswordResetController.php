<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PasswordResetOtp;
use App\Models\User;
use App\Notifications\SendPasswordResetOtp;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OtpPasswordResetController extends Controller
{
    public function sendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['message' => 'If this email exists, we\'ve sent an OTP'], 200);
        }

        // Generate OTP (6 digits)
        $otp = rand(100000, 999999);

        // Delete any existing OTPs for this email
        PasswordResetOtp::where('email', $request->email)->delete();

        // Create new OTP record
        PasswordResetOtp::create([
            'email' => $request->email,
            'otp' => Hash::make($otp),
            'expires_at' => Carbon::now()->addMinutes(15),
        ]);

        // Send OTP to user
        $user->notify(new SendPasswordResetOtp($otp));

        return response()->json([
            'message' => 'OTP sent successfully',
            'expires_in' => 900 // 15 minutes in seconds
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|string|digits:6',
        ]);

        $otpRecord = PasswordResetOtp::where('email', $request->email)
            ->where('expires_at', '>', Carbon::now())
            ->first();

        if (!$otpRecord || !Hash::check($request->otp, $otpRecord->otp)) {
            return response()->json(['message' => 'Invalid or expired OTP'], 422);
        }

        // Generate a password reset token (this is what you asked about)
        $token = Str::random(60);

        // Store the token temporarily (you can use cache or a dedicated table)
        cache()->put('password_reset_' . $token, [
            'email' => $request->email,
            'otp_id' => $otpRecord->id,
        ], now()->addMinutes(15));

        return response()->json([
            'message' => 'OTP verified successfully',
            'reset_token' => $token,
            'expires_in' => 900 // 15 minutes in seconds
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'reset_token' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Retrieve the token data from cache
        $tokenData = cache()->get('password_reset_' . $request->reset_token);

        if (!$tokenData) {
            return response()->json(['message' => 'Invalid or expired reset token'], 422);
        }

        $user = User::where('email', $tokenData['email'])->first();

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        // Update password
        $user->password = Hash::make($request->password);
        $user->save();

        // Clean up
        PasswordResetOtp::where('email', $tokenData['email'])->delete();
        cache()->forget('password_reset_' . $request->reset_token);

        return response()->json(['message' => 'Password reset successfully']);
    }
}
