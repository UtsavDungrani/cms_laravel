<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserLog;

class UserLogController extends Controller
{
    public function index()
    {
        $logs = UserLog::orderBy('loginTime', 'desc')->paginate(50);
        return view('admin.userlog.index', compact('logs'));
    }
}
