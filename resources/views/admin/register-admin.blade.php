@extends('layouts.app')

@section('title', 'Register Admin — Banking Admin')
@section('page_title', 'Register Admin')

@section('content')
<div class="max-w-xl">

    <div class="mb-5">
        <h2 class="text-base font-semibold text-gray-800">Buat Akun Admin Baru</h2>
        <p class="text-sm text-gray-400 mt-0.5">Admin baru akan memiliki akses sesuai role yang dipilih</p>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <form action="/admin/register-admin" method="POST" class="space-y-5">
            @csrf

            {{-- Username --}}
            <div>
                <label class="block text-xs font-semibold text-gray-400 uppercase
                              tracking-wider mb-1.5" for="username">
                    Username
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center
                                pointer-events-none">
                        <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor"
                             stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2
                                     M12 11a4 4 0 100-8 4 4 0 000 8z"/>
                        </svg>
                    </div>
                    <input
                        type="text" id="username" name="username"
                        value="{{ old('username') }}"
                        placeholder="cth. admin.jakarta"
                        required
                        class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-200
                               rounded-xl bg-gray-50 text-gray-900 placeholder-gray-300
                               focus:outline-none focus:border-indigo-300
                               focus:ring-2 focus:ring-indigo-100 transition"
                    >
                </div>
                @error('username')
                    <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <label class="block text-xs font-semibold text-gray-400 uppercase
                              tracking-wider mb-1.5" for="password">
                    Password
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center
                                pointer-events-none">
                        <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor"
                                 stroke-width="1.8" viewBox="0 0 24 24">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M7 11V7a5 5 0 0110 0v4"/>
                        </svg>
                    </div>
                    <input
                        type="password" id="password" name="password"
                        placeholder="Minimal 8 karakter"
                        required
                        class="w-full pl-10 pr-11 py-2.5 text-sm border border-gray-200
                               rounded-xl bg-gray-50 text-gray-900 placeholder-gray-300
                               focus:outline-none focus:border-indigo-300
                               focus:ring-2 focus:ring-indigo-100 transition"
                    >
                    <button type="button" onclick="togglePw()"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center
                                   text-gray-300 hover:text-gray-500 transition">
                        <svg id="eye-open" class="w-4 h-4" fill="none" stroke="currentColor"
                             stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg id="eye-closed" class="w-4 h-4 hidden" fill="none"
                             stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8
                                     a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0
                                     0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19
                                     m-6.72-1.07a3 3 0 11-4.24-4.24M1 1l22 22"/>
                        </svg>
                    </button>
                </div>
                <p class="text-xs text-gray-400 mt-1">Gunakan kombinasi huruf, angka, dan simbol</p>
                @error('password')
                    <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="border-t border-gray-100 pt-1"></div>

            {{-- Role --}}
            <div>
                <label class="block text-xs font-semibold text-gray-400 uppercase
                              tracking-wider mb-2">
                    Role
                </label>
                <div class="grid grid-cols-2 gap-3">
                    @foreach([
                        ['ROLE_BRANCH_ADMIN', 'Branch Admin', 'Kelola satu cabang saja',
                         'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
                        ['ROLE_SUPER_ADMIN',  'Super Admin',  'Akses penuh semua cabang',
                         'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                    ] as [$val, $title, $sub, $icon])
                    <label class="cursor-pointer">
                        <input type="radio" name="role" value="{{ $val }}"
                               class="sr-only peer"
                               {{ $val === 'ROLE_BRANCH_ADMIN' ? 'checked' : '' }}>
                        <div class="border border-gray-200 rounded-xl p-3.5 transition
                                    hover:border-gray-300
                                    peer-checked:border-indigo-300 peer-checked:bg-indigo-50/60">
                            <div class="flex items-start justify-between mb-2">
                                <div class="w-7 h-7 rounded-lg bg-gray-100 flex items-center
                                            justify-center flex-shrink-0
                                            peer-checked:bg-indigo-100">
                                    <svg class="w-3.5 h-3.5 text-gray-400
                                                peer-checked:text-indigo-500"
                                         fill="none" stroke="currentColor" stroke-width="1.8"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="{{ $icon }}"/>
                                    </svg>
                                </div>
                                <div class="w-4 h-4 rounded-full border-2 border-gray-300
                                            flex-shrink-0 mt-0.5
                                            peer-checked:border-indigo-500
                                            peer-checked:bg-indigo-500">
                                </div>
                            </div>
                            <p class="text-sm font-semibold text-gray-800">{{ $title }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $sub }}</p>
                        </div>
                    </label>
                    @endforeach
                </div>
                @error('role')
                    <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Branch --}}
            <div>
                <label class="block text-xs font-semibold text-gray-400 uppercase
                              tracking-wider mb-1.5" for="branchCode">
                    Cabang
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center
                                pointer-events-none">
                        <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor"
                             stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5
                                     m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0
                                     011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <select
                        id="branchCode" name="branchCode" required
                        class="w-full pl-10 pr-10 py-2.5 text-sm border border-gray-200
                               rounded-xl bg-gray-50 text-gray-900 appearance-none
                               focus:outline-none focus:border-indigo-300
                               focus:ring-2 focus:ring-indigo-100 transition cursor-pointer"
                    >
                        <option value="">-- Pilih Cabang --</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch['branchCode'] }}"
                                    {{ old('branchCode') == $branch['branchCode'] ? 'selected' : '' }}>
                                {{ $branch['name'] }}
                            </option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center
                                pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                             stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </div>
                @error('branchCode')
                    <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="border-t border-gray-100 pt-5 flex items-center gap-3">
                <button
                    type="submit"
                    class="flex items-center gap-2 px-5 py-2.5 text-sm font-semibold
                           text-white rounded-xl bg-indigo-500 hover:bg-indigo-600 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0
                                 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                    Register Admin
                </button>
                <a href="/admin/dashboard"
                   class="px-5 py-2.5 text-sm font-medium text-gray-400 hover:text-gray-600
                          rounded-xl hover:bg-gray-100 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function togglePw() {
    const inp = document.getElementById('password');
    const open = document.getElementById('eye-open');
    const closed = document.getElementById('eye-closed');
    if (inp.type === 'password') {
        inp.type = 'text';
        open.classList.add('hidden');
        closed.classList.remove('hidden');
    } else {
        inp.type = 'password';
        open.classList.remove('hidden');
        closed.classList.add('hidden');
    }
}
</script>
@endsection