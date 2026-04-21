@extends('layouts.app')

@section('title', 'Buku')

@section('content')
    <div x-data="editBukuModal()" class="p-6">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Manajemen Buku</h1>
            <a href="{{ route('admin.buku.create') }}"
                class="bg-[#c97b4b] hover:bg-[#c46830] flex items-center text-white px-4 py-2 rounded-lg shadow gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="lucide lucide-book-plus-icon lucide-book-plus">
                    <path d="M12 7v6" />
                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H19a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1H6.5a1 1 0 0 1 0-5H20" />
                    <path d="M9 10h6" />
                </svg>
                Tambah Buku
            </a>
        </div>

        <!-- Alert Success -->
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

        <div class="mb-4">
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
        </div>

        <!-- Card Table -->
        <div class="bg-white rounded-xl shadow overflow-hidden">

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-left">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Cover</th>
                            <th class="px-4 py-3 font-semibold">Judul</th>
                            <th class="px-4 py-3 font-semibold">Pengarang</th>
                            <th class="px-4 py-3 font-semibold">Penerbit</th>
                            <th class="px-4 py-3 font-semibold">Tahun</th>
                            <th class="px-4 py-3 font-semibold">Stok</th>
                            <th class="px-4 py-3 font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200">
                        @forelse($buku as $item)
                            <tr class="hover:bg-gray-50 transition">

                                <!-- COVER -->
                                <td class="px-4 py-3">
                                    @if($item->cover)
                                        <img src="{{ asset('cover_buku/' . $item->cover) }}" alt="{{ $item->judul }}"
                                            class="w-14 h-20 object-cover border shadow-sm">
                                    @else
                                        <div
                                            class="w-14 h-20 bg-gray-100 border flex items-center justify-center text-[10px] text-gray-400 text-center px-1">
                                            No Cover
                                        </div>
                                    @endif
                                </td>

                                <!-- JUDUL -->
                                <td class="px-4 py-3 font-medium text-gray-800">
                                    {{ $item->judul }}
                                </td>

                                <!-- PENGARANG -->
                                <td class="px-4 py-3 text-gray-700">
                                    {{ $item->pengarang }}
                                </td>

                                <!-- PENERBIT -->
                                <td class="px-4 py-3 text-gray-700">
                                    {{ $item->penerbit }}
                                </td>

                                <!-- TAHUN -->
                                <td class="px-4 py-3 text-gray-600">
                                    {{ $item->tahun_terbit }}
                                </td>

                                <!-- STOK -->
                                <td class="px-4 py-3">
                                    @if($item->stok > 0)
                                        <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-800 font-medium">
                                            {{ $item->stok }} tersedia
                                        </span>
                                    @else
                                        <span class="px-3 py-1 text-xs rounded-full bg-red-100 text-red-800 font-medium">
                                            Habis
                                        </span>
                                    @endif
                                </td>

                                <!-- AKSI -->
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-2">

                                        <!-- EDIT MODAL -->
                                        <button type="button" @click="openModal(
                                                    '{{ $item->id_buku }}',
                                                    '{{ addslashes($item->judul) }}',
                                                    '{{ addslashes($item->pengarang) }}',
                                                    '{{ addslashes($item->penerbit) }}',
                                                    '{{ $item->tahun_terbit }}',
                                                    '{{ $item->stok }}',
                                                    '{{ $item->cover }}'
                                                )"
                                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-lg text-xs font-medium shadow-sm">
                                            Edit
                                        </button>

                                        <!-- HAPUS -->
                                        <form action="{{ route('admin.buku.destroy', $item->id_buku) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus buku {{ $item->judul }}?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-xs font-medium shadow-sm">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                    Belum ada data buku
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if(method_exists($buku, 'links'))
                <div class="px-6 py-4 border-t bg-gray-50">
                    {{ $buku->links() }}
                </div>
            @endif
        </div>

        <!-- MODAL EDIT -->
        <div x-show="show" x-transition
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm px-4"
            style="display: none;">

            <div @click.away="closeModal()" class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden">

                <!-- Header -->
                <div class="flex items-center justify-between px-6 py-4 border-b">
                    <h3 class="text-xl font-bold text-slate-800">Edit Buku</h3>
                    <button @click="closeModal()" class="text-slate-500 hover:text-slate-800 text-2xl leading-none">
                        &times;
                    </button>
                </div>

                <!-- Form -->
                <form :action="`/admin/buku/${id}`" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Judul Buku</label>
                        <input type="text" name="judul" x-model="judul"
                            class="w-full px-4 py-3 border border-[#e5d6c7] rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-[#8B3A2E]/30 focus:border-[#8B3A2E]"
                            required>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Pengarang</label>
                            <input type="text" name="pengarang" x-model="pengarang"
                                class="w-full px-4 py-3 border border-[#e5d6c7] rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-[#8B3A2E]/30 focus:border-[#8B3A2E]"
                                required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Penerbit</label>
                            <input type="text" name="penerbit" x-model="penerbit"
                                class="w-full px-4 py-3 border border-[#e5d6c7] rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-[#8B3A2E]/30 focus:border-[#8B3A2E]"
                                required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Tahun Terbit</label>
                            <input type="number" name="tahun_terbit" x-model="tahun_terbit"
                                class="w-full px-4 py-3 border border-[#e5d6c7] rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-[#8B3A2E]/30 focus:border-[#8B3A2E]"
                                required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Stok</label>
                            <input type="number" name="stok" x-model="stok" min="0"
                                class="w-full px-4 py-3 border border-[#e5d6c7] rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-[#8B3A2E]/30 focus:border-[#8B3A2E]"
                                required>
                        </div>
                    </div>

                    <!-- COVER LAMA -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Cover Saat Ini</label>

                        <template x-if="coverLama">
                            <img :src="`/cover_buku/${coverLama}`" alt="Cover Buku"
                                class="w-24 h-32 object-cover border shadow">
                        </template>

                        <template x-if="!coverLama">
                            <div
                                class="w-24 h-32 bg-slate-100 border flex items-center justify-center text-xs text-slate-400">
                                Tidak ada cover
                            </div>
                        </template>
                    </div>

                    <!-- INPUT COVER BARU -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Ganti Cover Buku</label>
                        <input type="file" name="cover" accept="image/*"
                            class="w-full px-4 py-3 border border-[#e5d6c7] rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-[#8B3A2E]/30 focus:border-[#8B3A2E]">
                        <p class="text-xs text-slate-500 mt-2">Kosongkan jika tidak ingin mengganti cover</p>
                    </div>

                    <!-- Footer -->
                    <div class="flex justify-end gap-3 pt-4 border-t">
                        <button type="button" @click="closeModal()"
                            class="px-5 py-2.5 rounded-xl bg-slate-200 text-slate-700 hover:bg-slate-300 transition">
                            Batal
                        </button>

                        <button type="submit"
                            class="px-5 py-3 rounded-xl bg-[#c97b4b] hover:bg-[#c46830] text-white font-medium shadow transition">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Alpine Script -->
    <script>
        function editBukuModal() {
            return {
                show: false,
                id: '',
                judul: '',
                pengarang: '',
                penerbit: '',
                tahun_terbit: '',
                stok: '',
                coverLama: '',

                openModal(id, judul, pengarang, penerbit, tahun_terbit, stok, cover) {
                    this.id = id;
                    this.judul = judul;
                    this.pengarang = pengarang;
                    this.penerbit = penerbit;
                    this.tahun_terbit = tahun_terbit;
                    this.stok = stok;
                    this.coverLama = cover;
                    this.show = true;
                },

                closeModal() {
                    this.show = false;
                }
            }
        }
    </script>
@endsection
