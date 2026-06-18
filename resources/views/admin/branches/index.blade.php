@extends('layouts.app')

@section('title', 'Branches — Banking Admin')
@section('page_title', 'Branches')

@section('content')

<div class="bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm">

    {{-- Table header --}}
    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
        <div>
            <h3 class="text-sm font-semibold text-gray-800">Daftar Cabang</h3>
            <p class="text-xs text-gray-400 mt-0.5">{{ count($branches) }} cabang terdaftar</p>
        </div>
        <div class="flex items-center gap-2">
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor"
                         stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"/>
                        <path stroke-linecap="round" d="m21 21-4.35-4.35"/>
                    </svg>
                </div>
                <input
                    type="text"
                    placeholder="Cari cabang..."
                    oninput="filterTable(this.value)"
                    class="pl-8 pr-4 py-2 text-sm border border-gray-200 rounded-lg
                           bg-white text-gray-900 placeholder-gray-400 w-44
                           focus:outline-none focus:border-indigo-300
                           focus:ring-2 focus:ring-indigo-100 transition"
                >
            </div>
            @if(session('user_role') === 'ROLE_SUPER_ADMIN')
            <a href="/admin/branches/create"
               class="flex items-center gap-1.5 px-4 py-2 text-sm font-semibold text-white
                      rounded-lg transition hover:opacity-90 bg-indigo-500">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Cabang
            </a>
            @endif
        </div>
    </div>

    {{-- Table --}}
    <table class="w-full text-sm" id="branches-table">
        <thead>
            <tr class="border-b border-gray-100">
                <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-400
                           uppercase tracking-wider">Nama Cabang</th>
                <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-400
                           uppercase tracking-wider">Kode</th>
                <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-400
                           uppercase tracking-wider">Kota</th>
                <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-400
                           uppercase tracking-wider">Status</th>
                @if(session('user_role') === 'ROLE_SUPER_ADMIN')
                <th class="px-5 py-3.5 text-right text-xs font-semibold text-gray-400
                           uppercase tracking-wider">Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50" id="table-body">
            @forelse($branches as $branch)
            <tr class="hover:bg-gray-50/60 transition-colors">
                <td class="px-5 py-3.5 font-medium text-gray-800">
                    {{ $branch['name'] }}
                </td>
                <td class="px-5 py-3.5">
                    <span class="text-xs font-mono bg-indigo-50 text-indigo-600
                                 px-2.5 py-1 rounded-md font-medium">
                        {{ $branch['code'] ?? $branch['branchCode'] }}
                    </span>
                </td>
                <td class="px-5 py-3.5 text-gray-500">
                    <div class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-gray-300 flex-shrink-0" fill="none"
                             stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827
                                     0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        {{ $branch['city'] ?? '-' }}
                    </div>
                </td>
                <td class="px-5 py-3.5">
                    @php
                        $status = $branch['status'] ?? 'ACTIVE';
                        $statusMap = [
                            'ACTIVE'      => ['bg-emerald-50 text-emerald-600',  '● Aktif'],
                            'MAINTENANCE' => ['bg-amber-50 text-amber-600',      '● Maintenance'],
                            'INACTIVE'    => ['bg-gray-100 text-gray-400',       '● Nonaktif'],
                        ];
                        [$cls, $lbl] = $statusMap[$status] ?? ['bg-gray-100 text-gray-400', $status];
                    @endphp
                    <span class="text-xs font-medium px-2.5 py-1 rounded-full {{ $cls }}">
                        {{ $lbl }}
                    </span>
                </td>
                @if(session('user_role') === 'ROLE_SUPER_ADMIN')
                <td class="px-5 py-3.5">
                    <div class="flex items-center justify-end gap-1.5">
                        <a href="/admin/branches/{{ $branch['branchCode'] ?? $branch['code'] }}/edit"
                           class="w-7 h-7 rounded-lg border border-gray-200 flex items-center
                                  justify-center text-gray-400 hover:bg-indigo-50
                                  hover:border-indigo-200 hover:text-indigo-500 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                 stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0
                                         002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828
                                         15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </a>
                        <form action="/admin/branches/{{ $branch['branchCode'] ?? $branch['code'] }}"
                              method="POST" class="inline"
                              onsubmit="return confirm('Hapus cabang ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="w-7 h-7 rounded-lg border border-gray-200
                                           flex items-center justify-center text-gray-400
                                           hover:bg-red-50 hover:border-red-200
                                           hover:text-red-400 transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                     stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0
                                             01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0
                                             00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </td>
                @endif
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-5 py-14 text-center text-sm text-gray-400">
                    <svg class="w-8 h-8 text-gray-200 mx-auto mb-2.5" fill="none"
                         stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5
                                 m-9 0H3m2 0h5"/>
                    </svg>
                    Belum ada cabang yang terdaftar
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Footer --}}
    <div class="flex items-center justify-between px-5 py-3.5 border-t border-gray-100 bg-gray-50/40">
        <p class="text-xs text-gray-400">
            Menampilkan <span class="font-medium text-gray-600">{{ count($branches) }}</span>
            cabang
        </p>
    </div>
</div>

<script>
function filterTable(query) {
    const q = query.toLowerCase();
    document.querySelectorAll('#table-body tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
}
</script>
@endsection