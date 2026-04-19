@extends('layouts.app')

@section('title', 'Tambah Siswa')

@section('content')
    <div class="p-6">
        <div class="max-w-4xl mx-auto">

            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Tambah Siswa</h1>
                <p class="text-sm text-gray-500 mt-1">Tambahkan data siswa baru ke dalam sistem perpustakaan.</p>
            </div>

            <!-- Card Form -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden">

                <!-- Header Card -->
                <div class="px-6 py-4 border-b bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-700">Form Input Siswa</h2>
                </div>

                <!-- Form -->
                <form action="{{ route('admin.siswa.store') }}" method="POST" class="p-6 space-y-6">
                    @csrf

                    <!-- Error Alert -->
                    @if ($errors->any())
                        <div class="bg-red-100 border border-red-200 text-red-700 px-4 py-3 rounded-xl">
                            <p class="font-semibold mb-2">Terjadi kesalahan:</p>
                            <ul class="list-disc pl-5 text-sm space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Nama Siswa -->
                    <div>
                        <label for="nama_siswa" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Siswa
                        </label>
                        <input type="text" name="nama_siswa" id="nama_siswa" value="{{ old('nama_siswa') }}"
                            placeholder="Masukkan nama siswa" class="w-full px-4 py-3 border border-[#e5d6c7] rounded-xl bg-white
                        focus:outline-none focus:ring-2 focus:ring-[#8B3A2E]/30 focus:border-[#8B3A2E]">
                    </div>

                    {{-- kelas --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Kelas
                        </label>

                        <select name="kelas" required class="w-full px-4 py-3 border border-[#e5d6c7] rounded-xl bg-white
                        focus:outline-none focus:ring-2 focus:ring-[#8B3A2E]/30 focus:border-[#8B3A2E]">

                            <option value="">-- Pilih Kelas --</option>

                            <option value="X RPL 1" {{ old('kelas') == 'X RPL 1' ? 'selected' : '' }}>
                                X RPL 1
                            </option>

                            <option value="X RPL 2" {{ old('kelas') == 'X RPL 2' ? 'selected' : '' }}>
                                X RPL 2
                            </option>

                            <option value="XI RPL 1" {{ old('kelas') == 'XI RPL 1' ? 'selected' : '' }}>
                                XI RPL 1
                            </option>

                            <option value="XI RPL 2" {{ old('kelas') == 'XI RPL 2' ? 'selected' : '' }}>
                                XI RPL 2
                            </option>

                            <option value="XII RPL 1" {{ old('kelas') == 'XII RPL 1' ? 'selected' : '' }}>
                                XII RPL 1
                            </option>

                            <option value="XII RPL 2" {{ old('kelas') == 'XII RPL 2' ? 'selected' : '' }}>
                                XII RPL 2
                            </option>

                            <option value="XII RPL 3" {{ old('kelas') == 'XII RPL 3' ? 'selected' : '' }}>
                                XII RPL 3
                            </option>

                        </select>
                    </div>

                    <!-- Username + Password -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                                Username
                            </label>
                            <input type="text" name="username" id="username" value="{{ old('username') }}"
                                placeholder="Masukkan username" class="w-full px-4 py-3 border border-[#e5d6c7] rounded-xl bg-white
                        focus:outline-none focus:ring-2 focus:ring-[#8B3A2E]/30 focus:border-[#8B3A2E]">
                        </div>

                        <div x-data="{ show: false }">
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                                Password
                            </label>

                            <div class="relative">
                                <input :type="show ? 'text' : 'password'" name="password" id="password"
                                    placeholder="Masukkan password"
                                    class="w-full px-4 py-3 border border-[#e5d6c7] rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-[#8B3A2E]/30 focus:border-[#8B3A2E]">

                                <button type="button" @click="show = !show"
                                class="absolute inset-y-0 right-3 flex items-center text-slate-500 hover:text-[#8B3A2E] transition-colors">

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
                        </div>
                    </div>

                    <!-- Info kecil -->
                    <div class="bg-red-50 border border-red-100 text-red-700 px-4 py-3 rounded-xl text-sm">
                        <div
                            class="text-red-600 text-sm font-semibold flex items-center gap-1">
                            <svg width="14" height="14" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            Password minimal harus 6 karakter!
                        </div>
                    </div>

                    <!-- Tombol -->
                    <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4 border-t">
                        <a href="{{ route('admin.siswa.index') }}"
                            class="px-5 py-3 rounded-xl bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium text-center transition">
                            Kembali
                        </a>

                        <button type="submit"
                            class="px-5 py-3 rounded-xl bg-[#c97b4b] hover:bg-[#c46830] text-white font-medium shadow transition">
                            Simpan Siswa
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection