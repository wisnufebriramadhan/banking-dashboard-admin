@extends('layouts.app')

@section('title', 'Dashboard — Banking Admin')
@section('page_title', 'Dashboard Overview')

@section('content')

{{-- Stat cards --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

    @foreach([
        [
            'label'   => 'Total Accounts',
            'value'   => $totalAccounts ?? 128,
            'meta'    => 'Active customer accounts',
            'badge'   => '+4.2%',
            'badge_color' => 'green',
            'icon_path' => 'M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2 M23 21v-2a4 4 0 00-3-3.87 M16 3.13a4 4 0 010 7.75',
            'icon_bg' => 'bg-purple-50', 'icon_color' => 'text-purple-600',
        ],
        [
            'label'   => 'Total Branches',
            'value'   => $totalBranches ?? 12,
            'meta'    => 'Operational branches',
            'badge'   => null,
            'icon_path' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
            'icon_bg' => 'bg-green-50', 'icon_color' => 'text-green-600',
        ],
        [
            'label'   => 'Pending Approvals',
            'value'   => $pendingApprovals ?? 5,
            'meta'    => 'Requires admin action',
            'badge'   => 'Perlu tindakan',
            'badge_color' => 'amber',
            'icon_path' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
            'icon_bg' => 'bg-amber-50', 'icon_color' => 'text-amber-600',
        ],
    ] as $stat)
    <div class="bg-white rounded-xl border border-gray-100 p-5 hover:shadow-sm transition-shadow">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-wide">
                {{ $stat['label'] }}
            </span>
            <div class="w-8 h-8 rounded-lg {{ $stat['icon_bg'] }} flex items-center justify-center">
                <svg class="w-4 h-4 {{ $stat['icon_color'] }}" fill="none" stroke="currentColor"
                     stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $stat['icon_path'] }}"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-gray-900">{{ $stat['value'] }}</p>
        <div class="flex items-center gap-2 mt-2">
            @if($stat['badge'] ?? false)
                @php
                    $bc = $stat['badge_color'] ?? 'gray';
                    $bcMap = [
                        'green' => 'bg-green-100 text-green-700',
                        'amber' => 'bg-amber-100 text-amber-700',
                        'red'   => 'bg-red-100 text-red-700',
                    ];
                @endphp
                <span class="text-xs font-semibold px-2 py-0.5 rounded
                             {{ $bcMap[$bc] ?? 'bg-gray-100 text-gray-600' }}">
                    {{ $stat['badge'] }}
                </span>
            @endif
            <span class="text-xs text-gray-400">{{ $stat['meta'] }}</span>
        </div>
    </div>
    @endforeach
</div>

