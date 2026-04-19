<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Sekolah</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200;300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        .glass-nav {
            background: rgba(255, 250, 243, 0.8);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(201, 123, 75, 0.1);
        }
    </style>
</head>
<body class="bg-[#fffaf3] text-[#2D241E] selection:bg-[#c97b4b] selection:text-white font-['Plus_Jakarta_Sans']">

    <nav class="fixed top-0 left-0 w-full glass-nav z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-[#8B3A2E] rounded-xl flex items-center justify-center text-white shadow-lg shadow-[#8B3A2E]/20">
                   <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-library-big-icon lucide-library-big"><rect width="8" height="18" x="3" y="3" rx="1"/><path d="M7 3v18"/><path d="M20.4 18.9c.2.5-.1 1.1-.6 1.3l-1.9.7c-.5.2-1.1-.1-1.3-.6L11.1 5.1c-.2-.5.1-1.1.6-1.3l1.9-.7c.5-.2 1.1.1 1.3.6Z"/></svg>
                </div>
                <h1 class="text-xl font-bold tracking-tight text-[#8B3A2E]">Perpus<span class="text-[#c97b4b]">takaan</span></h1>
            </div>

            <div class="hidden md:flex items-center gap-8 text-sm font-medium">
                <a href="#" class="text-[#8B3A2E] hover:text-[#c97b4b] transition-colors">Home</a>
                <a href="#koleksi" class="hover:text-[#c97b4b] transition-colors">Koleksi Buku</a>
                <a href="#tentang" class="hover:text-[#c97b4b] transition-colors">Informasi</a>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('login') }}" class="text-sm font-semibold text-[#8B3A2E] hover:opacity-70 transition-opacity">Masuk</a>
                <a href="/register" class="bg-[#c97b4b] text-white px-6 py-2.5 rounded-full text-sm font-medium hover:bg-[#8B3A2E] transition-all shadow-md">
                    Daftar Siswa
                </a>
            </div>
        </div>
    </nav>

    <section class="min-h-screen flex items-center justify-center pt-20 px-6 relative overflow-hidden">
        <div class="absolute top-1/4 -right-20 w-96 h-96 bg-[#c97b4b]/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-1/4 -left-20 w-96 h-96 bg-[#8B3A2E]/5 rounded-full blur-3xl"></div>

        <div class="max-w-4xl mx-auto text-center relative z-10">
            <span class="inline-block px-4 py-1.5 mb-6 text-xs font-bold tracking-[0.2em] uppercase bg-[#c97b4b]/10 text-[#c97b4b] rounded-md">
                Jendela Dunia Siswa
            </span>
            <h2 class="text-5xl md:text-7xl font-bold tracking-tight leading-[1.1] mb-8 text-[#2D241E]">
                Eksplorasi Ilmu di <br/>
                <span class="text-[#8B3A2E]">Perpustakaan Digital</span>
            </h2>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="#koleksi" class="bg-[#8B3A2E] text-white px-8 py-4 rounded-xl text-sm font-semibold hover:bg-[#c97b4b] transition-all transform hover:-translate-y-1 shadow-lg shadow-[#8B3A2E]/20">
                    Cari Buku Sekarang
                </a>
                <a href="#tentang" class="bg-white border border-[#c97b4b]/30 text-[#c97b4b] px-8 py-4 rounded-xl text-sm font-semibold hover:bg-[#fffaf3] transition-colors">
                    Panduan Pinjam
                </a>
            </div>
        </div>
    </section>

    <section id="koleksi" class="py-32 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-center md:items-end mb-16 gap-4">
                <div class="text-center md:text-left">
                    <h3 class="text-3xl font-bold text-[#8B3A2E] mb-2">Buku Populer Pekan Ini</h3>
                    <p class="text-gray-500">Koleksi yang paling banyak dipinjam oleh teman-temanmu.</p>
                </div>
                <a href="#" class="text-[#c97b4b] font-bold text-sm border-b-2 border-[#c97b4b] pb-1 hover:text-[#8B3A2E] hover:border-[#8B3A2E] transition-all">Lihat Semua Koleksi</a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12">
                <div class="group">
                    <div class="aspect-[3/4] overflow-hidden rounded-2xl mb-6 bg-[#fffaf3] shadow-sm transition-all duration-500 group-hover:shadow-2xl group-hover:shadow-[#c97b4b]/20 group-hover:-translate-y-3 relative">
                        <img src="https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c" class="w-full h-full object-cover">
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-[10px] font-bold text-[#8B3A2E] uppercase tracking-wider">Tersedia</div>
                    </div>
                    <h4 class="text-xl font-bold text-[#2D241E] mb-1 group-hover:text-[#c97b4b] transition-colors">Panduan Laravel 11</h4>
                    <p class="text-[#c97b4b] text-sm font-medium">Kategori: Pemrograman</p>
                </div>

                <div class="group">
                    <div class="aspect-[3/4] overflow-hidden rounded-2xl mb-6 bg-[#fffaf3] shadow-sm transition-all duration-500 group-hover:shadow-2xl group-hover:shadow-[#c97b4b]/20 group-hover:-translate-y-3 relative">
                        <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794" class="w-full h-full object-cover">
                        <div class="absolute top-4 right-4 bg-[#8B3A2E] px-3 py-1 rounded-full text-[10px] font-bold text-white uppercase tracking-wider">Dipinjam</div>
                    </div>
                    <h4 class="text-xl font-bold text-[#2D241E] mb-1 group-hover:text-[#c97b4b] transition-colors">Dasar JavaScript</h4>
                    <p class="text-[#c97b4b] text-sm font-medium">Kategori: Teknologi</p>
                </div>

                <div class="group">
                    <div class="aspect-[3/4] overflow-hidden rounded-2xl mb-6 bg-[#fffaf3] shadow-sm transition-all duration-500 group-hover:shadow-2xl group-hover:shadow-[#c97b4b]/20 group-hover:-translate-y-3 relative">
                        <img src="https://images.unsplash.com/photo-1495446815901-a7297e633e8d" class="w-full h-full object-cover">
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-[10px] font-bold text-[#8B3A2E] uppercase tracking-wider">Tersedia</div>
                    </div>
                    <h4 class="text-xl font-bold text-[#2D241E] mb-1 group-hover:text-[#c97b4b] transition-colors">Seni Berpikir Kritis</h4>
                    <p class="text-[#c97b4b] text-sm font-medium">Kategori: Pengembangan Diri</p>
                </div>
            </div>
        </div>
    </section>

    <section id="tentang" class="py-24 bg-[#8B3A2E] relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">
            <div class="text-white z-10">
                <h3 class="text-4xl font-bold mb-6 leading-tight">Membaca Jadi Lebih Mudah & Nyaman.</h3>
                <p class="text-white/80 text-lg mb-8 leading-relaxed">
                    Kami menghadirkan sistem manajemen perpustakaan yang modern untuk mendukung kegiatan belajar mengajar di sekolah. Admin dapat mengelola stok, dan siswa dapat memantau status peminjaman secara real-time.
                </p>
            </div>
            <div class="relative group">
                <div class="absolute -inset-4 bg-[#c97b4b] rounded-3xl rotate-3 opacity-20 group-hover:rotate-0 transition-transform duration-500"></div>
                <img src="{{ asset('perpustakaan.jpg') }}" class="relative rounded-2xl shadow-2xl">
            </div>
        </div>
    </section>

    <footer class="py-12 bg-[#fffaf3] border-t border-[#c97b4b]/10">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h2 class="text-xl font-bold text-[#8B3A2E] mb-6">Perpus<span class="text-[#c97b4b]">takaan</span></h2>
            <div class="flex justify-center gap-8 mb-8 text-sm font-medium text-gray-500">
                <a href="#" class="hover:text-[#c97b4b]">Kebijakan Privasi</a>
                <a href="#" class="hover:text-[#c97b4b]">Syarat & Ketentuan</a>
                <a href="#" class="hover:text-[#c97b4b]">Kontak Sekolah</a>
            </div>
            <p class="text-gray-400 text-xs tracking-widest uppercase">© 2026 Perpustakaan Sekolah</p>
        </div>
    </footer>

</body>
</html>