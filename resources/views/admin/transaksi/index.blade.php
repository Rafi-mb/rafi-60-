@extends('layouts.app')

@section('title', 'Transaksi')

@section('content')
<div class="p-6">

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Data Transaksi</h1>

        <a href="{{ route('admin.transaksi.create') }}"
           class="bg-[#c97b4b] hover:bg-[#c46830] text-white px-4 py-2 rounded-lg shadow">
            Tambah Transaksi
        </a>
    </div>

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

    <div class="bg-white rounded-xl shadow overflow-x-auto">

        <table class="min-w-full text-sm text-left">

            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Nama Siswa</th>
                    <th class="px-4 py-3">Judul Buku</th>
                    <th class="px-4 py-3">Tanggal Pinjam</th>
                    <th class="px-4 py-3">Tanggal Kembali</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">

                @forelse($transaksi as $item)
                    <tr class="hover:bg-gray-50">

                        <td class="px-4 py-3">{{ $loop->iteration }}</td>

                        <td class="px-4 py-3">{{ $item->siswa->nama_siswa ?? '-' }}</td>

                        <td class="px-4 py-3">{{ $item->buku->judul ?? '-' }}</td>

                        <td class="px-4 py-3">{{ date('d-m-Y', strtotime($item->tgl_pinjam)) }}</td>

                        <td class="px-4 py-3">
                            {{ $item->tgl_kembali ? date('d-m-Y', strtotime($item->tgl_kembali)) : '-' }}
                        </td>

                        {{-- STATUS --}}
                        <td class="px-4 py-3">

                            @if($item->status == 'pending')
                                <span class="px-3 py-1 text-xs rounded-full bg-gray-200 text-gray-800">
                                    Menunggu
                                </span>

                            @elseif($item->status == 'dipinjam')
                                <span class="px-3 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">
                                    Dipinjam
                                </span>

                            @elseif($item->status == 'dikembalikan')
                                <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-800">
                                    Dikembalikan
                                </span>

                            @else
                                <span class="px-3 py-1 text-xs rounded-full bg-red-100 text-red-800">
                                    Ditolak
                                </span>
                            @endif

                        </td>

                        {{-- AKSI --}}
                        <td class="px-4 py-3 flex gap-2">

                            {{-- PENDING --}}
                            @if($item->status == 'pending')

                                <form action="{{ route('admin.transaksi.approve', $item->id_transaksi) }}" method="POST"
                                    onsubmit="return confirm('Yakin buku ini dipinjam dan disetujui?')">
                                    @csrf
                                    @method('PUT')
                                    <button class="bg-green-500 hover:bg-green-700 text-white px-3 py-1 rounded text-xs">
                                        Setuju
                                    </button>
                                </form>

                                <form action="{{ route('admin.transaksi.reject', $item->id_transaksi) }}" method="POST"
                                    onsubmit="return confirm('Yakin buku ini ditolak?')">
                                    @csrf
                                    @method('PUT')
                                    <button class="bg-red-500 hover:bg-red-700 text-white px-3 py-1 rounded text-xs">
                                        Tolak
                                    </button>
                                </form>

                            {{-- DIPINJAM --}}
                            @elseif($item->status == 'dipinjam')

                                <form action="{{ route('admin.transaksi.kembali', $item->id_transaksi) }}" method="POST"
                                      onsubmit="return confirm('Yakin buku ini dikembalikan?')">
                                    @csrf
                                    @method('PUT')
                                    <button class="bg-blue-600 text-white px-3 py-1 rounded text-xs">
                                        Kembalikan
                                    </button>
                                </form>

                            @else
                                <span class="text-gray-500 text-xs">Selesai</span>
                            @endif

                        </td>

                    </tr>
                @empty

                    <tr>
                        <td colspan="7" class="text-center p-4 text-gray-500">
                            Belum ada transaksi
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>
@endsection
