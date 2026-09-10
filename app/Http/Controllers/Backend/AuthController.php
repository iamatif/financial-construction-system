<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Mail\TwoFactorMail;
use App\Mail\PasswordResetMail;

class AuthController
{
    public function getloginpage() {
        return view('backend.auth.login');
    }

    public function submitlogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) { 
            $request->session()->regenerate();  

            $twoFactorEnabled = filter_var(\App\Models\AppSetting::get('two_factor_enabled', true), FILTER_VALIDATE_BOOLEAN);

            if ($twoFactorEnabled) {
                $otp = random_int(100000, 999999);
                session(['2fa_code' => $otp]);
                session(['2fa_expires_at' => Carbon::now()->addMinutes(10)->timestamp]);
                session(['2fa_verified' => false]);
                session(['2fa_attempts' => 0]);

                $userEmail = Auth::user()->email;
                $displayName = Auth::user()->name ?? Auth::user()->username ?? null;
                Mail::to($userEmail)->send(new TwoFactorMail($otp, $displayName));

                return redirect()->route('twofactor');
            }

            session(['2fa_verified' => true]);
            return redirect()->route('dashboard');
        }
        return back()->withErrors(['error' => 'Email or Password incorrect!']);
    }

    // Two Factor Verification Logic
    public function verifyTwoFactor(Request $request)
    {
        $request->validate(['otp' => 'required']);

        $expiresAt = session('2fa_expires_at', 0);
        $code = session('2fa_code');

        if ($expiresAt < Carbon::now()->timestamp || $code === null) {
            session()->forget(['2fa_code', '2fa_expires_at', '2fa_attempts']);
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->withErrors(['error' => 'Code expired. Please login again.']);
        }

        if ((string) $request->otp === (string) $code) {
            session(['2fa_verified' => true]);
            session()->forget(['2fa_code', '2fa_expires_at', '2fa_attempts']);
            return redirect()->route('dashboard');
        }

        session(['2fa_attempts' => (int) session('2fa_attempts', 0) + 1]);

        if (session('2fa_attempts') >= 5) {
            session()->forget(['2fa_code', '2fa_expires_at', '2fa_attempts']);
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->withErrors(['error' => 'Too many attempts. Please login again.']);
        }

        return back()->withErrors(['error' => 'Invalid OTP Code!']);
    }

    // --- FORGOT PASSWORD LOGIC ---
    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']);
        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            ['token' => $token, 'created_at' => Carbon::now()]
        );

        $user = DB::table('users')->where('email', $request->email)->first();
        $userName = $user ? $user->name : null;

        Mail::to($request->email)->send(new PasswordResetMail($token, $userName));

        return back()->with('status', 'Reset link sent to your email!');
    }

    public function showResetForm($token) {
        return view('backend.auth.resetpassword', ['token' => $token]);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => 'required|confirmed|min:8',
        ]);

        $check = DB::table('password_reset_tokens')
                    ->where(['email' => $request->email, 'token' => $request->token])
                    ->first();

        if(!$check) return back()->withErrors(['email' => 'Invalid or expired reset token!']);

        // Token expiry (60 minutes)
        if (Carbon::parse($check->created_at)->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return back()->withErrors(['email' => 'Reset link has expired. Please request a new one.']);
        }

        // Password update karein
        $user = DB::table('users')->where('email', $request->email)->first();
        DB::table('users')->where('email', $request->email)
                          ->update(['password' => Hash::make($request->password)]);

        // Token delete karein
        DB::table('password_reset_tokens')->where(['email' => $request->email])->delete();

        // Log a notification for the password change
        if ($user) {
            \App\Models\activity_log::create([
                'user_id' => $user->id,
                'action' => 'updated',
                'model_id' => (string) $user->id,
                'model_name' => 'user',
                'old_values' => json_encode(['password_changed' => true]),
                'new_values' => json_encode(['password_reset_at' => Carbon::now()->toDateTimeString()]),
                'ip_address' => $request->ip(),
            ]);
        }

        return redirect()->route('login')->with('status', 'Password updated successfully! Please login with your new password.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function getresetoasswordpage() {
        return view('backend.auth.resetpassword', ['token' => null]);
    }

    public function gettwofactorpage() {
        return view('backend.auth.twofactor');
    }
}