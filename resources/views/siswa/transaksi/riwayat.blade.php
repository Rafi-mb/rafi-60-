@extends('layouts.app')

@section('title', 'Riwayat')
@section('content')
    <div class="p-6">

        <!-- Judul Halaman -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Riwayat Transaksi Peminjaman</h1>
            <p class="text-gray-500">Daftar semua buku yang pernah kamu pinjam</p>
        </div>

        <!-- Notifikasi -->
        @if (session('success'))
            <div class="mb-4 bg-green-100 text-green-700 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 bg-red-100 text-red-700 px-4 py-3 rounded-lg">
                {{ session('error') }}
            </div>
        @endif

        <!-- Card Table -->

        <div class="bg-white rounded-xl shadow overflow-x-auto">

            <table class="min-w-full text-sm text-left">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="p-3 border">No</th>
                        <th class="p-3 border">Judul Buku</th>
                        <th class="p-3 border">Tanggal Pinjam</th>
                        <th class="p-3 border">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">

                    @forelse ($transaksi as $index => $item)

                        <tr class="hover:bg-gray-50 transition">

                            <td class="p-3 border">
                                {{ $index + 1 }}
                            </td>

                            <td class="p-3 border font-medium">
                                {{ $item->buku->judul }}
                            </td>

                            <td class="p-3 border">
                                {{ date('d-m-Y', strtotime($item->tgl_pinjam)) }}
                            </td>

                            <td class="p-3 border">

                                @if ($item->status == 'pending')
                                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-semibold">
                                        Menunggu
                                    </span>

                                @elseif ($item->status == 'dipinjam')
                                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm font-semibold">
                                        Dipinjam
                                    </span>

                                @elseif ($item->status == 'dikembalikan')
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">
                                        Dikembalikan
                                    </span>

                                @elseif ($item->status == 'ditolak')
                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-semibold">
                                        Ditolak
                                    </span>
                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="p-4 text-center text-gray-500">
                                Belum ada riwayat transaksi
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>
@endsection