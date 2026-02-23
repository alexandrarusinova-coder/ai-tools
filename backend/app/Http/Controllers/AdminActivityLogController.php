<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminActivityLogController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        if (! Auth::check() || Auth::user()->role !== 'owner') {
            abort(403, 'Само собственикът (Owner) има достъп до одит лога.');
        }

        $logs = ActivityLog::with('user')
            ->orderByDesc('created_at')
            ->paginate(50);

        return view('admin.activity_logs', compact('logs'));
    }
}
