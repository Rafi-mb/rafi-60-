@extends('layouts.app')

@section('title', 'Tambah Transaksi')

@section('content')
    <div class="p-6">
        <div class="max-w-4xl mx-auto">

            <!-- Header -->
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Tambah Transaksi</h1>
                <p class="text-sm text-gray-500 mt-1">
                    Buat transaksi peminjaman buku untuk siswa.
                </p>
            </div>

            <!-- Card -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden">

                <!-- Header Card -->
                <div class="px-6 py-4 border-b bg-gray-50">
                    <h2 class="text-lg font-semibold text-gray-700">Form Transaksi</h2>
                </div>

                <!-- Form -->
                <form action="{{ route('admin.transaksi.store') }}" method="POST" class="p-6 space-y-6">
                    @csrf

                    @if(session('success'))
                        <div class="mb-4 p-3 rounded bg-green-100 text-green-800">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="mb-4 p-3 rounded bg-red-100 text-red-800">
                            {{ session('error') }}
                        </div>
                    @endif
                    <!-- Error -->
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

                    <!-- Siswa -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Pilih Siswa
                        </label>

                        <select name="id_siswa" required class="w-full px-4 py-3 border border-[#e5d6c7] rounded-xl bg-white
                            focus:outline-none focus:ring-2 focus:ring-[#8B3A2E]/30 focus:border-[#8B3A2E]">

                            <option value="">-- Pilih Siswa --</option>

                            @foreach($siswa as $s)
                                <option value="{{ $s->id_siswa }}">
                                    {{ $s->nama_siswa }} ({{ $s->kelas }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Buku -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Pilih Buku
                        </label>

                        <select name="id_buku" required class="w-full px-4 py-3 border border-[#e5d6c7] rounded-xl bg-white
                            focus:outline-none focus:ring-2 focus:ring-[#8B3A2E]/30 focus:border-[#8B3A2E]">

                            <option value="">-- Pilih Buku --</option>

                            @foreach($buku as $b)
                                <option value="{{ $b->id_buku }}">
                                    {{ $b->judul }} (Stok: {{ $b->stok }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Tanggal -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Tanggal Pinjam
                        </label>

                        <input type="date" name="tgl_pinjam" value="{{ date('Y-m-d') }}" class="w-full px-4 py-3 border border-[#e5d6c7] rounded-xl bg-white
                            focus:outline-none focus:ring-2 focus:ring-[#8B3A2E]/30 focus:border-[#8B3A2E]">
                    </div>

                    <!-- Info -->
                    <div class="bg-yellow-50 border border-yellow-200 text-yellow-700 px-4 py-3 rounded-xl text-sm">
                        Transaksi akan masuk ke status <b>pending</b> dan perlu disetujui.
                    </div>

                    <!-- Button -->
                    <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4 border-t">

                        <a href="{{ route('admin.transaksi.index') }}"
                            class="px-5 py-3 rounded-xl bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium text-center transition">
                            Kembali
                        </a>

                        <button type="submit"
                            class="px-5 py-3 rounded-xl bg-[#c97b4b] hover:bg-[#c46830] text-white font-medium shadow transition">
                            Simpan Transaksi
                        </button>

                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection