@extends('layouts.app')

@section('page_title', 'System Audit Trail')

@section('content')
<div class="bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-sm">
    <table class="w-full text-left">
        <thead>
            <tr class="border-b border-gray-100 bg-gray-50/50">
                <th class="px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">Timestamp</th>
                <th class="px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">User</th>
                <th class="px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">Action</th>
                <th class="px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">Endpoint</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($logs as $log)
            <tr class="hover:bg-gray-50/60 transition-colors">
                <td class="px-5 py-4 text-sm text-gray-600">{{ $log['timestamp'] }}</td>
                <td class="px-5 py-4 text-sm font-medium text-gray-800">{{ $log['username'] }}</td>
                <td class="px-5 py-4 text-sm text-gray-600">{{ $log['action'] }}</td>
                <td class="px-5 py-4 text-sm font-mono text-gray-400">{{ $log['endpoint'] }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-5 py-8 text-center text-gray-400">No audit logs found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
