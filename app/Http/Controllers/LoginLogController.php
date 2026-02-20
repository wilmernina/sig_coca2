<?php

namespace App\Http\Controllers;

use App\Models\LoginLog;
use App\Models\User;
use Illuminate\Http\Request;

class LoginLogController extends Controller
{
    public function index(Request $request)
    {
        $query = LoginLog::with('user')
            ->orderByDesc('logged_in_at');

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->input('user_id'));
        }

        if ($request->filled('from')) {
            $query->whereDate('logged_in_at', '>=', $request->input('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('logged_in_at', '<=', $request->input('to'));
        }

        $logs = $query->get();
        $users = User::orderBy('name')->get();

        return view('login_logs.index', compact('logs', 'users'));
    }
}
