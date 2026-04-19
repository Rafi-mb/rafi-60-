@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <div class="min-h-screen flex items-center justify-center px-4 py-8">

        <div
            class="w-full max-w-5xl min-h-[750px] bg-white rounded-3xl shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-2">

            <!-- LEFT SIDE -->
            <div class="hidden md:flex flex-col justify-between text-white p-10 relative overflow-hidden">

                <!-- Background Image -->
                <div class="absolute inset-0">
                    <img src="{{ asset('desainperpus.avif') }}" alt="Background Perpustakaan"
                        class="w-full h-full object-cover">
                </div>

                <!-- Overlay Transparan -->
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>

                <!-- Content -->
                <div class="relative z-10">
                    <div class="flex items-center gap-3 mb-8">
                        <div
                            class="bg-[#8B3A2E] p-2 rounded-xl flex items-center justify-center text-white shadow-lg shadow-[#8B3A2E]/20">
                            <svg xmlns="http://www.w3.org/2000/svg" width="34" height="34" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-library-big-icon lucide-library-big">
                                <rect width="8" height="18" x="3" y="3" rx="1" />
                                <path d="M7 3v18" />
                                <path
                                    d="M20.4 18.9c.2.5-.1 1.1-.6 1.3l-1.9.7c-.5.2-1.1-.1-1.3-.6L11.1 5.1c-.2-.5.1-1.1.6-1.3l1.9-.7c.5-.2 1.1.1 1.3.6Z" />
                            </svg>
                        </div>
                        <h1 class="text-3xl font-bold tracking-tight text-[#8B3A2E]">Perpus<span
                                class="text-[#c97b4b]">takaan</span></h1>
                    </div>

                    <h2 class="text-4xl font-extrabold leading-tight mb-4">
                        Selamat Datang di Sistem Perpustakaan Sekolah
                    </h2>

                    <p class="text-white/90 text-lg leading-relaxed max-w-lg">
                        Kelola data buku, transaksi peminjaman, dan informasi siswa
                        dengan lebih mudah, cepat, dan rapi.
                    </p>
                </div>

                <div class="relative z-10 mt-10">
                    <div class="bg-white/10 rounded-2xl p-5 backdrop-blur-sm border border-white/10">
                        <p class="text-sm text-white/90 leading-relaxed">
                            “Membaca adalah jendela dunia. Perpustakaan adalah tempat terbaik untuk membukanya.”
                        </p>
                    </div>
                </div>

            </div>

            <!-- RIGHT SIDE -->
            <div class="bg-[#fffaf3] p-8 md:p-12 flex items-center justify-center">
                <div class="w-full max-w-md">

                    <!-- Mobile Logo -->
                    <div class="text-center mb-8 md:hidden">
                        <div class="flex justify-center mb-4">
                            <img src="{{ asset('BukuUMA3.jpg') }}" alt="Logo"
                                class="w-20 h-20 object-contain rounded-xl shadow">
                        </div>
                        <h2 class="text-2xl font-bold text-[#8B3A2E]">
                            Perpustakaan Sekolah
                        </h2>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-3xl font-bold text-slate-800 mb-2">
                            Login Akun
                        </h3>
                        <p class="text-slate-500">
                            Silakan masuk untuk melanjutkan ke sistem perpustakaan.
                        </p>
                    </div>

                    <!-- Alert Success -->
                    @if(session('success'))
                        <div class="mb-4 p-3 rounded-xl bg-green-100 text-green-800 border border-green-200">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Alert Error -->
                    @if(session('error'))
                        <div class="mb-4 p-3 rounded-xl bg-red-100 text-red-800 border border-red-200">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                        @csrf

                        <!-- Username -->
                        <div>
                            <label for="username" class="block text-sm font-semibold text-slate-700 mb-2">
                                Username
                            </label>

                            <input type="text" id="username" name="username" value="{{ old('username') }}" required
                                placeholder="Masukkan username" class="w-full px-4 py-3 border border-[#e5d6c7] rounded-xl bg-white
                    focus:outline-none focus:ring-2 focus:ring-[#8B3A2E]/30 focus:border-[#8B3A2E]">

                            @error('username')
                                <p class="text-red-500 text-sm mt-2">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div x-data="{ show: false }">
                            <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">
                                Password
                            </label>

                            <div class="relative">
                                <input :type="show ? 'text' : 'password'" id="password" name="password" required
                                    placeholder="Masukkan password" class="w-full px-4 py-3 border border-[#e5d6c7] rounded-xl bg-white
                    focus:outline-none focus:ring-2 focus:ring-[#8B3A2E]/30 focus:border-[#8B3A2E]">

                                <button type="button" @click="show = !show"
                                    class="absolute inset-y-0 right-3 flex items-center text-slate-500 hover:text-[#8B3A2E]">
                                    <span x-show="show"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-eye-icon lucide-eye">
                                            <path
                                                d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg></span>
                                    <span x-show="!show"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-eye-closed-icon lucide-eye-closed">
                                            <path d="m15 18-.722-3.25" />
                                            <path d="M2 8a10.645 10.645 0 0 0 20 0" />
                                            <path d="m20 15-1.726-2.05" />
                                            <path d="m4 15 1.726-2.05" />
                                            <path d="m9 18 .722-3.25" />
                                        </svg></span>
                                </button>
                            </div>

                            @error('password')
                                <p class="text-red-500 text-sm mt-2">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Info -->
                        <div class="bg-[#f6eee6] border border-[#eadfce] rounded-xl px-4 py-3 text-sm text-[#6f2f24]">
                            Login dapat digunakan oleh <span class="font-semibold">Admin</span> maupun <span
                                class="font-semibold">Siswa</span>.
                        </div>

                        <!-- Button -->
                        <button type="submit"
                            class="w-full bg-[#8B3A2E] text-white py-3 rounded-xl hover:bg-[#6f2f24] transition font-semibold shadow-md">
                            Login
                        </button>
                    </form>
                    <div class="mt-6 text-center">
                        <p class="text-sm text-slate-500">
                            Belum punya akun?
                            <a href="{{ route('register') }}" class="text-[#8B3A2E] font-bold hover:underline">Register di
                                sini</a>
                        </p>
                    </div>

                    <div class="mt-8 text-center text-sm text-slate-500">
                        © {{ date('Y') }} Perpustakaan Sekolah
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection