@extends('layouts.app')

@section('page_title', 'All Transactions')

@section('content')
<div class="bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-sm">
    <table class="w-full text-left">
        <thead>
            <tr class="border-b border-gray-100 bg-gray-50/50">
                <th class="px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">Date</th>
                <th class="px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">Ref Number</th>
                <th class="px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">From Account</th>
                <th class="px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">To Account</th>
                <th class="px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">Amount</th>
                <th class="px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($transactions as $tx)
            <tr class="hover:bg-gray-50/60 transition-colors">
                <td class="px-5 py-4 text-sm text-gray-600">
                    {{ \Carbon\Carbon::parse($tx['transactionDate'])->format('d M Y H:i') }}
                </td>
                <td class="px-5 py-4 text-sm font-mono text-indigo-600 font-medium">{{ $tx['referenceNumber'] }}</td>
                <td class="px-5 py-4">
                    <div class="text-sm font-medium text-gray-800">{{ $tx['sourceAccountName'] }}</div>
                    <div class="text-[10px] text-gray-400 font-mono">{{ $tx['sourceAccountNumber'] }}</div>
                </td>
                <td class="px-5 py-4">
                    <div class="text-sm font-medium text-gray-800">{{ $tx['destinationAccountName'] }}</div>
                    <div class="text-[10px] text-gray-400 font-mono">{{ $tx['destinationAccountNumber'] }}</div>
                </td>
                <td class="px-5 py-4 text-sm font-semibold text-gray-900 italic">Rp {{ number_format($tx['amount'], 2, ',', '.') }}</td>
                <td class="px-5 py-4">
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider
                        {{ $tx['status'] === 'SUCCESS' ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600' }}">
                        {{ $tx['status'] }}
                    </span>
                    @if($tx['description'])
                    <div class="text-[10px] text-gray-400 mt-1 italic">"{{ $tx['description'] }}"</div>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="p-8 text-center text-gray-400 italic">No transactions found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
