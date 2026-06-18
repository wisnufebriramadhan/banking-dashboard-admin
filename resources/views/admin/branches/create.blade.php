@extends('layouts.app')

@section('title', 'Create Branch — Banking Admin')
@section('page_title', 'Create Branch')

@section('content')
<div class="max-w-xl">

    <div class="mb-5">
        <h2 class="text-base font-semibold text-gray-800">Tambah Cabang Baru</h2>
        <p class="text-sm text-gray-400 mt-0.5">Isi informasi cabang yang akan ditambahkan ke sistem</p>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <form action="/admin/branches" method="POST" class="space-y-5">
            @csrf

            <div class="grid grid-cols-2 gap-4">

                {{-- Nama Cabang --}}
                <div class="col-span-2">
                    <label class="block text-xs font-semibold text-gray-400 uppercase
                                  tracking-wider mb-1.5" for="name">
                        Nama Cabang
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
                        <input
                            type="text" id="name" name="name"
                            value="{{ old('name') }}"
                            placeholder="cth. Cabang Jakarta Selatan"
                            required
                            class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-200
                                   rounded-xl bg-gray-50 text-gray-900 placeholder-gray-300
                                   focus:outline-none focus:border-indigo-300
                                   focus:ring-2 focus:ring-indigo-100 transition"
                        >
                    </div>
                    @error('name')
                        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Kode Cabang --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-400 uppercase
                                  tracking-wider mb-1.5" for="branchCode">
                        Kode Cabang
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center
                                    pointer-events-none">
                            <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor"
                                 stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                            </svg>
                        </div>
                        <input
                            type="text" id="branchCode" name="branchCode"
                            value="{{ old('branchCode') }}"
                            placeholder="cth. JKT-001"
                            required
                            class="w-full pl-10 pr-4 py-2.5 text-sm font-mono border border-gray-200
                                   rounded-xl bg-gray-50 text-gray-900 placeholder-gray-300
                                   focus:outline-none focus:border-indigo-300
                                   focus:ring-2 focus:ring-indigo-100 transition uppercase"
                        >
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Huruf kapital & angka, cth: JKT-001</p>
                    @error('branchCode')
                        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Kota --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-400 uppercase
                                  tracking-wider mb-1.5" for="city">
                        Kota
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center
                                    pointer-events-none">
                            <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor"
                                 stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827
                                         0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <input
                            type="text" id="city" name="city"
                            value="{{ old('city') }}"
                            placeholder="cth. Jakarta"
                            class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-200
                                   rounded-xl bg-gray-50 text-gray-900 placeholder-gray-300
                                   focus:outline-none focus:border-indigo-300
                                   focus:ring-2 focus:ring-indigo-100 transition"
                        >
                    </div>
                </div>

                {{-- Alamat --}}
                <div class="col-span-2">
                    <label class="block text-xs font-semibold text-gray-400 uppercase
                                  tracking-wider mb-1.5" for="address">
                        Alamat
                    </label>
                    <div class="relative">
                        <div class="absolute top-3 left-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor"
                                 stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0
                                         011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1
                                         0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0
                                         0L9 7"/>
                            </svg>
                        </div>
                        <textarea
                            id="address" name="address" rows="3"
                            placeholder="Alamat lengkap cabang..."
                            class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-200
                                   rounded-xl bg-gray-50 text-gray-900 placeholder-gray-300
                                   focus:outline-none focus:border-indigo-300
                                   focus:ring-2 focus:ring-indigo-100 transition resize-none"
                        >{{ old('address') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-100 pt-5 flex items-center gap-3">
                <button
                    type="submit"
                    class="flex items-center gap-2 px-5 py-2.5 text-sm font-semibold
                           text-white rounded-xl bg-indigo-500 hover:bg-indigo-600 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Buat Cabang
                </button>
                <a href="/admin/branches"
                   class="px-5 py-2.5 text-sm font-medium text-gray-400 hover:text-gray-600
                          rounded-xl hover:bg-gray-100 transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection