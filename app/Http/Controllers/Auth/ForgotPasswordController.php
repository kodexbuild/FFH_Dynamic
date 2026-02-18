<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\PasswordResetOtpMail;
use App\Models\ResetPassword;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{

    // Show email/phone input form
    public function showEmailForm()
    {
        return view('auth.passwords.email');
    }




    // Submit email/phone and send OTP
    public function submitEmail(Request $request)
    {
        $request->validate([
            'email_or_phone' => 'required|string',
        ]);

        $input = $request->email_or_phone;

        // Check if input is email or phone
        $user = User::where('email', $input)
            ->orWhere('phone', $input)
            ->first();

        if (!$user) {
            return back()->withErrors(['email_or_phone' => 'User not found with this email or phone number.']);
        }

        // Generate 6-digit OTP
        $otp = rand(100000, 999999);

        // Generate unique token
        $token = Str::random(64);

        // Delete any existing reset password requests for this user
        ResetPassword::where('user_id', $user->id)->delete();

        // Create new reset password record
        ResetPassword::create([
            'user_id' => $user->id,
            'code' => $otp,
            'status' => 'pending',
            'token' => $token,
            'expires_at' => Carbon::now()->addMinutes(10), // OTP expires in 10 minutes
            'attempts' => 0,
        ]);

        // Send OTP via email
        Mail::to($user->email)->send(new PasswordResetOtpMail($user, $otp));

        return redirect()->route('confirm.code', $token)
            ->with('success', 'OTP has been sent to your email address.');
    }


    // Show OTP confirmation form
    public function showConfirmCodeForm($token)
    {
        $resetPassword = ResetPassword::where('token', $token)
            ->where('status', 'pending')
            ->first();

        if (!$resetPassword) {
            return redirect()->route('request.password')
                ->withErrors(['error' => 'Invalid or expired reset token.']);
        }

        // Check if OTP has expired
        if (Carbon::now()->gt($resetPassword->expires_at)) {
            return redirect()->route('request.password')
                ->withErrors(['error' => 'OTP has expired. Please request a new one.']);
        }

        // Check for lockout (5 failed attempts = 15 minutes lockout)
        $isLockedOut = false;
        $lockoutExpires = 0;

        if ($resetPassword->attempts >= 5 && $resetPassword->lockout_until) {
            if (Carbon::now()->lt($resetPassword->lockout_until)) {
                $isLockedOut = true;
                $lockoutExpires = $resetPassword->lockout_until->timestamp;
            } else {
                // Reset attempts after lockout expires
                $resetPassword->attempts = 0;
                $resetPassword->lockout_until = null;
                $resetPassword->save();
            }
        }

        $user = User::find($resetPassword->user_id);
        $maskedEmail = $this->maskEmail($user->email);

        return view('auth.passwords.confirm-code', [
            'token' => $token,
            'maskedEmail' => $maskedEmail,
            'otp_expires_at_unix' => $resetPassword->expires_at->timestamp,
            'isLockedOut' => $isLockedOut,
            'lockoutExpires' => $lockoutExpires,
        ]);
    }


    // Verify password OTP
    public function verifyPasswordOtp(Request $request, $token)
    {
        $request->validate([
            'otp' => 'required|array|size:6',
            'otp.*' => 'required|digits:1',
        ]);

        $otp = implode('', $request->otp);

        $resetPassword = ResetPassword::where('token', $token)
            ->where('status', 'pending')
            ->first();

        if (!$resetPassword) {
            return back()->withErrors(['error' => 'Invalid or expired reset token.']);
        }

        // Store the original expiry time
        $originalExpiry = $resetPassword->expires_at;

        // Check for lockout
        if ($resetPassword->attempts >= 5 && $resetPassword->lockout_until) {
            if (Carbon::now()->lt($resetPassword->lockout_until)) {
                return back()->withErrors(['error' => 'Too many failed attempts. Please try again later.']);
            } else {
                // Reset attempts after lockout expires
                $resetPassword->attempts = 0;
                $resetPassword->lockout_until = null;
                $resetPassword->expires_at = $originalExpiry;
                $resetPassword->save();
            }
        }

        // Check if OTP has expired
        if (Carbon::now()->gt($originalExpiry)) {
            return back()->withErrors(['error' => 'OTP has expired. Please request a new one.']);
        }

        if ($resetPassword->code != $otp) {
            $attempts = $resetPassword->attempts + 1;
            $attemptsLeft = 5 - $attempts;

            // Update attempts and lockout if necessary
            $resetPassword->attempts = $attempts;

            // Lock out after 5 failed attempts
            if ($attempts >= 5) {
                $resetPassword->lockout_until = Carbon::now()->addMinutes(15);
            }

            // Preserve the original expiry time
            $resetPassword->expires_at = $originalExpiry;
            $resetPassword->save();

            return back()->withErrors(['error' => 'Invalid OTP.'])
                ->with('attempts_left', $attemptsLeft > 0 ? $attemptsLeft : 0);
        }

        // OTP is correct, mark as verified
        $resetPassword->status = 'verified';
        $resetPassword->expires_at = $originalExpiry;
        $resetPassword->save();

        return redirect()->route('password.reset.form', $token)
            ->with('success', 'OTP verified successfully. Please set your new password.');
    }




    // Resend OTP
    public function resendOtp($token)
    {
        $resetPassword = ResetPassword::where('token', $token)
            ->where('status', 'pending')
            ->first();

        if (!$resetPassword) {
            return back()->withErrors(['error' => 'Invalid or expired reset token.']);
        }

        $user = User::find($resetPassword->user_id);

        // Generate new OTP
        $otp = rand(100000, 999999);

        // Update reset password record
        $resetPassword->update([
            'code' => $otp,
            'expires_at' => Carbon::now()->addMinutes(10),
            'attempts' => 0,
            'lockout_until' => null,
        ]);

        // Send OTP via email
        Mail::to($user->email)->send(new PasswordResetOtpMail($user, $otp));

        return back()->with('success', 'A new OTP has been sent to your email address.');
    }

    // Show reset password form
    public function showResetPasswordForm($token)
    {
        $resetPassword = ResetPassword::where('token', $token)
            ->where('status', 'verified')
            ->first();

        if (!$resetPassword) {
            return redirect()->route('request.password')
                ->withErrors(['error' => 'Invalid or expired reset token.']);
        }

        return view('auth.passwords.reset', ['token' => $token]);
    }

    // Submit new password
    public function submitResetPassword(Request $request, $token)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $resetPassword = ResetPassword::where('token', $token)
            ->where('status', 'verified')
            ->first();

        if (!$resetPassword) {
            return back()->withErrors(['error' => 'Invalid or expired reset token.']);
        }

        $user = User::find($resetPassword->user_id);

        // Update user password
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        // Mark reset password as completed
        $resetPassword->update(['status' => 'completed']);

        return redirect()->route('login.form')
            ->with('success', 'Password reset successfully. Please login with your new password.');
    }

    // Helper function to mask email
    private function maskEmail($email)
    {
        $parts = explode('@', $email);
        $name = $parts[0];
        $domain = $parts[1];

        $nameLength = strlen($name);
        if ($nameLength <= 2) {
            $maskedName = str_repeat('*', $nameLength);
        } else {
            $visibleChars = min(2, floor($nameLength / 3));
            $maskedName = substr($name, 0, $visibleChars) . str_repeat('*', $nameLength - $visibleChars);
        }

        return $maskedName . '@' . $domain;
    }
}
