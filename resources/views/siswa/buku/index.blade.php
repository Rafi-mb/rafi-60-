@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')

<div class="p-6">

    <h2 class="text-2xl font-bold mb-6">
        Daftar Buku
    </h2>

    {{-- 🔍 SEARCH --}}
    <form method="GET" class="mb-6">
        <div class="flex gap-2">
            <input 
                type="text" 
                name="search" 
                value="{{ request('search') }}"
                placeholder="Cari buku, pengarang..."
                class="w-full px-4 py-3 border border-[#e5d6c7] rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-[#8B3A2E]/30 focus:border-[#8B3A2E]"
            >
            <button class="px-5 py-3 rounded-xl bg-[#c97b4b] hover:bg-[#c46830] text-white font-medium shadow transition0">
                Cari
            </button>
        </div>
    </form>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    {{-- Grid Card Buku --}}
  <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">

 @forelse ($buku as $item)

        {{-- ✅ JIKA STOK ADA --}}
        @if($item->stok > 0)

        <form action="{{ route('siswa.buku.pinjam', ['id' => $item->id_buku]) }}" 
              method="POST"
              onsubmit="return confirm('Yakin ingin meminjam buku {{ $item->judul }}?')">

            @csrf

            <button type="submit" class="w-full text-left">

                <div class="relative overflow-hidden rounded-sm shadow-md 
                            transition-all duration-300 
                            hover:shadow-2xl hover:-translate-y-2 hover:scale-[1.02] 
                            active:scale-95 cursor-pointer group">

                    {{-- IMAGE --}}
                    <div class="w-full h-[428px] overflow-hidden">
                        @if($item->cover)
                            <img src="{{ asset('cover_buku/' . $item->cover) }}"
                                 class="w-full h-full object-cover 
                                        transition-transform duration-300 
                                        group-hover:scale-110">
                        @else
                            <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                                {{ $item->judul }}
                            </div>
                        @endif
                    </div>

                    {{-- OVERLAY --}}
                    <div class="absolute inset-0 
                                bg-gradient-to-t from-black/100 via-black/30 to-transparent 
                                transition-all duration-300 
                                group-hover:from-black/100"></div>

                    {{-- INFO --}}
                    <div class="absolute bottom-0 left-0 w-full p-3 text-white">

                        <h3 class="text-sm font-semibold line-clamp-2 leading-tight uppercase">
                            {{ $item->judul }}
                        </h3>

                        <p class="text-xs text-gray-200">
                            {{ $item->pengarang }}
                        </p>

                        <div class="flex justify-between items-center mt-1">

                            <span class="text-xs">
                                Stok: {{ $item->stok }}
                            </span>

                            <span class="text-[10px] text-blue-300">
                                Klik pinjam
                            </span>

                        </div>

                    </div>

                </div>

            </button>

        </form>

        {{-- ❌ JIKA STOK HABIS --}}
        @else

        <div class="relative overflow-hidden rounded-lg shadow-md opacity-60 cursor-not-allowed">

            <div class="w-full h-[428px]">
                @if($item->cover)
                    <img src="{{ asset('cover_buku/' . $item->cover) }}"
                         class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                        No Cover
                    </div>
                @endif
            </div>

            <div class="absolute inset-0 bg-black/60"></div>

            <div class="absolute bottom-0 left-0 w-full p-3 text-white">
                <h3 class="text-sm font-semibold">
                    {{ $item->judul }}
                </h3>
                <p class="text-xs text-gray-200">
                    {{ $item->pengarang }}
                </p>

                <span class="text-xs text-red-300">
                    Stok Habis
                </span>
            </div>

        </div>

        @endif

        @empty
        <p class="col-span-5 text-center text-gray-500">
            Buku tidak ditemukan
        </p>
        @endforelse

    </div>

    {{-- PAGINATION --}}
    <div class="mt-6">
        {{ $buku->links() }}
    </div>

</div>

</div>

@endsection