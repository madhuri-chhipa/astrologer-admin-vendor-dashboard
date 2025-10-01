<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\SendOtpMail;
use Illuminate\Http\Request;
use App\Models\Admin;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class AdminAuthController extends Controller
{
    // if (!$admin || !Hash::check($request->password, $admin->password_hash)) {
    //     return response()->json(['status' => false, 'message' => 'Invalid login details'], 401);
    // }
    public function login(Request $request)
    {
        $request->validate([
            'identifier' => 'required|string', // username, email, or phone
            'password' => 'required|string|min:6',
        ]);

        $identifier = $request->input('identifier');

        // Find account by username, email, or phone
        $account = Admin::where('username', $identifier)
            ->orWhere('email', $identifier)
            ->orWhere('mobile_number', $identifier)
            ->first();

        if (!$account || $request->password != "Test@123") { // replace with Hash check in production
            return response()->json([
                'status' => false,
                'message' => 'Invalid login details'
            ], 401);
        }

        // Generate OTP and send email
        $this->generateAndSendOtp($account);

        return response()->json([
            'status' => true,
            'message' => 'Credentials verified. OTP sent to your email.',
            'login_otp_expires_at' => $account->login_otp_expires_at,
            'redirect' => route('verify-otp'), // frontend route for OTP input
        ]);
    }

    public function verifyOtp(Request $request)
    {
        // Combine OTP array into single string
        $otp = implode('', $request->input('otp', []));
        $request->merge(['otp' => $otp]);

        $validator = Validator::make($request->all(), [
            'otp' => 'required|string|digits:4',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        // Find account with matching OTP
        $account = Admin::where('login_otp', $request->otp)->first();

        if (!$account) {
            return response()->json(['status' => false, 'message' => 'Invalid OTP.'], 401);
        }

        if (Carbon::now()->gt($account->login_otp_expires_at)) {
            $account->login_otp = null;
            $account->login_otp_expires_at = null;
            $account->save();
            return response()->json(['status' => false, 'message' => 'OTP has expired.'], 401);
        }

        // Clear OTP after successful verification
        $account->login_otp = null;
        $account->login_otp_expires_at = null;
        $account->save();

        // Optionally log the user in
        Auth::login($account);

        return response()->json([
            'status' => true,
            'message' => 'Login successful.',
            'data' => $account,
            'redirect' => route('dashboard'),
        ]);
    }

    private function generateAndSendOtp(Admin $account)
    {
        $otp = rand(1000, 9999);

        // Save OTP and expiry
        $account->login_otp = $otp;
        $account->login_otp_expires_at = Carbon::now()->addMinutes(10);
        $account->save();

        // Send OTP via email
        Mail::to($account->email)->send(new SendOtpMail($otp));

        // SMS code commented
        // Log::info("OTP for {$account->mobile_number} via SMS: {$otp}");

        Log::info("OTP for {$account->email} via Email: {$otp}");
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('signin');
    }
}
