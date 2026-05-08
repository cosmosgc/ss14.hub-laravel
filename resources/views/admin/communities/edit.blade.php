<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Community - SS14 Hub Admin</title>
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
                        <a href="{{ route('admin.communities') }}" class="text-gray-700 hover:text-gray-900">Communities</a>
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

            <!-- Community Details -->
            <div class="bg-white shadow rounded-lg p-6 mb-6">
                <h2 class="text-lg font-medium mb-4">Edit Community: {{ $community->name }}</h2>

                <form method="POST" action="{{ route('admin.communities.update', $community->id) }}">
                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Community Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $community->name) }}"
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200">
                            @error('name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="flex items-center mt-6">
                                <input type="checkbox" name="is_banned" value="1" {{ $community->is_banned ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200">
                                <span class="ml-2 text-sm text-gray-700">Banned</span>
                            </label>
                        </div>
                    </div>

                    <div class="mt-4">
                        <label for="notes" class="block text-sm font-medium text-gray-700">Notes</label>
                        <textarea name="notes" id="notes" rows="3"
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200">{{ old('notes', $community->notes) }}</textarea>
                    </div>

                    <div class="flex space-x-2 mt-4">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Save Changes</button>
                        <form method="POST" action="{{ route('admin.communities.destroy', $community->id) }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded" onclick="return confirm('Are you sure?')">Delete Community</button>
                        </form>
                    </div>
                </form>
            </div>

            <!-- Addresses -->
            <div class="bg-white shadow rounded-lg p-6 mb-6">
                <h3 class="text-lg font-medium mb-4">IP Addresses / CIDR Ranges</h3>
                <div class="mb-4">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Address</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">CIDR</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($community->addresses as $address)
                            <tr>
                                <td class="px-4 py-2 text-sm text-gray-900">{{ $address->address }}</td>
                                <td class="px-4 py-2 text-sm text-gray-500">{{ $address->ip_cidr ?? 'N/A' }}</td>
                                <td class="px-4 py-2 text-sm">
                                    <form method="POST" action="{{ route('admin.communities.removeAddress', [$community->id, $address->id]) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Remove this address?')">Remove</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-4 py-2 text-sm text-gray-500">No addresses configured.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <form method="POST" action="{{ route('admin.communities.addAddress', $community->id) }}" class="flex gap-2">
                    @csrf
                    <input type="text" name="address" placeholder="IP or range (e.g., 192.168.1.0/24)" class="flex-1 border-gray-300 rounded-md shadow-sm" required>
                    <input type="text" name="ip_cidr" placeholder="CIDR (optional)" class="flex-1 border-gray-300 rounded-md shadow-sm">
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Add Address</button>
                </form>
            </div>

            <!-- Domains -->
            <div class="bg-white shadow rounded-lg p-6 mb-6">
                <h3 class="text-lg font-medium mb-4">Domain Names</h3>
                <div class="mb-4">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Domain</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($community->domains as $domain)
                            <tr>
                                <td class="px-4 py-2 text-sm text-gray-900">{{ $domain->domain_name }}</td>
                                <td class="px-4 py-2 text-sm">
                                    <form method="POST" action="{{ route('admin.communities.removeDomain', [$community->id, $domain->id]) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Remove this domain?')">Remove</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="px-4 py-2 text-sm text-gray-500">No domains configured.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <form method="POST" action="{{ route('admin.communities.addDomain', $community->id) }}" class="flex gap-2">
                    @csrf
                    <input type="text" name="domain_name" placeholder="Domain (e.g., example.com)" class="flex-1 border-gray-300 rounded-md shadow-sm" required>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Add Domain</button>
                </form>
            </div>

            <!-- Info Match Rules -->
            <div class="bg-white shadow rounded-lg p-6">
                <h3 class="text-lg font-medium mb-4">JSON Path Match Rules (TestInfoMatch)</h3>
                <p class="text-sm text-gray-600 mb-4">These rules allow matching server info data by JSON path and field name.</p>
                <div class="mb-4">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">JSON Path</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Field Name</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($community->infoMatches as $match)
                            <tr>
                                <td class="px-4 py-2 text-sm text-gray-900">{{ $match->path }}</td>
                                <td class="px-4 py-2 text-sm text-gray-500">{{ $match->field }}</td>
                                <td class="px-4 py-2 text-sm">
                                    <form method="POST" action="{{ route('admin.communities.removeInfoMatch', [$community->id, $match->id]) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Remove this rule?')">Remove</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-4 py-2 text-sm text-gray-500">No match rules configured.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <form method="POST" action="{{ route('admin.communities.addInfoMatch', $community->id) }}" class="flex gap-2">
                    @csrf
                    <input type="text" name="path" placeholder="JSON path (e.g., info.name)" class="flex-1 border-gray-300 rounded-md shadow-sm" required>
                    <input type="text" name="field" placeholder="Field name" class="flex-1 border-gray-300 rounded-md shadow-sm" required>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Add Rule</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>