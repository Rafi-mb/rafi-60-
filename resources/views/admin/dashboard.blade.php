@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="p-6">
        @if(session('success'))
            <div class="mb-4 p-3 rounded-lg bg-green-100 text-green-800 border border-green-200">
                {{ session('success') }}
            </div>
        @endif

        <!-- Alert Error -->
        @if(session('error'))
            <div class="mb-4 p-3 rounded-lg bg-red-100 text-red-800 border border-red-200">
                {{ session('error') }}
            </div>
        @endif
        <!-- Welcome -->
        <div class="mb-8">
            <div class="flex items-center gap-3">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">
                    Halo, selamat datang {{ ucfirst(auth('admin')->user()->username) }}!
                </h1>
                <img src="{{ asset('stk.gif') }}" alt="hello" class="w-16 h-16 object-contain relative -top-3">
            </div>

            <p class="text-gray-600">
                Berikut adalah ringkasan data perpustakaan saat ini.
            </p>
        </div>

        <!-- Statistik -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

            <!-- Total Buku -->
            <div class="bg-[#fffaf3] rounded-2xl shadow p-6 border border-[#eadfce] hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-2">Total Buku</p>
                        <h2 class="text-4xl font-bold text-blue-600">{{ $totalBuku }}</h2>
                    </div>
                    <div class="bg-blue-100 text-blue-600 p-4 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 21v-6" />
                            <path d="M12 21V3" />
                            <path d="M19 21V9" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total Siswa -->
            <div class="bg-[#fffaf3] rounded-2xl shadow p-6 border border-[#eadfce] hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-2">Total Siswa</p>
                        <h2 class="text-4xl font-bold text-green-600">{{ $totalSiswa }}</h2>
                    </div>
                    <div class="bg-green-100 text-green-600 p-4 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="8" r="5" />
                            <path d="M20 21a8 8 0 0 0-16 0" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Transaksi Aktif -->
            <div class="bg-[#fffaf3] rounded-2xl shadow p-6 border border-[#eadfce] hover:shadow-lg transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-2">Transaksi Aktif</p>
                        <h2 class="text-4xl font-bold text-yellow-500">{{ $transaksiAktif }}</h2>
                    </div>
                    <div class="bg-yellow-100 text-yellow-600 p-4 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 8v4l3 3" />
                            <circle cx="12" cy="12" r="10" />
                        </svg>
                    </div>
                </div>
            </div>

        </div>

        <!-- Quick Menu -->
        <div class="mt-10">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Menu Cepat</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <a href="{{ route('admin.buku.index') }}"
                    class="bg-[#fffaf3] rounded-2xl shadow p-5 border border-[#eadfce] hover:shadow-lg transition block">
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="text-[#8B3A2E]" width="20" height="20" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-square-library-icon lucide-square-library">
                            <rect width="18" height="18" x="3" y="3" rx="2" />
                            <path d="M7 7v10" />
                            <path d="M11 7v10" />
                            <path d="m15 7 2 10" />
                        </svg>
                        <h3 class="text-lg font-semibold text-gray-800">Kelola Buku</h3>
                    </div>
                    <p class="text-gray-600 text-sm">Tambah, edit, dan hapus data buku perpustakaan.</p>
                </a>

                <a href="{{ route('admin.siswa.index') }}"
                    class="bg-[#fffaf3] rounded-2xl shadow p-5 border border-[#eadfce] hover:shadow-lg transition block">
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="text-[#8B3A2E]" width="20" height="20" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-user-icon lucide-user">
                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                        <h3 class="text-lg font-semibold text-gray-800">Kelola Siswa</h3>
                    </div>
                    <p class="text-gray-600 text-sm">Lihat dan atur data siswa yang terdaftar.</p>
                </a>

                <a href="{{ route('admin.transaksi.index') }}"
                    class="bg-[#fffaf3] rounded-2xl shadow p-5 border border-[#eadfce] hover:shadow-lg transition block">
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="text-[#8B3A2E]" width="20" height="20" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-clipboard-check-icon lucide-clipboard-check">
                            <rect width="8" height="4" x="8" y="2" rx="1" ry="1" />
                            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                            <path d="m9 14 2 2 4-4" />
                        </svg>
                        <h3 class="text-lg font-semibold text-gray-800">Kelola Transaksi</h3>
                    </div>
                    <p class="text-gray-600 text-sm">Proses peminjaman dan pengembalian buku.</p>
                </a>
            </div>
        </div>
    </div>
@endsection