{{-- Bottom row --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

    {{-- Recent activity --}}
    <div class="lg:col-span-2 bg-white rounded-xl border border-gray-100 p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-semibold text-gray-800">Aktivitas Terakhir</h3>
            <a href="/admin/transactions"
               class="text-xs font-medium hover:underline" style="color: #6B4EFF;">
                Lihat semua
            </a>
        </div>
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100">
                    <th class="text-left text-xs font-semibold text-gray-400 uppercase
                               tracking-wide pb-2 pr-4">Nasabah</th>
                    <th class="text-left text-xs font-semibold text-gray-400 uppercase
                               tracking-wide pb-2 pr-4">Tipe</th>
                    <th class="text-left text-xs font-semibold text-gray-400 uppercase
                               tracking-wide pb-2 pr-4">Nominal</th>
                    <th class="text-left text-xs font-semibold text-gray-400 uppercase
                               tracking-wide pb-2 pr-4">Waktu</th>
                    <th class="text-left text-xs font-semibold text-gray-400 uppercase
                               tracking-wide pb-2">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentTransactions ?? [] as $tx)
                <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                    <td class="py-3 pr-4 font-medium text-gray-800">{{ $tx['sourceAccountNumber'] }}</td>
                    <td class="py-3 pr-4 text-gray-500">{{ $tx['description'] }}</td>
                    <td class="py-3 pr-4 font-medium text-gray-800">
                        Rp {{ number_format($tx['amount'], 0, ',', '.') }}
                    </td>
                    <td class="py-3 pr-4 text-gray-400 text-xs">
                        {{ \Carbon\Carbon::parse($tx['transactionDate'])->format('H:i') }}
                    </td>
                    <td class="py-3">
                        @php
                            $statusMap = [
                                'SUCCESS' => ['bg-green-100 text-green-700', 'Berhasil'],
                                'PENDING' => ['bg-amber-100 text-amber-700', 'Pending'],
                                'FAILED'  => ['bg-red-100 text-red-700',   'Ditolak'],
                            ];
                            [$cls, $lbl] = $statusMap[$tx['status']] ?? ['bg-gray-100 text-gray-500', $tx['status']];
                        @endphp
                        <span class="text-xs font-semibold px-2 py-0.5 rounded {{ $cls }}">
                            {{ $lbl }}
                        </span>
                    </td>
                </tr>
                @empty
                {{-- Sample rows when no real data --}}
                @foreach([
                    ['Andi Wijaya',   'Transfer', '2.000.000', '14:22', 'SUCCESS'],
                    ['Siti Rahayu',   'Top Up',   '500.000',   '13:45', 'SUCCESS'],
                    ['Budi Santoso',  'Transfer', '5.000.000', '11:10', 'PENDING'],
                    ['Dewi Lestari',  'Withdraw', '1.200.000', '09:33', 'FAILED'],
                ] as [$name, $type, $nominal, $time, $status])
                @php
                    $statusMap = [
                        'SUCCESS' => ['bg-green-100 text-green-700', 'Berhasil'],
                        'PENDING' => ['bg-amber-100 text-amber-700', 'Pending'],
                        'FAILED'  => ['bg-red-100 text-red-700',   'Ditolak'],
                    ];
                    [$cls, $lbl] = $statusMap[$status];
                @endphp
                <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                    <td class="py-3 pr-4 font-medium text-gray-800">{{ $name }}</td>
                    <td class="py-3 pr-4 text-gray-500">{{ $type }}</td>
                    <td class="py-3 pr-4 font-medium text-gray-800">Rp {{ $nominal }}</td>
                    <td class="py-3 pr-4 text-gray-400 text-xs">{{ $time }}</td>
                    <td class="py-3">
                        <span class="text-xs font-semibold px-2 py-0.5 rounded {{ $cls }}">
                            {{ $lbl }}
                        </span>
                    </td>
                </tr>
                @endforeach
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Quick actions --}}
    <div class="bg-white rounded-xl border border-gray-100 p-5">
        <h3 class="text-sm font-semibold text-gray-800 mb-4">Aksi Cepat</h3>
        <div class="space-y-1">
            @foreach([
                [
                    'href'  => '/admin/register-admin',
                    'label' => 'Register Admin',
                    'sub'   => 'Tambah admin baru',
                    'bg'    => 'bg-purple-50', 'color' => 'text-purple-600',
                    'icon'  => 'M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z',
                ],
                [
                    'href'  => '/admin/branches/create',
                    'label' => 'Create Branch',
                    'sub'   => 'Buka cabang baru',
                    'bg'    => 'bg-green-50', 'color' => 'text-green-600',
                    'icon'  => 'M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z',
                ],
                [
                    'href'  => '/admin/reports',
                    'label' => 'Export Report',
                    'sub'   => 'Download laporan',
                    'bg'    => 'bg-amber-50', 'color' => 'text-amber-600',
                    'icon'  => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                ],
                [
                    'href'  => '/admin/accounts',
                    'label' => 'Pending Review',
                    'sub'   => ($pendingApprovals ?? 5) . ' menunggu approval',
                    'bg'    => 'bg-red-50', 'color' => 'text-red-500',
                    'icon'  => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
                ],
            ] as $action)
            <a href="{{ $action['href'] }}"
               class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-50
                      transition-colors group">
                <div class="w-8 h-8 rounded-lg {{ $action['bg'] }} flex items-center
                            justify-center flex-shrink-0">
                    <svg class="w-4 h-4 {{ $action['color'] }}" fill="none" stroke="currentColor"
                         stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="{{ $action['icon'] }}"/>
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-medium text-gray-800">{{ $action['label'] }}</p>
                    <p class="text-xs text-gray-400">{{ $action['sub'] }}</p>
                </div>
                <svg class="w-4 h-4 text-gray-300 group-hover:text-gray-400 transition-colors
                            flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
            @endforeach
        </div>
    </div>
</div>

@endsection