<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::get();

        return response()->json([
            'status' => true,
            'message' => 'User list fetched successfully.',
            'data' => $users
        ]);
    }
    /**
     * Update user profile details
     */
    public function updateProfile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id'            => 'required|exists:users,id',
            'first_name'    => 'nullable|string|max:100',
            'last_name'     => 'nullable|string|max:100',
            'email'         => 'nullable|email|unique:users,email,' . $request->id,
            'phone_number'  => 'nullable|string|max:15|unique:users,phone_number,' . $request->id,
            'gender'        => 'nullable|in:male,female,other',
            'address_line_1' => 'nullable|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'city'          => 'nullable|string|max:100',
            'state'         => 'nullable|string|max:100',
            'pincode'       => 'nullable|string|max:20',
            'country'       => 'nullable|string|max:100',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }


        $user = User::find($request->id);

        // ✅ Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo) {
                $oldPath = public_path(parse_url($user->profile_photo, PHP_URL_PATH));
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            $file = $request->file('profile_photo');
            $filename = uniqid('user_') . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('users'), $filename);
            $user->profile_photo = asset('users/' . $filename);
        } else {
            $user->profile_photo = $user->profile_photo;
        }
        
        // ✅ Update other fields
        $user->fill($request->except(['id', 'profile_photo', 'password', 'is_verified', 'login_otp', 'login_otp_expires_at']));
        $user->save();

        return response()->json([
            'status'  => true,
            'message' => 'User details updated successfully',
            'data'    => $user->fresh()
        ]);
    }
    /**
     * Change password
     */
    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id'              => 'required|exists:users,id',
            'current_password' => 'required|string',
            'new_password'    => 'required|string|min:6|confirmed', // confirm with new_password_confirmation
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $user = User::find($request->id);

        // ✅ Verify old password
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['status' => false, 'message' => 'Current password is incorrect'], 401);
        }

        // ✅ Update password
        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json([
            'status'  => true,
            'message' => 'Password changed successfully'
        ]);
    }
}
