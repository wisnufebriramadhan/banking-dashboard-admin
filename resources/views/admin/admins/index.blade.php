@extends('layouts.app')

@section('page_title', 'Branch Admins')

@section('content')
<div class="bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-sm">
    <table class="w-full text-left">
        <thead>
            <tr class="border-b border-gray-100 bg-gray-50/50">
                <th class="px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">Username</th>
                <th class="px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">Branch</th>
                <th class="px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">Role</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($admins as $admin)
            <tr class="hover:bg-gray-50/60 transition-colors">
                <td class="px-5 py-4 text-sm font-medium text-gray-800">{{ $admin['username'] }}</td>
                <td class="px-5 py-4 text-sm text-gray-600">
                    {{ $admin['branch']['name'] ?? 'N/A' }} ({{ $admin['branch']['branchCode'] ?? '-' }})
                </td>
                <td class="px-5 py-4">
                    <span class="px-2 py-1 rounded-lg bg-indigo-50 text-indigo-600 text-xs font-bold">
                        {{ $admin['role'] }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="px-5 py-8 text-center text-gray-400">No branch admins found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
