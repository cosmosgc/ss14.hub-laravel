<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccountLog;
use App\Models\AdvertisedServer;
use App\Models\HubAuditLog;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'active_servers' => AdvertisedServer::where('expires', '>', now())->count(),
            'banned_communities' => \App\Models\TrackedCommunity::where('is_banned', true)->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function auditLogs(Request $request)
    {
        $query = HubAuditLog::with('user');

        if ($request->has('type') && $request->type !== 'all') {
            $query->where('action', 'like', "%{$request->type}%");
        }

        $auditLogs = $query->orderBy('created_at', 'desc')->paginate(50);

        $accountLogs = AccountLog::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();

        return view('admin.audit-logs.index', compact('auditLogs', 'accountLogs'));
    }
}
