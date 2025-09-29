<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Astrologer;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use App\Mail\SendOtpMail;
use Illuminate\Support\Facades\Mail;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    /**
     * Step 1 of 2FA: Authenticate with password and send OTP.
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone_number' => 'required_without:email|prohibits:email|string',
            'email' => 'required_without:phone_number|prohibits:phone_number|email',
            'password' => 'required|string|min:6',
            'type' => 'required|in:user,astrologer',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $model = $this->getModel($request->type);
        $identifierField = $request->has('phone_number') ? 'phone_number' : 'email';
        $identifierValue = $request->input($identifierField);

        $account = $model::where($identifierField, $identifierValue)->first();

        if (!$account) {
            return response()->json(['status' => false, 'message' => 'Account not found. Please sign-up'], 404);
        }

        if (!Hash::check($request->password, $account->password)) {
            return response()->json(['status' => false, 'message' => 'Invalid credentials.'], 401);
        }
        if ($account->status != 1) {
            return response()->json(['status' => false, 'message' => 'Account not Active. Please Contact To Admin.'], 403);
        }
        if ($account->is_verified != 1) {
            return response()->json(['status' => false, 'message' => 'Account not verified. Please verify your account first.'], 403);
        }


        // Credentials are correct, now send OTP
        $this->generateAndSendOtp($account, $request);

        $identifierField = $request->has('phone_number') ? 'phone number' : 'email';
        return response()->json([
            'status' => true,
            'message' => "Credentials verified. OTP sent to your {$identifierField}.",
            'login_otp_expires_at' => $account->login_otp_expires_at,
        ]);
    }

    /**
     * Step 2: Verify OTP and issue JWT token.
     */
    public function verifyOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone_number' => 'required_without:email|prohibits:email|string',
            'email' => 'required_without:phone_number|prohibits:phone_number|email',
            'otp' => 'required|string|digits:4',
            'type' => 'required|in:user,astrologer',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $model = $this->getModel($request->type);
        $identifierField = $request->has('phone_number') ? 'phone_number' : 'email';
        $identifierValue = $request->input($identifierField);

        $account = $model::where($identifierField, $identifierValue)
            ->where('login_otp', $request->otp)
            ->first();

        if (!$account) {
            return response()->json(['status' => false, 'message' => 'Invalid OTP.'], 401);
        }

        if (Carbon::now()->gt($account->login_otp_expires_at)) {
            $account->login_otp = null;
            $account->login_otp_expires_at = null;
            $account->save();
            return response()->json(['status' => false, 'message' => 'OTP has expired.'], 401);
        }

        try {
            $token = JWTAuth::fromUser($account);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Could not generate access token.',
                'error' => $e->getMessage()
            ], 500);
        }

        // 7️⃣ Token expiry for response (optional)
        $expiresAt = Carbon::now()->addMinutes((int) config('jwt.ttl'))->toDateTimeString();

        return response()->json([
            'status' => true,
            'message' => 'Login successful.',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'expires_at' => $expiresAt,
            'data' => $account
        ]);
    }
    public function signup(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:user,astrologer',
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'required_without:phone_number|email|nullable',
            'phone_number' => 'required_without:email|string|nullable|digits:10',
            'password' => 'required|string|min:6|confirmed', // expects password_confirmation
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $model = $this->getModel($request->type);
        if ($request->filled('email')) {
            $exists = $model::where('email', $request->email)->exists();
            if ($exists) {
                return response()->json([
                    'status' => false,
                    'message' => 'An account with this email already exists.'
                ], 409);
            }
        }

        if ($request->filled('phone_number')) {
            $exists = $model::where('phone_number', $request->phone_number)->exists();
            if ($exists) {
                return response()->json([
                    'status' => false,
                    'message' => 'An account with this phone number already exists.'
                ], 409);
            }
        }
        $data = $request->only([
            'first_name', 'last_name', 'name', 'email', 'phone_number', 'password'
        ]);
        $data['password'] = Hash::make($request->password);
        $data['is_verified'] = 0;

        $account = $model::create($data);

        // Send OTP
        $this->generateAndSendOtp($account, $request);

        return response()->json([
            'status' => true,
            'message' => 'Account created. Please verify OTP to activate your account.',
            'data' => $account
        ]);
    }

    /**
     * Step 2: Verify OTP after signup
     */
    public function verifySignupOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:user,astrologer',
            'email' => 'required_without:phone_number|email|nullable',
            'phone_number' => 'required_without:email|string|nullable|digits:10',
            'otp' => 'required|string|digits:4',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $model = $this->getModel($request->type);
        $identifierField = $request->has('email') ? 'email' : 'phone_number';
        $identifierValue = $request->input($identifierField);

        $account = $model::where($identifierField, $identifierValue)
            ->where('login_otp', $request->otp)
            ->first();

        if (!$account) {
            return response()->json(['status' => false, 'message' => 'Invalid OTP.'], 401);
        }

        if ($account->login_otp_expires_at) {
            try {
                $otpExpiry = Carbon::parse($account->login_otp_expires_at);
                if (Carbon::now()->gt($otpExpiry)) {
                    return response()->json(['status' => false, 'message' => 'OTP expired.'], 401);
                }
            } catch (\Exception $e) {
                return response()->json(['status' => false, 'message' => 'Invalid OTP expiry date.'], 500);
            }
        }


        // ✅ Mark as verified
        $account->is_verified = 1;
        $account->login_otp = null;
        $account->login_otp_expires_at = null;
        $account->save();

        // ✅ Token expiry (from config/jwt.php → `ttl` in minutes)
        try {
            $token = JWTAuth::fromUser($account);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Could not generate access token.',
                'error' => $e->getMessage()
            ], 500);
        }

        // 7️⃣ Token expiry for response (optional)
        $expiresAt = Carbon::now()->addMinutes((int) config('jwt.ttl'))->toDateTimeString();

        return response()->json([
            'status' => true,
            'message' => 'Account verified and login successful.',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'expires_at' => $expiresAt,
            'data' => $account
        ]);
    }
    public function resendOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type' => 'required|in:user,astrologer',
            'email' => 'nullable|email|required_without:phone_number',
            'phone_number' => 'nullable|digits:10|required_without:email',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $model = $this->getModel($request->type);

        $account = $model::where(function ($query) use ($request) {
            if ($request->filled('email')) {
                $query->where('email', $request->email);
            }
            if ($request->filled('phone_number')) {
                $query->orWhere('phone_number', $request->phone_number);
            }
        })->first();

        if (!$account) {
            return response()->json([
                'status' => false,
                'message' => 'Account not found with given details.'
            ], 404);
        }

        // Re-generate & send OTP
        $this->generateAndSendOtp($account, $request);

        return response()->json([
            'status' => true,
            'message' => 'A new OTP has been sent.'
        ]);
    }

    /**
     * Log out the user/astrologer.
     */
    public function logout(Request $request)
    {
        try {
            JWTAuth::invalidate(JWTAuth::getToken());
            return response()->json(['status' => true, 'message' => 'Successfully logged out.']);
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => 'Failed to logout, token invalid.'], 500);
        }
    }

    // --- Helper Methods ---

    private function getModel(string $type)
    {
        return $type === 'user' ? new User() : ($type === 'astrologer' ? new Astrologer() : null);
    }

    private function findOrCreateAccount(Request $request)
    {
        $model = $this->getModel($request->type);
        $identifierField = $request->has('phone_number') ? 'phone_number' : 'email';
        $identifierValue = $request->input($identifierField);
        return $model::firstOrCreate([$identifierField => $identifierValue]);
    }

    private function generateAndSendOtp($account, Request $request)
    {
        $otp = rand(1000, 9999);
        //$messageMedium = $request->has('email') ? 'Email' : 'SMS';
        //$identifierValue = $request->input($request->has('phone_number') ? 'phone_number' : 'email');
        $messageMedium='Email';
        $identifierValue = $account->email;
        // Save OTP
        $account->login_otp = $otp;
        $account->login_otp_expires_at = Carbon::now()->addMinutes(10);
        $account->save();

        if ($messageMedium == 'Email') {
            // Send email using SMTP
            Mail::to($identifierValue)->send(new SendOtpMail($otp));
        } else {
            // TODO: Integrate SMS gateway
            Log::info("OTP for {$identifierValue} ({$request->type}) via SMS: {$otp}");
        }

        Log::info("OTP for {$identifierValue} ({$request->type}) via {$messageMedium}: {$otp}");
    }

    public function getData(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|string',
            'type' => 'required|in:user,astrologer',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $model = $this->getModel($request->type);
        $account = $model::where('id', $request->id)->first();
        if (!$account) {
            return response()->json(['status' => false, 'message' => 'Data Not Found Please check User/Astrologer.'], 401);
        }
        return response()->json([
            'status' => true,
            'message' => 'Fetch successful.',
            'data' => $account
        ]);
    }
}
