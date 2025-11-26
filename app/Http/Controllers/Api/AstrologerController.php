<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Astrologer;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AstrologerController extends Controller
{
    public function index()
    {
        $astrologers = Astrologer::get();

        return response()->json([
            'status' => true,
            'message' => 'Astrologer list fetched successfully.',
            'data' => $astrologers
        ]);
    }
    /**
     * Update astrologer details
     */
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id'              => 'required|exists:astrologers,id',
            'first_name'      => 'sometimes|string|max:255',
            'last_name'       => 'sometimes|string|max:255',
            'email'           => 'sometimes|email|unique:astrologers,email,' . $request->id,
            'phone_number'    => 'sometimes|string|digits:10|unique:astrologers,phone_number,' . $request->id,
            'gender'          => 'sometimes|in:male,female,other',
            'specialization'  => 'sometimes|string|max:255',
            'experience_years' => 'sometimes|integer|min:0',
            'profile_photo'   => 'sometimes|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $astrologer = Astrologer::find($request->id);
        if (!$astrologer) {
            return response()->json([
                'status' => false,
                'message' => 'Astrologer not found'
            ], 404);
        }

        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->store('profile_photos', 'public');
            $astrologer->profile_photo = $path;
        }

        $astrologer->fill($request->except('profile_photo', 'id'));
        $astrologer->save();

        return response()->json([
            'status' => true,
            'message' => 'Astrologer details updated successfully',
            'data' => $astrologer
        ], 200);
    }
    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id'              => 'required|exists:astrologers,id',
            'current_password' => 'required|string',
            'new_password'    => 'required|string|min:6|confirmed', // confirm with new_password_confirmation
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $user = Astrologer::find($request->id);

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
