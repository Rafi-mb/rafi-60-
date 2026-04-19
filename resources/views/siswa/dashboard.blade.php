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
                    Halo, selamat datang {{ ucfirst(auth('siswa')->user()->username) }}!
                </h1>
                <img src="{{ asset('stk.gif') }}" alt="hello" class="w-16 h-16 object-contain relative -top-3">
            </div>

            <p class="text-gray-600">
                Berikut adalah ringkasan data perpustakaan saat ini.
            </p>
        </div>

        <!-- Statistik -->

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- KIRI (SEMUA KONTEN LAMA) -->
            <div class="lg:col-span-2 space-y-6">

                <!-- INI BIAR 2 CARD KE SAMPING -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- TOTAL PINJAM -->
                    <div
                        class="bg-[#fffaf3] rounded-2xl shadow p-6 border border-[#eadfce] hover:shadow-lg transition self-start">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600 mb-2">Total buku yang dipinjam atau di ajukan(aktif)</p>
                                <h2 class="text-4xl font-bold text-blue-600">{{ $totalPinjaman }}/3</h2>
                            </div>
                            <div class="bg-blue-100 text-blue-600 p-4 rounded-xl">
                                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M5 21v-6" />
                                    <path d="M12 21V3" />
                                    <path d="M19 21V9" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- TOTAL KEMBALI -->
                    <div
                        class="bg-[#fffaf3] rounded-2xl shadow p-6 border border-[#eadfce] hover:shadow-lg transition self-start">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600 mb-2">Total buku yang dikembalikan</p>
                                <h2 class="text-4xl font-bold text-green-600">{{ $totalDikembalikan }}</h2>
                            </div>
                            <div class="bg-green-100 text-green-600 p-4 rounded-xl">
                                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                    <polyline points="22 4 12 14.01 9 11.01" />
                                </svg>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- REKOMENDASI -->
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-slate-800 tracking-tight">Rekomendasi Buku</h3>
                    <div class="h-[2px] flex-grow mx-4 bg-[#eadfce] hidden md:block"></div>
                    <a href="{{ route('siswa.buku.index') }}"
                        class="text-sm font-semibold text-[#c97b4b] hover:underline">Eksplor Lebih Banyak →</a>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-4 gap-6">
                    @foreach($rekomendasiBuku as $item)
                        <div onclick="window.location.href='{{ route('siswa.buku.index', ['search' => $item->judul]) }}'"
                            class="relative overflow-hidden rounded-sm shadow-md transition-all duration-300 hover:shadow-2xl hover:-translate-y-2 group aspect-[3/4] cursor-pointer">

                            @if($item->cover)
                                <img src="{{ asset('cover_buku/' . $item->cover) }}"
                                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                            @else
                                <div
                                    class="w-full h-full bg-gray-200 flex items-center justify-center">
                                    <span
                                        class="text-[10px] font-bold uppercase tracking-widest">{{ $item->judul }}</span>
                                </div>
                            @endif

                            <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/20 to-transparent"></div>

                            <div class="absolute bottom-0 left-0 w-full p-4">
                                <h4 class="text-white text-sm line-clamp-2 leading-tight uppercase">{{ $item->judul }}
                                </h4>
                                <p class="text-white/60 text-[10px] mt-1">{{ $item->pengarang }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>


            <!-- KANAN (RIWAYAT DOANG DIPINDAH) -->
            <div class="lg:row-span-2">

                <div class="bg-[#fffaf3] rounded-2xl shadow p-6 border border-[#eadfce] hover:shadow-lg transition">
                    <div class="flex justify-between">
                        <p class="text-sm text-gray-600 mb-2">Riwayat pinjaman terbaru</p>

                         <a href="{{ route('siswa.riwayat') }}"
                        class="text-sm font-semibold text-[#c97b4b] hover:underline">Lihat detail</a>
                    </div>

                    <div class="overflow-x-auto">

                        <table class="min-w-full text-sm text-left">
                            <thead class="bg-gray-100 text-gray-700">
                                <tr>
                                    <th class="p-2 border">No</th>
                                    <th class="p-2 border">Judul Buku</th>
                                    <th class="p-2 border">Tanggal Pinjam</th>
                                    <th class="p-2 border">Status</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200">

                                @forelse ($riwayatPinjaman as $index => $item)

                                    <tr class="hover:bg-gray-50 transition">

                                        <td class="p-2 border">
                                            {{ $index + 1 }}
                                        </td>

                                        <td class="p-2 border">
                                            {{ $item->buku->judul }}
                                        </td>

                                        <td class="p-2 border">
                                            {{ date('d-m-Y', strtotime($item->tgl_pinjam)) }}
                                        </td>

                                        <td class="p-2 border">

                                            @if ($item->status == 'pending')
                                                <span
                                                    class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-semibold">
                                                    Menunggu
                                                </span>

                                            @elseif ($item->status == 'dipinjam')
                                                <span
                                                    class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm font-semibold">
                                                    Dipinjam
                                                </span>

                                            @elseif ($item->status == 'dikembalikan')
                                                <span
                                                    class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">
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
                                        <td colspan="4" class="p-3 text-center text-gray-500">
                                            Belum ada riwayat pinjaman
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>
                </div>

            </div>

        </div>
    </div>
@endsection