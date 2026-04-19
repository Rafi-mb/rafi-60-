@extends('layouts.app')

@section('title', 'Siswa')

@section('content')
    <div class="p-6" x-data="editSiswaModal()">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Daftar Siswa</h1>
            <a href="{{ route('admin.siswa.create') }}"
                class="bg-[#c97b4b] hover:bg-[#c46830] flex items-center text-white px-4 py-2 rounded-lg shadow gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="lucide lucide-book-plus-icon lucide-book-plus">
                    <path d="M12 7v6" />
                    <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H19a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1H6.5a1 1 0 0 1 0-5H20" />
                    <path d="M9 10h6" />
                </svg>
                Tambah Siswa
            </a>
        </div>

        @if(session('success'))
            <div class="mb-4 p-3 rounded-lg bg-green-100 text-green-800 border border-green-200">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 p-3 rounded-lg bg-red-100 text-red-800 border border-red-200">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-left">
                    <thead class="bg-gray-100 text-gray-700">
                        <tr>
                            <th class="px-4 py-3 font-semibold">No</th>
                            <th class="px-4 py-3 font-semibold">Nama Siswa</th>
                            <th class="px-4 py-3 font-semibold">Username</th>
                            <th class="px-4 py-3 font-semibold">Kelas</th>
                            <th class="px-4 py-3 font-semibold">Tanggal Daftar</th>
                            <th class="px-4 py-3 font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200">
                        @forelse($siswa as $index => $item)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3 text-gray-700">{{ $index + 1 }}</td>
                                <td class="px-4 py-3 font-medium text-gray-800">{{ $item->nama_siswa }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $item->username }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $item->kelas }}</td>
                                <td class="px-4 py-3 text-gray-600">
                                    {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap gap-2">
                                        <button type="button" @click="openModal(
                                                                '{{ $item->id_siswa }}',
                                                                '{{ addslashes($item->nama_siswa) }}',
                                                                '{{ addslashes($item->username) }}',
                                                                '{{ addslashes($item->kelas) }}'
                                                            )"
                                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-lg text-xs font-medium shadow-sm">
                                            Edit
                                        </button>

                                        <form action="{{ route('admin.siswa.destroy', $item->id_siswa) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus siswa {{ $item->nama_siswa }}?')">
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
                                <td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada data siswa</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(method_exists($siswa, 'links'))
                <div class="px-6 py-4 border-t bg-gray-50">
                    {{ $siswa->links() }}
                </div>
            @endif
        </div>

        <div x-show="show" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm px-4"
            style="display: none;">

            <div @click.away="closeModal()" class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b">
                    <h3 class="text-xl font-bold text-slate-800">Edit Siswa</h3>
                    <button @click="closeModal()"
                        class="text-slate-500 hover:text-slate-800 text-2xl leading-none">&times;</button>
                </div>

                <form :action="`/admin/siswa/${id}`" method="POST" class="p-6 space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Nama Siswa</label>
                        <input type="text" name="nama_siswa" x-model="nama_siswa"
                            class="w-full px-4 py-3 border border-[#e5d6c7] rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-[#8B3A2E]/30 focus:border-[#8B3A2E]"
                            required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Username</label>
                        <input type="text" name="username" x-model="username"
                            class="w-full px-4 py-3 border border-[#e5d6c7] rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-[#8B3A2E]/30 focus:border-[#8B3A2E]"
                            required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Kelas</label>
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

                    <div x-data="{ show: false }"> <label
                            class="block text-sm font-medium text-slate-700 mb-2">Password Baru</label>

                        <div class="relative">
                            <input :type="show ? 'text' : 'password'" name="password" x-model="password"
                                class="w-full px-4 py-3 border border-[#e5d6c7] rounded-xl bg-white focus:outline-none focus:ring-2 focus:ring-[#8B3A2E]/30 focus:border-[#8B3A2E]"
                                :class="password.length > 0 && password.length < 6 
                      ? 'border-red-500 focus:ring-red-200 focus:border-red-500' 
                      : 'border-[#e5d6c7] focus:ring-[#8B3A2E]/30 focus:border-[#8B3A2E]'"
                                placeholder="Kosongkan jika tidak ingin mengganti">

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

                        <div x-show="password.length > 0 && password.length < 6" x-cloak
                            class="text-red-600 text-xs mt-2 font-semibold flex items-center gap-1">
                            <svg width="14" height="14" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            Password minimal harus 6 karakter!
                        </div>

                        <p class="text-xs text-slate-500 mt-2">Isi password hanya jika ingin mengganti password siswa.</p>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t">
                        <button type="button" @click="closeModal()"
                            class="px-5 py-2.5 rounded-xl bg-slate-200 text-slate-700 hover:bg-slate-300 transition">
                            Batal
                        </button>

                        <button type="submit" :disabled="password.length > 0 && password.length < 6"
                            :class="password.length > 0 && password.length < 6 ? 'bg-gray-400 cursor-not-allowed opacity-60' : 'bg-[#c97b4b] hover:bg-[#c46830]'"
                            class="px-5 py-2.5 rounded-xl text-white transition shadow">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function editSiswaModal() {
            return {
                show: false,
                id: '',
                nama_siswa: '',
                username: '',
                kelas: '',
                password: '',

                openModal(id, nama_siswa, username, kelas) {
                    this.id = id;
                    this.nama_siswa = nama_siswa;
                    this.username = username;
                    this.kelas = kelas;
                    this.password = '';
                    this.show = true;
                },

                closeModal() {
                    this.show = false;
                }
            }
        }
    </script>
@endsection