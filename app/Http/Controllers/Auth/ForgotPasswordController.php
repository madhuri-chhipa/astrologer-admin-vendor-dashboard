<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\SendOtpMail;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    public function create()
    {
        return view('auth.passrecover.forgot-password');
    }
    public function showForgotForm()
    {
        return view('auth.passrecover.forgot-password');
    }
    public function sendResetOtp(Request $request)
    {
        // Step 1: Validate email
        $request->validate(['email' => 'required|email']);

        // Step 2: Find user in database
        $account = Admin::where('email', $request->email)->first();
        if (!$account) {
            return back()->with('error', 'No account found with this email.');
        }

        // Step 3: Generate 4-digit OTP
        $otp = rand(1000, 9999);
        $account->reset_otp = $otp;
        $account->reset_otp_expires_at = now()->addMinutes(10);
        $account->save();

        // Step 4: Send OTP email
        Mail::to($account->email)->send(new SendOtpMail($otp));

        // Step 5: Redirect to verify OTP page
        session(['reset_email' => $account->email]);
        return redirect()->route('password.verifyOtp')->with('status', 'OTP sent to your email.');
    }
    public function showVerifyOtpForm()
    {
        if (!session('reset_email')) {
            return redirect()->route('password.request')->with('error', 'Please enter your email first.');
        }

        return view('auth.passrecover.verify-reset-otp');
    }
    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => 'required|digits:4']);

        $email = session('reset_email');
        $account = Admin::where('email', $email)
            ->where('reset_otp', $request->otp)
            ->first();

        if (!$account) {
            return back()->with('error', 'Invalid OTP.');
        }

        if (now()->gt($account->reset_otp_expires_at)) {
            return back()->with('error', 'OTP has expired.');
        }

        // Mark OTP verified
        session(['otp_verified' => true]);
        return redirect()->route('password.resetForm');
    }
    public function showResetForm()
    {
        if (!session('otp_verified')) {
            return redirect()->route('password.request')->with('error', 'Please verify OTP first.');
        }

        return view('auth.passrecover.reset-password');
    }
    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        $email = $request->email;
        $account = Admin::where('email', $email)->first();
        $account->password_hash = Hash::make($request->password);
        $account->reset_otp = null;
        $account->reset_otp_expires_at = null;
        $account->save();

        session()->forget(['reset_email', 'otp_verified']);

        return redirect()->route('signin')->with('status', 'Password reset successfully!');
    }
}
