@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
    <div class="p-6">
        <div class="max-w-4xl mx-auto">

            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Tambah Buku</h1>
                <p class="text-sm text-gray-500 mt-1">Tambahkan data buku baru ke dalam sistem perpustakaan.</p>
            </div>

            <!-- Card Form -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden">

                <!-- Header Card -->
                <div class="px-6 py-4 border-b bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-700">Form Tambah Buku</h2>
                </div>

                <!-- Form -->
                <form action="{{ route('admin.buku.store') }}" method="POST" enctype="multipart/form-data"
                    class="p-6 space-y-6">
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

                    <!-- Judul -->
                    <div>
                        <label for="judul" class="block text-sm font-medium text-gray-700 mb-2">
                            Judul Buku
                        </label>
                        <input type="text" name="judul" id="judul" value="{{ old('judul') }}"
                            placeholder="Masukkan judul buku"
                            class="w-full px-4 py-3 border border-[#e5d6c7] rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-[#8B3A2E]/30 focus:border-[#8B3A2E]">
                    </div>

                    <!-- Pengarang + Penerbit -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="pengarang" class="block text-sm font-medium text-gray-700 mb-2">
                                Pengarang
                            </label>
                            <input type="text" name="pengarang" id="pengarang" value="{{ old('pengarang') }}"
                                placeholder="Masukkan nama pengarang"
                                class="w-full px-4 py-3 border border-[#e5d6c7] rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-[#8B3A2E]/30 focus:border-[#8B3A2E]">
                        </div>

                        <div>
                            <label for="penerbit" class="block text-sm font-medium text-gray-700 mb-2">
                                Penerbit
                            </label>
                            <input type="text" name="penerbit" id="penerbit" value="{{ old('penerbit') }}"
                                placeholder="Masukkan nama penerbit"
                                class="w-full px-4 py-3 border border-[#e5d6c7] rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-[#8B3A2E]/30 focus:border-[#8B3A2E]">
                        </div>
                    </div>

                    <!-- Tahun + Stok -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="tahun_terbit" class="block text-sm font-medium text-gray-700 mb-2">
                                Tahun Terbit
                            </label>
                            <input type="number" name="tahun_terbit" id="tahun_terbit" value="{{ old('tahun_terbit') }}"
                                placeholder="Contoh: 2024"
                                class="w-full px-4 py-3 border border-[#e5d6c7] rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-[#8B3A2E]/30 focus:border-[#8B3A2E]">
                        </div>

                        <div>
                            <label for="stok" class="block text-sm font-medium text-gray-700 mb-2">
                                Stok Buku
                            </label>
                            <input type="number" name="stok" id="stok" value="{{ old('stok') }}"
                                placeholder="Masukkan jumlah stok"
                                class="w-full px-4 py-3 border border-[#e5d6c7] rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-[#8B3A2E]/30 focus:border-[#8B3A2E]">
                        </div>
                    </div>

                    <div>
                        <label for="cover" class="block text-sm font-medium text-gray-700 mb-2">
                            Cover Buku
                        </label>
                        <input type="file" name="cover" id="cover" accept="image/*"
                            class="w-full px-4 py-3 border border-[#e5d6c7] rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-[#8B3A2E]/30 focus:border-[#8B3A2E]">
                        <p class="text-xs text-gray-500 mt-2">
                            Upload gambar cover buku (jpg, jpeg, png, webp)
                        </p>
                    </div>

                    <!-- Tombol -->
                    <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4 border-t">
                        <a href="{{ route('admin.buku.index') }}"
                            class="px-5 py-3 rounded-xl bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium text-center transition">
                            Kembali
                        </a>

                        <button type="submit"
                            class="px-5 py-3 rounded-xl bg-[#c97b4b] hover:bg-[#c46830] text-white font-medium shadow transition">
                            Simpan Buku
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection