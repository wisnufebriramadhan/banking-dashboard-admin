@extends('layouts.app')

@section('page_title', 'Transaction History for ' . $accountNumber)

@section('content')
    <div class="mb-6">
        <a href="/admin/accounts" class="text-indigo-600 hover:text-indigo-800 flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to Accounts
        </a>
    </div>

    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="p-4 font-semibold text-gray-700">Date</th>
                    <th class="p-4 font-semibold text-gray-700">Type</th>
                    <th class="p-4 font-semibold text-gray-700">Amount</th>
                    <th class="p-4 font-semibold text-gray-700">Description</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($history as $tx)
                <tr class="hover:bg-gray-50 transition">
                    <td class="p-4 text-gray-700">{{ $tx['createdAt'] ?? 'N/A' }}</td>
                    <td class="p-4">
                        <span class="px-2 py-1 rounded-full text-xs font-semibold 
                            {{ ($tx['type'] ?? '') === 'DEBIT' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                            {{ $tx['type'] ?? 'N/A' }}
                        </span>
                    </td>
                    <td class="p-4 font-mono font-medium text-gray-900">Rp {{ number_format($tx['amount'] ?? 0, 2) }}</td>
                    <td class="p-4 text-gray-700">{{ $tx['description'] ?? 'N/A' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-8 text-center text-gray-500">No transaction history found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
