<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $logs = AuditLog::with('user')
            ->when($request->filled('action'), fn($q) => $q->where('action', 'like', '%'.$request->action.'%'))
            ->when($request->filled('user_id'), fn($q) => $q->where('user_id', $request->user_id))
            ->latest('created_at')
            ->paginate(30)
            ->withQueryString();

        $users = \App\Models\User::orderBy('name')->get();

        return view('audit-log.index', compact('logs', 'users'));
    }
}
