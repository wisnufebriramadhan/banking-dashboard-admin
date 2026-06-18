@extends('layouts.app')

@section('page_title', 'Accounts')

@section('content')

{{-- Header --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-lg font-semibold text-gray-800">All Accounts</h2>
        <p class="text-xs text-gray-400 mt-0.5">{{ count($accounts) }} total accounts</p>
    </div>
    <div class="flex items-center gap-2">
        <div class="relative">
            <svg class="w-3.5 h-3.5 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"
                 fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="8"/>
                <path stroke-linecap="round" d="m21 21-4.35-4.35"/>
            </svg>
            <input type="text"
                   placeholder="Search accounts..."
                   class="pl-8 pr-4 py-2 text-sm bg-white border border-gray-200 rounded-lg
                          focus:outline-none focus:ring-2 focus:ring-indigo-100 focus:border-indigo-300
                          placeholder-gray-400 text-gray-700 w-56 transition">
        </div>
        <button class="flex items-center gap-1.5 px-3 py-2 text-sm bg-white border border-gray-200
                       rounded-lg text-gray-600 hover:bg-gray-50 transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M3 4h18M7 8h10M11 12h2M11 16h2"/>
            </svg>
            Filter
        </button>
    </div>
</div>

{{-- Table Card --}}
<div class="bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-sm">
    <table class="w-full text-left">
        <thead>
            <tr class="border-b border-gray-100">
                <th class="px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                    Account Number
                </th>
                <th class="px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                    Holder
                </th>
                <th class="px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                    Balance
                </th>
                <th class="px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                    Branch
                </th>
                <th class="px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wider">
                    Status
                </th>
                <th class="px-5 py-3.5 text-xs font-semibold text-gray-400 uppercase tracking-wider text-right">
                    Actions
                </th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @foreach($accounts as $account)
            <tr class="hover:bg-gray-50/60 transition-colors group">

                {{-- Account Number --}}
                <td class="px-5 py-4">
                    <span class="text-sm font-mono text-indigo-600 bg-indigo-50 px-2.5 py-1
                                 rounded-md font-medium">
                        {{ $account['accountNumber'] }}
                    </span>
                </td>

                {{-- Holder --}}
                <td class="px-5 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center
                                    flex-shrink-0 text-xs font-semibold"
                             style="background: #EEF0FF; color: #6B4EFF;">
                            {{ strtoupper(substr($account['accountHolderName'], 0, 2)) }}
                        </div>
                        <span class="text-sm font-medium text-gray-800">
                            {{ $account['accountHolderName'] }}
                        </span>
                    </div>
                </td>

                {{-- Balance --}}
                <td class="px-5 py-4">
                    <span class="text-sm font-mono font-semibold text-gray-800">
                        Rp {{ number_format($account['balance'], 2, ',', '.') }}
                    </span>
                </td>

                {{-- Branch --}}
                <td class="px-5 py-4">
                    <div class="flex items-center gap-1.5 text-sm text-gray-500">
                        <svg class="w-3.5 h-3.5 text-gray-300 flex-shrink-0" fill="none"
                             stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/>
                        </svg>
                        {{ $account['branchName'] }}
                    </div>
                </td>

                {{-- Status --}}
                <td class="px-5 py-4">
                    @if(($account['status'] ?? 'PENDING') == 'ACTIVE')
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-green-50 text-green-600 border border-green-100">
                            Active
                        </span>
                    @elseif(($account['status'] ?? 'PENDING') == 'REJECTED')
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-red-50 text-red-600 border border-red-100">
                            Rejected
                        </span>
                    @elseif(($account['status'] ?? 'PENDING') == 'ON_HOLD')
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-gray-100 text-gray-600 border border-gray-200">
                            On Hold
                        </span>
                    @else
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-50 text-amber-600 border border-amber-100">
                            Pending
                        </span>
                    @endif
                </td>

                {{-- Actions --}}
                <td class="px-5 py-4 text-right">
                    <div class="flex items-center justify-end gap-2">
                        @if(($account['status'] ?? 'PENDING') == 'PENDING')
                            <form action="{{ route('admin.accounts.update-status', $account['accountNumber']) }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="status" value="ACTIVE">
                                <button type="submit" class="px-3 py-1 text-xs font-semibold text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 transition shadow-sm">
                                    Approve
                                </button>
                            </form>
                            <form action="{{ route('admin.accounts.update-status', $account['accountNumber']) }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="status" value="REJECTED">
                                <button type="submit" class="px-3 py-1 text-xs font-semibold text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition shadow-sm">
                                    Reject
                                </button>
                            </form>
                        @elseif(($account['status'] ?? 'PENDING') == 'ACTIVE')
                            <form action="{{ route('admin.accounts.update-status', $account['accountNumber']) }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="status" value="ON_HOLD">
                                <button type="submit" class="px-3 py-1 text-xs font-semibold text-amber-700 bg-amber-50 border border-amber-200 rounded-lg hover:bg-amber-100 transition shadow-sm">
                                    Put on Hold
                                </button>
                            </form>
                        @elseif(($account['status'] ?? 'PENDING') == 'ON_HOLD')
                            <form action="{{ route('admin.accounts.update-status', $account['accountNumber']) }}" method="POST" class="inline">
                                @csrf
                                <input type="hidden" name="status" value="ACTIVE">
                                <button type="submit" class="px-3 py-1 text-xs font-semibold text-white bg-green-600 rounded-lg hover:bg-green-700 transition shadow-sm">
                                    Activate
                                </button>
                            </form>
                        @else
                            <span class="text-xs text-gray-400 italic">No actions</span>
                        @endif
                    </div>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Footer --}}
    <div class="px-5 py-3.5 border-t border-gray-100 bg-gray-50/50 flex items-center justify-between">
        <p class="text-xs text-gray-400">
            Showing <span class="font-medium text-gray-600">{{ count($accounts) }}</span> accounts
        </p>
    </div>
</div>

@endsection
