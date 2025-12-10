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
            'first_name'      => 'nullable|string|max:255',
            'last_name'       => 'nullable|string|max:255',
            'email'           => 'nullable|email|unique:astrologers,email,' . $request->id,
            'phone_number'    => 'nullable|string|digits:10|unique:astrologers,phone_number,' . $request->id,
            'gender'          => 'nullable|in:male,female,other',
            'specialization'  => 'nullable|string|max:255',
            'experience_years' => 'nullable|integer|min:0',
            'profile_photo'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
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
            if ($astrologer->profile_photo) {
                $oldPath = public_path(parse_url($astrologer->profile_photo, PHP_URL_PATH));
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            $file = $request->file('profile_photo');
            $filename = uniqid('astrologer_') . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('astrologers'), $filename);
            $astrologer->profile_photo = asset('astrologers/' . $filename);
        } else {
            $astrologer->profile_photo = $astrologer->profile_photo;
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
