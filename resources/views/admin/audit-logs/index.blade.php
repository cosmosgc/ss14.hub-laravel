<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Audit Logs') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl rounded-2xl border border-gray-100 dark:border-gray-700">
                <div class="relative">
                    <div class="h-2 bg-gradient-to-r from-orange-500 to-red-600"></div>
                    <div class="p-8">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-2xl font-bold text-gray-900 dark:text-white">System Audit Logs</h3>
                            <div class="flex gap-2">
                                <a href="{{ route('admin.audit-logs.index', ['type' => 'user']) }}" class="px-3 py-1 rounded-full text-xs font-medium {{ request('type') === 'user' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-700' }}">
                                    User Actions
                                </a>
                                <a href="{{ route('admin.audit-logs.index', ['type' => 'server']) }}" class="px-3 py-1 rounded-full text-xs font-medium {{ request('type') === 'server' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700' }}">
                                    Server Actions
                                </a>
                                <a href="{{ route('admin.audit-logs.index', ['type' => 'all']) }}" class="px-3 py-1 rounded-full text-xs font-medium {{ request('type') === 'all' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-700' }}">
                                    All
                                </a>
                            </div>
                        </div>

                        @if($auditLogs->count() > 0)
                            <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-700 mb-6">
                                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                    <thead class="bg-gray-50 dark:bg-gray-700/50">
                                        <tr>
                                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Time</th>
                                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Admin</th>
                                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Action</th>
                                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Data</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                        @foreach($auditLogs as $log)
                                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-200">
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">
                                                    {{ $log->created_at->format('M d, Y H:i') }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                    @if($log->user)
                                                        <div class="font-medium text-gray-900 dark:text-white">{{ $log->user->name }}</div>
                                                        <div class="text-xs text-gray-500">{{ $log->user->email }}</div>
                                                    @else
                                                        <span class="text-gray-400">System</span>
                                                    @endif
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <span class="px-3 py-1 rounded-full text-xs font-medium
                                                        @if(str_contains($log->action, 'user_'))
                                                            bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400
                                                        @elseif(str_contains($log->action, 'server_'))
                                                            bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400
                                                        @else
                                                            bg-gray-100 text-gray-700 dark:bg-gray-600 dark:text-gray-300
                                                        @endif">
                                                        {{ str_replace('_', ' ', $log->action) }}
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">
                                                    @if($log->data)
                                                        <details class="cursor-pointer">
                                                            <summary class="text-xs text-blue-600 dark:text-blue-400">View Data</summary>
                                                            <pre class="mt-2 text-xs bg-gray-50 dark:bg-gray-900 p-3 rounded overflow-x-auto">{{ json_encode($log->data, JSON_PRETTY_PRINT) }}</pre>
                                                        </details>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="mb-6">
                                {{ $auditLogs->links() }}
                            </div>
                        @else
                            <div class="text-center py-12">
                                <p class="text-gray-600 dark:text-gray-400">No audit logs found.</p>
                            </div>
                        @endif

                        <hr class="my-8 border-gray-200 dark:border-gray-700">

                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Recent Account Logs</h3>

                        @if($accountLogs->count() > 0)
                            <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-700">
                                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                    <thead class="bg-gray-50 dark:bg-gray-700/50">
                                        <tr>
                                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Time</th>
                                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">User</th>
                                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Type</th>
                                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Retention</th>
                                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Data</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                        @foreach($accountLogs as $log)
                                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-200">
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">
                                                    {{ $log->created_at->format('M d, Y H:i') }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                    @if($log->user)
                                                        <div class="font-medium text-gray-900 dark:text-white">{{ $log->user->name }}</div>
                                                    @endif
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <span class="px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400">
                                                        {{ $log->type }}
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                    <span class="px-2 py-1 rounded text-xs {{ $log->retention === 'Forever' ? 'bg-red-50 text-red-700' : 'bg-gray-50 text-gray-700' }}">
                                                        {{ $log->retention }}
                                                    </span>
                                                </td>
                                                <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">
                                                    @if($log->data)
                                                        <details class="cursor-pointer">
                                                            <summary class="text-xs text-blue-600 dark:text-blue-400">View Data</summary>
                                                            <pre class="mt-2 text-xs bg-gray-50 dark:bg-gray-900 p-3 rounded overflow-x-auto">{{ json_encode($log->data, JSON_PRETTY_PRINT) }}</pre>
                                                        </details>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-8">
                                <p class="text-gray-600 dark:text-gray-400">No account logs found.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
