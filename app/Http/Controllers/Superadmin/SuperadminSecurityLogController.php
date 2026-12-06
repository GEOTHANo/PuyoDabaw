<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SuperadminSecurityLogController extends Controller
{
    public function index(Request $request): View
    {
        $query = AuditLog::query();

        if ($request->filled('event') && in_array($request->query('event'), AuditLog::EVENTS, true)) {
            $query->where('event', $request->query('event'));
        }

        if ($request->filled('manager')) {
            $query->where('user_id', (int) $request->query('manager'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->query('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->query('date_to'));
        }

        $summary = [
            'total' => (clone $query)->count(),
            'failed_logins' => (clone $query)->whereIn('event', [
                AuditLog::EVENT_LOGIN_FAILED,
                AuditLog::EVENT_LOGIN_BLOCKED,
            ])->count(),
            'unit_changes' => (clone $query)->whereIn('event', [
                AuditLog::EVENT_UNIT_CREATED,
                AuditLog::EVENT_UNIT_STATUS_CHANGED,
                AuditLog::EVENT_UNIT_DELETED,
            ])->count(),
        ];

        $logs = $query->with('user')->latest()->paginate(25)->withQueryString();

        $managers = User::where('role', 'manager')->orderBy('name')->get(['id', 'name', 'email']);

        $events = AuditLog::labels();

        return view('superadmin.logs.security', compact('logs', 'managers', 'events', 'summary'));
    }
}
