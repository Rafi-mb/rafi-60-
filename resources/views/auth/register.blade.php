@extends('layouts.auth')

@section('title', 'Register')

@section('content')
   <div class="min-h-screen flex items-center justify-center px-4 py-8" 
     x-data="{ 
        password: '', 
        username: '', 
        nama_siswa: '',
        kelas: '',
        show: false
     }">

        <div
            class="w-full max-w-5xl min-h-[750px] bg-white rounded-3xl shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-2">

            <div class="hidden md:flex flex-col justify-between text-white p-10 relative overflow-hidden">
                <div class="absolute inset-0">
                    <img src="{{ asset('desainperpus.avif') }}" class="w-full h-full object-cover">
                </div>
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent"></div>
                <div class="relative z-10">
                    <div class="flex items-center gap-3 mb-4">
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
                    <h2 class="text-4xl font-extrabold mb-4">Daftar Akun Baru</h2>
                    <p class="text-white/90 text-lg">Silakan daftar untuk mengakses sistem perpustakaan.</p>
                </div>
            </div>

            <div class="bg-[#fffaf3] p-8 md:p-12 flex items-center justify-center">
                <div class="w-full max-w-md">

                    <div class="mb-8">
                        <h3 class="text-3xl font-bold text-slate-800 mb-2">Register Akun</h3>
                        <p class="text-slate-500">Buat akun siswa untuk masuk ke sistem.</p>
                    </div>

                    @if ($errors->any())
                        <div class="mb-4 p-3 rounded-xl bg-red-100 text-red-800 border border-red-200">
                            <ul class="list-disc list-inside text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="mb-4 p-3 rounded-xl bg-green-100 text-green-800 border border-green-200">
                            {{ session('success') }}
                        </div>
                    @endif
<form method="POST" action="{{ route('register.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-sm font-semibold mb-2 text-slate-700">Nama Siswa</label>
                        <input type="text" name="nama_siswa" x-model="nama_siswa" required 
                            class="w-full px-4 py-3 border border-[#e5d6c7] rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-[#8B3A2E]/30 focus:border-[#8B3A2E]"
                            placeholder="Masukkan nama lengkap">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2 text-slate-700">Kelas</label>
                        <select name="kelas" x-model="kelas" required 
                            class="w-full px-4 py-3 border border-[#e5d6c7] rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-[#8B3A2E]/30 focus:border-[#8B3A2E]">
                            <option value="">-- Pilih Kelas --</option>
                            <option value="X RPL 1">X RPL 1</option>
                            <option value="X RPL 2">X RPL 2</option>
                            <option value="XI RPL 1">XI RPL 1</option>
                            <option value="XI RPL 2">XI RPL 2</option>
                            <option value="XII RPL 1">XII RPL 1</option>
                            <option value="XII RPL 2">XII RPL 2</option>
                            <option value="XII RPL 3">XII RPL 3</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2 text-slate-700">Username</label>
                        <input type="text" name="username" x-model="username" required 
                            class="w-full px-4 py-3 border border-[#e5d6c7] rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-[#8B3A2E]/30 focus:border-[#8B3A2E]"
                            placeholder="Masukkan username">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Password</label>
                        <div class="relative">
                            <input :type="show ? 'text' : 'password'" name="password" x-model="password" required 
                                class="w-full px-4 py-3 border border-[#e5d6c7] rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-[#8B3A2E]/30 focus:border-[#8B3A2E]"
                                :class="password.length > 0 && password.length < 6 
                      ? 'border-red-500 focus:ring-red-200 focus:border-red-500' 
                      : 'border-[#e5d6c7] focus:ring-[#8B3A2E]/30 focus:border-[#8B3A2E]'"
                                placeholder="Masukkan password">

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
                        <div x-show="password.length > 0 && password.length < 6" 
                            class="text-red-600 text-xs mt-1 font-medium" style="display: none;">
                            ⚠️ Password minimal harus 6 karakter.
                        </div>
                    </div>

                    <button type="submit"
                        :disabled="!nama_siswa || !kelas || !username || password.length < 6"
                        :class="(!nama_siswa || !kelas || !username || password.length < 6) 
                                ? 'bg-gray-400 cursor-not-allowed opacity-60' 
                                : 'bg-[#8B3A2E] hover:bg-[#6f2f24] shadow-lg'"
                        class="w-full text-white py-3 rounded-xl transition font-semibold">
                        Daftar Sekarang
                    </button>
                </form>

                    <div class="mt-6 text-center">
                        <p class="text-sm text-slate-500">
                            Sudah punya akun?
                            <a href="{{ route('login') }}" class="text-[#8B3A2E] font-bold hover:underline">Login di
                                sini</a>
                        </p>
                    </div>

                    <div class="mt-6 text-center text-sm text-slate-400">
                        © {{ date('Y') }} Perpustakaan Sekolah
                    </div>

                </div>
            </div>

        </div>
    </div>
@endsection