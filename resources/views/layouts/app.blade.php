<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Perpustakaan</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#f8f5f0] min-h-screen flex flex-col md:flex-row text-slate-800 font-['Plus_Jakarta_Sans']" x-data="{ sidebarOpen: false }">

        <div class="md:hidden bg-[#fffaf3] border-b border-[#eadfce] p-4 flex justify-between items-center sticky top-0 z-50">
            <div class="flex items-center gap-2">
                        <div
                            class="bg-[#8B3A2E] p-1 rounded-md flex items-center justify-center text-white shadow-lg shadow-[#8B3A2E]/20">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-library-big-icon lucide-library-big">
                                <rect width="8" height="18" x="3" y="3" rx="1" />
                                <path d="M7 3v18" />
                                <path
                                    d="M20.4 18.9c.2.5-.1 1.1-.6 1.3l-1.9.7c-.5.2-1.1-.1-1.3-.6L11.1 5.1c-.2-.5.1-1.1.6-1.3l1.9-.7c.5-.2 1.1.1 1.3.6Z" />
                            </svg>
                        </div>
                        <h1 class="text-xl font-bold tracking-tight text-[#8B3A2E]">Perpus<span
                                class="text-[#c97b4b]">takaan</span></h1>
                    </div>
            <button @click="sidebarOpen = !sidebarOpen" class="p-2 text-[#8B3A2E]">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>
            </button>
        </div>

        <aside 
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-40 w-72 bg-[#fffaf3] border-r border-[#eadfce] transition-transform duration-300 md:translate-x-0 md:static md:inset-auto min-h-screen flex flex-col shadow-lg">

            <div class="flex items-center justify-center gap-2 px-6 p-6 border-b border-[#eadfce]/80">
                <div class="flex items-center gap-3">
                        <div
                            class="bg-[#8B3A2E] p-2 rounded-xl flex items-center justify-center text-white shadow-lg shadow-[#8B3A2E]/20">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-library-big-icon lucide-library-big">
                                <rect width="8" height="18" x="3" y="3" rx="1" />
                                <path d="M7 3v18" />
                                <path
                                    d="M20.4 18.9c.2.5-.1 1.1-.6 1.3l-1.9.7c-.5.2-1.1-.1-1.3-.6L11.1 5.1c-.2-.5.1-1.1.6-1.3l1.9-.7c.5-.2 1.1.1 1.3.6Z" />
                            </svg>
                        </div>
                        <h1 class="text-2xl font-bold tracking-tight text-[#8B3A2E]">Perpus<span
                                class="text-[#c97b4b]">takaan</span></h1>
                    </div>
            </div>

            <div class="p-3 border-b border-[#eadfce]/80">
                <a href=""
                    class="flex items-center gap-3 p-3 rounded-xl transition-all duration-200
                    text-[#6f2f24] hover:bg-[#f6e7d8]">

                    <img src="{{ asset('userprofile.png') }}" alt="Avatar"
                        class="rounded-full h-10 w-10 object-cover flex-shrink-0" loading="lazy">

                    <div class="flex flex-col w-full min-w-0">
                        <span class="text-base font-semibold text-left truncate">
                            @auth('admin')
                                {{ ucfirst(auth('admin')->user()->username) }}
                            @endauth

                            @auth('siswa')
                                {{ ucfirst(auth('siswa')->user()->username) }}
                            @endauth
                        </span>

                        <span class="text-xs text-left text-[#a46b4f]">
                            @auth('admin')
                                Admin
                            @endauth

                            @auth('siswa')
                                Siswa
                            @endauth
                        </span>
                    </div>
                </a>
            </div>

            <nav class="flex-1 px-4 py-5 space-y-2 overflow-y-auto">

                {{-- ADMIN --}}
                @auth('admin')
                    <a href="{{ route('admin.dashboard') }}"
                        class="flex items-center gap-3 p-4 rounded-xl transition-all duration-200
                        {{ request()->routeIs('admin.dashboard') ? 'bg-[#c97b4b] text-white shadow-md' : 'text-[#6f2f24] hover:bg-[#f6e7d8]' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8" />
                            <path
                                d="M3 10a2 2 0 0 1 .709-1.528l7-6a2 2 0 0 1 2.582 0l7 6A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                        </svg>
                        <span class="font-medium">Dashboard</span>
                    </a>

                    <a href="{{ route('admin.buku.index') }}"
                        class="flex items-center gap-3 p-4 rounded-xl transition-all duration-200
                        {{ request()->routeIs('admin.buku.*') ? 'bg-[#c97b4b] text-white shadow-md' : 'text-[#6f2f24] hover:bg-[#f6e7d8]' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H19a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1H6.5a1 1 0 0 1 0-5H20" />
                        </svg>
                        <span class="font-medium">Buku</span>
                    </a>

                    <a href="{{ route('admin.siswa.index') }}"
                        class="flex items-center gap-3 p-4 rounded-xl transition-all duration-200
                        {{ request()->routeIs('admin.siswa.*') ? 'bg-[#c97b4b] text-white shadow-md' : 'text-[#6f2f24] hover:bg-[#f6e7d8]' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M18 21a8 8 0 0 0-16 0" />
                            <circle cx="10" cy="8" r="5" />
                            <path d="M22 20c0-3.37-2-6.5-4-8a5 5 0 0 0-.45-8.3" />
                        </svg>
                        <span class="font-medium">Siswa</span>
                    </a>

                    <a href="{{ route('admin.transaksi.index') }}"
                        class="flex items-center gap-3 p-4 rounded-xl transition-all duration-200
                        {{ request()->routeIs('admin.transaksi.*') ? 'bg-[#c97b4b] text-white shadow-md' : 'text-[#6f2f24] hover:bg-[#f6e7d8]' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M16 14v2.2l1.6 1" />
                            <path d="M16 4h2a2 2 0 0 1 2 2v.832" />
                            <path d="M8 4H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h2" />
                            <circle cx="16" cy="16" r="6" />
                            <rect x="8" y="2" width="8" height="4" rx="1" />
                        </svg>
                        <span class="font-medium">Transaksi</span>
                    </a>
                @endauth

                {{-- SISWA --}}
                @auth('siswa')
                    <a href="{{ route('siswa.dashboard') }}"
                        class="flex items-center gap-3 p-4 rounded-xl transition-all duration-200
                        {{ request()->routeIs('siswa.dashboard') ? 'bg-[#c97b4b] text-white shadow-md' : 'text-[#6f2f24] hover:bg-[#f6e7d8]' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8" />
                            <path
                                d="M3 10a2 2 0 0 1 .709-1.528l7-6a2 2 0 0 1 2.582 0l7 6A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                        </svg>
                        <span class="font-medium">Dashboard</span>
                    </a>

                    <a href="{{ route('siswa.buku.index') }}"
                        class="flex items-center gap-3 p-4 rounded-xl transition-all duration-200
                        {{ request()->routeIs('siswa.buku.*') ? 'bg-[#c97b4b] text-white shadow-md' : 'text-[#6f2f24] hover:bg-[#f6e7d8]' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H19a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1H6.5a1 1 0 0 1 0-5H20" />
                        </svg>
                        <span class="font-medium">Daftar Buku</span>
                    </a>

                    <a href="{{ route('siswa.riwayat') }}"
                        class="flex items-center gap-3 p-4 rounded-xl transition-all duration-200
                        {{ request()->routeIs('siswa.riwayat') ? 'bg-[#c97b4b] text-white shadow-md' : 'text-[#6f2f24] hover:bg-[#f6e7d8]' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M16 14v2.2l1.6 1" />
                            <path d="M16 4h2a2 2 0 0 1 2 2v.832" />
                            <path d="M8 4H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h2" />
                            <circle cx="16" cy="16" r="6" />
                            <rect x="8" y="2" width="8" height="4" rx="1" />
                        </svg>
                        <span class="font-medium">Riwayat</span>
                    </a>
                @endauth

            </nav>

            <div class="p-4 mt-4 border-t border-[#eadfce]/80">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-3 bg-[#8B3A2E] hover:bg-[#6f2f24] transition-all duration-200 text-white font-medium py-3 rounded-2xl shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="m16 17 5-5-5-5" />
                            <path d="M21 12H9" />
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>

        </aside>

        <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-black/50 z-30 md:hidden"></div>


    <div class="flex-1 flex flex-col min-h-screen relative overflow-hidden bg-gradient-to-br from-[#f8f5f0] via-[#f6eee6] to-[#efe1d2]">

        <div class="absolute top-10 left-10 w-40 h-40 bg-[#8B3A2E]/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-24 left-24 w-32 h-32 bg-[#c97b4b]/10 rounded-full blur-2xl"></div>

        <div class="absolute bottom-0 right-0 opacity-[0.08] pointer-events-none">
            <svg xmlns="http://www.w3.org/2000/svg" width="320" height="320" viewBox="0 0 24 24" fill="none"
                stroke="#8B3A2E" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
                <rect width="8" height="18" x="3" y="3" rx="1" />
                <path d="M7 3v18" />
                <path d="M20.4 18.9c.2.5-.1 1.1-.6 1.3l-1.9.7c-.5.2-1.1-.1-1.3-.6L11.1 5.1c-.2-.5.1-1.1.6-1.3l1.9-.7c.5-.2 1.1.1 1.3.6Z" />
            </svg>
        </div>

        <main class="relative z-10 p-4 md:p-8">
            @yield('content')
        </main>
    </div>

</body>

</html>