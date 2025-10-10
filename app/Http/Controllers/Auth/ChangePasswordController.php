<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ChangePasswordController extends Controller
{
    public function index()
    {
        return view('auth.passrecover.change-password');
    }

    public function update(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        $user = Auth::user();

        if (!$user) {
            return redirect()->route('signin')->with('error', 'Please login first.');
        }

        // Check current password
        if (!Hash::check($request->current_password, $user->password_hash)) {
            return back()->with('error', 'Your current password does not match our records.');
        }

        // Prevent same password reuse
        if (Hash::check($request->new_password, $user->password_hash)) {
            return back()->with('error', 'New password cannot be the same as your old password.');
        }

        // Update password
        $user->password_hash = Hash::make($request->new_password);
        $user->save();

        return back()->with('status', 'Password updated successfully!');
    }
}
