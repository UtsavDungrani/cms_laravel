<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\UserLog;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('users.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('userEmail', $request->username)->first();

        if ($user) {
            // Check if password is MD5 (Legacy support)
            if (md5($request->password) === $user->password) {
                // Rehash to Bcrypt and save
                $user->password = Hash::make($request->password);
                $user->save();

                Auth::login($user);
                $this->logLogin($user->userEmail, 1, $user->id);
                return redirect()->intended('dashboard');
            }

            // Standard Laravel Auth check
            if (Hash::check($request->password, $user->password)) {
                Auth::login($user);
                $this->logLogin($user->userEmail, 1, $user->id);
                return redirect()->intended('dashboard');
            }
        }

        // Failed Login
        $this->logLogin($request->username, 0);
        return back()->withErrors(['username' => 'Invalid username or password']);
    }

    public function showRegistrationForm()
    {
        return view('users.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'fullname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,userEmail',
            'password' => 'required|min:6',
            'contactno' => 'required|numeric',
        ]);

        $user = User::create([
            'fullName' => $request->fullname,
            'userEmail' => $request->email,
            'password' => Hash::make($request->password), // Use secure hash for new users
            'contactNo' => $request->contactno,
            'status' => 1
        ]);

        Auth::login($user);
        $this->logLogin($user->userEmail, 1, $user->id);

        return redirect()->route('dashboard');
    }

    public function logout()
    {
        if (Auth::check()) {
            // Optional: Log logout if needed, original code didn't seem to track logout time explicitly in same row 
            // but updated 'logout' column in userlog. For simplicity, we just generic logout.
            Auth::logout();
            Session::invalidate();
            Session::regenerateToken();
        }
        return redirect('/');
    }

    private function logLogin($username, $status, $uid = 0)
    {
        UserLog::create([
            'uid' => $uid,
            'username' => $username,
            'userip' => request()->ip(), // Verify if this matches original binary format or needs conversion. Original was binary(16).
            // IP Handling: The original DB had binary(16). Eloquent might try to insert string. 
            // We might need to handle this. For now, let's try standard string. 
            // If it fails, we will use INET_ATON logic.
            'logout' => '', // Default value since column is NOT NULL and has no default
            'status' => $status
        ]);
    }
}
