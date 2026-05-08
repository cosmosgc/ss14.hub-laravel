<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View User - SS14 Hub Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <nav class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <a href="{{ route('admin.dashboard') }}" class="text-xl font-semibold">Admin Panel</a>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('admin.users.index') }}" class="text-gray-700 hover:text-gray-900">Users</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-gray-700 hover:text-gray-900">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow rounded-lg p-6 mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-medium">User Details</h2>
                    <div class="space-x-2">
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded">Edit</a>
                        <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded" 
                                    onclick="return confirm('Are you sure you want to delete this user?')">Delete</button>
                        </form>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Username</h3>
                        <p class="mt-1 text-sm text-gray-900">{{ $user->name }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Email</h3>
                        <p class="mt-1 text-sm text-gray-900">{{ $user->email }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Role</h3>
                        <p class="mt-1 text-sm text-gray-900">{{ ucfirst($user->role) }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Status</h3>
                        <p class="mt-1 text-sm">
                            @if($user->admin_locked)
                                <span class="text-red-600">Locked</span>
                            @else
                                <span class="text-green-600">Active</span>
                            @endif
                        </p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Member Since</h3>
                        <p class="mt-1 text-sm text-gray-900">{{ $user->created_at?->format('M d, Y') ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Last Username Change</h3>
                        <p class="mt-1 text-sm text-gray-900">{{ $user->last_username_change?->diffForHumans() ?? 'Never' }}</p>
                    </div>
                </div>

                <div class="mt-6 flex space-x-2">
                    @if($user->admin_locked)
                        <form method="POST" action="{{ route('admin.users.unlock', $user->id) }}">
                            @csrf
                            <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">Unlock Account</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('admin.users.lock', $user->id) }}">
                            @csrf
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">Lock Account</button>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('admin.users.clear2FA', $user->id) }}">
                        @csrf
                        <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">Clear 2FA</button>
                    </form>
                </div>
            </div>

            <!-- Past Usernames -->
            <div class="bg-white shadow rounded-lg p-6 mb-6">
                <h3 class="text-lg font-medium mb-4">Past Usernames</h3>
                @if($user->pastAccountNames->count() > 0)
                    <ul class="divide-y divide-gray-200">
                        @foreach($user->pastAccountNames as $pastName)
                            <li class="py-2">
                                <span class="text-sm text-gray-900">{{ $pastName->username }}</span>
                                <span class="text-xs text-gray-500 ml-2">{{ $pastName->changed_at?->diffForHumans() ?? 'Unknown' }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-gray-500">No past usernames.</p>
                @endif
            </div>

            <!-- Account Logs -->
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium mb-4">Account Logs</h3>
                @if($user->accountLogs->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Data</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($user->accountLogs as $log)
                                    <tr>
                                        <td class="px-4 py-2 text-sm">{{ $log->type }}</td>
                                        <td class="px-4 py-2 text-sm text-gray-500">{{ Str::limit($log->data, 50) }}</td>
                                        <td class="px-4 py-2 text-sm text-gray-500">{{ $log->created_at->diffForHumans() }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-500">No account logs.</p>
                @endif
            </div>
        </div>
    </div>
</body>
</html>