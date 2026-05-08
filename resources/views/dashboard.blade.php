<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-transparent bg-clip-text bg-gradient-to-r from-blue-500 to-purple-600 dark:from-blue-400 dark:to-purple-400 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <!-- User Info Card -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl rounded-2xl border border-gray-100 dark:border-gray-700">
                <div class="relative">
                    <!-- Decorative gradient bar -->
                    <div class="h-2 bg-gradient-to-r from-blue-500 to-purple-600"></div>
                    <div class="p-8">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                            <div class="mb-6 md:mb-0">
                                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Welcome back, {{ $user->name }}!</h3>
                                <p class="text-gray-600 dark:text-gray-400">Here's your account overview</p>
                            </div>
                            @if($user->isSysAdmin() || $user->isServerHubAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-5 py-2.5 bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 text-white font-medium rounded-lg shadow-md hover:shadow-lg transition duration-300">
                                    Go to Admin Panel
                                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            @endif
                        </div>

                        <div class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                            <div class="bg-gray-50 dark:bg-gray-700/50 rounded-xl p-5 border border-gray-100 dark:border-gray-600">
                                <div class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Username</div>
                                <div class="text-lg font-semibold text-gray-900 dark:text-white">{{ $user->name }}</div>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-700/50 rounded-xl p-5 border border-gray-100 dark:border-gray-600">
                                <div class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Email</div>
                                <div class="text-lg font-semibold text-gray-900 dark:text-white">{{ $user->email }}</div>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-700/50 rounded-xl p-5 border border-gray-100 dark:border-gray-600">
                                <div class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Role</div>
                                <div class="text-lg font-semibold">
                                    <span class="px-3 py-1 rounded-full text-sm 
                                        @if($user->role === 'SysAdmin') bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400
                                        @elseif($user->role === 'ServerHubAdmin') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400
                                        @else bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 @endif">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </div>
                            </div>
                            <div class="bg-gray-50 dark:bg-gray-700/50 rounded-xl p-5 border border-gray-100 dark:border-gray-600">
                                <div class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Member Since</div>
                                <div class="text-lg font-semibold text-gray-900 dark:text-white">{{ $user->created_at?->format('M d, Y') ?? 'N/A' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Active Servers Card -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl rounded-2xl border border-gray-100 dark:border-gray-700">
                <div class="relative">
                    <div class="h-2 bg-gradient-to-r from-green-500 to-teal-600"></div>
                    <div class="p-8">
                        <div class="flex items-center justify-between mb-8">
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white">Active Game Servers</h3>
                            <span class="px-4 py-2 bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-400 rounded-full text-sm font-medium">
                                {{ $servers->count() }} active
                            </span>
                        </div>

                        @if($servers->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                @foreach($servers as $server)
                                    @php
                                        $status = $server->status_data ?? [];
                                        $name = $status['name'] ?? 'Unknown Server';
                                        $players = $status['players'] ?? 0;
                                        $maxPlayers = $status['soft_max_players'] ?? '?';
                                        $map = $status['map'] ?? null;
                                        $preset = $status['preset'] ?? null;
                                        $tags = $status['tags'] ?? [];
                                        $roundId = $status['round_id'] ?? null;
                                        $runLevel = $status['run_level'] ?? null;
                                        $panicBunker = $status['panic_bunker'] ?? false;
                                        $inferred = $server->inferred_tags ? explode(',', $server->inferred_tags) : [];
                                    @endphp
                                    <div class="bg-gray-50 dark:bg-gray-700/50 rounded-xl border border-gray-100 dark:border-gray-600 overflow-hidden hover:shadow-lg transition-shadow duration-300">
                                        <!-- Server header with gradient -->
                                        <div class="h-1.5 {{ $players > 0 ? 'bg-gradient-to-r from-blue-400 to-blue-600' : 'bg-gradient-to-r from-gray-300 to-gray-400' }}"></div>
                                        <div class="p-6">
                                            <!-- Server name and address -->
                                            <div class="mb-4">
                                                <h4 class="text-lg font-bold text-gray-900 dark:text-white mb-1">{{ $name }}</h4>
                                                <p class="text-xs text-gray-500 dark:text-gray-400 font-mono">{{ $server->address }}</p>
                                            </div>

                                            <!-- Player count with visual indicator -->
                                            <div class="mb-4">
                                                <div class="flex items-center justify-between mb-2">
                                                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Players</span>
                                                    <span class="text-sm font-bold {{ $players > 0 ? 'text-blue-600 dark:text-blue-400' : 'text-gray-500' }}">
                                                        {{ $players }}/{{ $maxPlayers }}
                                                    </span>
                                                </div>
                                                <div class="w-full bg-gray-200 dark:bg-gray-600 rounded-full h-2">
                                                    <div class="bg-gradient-to-r from-blue-400 to-blue-600 h-2 rounded-full" style="width: {{ $maxPlayers !== '?' ? min(100, ($players / $maxPlayers) * 100) : 0 }}%"></div>
                                                </div>
                                            </div>

                                            <!-- Server info badges -->
                                            <div class="flex flex-wrap gap-2 mb-4">
                                                @if($map)
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400">
                                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                            <path d="M10 2a8 8 0 100 16 8 8 0 000-16z"/>
                                                        </svg>
                                                        {{ $map }}
                                                    </span>
                                                @endif
                                                @if($preset)
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400">
                                                        {{ $preset }}
                                                    </span>
                                                @endif
                                                @if($roundId)
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700 dark:bg-gray-600 dark:text-gray-300">
                                                        Round #{{ $roundId }}
                                                    </span>
                                                @endif
                                                @if($panicBunker)
                                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400">
                                                        Panic Bunker
                                                    </span>
                                                @endif
                                            </div>

                                            <!-- Tags from statusData.tags -->
                                            @if(is_array($tags) && count($tags) > 0)
                                                <div class="mb-3">
                                                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-2">SERVER TAGS</p>
                                                    <div class="flex flex-wrap gap-2">
                                                        @foreach($tags as $tag)
                                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700 dark:bg-blue-900/20 dark:text-blue-300 border border-blue-200 dark:border-blue-700">
                                                                {{ $tag }}
                                                            </span>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif

                                            <!-- Inferred tags -->
                                            @if(count($inferred) > 0)
                                                <div class="mb-3">
                                                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-2">INFERRED TAGS</p>
                                                    <div class="flex flex-wrap gap-2">
                                                        @foreach($inferred as $tag)
                                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400">
                                                                {{ $tag }}
                                                            </span>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif

                                            <!-- Footer with expires -->
                                            <div class="pt-4 border-t border-gray-200 dark:border-gray-600 flex items-center justify-between">
                                                <span class="text-xs text-gray-500 dark:text-gray-400">
                                                    Expires {{ $server->expires->diffForHumans() }}
                                                </span>
                                                @if($runLevel !== null)
                                                    <span class="text-xs px-2 py-1 rounded {{ $runLevel > 0 ? 'bg-orange-100 text-orange-700 dark:bg-orange-900/30 dark:text-orange-400' : 'bg-gray-100 text-gray-600 dark:bg-gray-600 dark:text-gray-300' }}">
                                                        Run Level: {{ $runLevel }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-12">
                                <div class="text-gray-400 dark:text-gray-500 mb-4">
                                    <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <p class="text-gray-600 dark:text-gray-400 text-lg">No active servers found.</p>
                                <p class="text-gray-500 dark:text-gray-500 text-sm mt-2">Servers will appear here when they advertise.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

                        @if($servers->count() > 0)
                            <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-700">
                                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                    <thead class="bg-gray-50 dark:bg-gray-700/50">
                                        <tr>
                                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Address</th>
                                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Tags</th>
                                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Expires</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                        @foreach($servers as $server)
                                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-200">
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $server->address }}</div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    @if($server->status_data && isset($server->status_data['players']))
                                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400">
                                                            {{ $server->status_data['players'] }} players
                                                        </span>
                                                    @else
                                                        <span class="text-gray-500 dark:text-gray-400">N/A</span>
                                                    @endif
                                                </td>
                                                <td class="px-6 py-4">
                                                    <div class="flex flex-wrap gap-2">
                                                        @if($server->inferred_tags)
                                                            @foreach(explode(',', $server->inferred_tags) as $tag)
                                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400">
                                                                    {{ $tag }}
                                                                </span>
                                                            @endforeach
                                                        @endif
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">
                                                    {{ $server->expires->diffForHumans() }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-12">
                                <div class="text-gray-400 dark:text-gray-500 mb-4">
                                    <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <p class="text-gray-600 dark:text-gray-400 text-lg">No active servers found.</p>
                                <p class="text-gray-500 dark:text-gray-500 text-sm mt-2">Servers will appear here when they advertise.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
