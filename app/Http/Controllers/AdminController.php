<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Using DB facade since Admin model doesn't have Authenticatable properly setup yet or we use manual session logic as per old code, but better to use simple check first.
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\Complaint;
use App\Models\User;

class AdminController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $username = $request->username;
        $password = $request->password;

        $admin = Admin::where('username', $username)->first();

        if ($admin) {
            // Check MD5 (Legacy)
            // Note: DB column might be varchar(250)
            if (strlen($admin->password) == 32 && ctype_xdigit($admin->password)) {
                if (md5($password) === $admin->password) {
                    // Upgrade to Bcrypt
                    $admin->password = Hash::make($password);
                    $admin->save();

                    $this->startSession($admin);
                    return redirect()->route('admin.dashboard');
                }
            }
            // Check Bcrypt (Modern)
            elseif (Hash::check($password, $admin->password)) {
                $this->startSession($admin);
                return redirect()->route('admin.dashboard');
            }
        }

        return back()->with('error', 'Invalid username or password');
    }

    private function startSession($admin)
    {
        // Using Laravel Session instead of legacy session variables if possible, 
        // but for compatibility let's just use Laravel's session facade to store 'alogin'
        Session::put('alogin', $admin->username);
        Session::put('admin_id', $admin->id);
    }

    public function logout()
    {
        Session::forget('alogin');
        Session::forget('admin_id');
        Session::flush();
        return redirect('/');
    }

    public function dashboard()
    {
        if (!Session::has('alogin')) {
            return redirect()->route('admin.login');
        }

        $notProcessedCount = Complaint::whereNull('status')->count();
        $inProcessCount = Complaint::where('status', 'in process')->count();
        $closedCount = Complaint::where('status', 'closed')->count();
        $userCount = User::count();

        return view('admin.dashboard', compact('notProcessedCount', 'inProcessCount', 'closedCount', 'userCount'));
    }

    public function changePassword()
    {
        if (!Session::has('alogin')) {
            return redirect()->route('admin.login');
        }
        return view('admin.change-password');
    }

    public function updatePassword(Request $request)
    {
        if (!Session::has('alogin')) {
            return redirect()->route('admin.login');
        }

        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        $admin = Admin::where('username', Session::get('alogin'))->first();

        if (!$admin || md5($request->current_password) !== $admin->password) {
            return back()->withErrors(['current_password' => 'Current password does not match!']);
        }

        // Updating to new password (MD5 for consistency with login logic, or upgrade)
        // Since login uses MD5, we MUST use MD5 here unless we update login logic too.
        // Let's stick to MD5 to ensure it works with current login code.
        $admin->update([
            'password' => md5($request->password)
        ]);

        return redirect()->route('admin.change.password')->with('success', 'Password Changed Successfully !!');
    }
}
