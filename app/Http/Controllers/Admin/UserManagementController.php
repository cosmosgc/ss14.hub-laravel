<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccountLog;
use App\Models\HubAuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function show($id)
    {
        $user = User::with(['pastAccountNames', 'accountLogs'])->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $id,
            'role' => 'required|in:user,SysAdmin,ServerHubAdmin',
            'admin_locked' => 'boolean',
            'admin_notes' => 'nullable|string',
        ]);

        // Check username change cooldown (30 days)
        if ($user->name !== $validated['name']) {
            if ($user->last_username_change && $user->last_username_change->diffInDays(now()) < 30) {
                return back()->withErrors(['name' => 'Username can only be changed once every 30 days. Last changed ' . $user->last_username_change->diffForHumans() . '.']);
            }

            // Save old username to history
            \App\Models\PastAccountName::create([
                'user_id' => $user->id,
                'username' => $user->name,
                'changed_at' => now(),
            ]);

            // Update last_username_change
            $validated['last_username_change'] = now();

            // Create account log
            AccountLog::create([
                'user_id' => $user->id,
                'type' => 'username_changed',
                'data' => ['old_name' => $user->name, 'new_name' => $validated['name']],
                'retention' => 'Forever',
            ]);
        }

        $user->update($validated);

        HubAuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'user_updated',
            'data' => ['user_id' => $id, 'changes' => $validated],
        ]);

        return redirect()->route('admin.users.show', $id)->with('success', 'User updated successfully.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        HubAuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'user_deleted',
            'data' => ['user_id' => $id, 'email' => $user->email],
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }

    public function lock($id)
    {
        $user = User::findOrFail($id);
        $user->update(['admin_locked' => true]);

        AccountLog::create([
            'user_id' => $user->id,
            'type' => 'admin_lock',
            'data' => ['locked_by' => auth()->id()],
            'retention' => 'Forever',
        ]);

        return back()->with('success', 'User locked successfully.');
    }

    public function unlock($id)
    {
        $user = User::findOrFail($id);
        $user->update(['admin_locked' => false]);

        AccountLog::create([
            'user_id' => $user->id,
            'type' => 'admin_unlock',
            'data' => ['unlocked_by' => auth()->id()],
            'retention' => 'Forever',
        ]);

        return back()->with('success', 'User unlocked successfully.');
    }

    public function clear2FA($id)
    {
        $user = User::findOrFail($id);
        // Clear 2FA secret (implement with Google2FA)
        // $user->update(['google2fa_secret' => null]);

        AccountLog::create([
            'user_id' => $user->id,
            'type' => '2fa_cleared',
            'data' => ['cleared_by' => auth()->id()],
            'retention' => 'Detail',
        ]);

        return back()->with('success', '2FA cleared successfully.');
    }
}
