<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Banking Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        .field-focus:focus {
            outline: none;
            border-color: #6B4EFF;
            box-shadow: 0 0 0 3px rgba(107, 78, 255, 0.12);
        }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">

    <div class="flex w-full max-w-4xl rounded-2xl overflow-hidden shadow-xl">

        {{-- ── Kiri: Branding ─────────────────────────── --}}
        <div class="hidden md:flex flex-col justify-between flex-1 p-12"
             style="background: linear-gradient(135deg, #6B4EFF 0%, #4B2FD4 100%);">
            <div>
                {{-- Logo --}}
                <div class="flex items-center gap-3 mb-10">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center"
                         style="background: rgba(255,255,255,0.18);">
                        <svg width="20" height="20" fill="none" stroke="white" stroke-width="1.8"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M3 21h18M3 10h18M5 6l7-3 7 3M4 10v11M20 10v11M8 10v11M16 10v11M12 10v11"/>
                        </svg>
                    </div>
                    <span class="text-white font-semibold text-lg">BankAdmin</span>
                </div>

                {{-- Hero text --}}
                <h1 class="text-white text-3xl font-bold leading-snug mb-4">
                    Kelola transaksi<br>dan akun nasabah<br>dengan mudah
                </h1>
                <p class="text-purple-200 text-sm leading-relaxed">
                    Platform administrasi perbankan terpusat untuk monitoring,
                    persetujuan, dan pelaporan real-time.
                </p>
            </div>

            {{-- Stats --}}
            <div class="grid grid-cols-2 gap-3">
                @foreach([
                    ['12.4K',   'Total nasabah aktif'],
                    ['Rp 4.2M', 'Volume transaksi hari ini'],
                    ['99.8%',   'Uptime sistem'],
                    ['38',      'Antrian persetujuan'],
                ] as [$val, $lbl])
                <div class="rounded-xl p-4"
                     style="background: rgba(255,255,255,0.1); border: 0.5px solid rgba(255,255,255,0.15);">
                    <p class="text-white font-semibold text-lg leading-none mb-1">{{ $val }}</p>
                    <p class="text-purple-200 text-xs">{{ $lbl }}</p>
                </div>
                @endforeach
            </div>

            {{-- SSL badge --}}
            <div class="flex items-center gap-2 mt-6">
                <svg width="14" height="14" fill="none" stroke="rgba(255,255,255,0.5)"
                     stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
                <span class="text-xs" style="color: rgba(255,255,255,0.45);">
                    Koneksi terenkripsi SSL/TLS
                </span>
            </div>
        </div>

        {{-- ── Kanan: Form ────────────────────────────── --}}
        <div class="w-full md:w-96 bg-white flex flex-col justify-center p-10">

            <h2 class="text-gray-900 font-bold text-xl mb-1">Masuk ke Admin Panel</h2>
            <p class="text-gray-500 text-sm mb-8">Gunakan kredensial administrator Anda</p>

            {{-- Error alert --}}
            @if ($errors->any())
            <div class="flex items-start gap-3 bg-red-50 border border-red-200
                        rounded-xl px-4 py-3 mb-6">
                <svg class="w-4 h-4 text-red-500 mt-0.5 flex-shrink-0" fill="none"
                     stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/>
                    <path stroke-linecap="round" d="M12 8v4m0 4h.01"/>
                </svg>
                <p class="text-red-600 text-sm">{{ $errors->first() }}</p>
            </div>
            @endif

            <form action="/login" method="POST" class="space-y-5">
                @csrf

                {{-- Username --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase
                                  tracking-wide mb-2" for="username">
                        Username
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center
                                    pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                                 stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                        </div>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            value="{{ old('username') }}"
                            placeholder="admin@bank.id"
                            autocomplete="username"
                            required
                            class="field-focus w-full pl-10 pr-4 py-2.5 text-sm text-gray-900
                                   border border-gray-200 rounded-xl bg-gray-50
                                   placeholder-gray-300 transition-all"
                        >
                    </div>
                </div>

                {{-- Password --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase
                                  tracking-wide mb-2" for="password">
                        Password
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center
                                    pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                                 stroke-width="1.8" viewBox="0 0 24 24">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M7 11V7a5 5 0 0110 0v4"/>
                            </svg>
                        </div>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="••••••••"
                            autocomplete="current-password"
                            required
                            class="field-focus w-full pl-10 pr-11 py-2.5 text-sm text-gray-900
                                   border border-gray-200 rounded-xl bg-gray-50
                                   placeholder-gray-300 transition-all"
                        >
                        {{-- Toggle show/hide --}}
                        <button type="button" id="pw-toggle"
                                onclick="togglePassword()"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center
                                       text-gray-400 hover:text-gray-600 transition-colors">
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
                                         0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07
                                         a3 3 0 11-4.24-4.24M1 1l22 22"/>
                            </svg>
                        </button>
                    </div>
                    <div class="flex justify-end mt-1.5">
                        <a href="#" class="text-xs font-medium"
                           style="color: #6B4EFF;">Lupa password?</a>
                    </div>
                </div>

                {{-- Submit --}}
                <button type="submit"
                        class="w-full flex items-center justify-center gap-2 py-3
                               rounded-xl text-sm font-semibold text-white
                               transition-opacity hover:opacity-90 active:scale-[0.99]"
                        style="background: #6B4EFF;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                         stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4
                                 M10 17l5-5-5-5M15 12H3"/>
                    </svg>
                    Masuk
                </button>

            </form>

            {{-- Footer --}}
            <div class="flex items-center justify-center gap-1.5 mt-8">
                <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor"
                     stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
                <span class="text-xs text-gray-400">Akses hanya untuk admin terverifikasi</span>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const eyeOpen = document.getElementById('eye-open');
            const eyeClosed = document.getElementById('eye-closed');
            if (input.type === 'password') {
                input.type = 'text';
                eyeOpen.classList.add('hidden');
                eyeClosed.classList.remove('hidden');
            } else {
                input.type = 'password';
                eyeOpen.classList.remove('hidden');
                eyeClosed.classList.add('hidden');
            }
        }
    </script>

</body>
</html>