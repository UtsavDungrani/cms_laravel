<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('users.profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'fullname' => 'required|string|max:255',
            'contactno' => 'required|numeric',
            'address' => 'required|string',
            'state' => 'required|string',
            'country' => 'required|string',
            'pincode' => 'required|numeric',
            'aadhar_card' => 'nullable|string|max:12|regex:/^[0-9]{12}$/',
        ]);

        $user->update([
            'fullName' => $request->fullname,
            'contactNo' => $request->contactno,
            'address' => $request->address,
            'State' => $request->state,
            'country' => $request->country,
            'pincode' => $request->pincode,
            'aadhar_card' => $request->aadhar_card,
        ]);

        return redirect()->route('user.profile')->with('success', 'Profile Updated Successfully !!');
    }

    public function changePassword()
    {
        return view('users.change-password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password does not match!']);
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('user.change.password')->with('success', 'Password Changed Successfully !!');
    }
}
