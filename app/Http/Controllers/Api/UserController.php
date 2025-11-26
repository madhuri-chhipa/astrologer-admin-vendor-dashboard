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
            'first_name'    => 'sometimes|string|max:100',
            'last_name'     => 'sometimes|string|max:100',
            'email'         => 'sometimes|email|unique:users,email,' . $request->id,
            'phone_number'  => 'sometimes|string|max:15|unique:users,phone_number,' . $request->id,
            'gender'        => 'sometimes|in:male,female,other',
            'address_line_1' => 'sometimes|string|max:255',
            'address_line_2' => 'sometimes|string|max:255',
            'city'          => 'sometimes|string|max:100',
            'state'         => 'sometimes|string|max:100',
            'pincode'       => 'sometimes|string|max:20',
            'country'       => 'sometimes|string|max:100',
            'profile_photo' => 'sometimes|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }


        $user = User::find($request->id);

        // ✅ Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->store('profile_photos', 'public');
            $user->profile_photo = $path;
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
