<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Tool;
use App\Services\AppCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminToolController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    protected function ensureOwner(): void
    {
        if (! Auth::check() || Auth::user()->role !== 'owner') {
            abort(403, 'Само собственикът (Owner) има достъп до тази страница.');
        }
    }

    public function index()
    {
        $this->ensureOwner();

        $tools = Tool::with(['categories:id,name', 'roles:id,name', 'tags:id,name'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.tools', compact('tools'));
    }

    public function approve(Tool $tool)
    {
        $this->ensureOwner();

        $tool->update(['status' => 'approved']);

        ActivityLog::log('approved', $tool->id, $tool->name);
        AppCache::clearForToolsChange();

        return back()->with('status', 'Инструментът беше одобрен.');
    }

    public function reject(Tool $tool)
    {
        $this->ensureOwner();

        $tool->update(['status' => 'rejected']);

        ActivityLog::log('rejected', $tool->id, $tool->name);
        AppCache::clearForToolsChange();

        return back()->with('status', 'Инструментът беше отхвърлен.');
    }
}

