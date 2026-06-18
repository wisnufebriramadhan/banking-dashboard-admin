<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Banking Admin')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
          rel="stylesheet">
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        .nav-active { background: rgba(255,255,255,0.18) !important; color: #fff !important; }
        .scrollbar-thin::-webkit-scrollbar { width: 4px; }
        .scrollbar-thin::-webkit-scrollbar-track { background: transparent; }
        .scrollbar-thin::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 2px; }
    </style>
</head>
<body class="bg-gray-50 text-gray-900">
<div class="flex min-h-screen">

    {{-- ── Sidebar ──────────────────────────────────── --}}
    <aside class="w-56 flex-shrink-0 flex flex-col" style="background: #4B2FD4;">

        {{-- Brand --}}
        <div class="flex items-center gap-3 px-5 py-5 border-b"
             style="border-color: rgba(255,255,255,0.1);">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0"
                 style="background: rgba(255,255,255,0.18);">
                <svg width="16" height="16" fill="none" stroke="white" stroke-width="1.8"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M3 21h18M3 10h18M5 6l7-3 7 3M4 10v11M20 10v11M8 10v11M16 10v11M12 10v11"/>
                </svg>
            </div>
            <span class="text-white font-semibold text-sm">BankAdmin</span>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto scrollbar-thin">

            <p class="text-xs font-semibold px-3 pb-2 pt-1 uppercase tracking-widest"
               style="color: rgba(255,255,255,0.4);">Main</p>

            @php
                $navItems = [
                    ['href' => '/admin/dashboard',    'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6', 'label' => 'Dashboard'],
                    ['href' => '/admin/accounts',     'icon' => 'M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2 M23 21v-2a4 4 0 00-3-3.87 M16 3.13a4 4 0 010 7.75', 'label' => 'Accounts'],
                    ['href' => '/admin/transactions', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'label' => 'Transactions'],
                    ['href' => '/admin/branches',     'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4', 'label' => 'Branches'],
                ];
            @endphp

            @foreach ($navItems as $item)
            <a href="{{ $item['href'] }}"
               class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm transition-colors
                      {{ request()->is(ltrim($item['href'],'/') . '*')
                         ? 'nav-active'
                         : 'text-purple-200 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor"
                     stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                </svg>
                {{ $item['label'] }}
            </a>
            @endforeach

            @if(session('user_role') === 'ROLE_SUPER_ADMIN')
            <div class="pt-4 mt-2 border-t" style="border-color: rgba(255,255,255,0.1);">
                <p class="text-xs font-semibold px-3 pb-2 uppercase tracking-widest"
                   style="color: rgba(255,255,255,0.4);">Super Admin</p>

                <a href="/admin/audit-logs"
                   class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm
                          {{ request()->is('admin/audit-logs*') ? 'nav-active' : 'text-purple-200 hover:bg-white/10 hover:text-white' }} transition-colors">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Audit Logs
                </a>

                <a href="/admin/branch-admins"
                   class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm
                          {{ request()->is('admin/branch-admins*') ? 'nav-active' : 'text-purple-200 hover:bg-white/10 hover:text-white' }} transition-colors">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    Admin List
                </a>

                <a href="/admin/register-admin"
                   class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm
                          {{ request()->is('admin/register-admin*') ? 'nav-active' : 'text-purple-200 hover:bg-white/10 hover:text-white' }} transition-colors">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor"
                         stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                    Register Admin
                </a>

                <a href="/admin/branches/create"
                   class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm
                          {{ request()->is('admin/branches/create*') ? 'nav-active' : 'text-purple-200 hover:bg-white/10 hover:text-white' }} transition-colors">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor"
                         stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Create Branch
                </a>
            </div>
            @endif
        </nav>

        {{-- User + Logout --}}
        <div class="px-3 py-4 border-t" style="border-color: rgba(255,255,255,0.1);">
            <div class="flex items-center gap-2.5 px-3 py-2 rounded-lg mb-1">
                <div class="w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0
                            text-xs font-semibold text-white"
                     style="background: rgba(255,255,255,0.2);">
                    {{ strtoupper(substr(session('username', 'A'), 0, 2)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-medium text-white truncate">
                        {{ session('username', 'Admin') }}
                    </p>
                    <p class="text-[10px]" style="color: rgba(255,255,255,0.45);">
                        {{ session('user_role') === 'ROLE_SUPER_ADMIN' ? 'Super Admin' : 'Admin' }}
                    </p>
                </div>
            </div>
            <form action="/logout" method="POST">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm
                               transition-colors hover:bg-red-500/20"
                        style="color: rgba(255, 120, 120, 0.85);">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor"
                         stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- ── Main ─────────────────────────────────────── --}}
    <div class="flex-1 flex flex-col min-w-0">

        {{-- Topbar --}}
        <header class="bg-white border-b border-gray-100 px-6 py-3.5 flex items-center
                       justify-between flex-shrink-0">
            <div>
                <h1 class="text-base font-semibold text-gray-800">
                    @yield('page_title', 'Dashboard')
                </h1>
                <p class="text-[10px] text-gray-400 mt-0.5">
                    {{ now()->translatedFormat('l, d F Y') }}
                </p>
            </div>
        </header>

        {{-- Flash messages --}}
        <div class="px-6 pt-4 space-y-3">
            @if(session('success'))
            <div class="flex items-center gap-3 bg-green-50 border border-green-200
                        rounded-xl px-4 py-3 shadow-sm">
                <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none"
                     stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-sm text-green-700">{{ session('success') }}</p>
                <button onclick="this.parentElement.remove()"
                        class="ml-auto text-green-400 hover:text-green-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            @endif

            @if(session('error'))
            <div class="flex items-center gap-3 bg-red-50 border border-red-200
                        rounded-xl px-4 py-3 shadow-sm">
                <svg class="w-4 h-4 text-red-500 flex-shrink-0" fill="none"
                     stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/>
                    <path stroke-linecap="round" d="M12 8v4m0 4h.01"/>
                </svg>
                <p class="text-sm text-red-600">{{ session('error') }}</p>
                <button onclick="this.parentElement.remove()"
                        class="ml-auto text-red-400 hover:text-red-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            @endif
        </div>

        {{-- Page content --}}
        <main class="flex-1 overflow-y-auto p-6">
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
