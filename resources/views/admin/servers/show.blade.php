<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Server - SS14 Hub Admin</title>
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
                        <a href="{{ route('admin.servers.index') }}" class="text-gray-700 hover:text-gray-900">Servers</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-gray-700 hover:text-gray-900">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-6 mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-medium">Server Details</h2>
                    <form method="POST" action="{{ route('admin.servers.destroy', $server->id) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded" onclick="return confirm('Are you sure you want to delete this server?')">Delete Server</button>
                    </form>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Address</h3>
                        <p class="mt-1 text-sm text-gray-900">{{ $server->address }}</p>
                    </div>
                    @if($server->server_name)
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Server Name</h3>
                        <p class="mt-1 text-sm text-gray-900">{{ $server->server_name }}</p>
                    </div>
                    @endif
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Expires</h3>
                        <p class="mt-1 text-sm text-gray-900">{{ $server->expires->format('M d, Y H:i') }} ({{ $server->expires->diffForHumans() }})</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Advertiser IP</h3>
                        <p class="mt-1 text-sm text-gray-900">{{ $server->advertiser_address ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Inferred Tags</h3>
                        <div class="mt-1">
                            @if($server->inferred_tags)
                                @foreach(explode(',', $server->inferred_tags) as $tag)
                                    <span class="inline-block bg-gray-200 rounded px-2 py-1 text-xs mr-1">{{ $tag }}</span>
                                @endforeach
                            @else
                                <p class="text-sm text-gray-500">No tags</p>
                            @endif
                        </div>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500">Server Tags</h3>
                        <div class="mt-1">
                            @if($server->server_tags)
                                @foreach($server->server_tags as $tag)
                                    <span class="inline-block bg-blue-100 text-blue-800 rounded px-2 py-1 text-xs mr-1">{{ $tag }}</span>
                                @endforeach
                            @else
                                <p class="text-sm text-gray-500">None</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Server Player List -->
            @if($server->server_player_list)
            <div class="bg-white shadow rounded-lg p-6 mb-6">
                <h3 class="text-lg font-medium mb-4">Connected Players ({{ count($server->server_player_list) }})</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Player Name</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">CID</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">HWID</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($server->server_player_list as $player)
                            <tr>
                                <td class="px-4 py-2 text-sm text-gray-900">{{ $player['name'] ?? 'Unknown' }}</td>
                                <td class="px-4 py-2 text-sm text-gray-500">{{ $player['cid'] ?? 'N/A' }}</td>
                                <td class="px-4 py-2 text-sm text-gray-500">{{ $player['hwid'] ?? 'N/A' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            <!-- List Names Admin Section -->
            <div class="bg-white shadow rounded-lg p-6 mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium">Admin - Server Name History</h3>
                </div>
                <div class="bg-gray-50 p-4 rounded">
                    <p class="text-sm text-gray-600 mb-2">Admin can set a custom server name override (ListNames):</p>
                    <form method="POST" action="{{ route('admin.servers.update', $server->id) }}">
                        @csrf
                        @method('PATCH')
                        <div class="flex gap-2">
                            <input type="text" name="list_names_admin" value="{{ $server->list_names_admin }}" placeholder="Override server name..." class="flex-1 border-gray-300 rounded-md shadow-sm">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Save</button>
                        </div>
                    </form>
                </div>
            </div>

            @if($server->status_data)
                <div class="bg-white shadow rounded-lg p-6 mb-6">
                    <h3 class="text-sm font-medium text-gray-500 mb-2">Status Data</h3>
                    <pre class="bg-gray-100 p-4 rounded text-xs overflow-x-auto">{{ json_encode($server->status_data, JSON_PRETTY_PRINT) }}</pre>
                </div>
            @endif

            @if($server->info_data)
                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-sm font-medium text-gray-500 mb-2">Info Data</h3>
                    <pre class="bg-gray-100 p-4 rounded text-xs overflow-x-auto">{{ json_encode($server->info_data, JSON_PRETTY_PRINT) }}</pre>
                </div>
            @endif

            <!-- Status Archives -->
            <div class="bg-white shadow rounded-lg p-6 mt-6">
                <h3 class="text-lg font-medium mb-4">Status History</h3>
                @if($server->statusArchives->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Time</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Player Count</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status Data</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($server->statusArchives as $archive)
                                    <tr>
                                        <td class="px-4 py-2 text-sm text-gray-500">{{ $archive->time->format('M d, Y H:i') }}</td>
                                        <td class="px-4 py-2 text-sm text-gray-500">
                                            @if(isset($archive->status_data['players']))
                                                {{ $archive->status_data['players'] }}
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td class="px-4 py-2 text-sm text-gray-500">
                                            <details>
                                                <summary class="cursor-pointer text-blue-600">View JSON</summary>
                                                <pre class="mt-2 text-xs">{{ json_encode($archive->status_data, JSON_PRETTY_PRINT) }}</pre>
                                            </details>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-gray-500">No status history available.</p>
                @endif
            </div>
        </div>
    </div>
</body>
</html>