{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Perpustakaan</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200;300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#f8f5f0] min-h-screen flex text-slate-800 font-['Plus_Jakarta_Sans']">

     <!-- CONTENT -->
    <div class="flex-1 flex flex-col min-h-screen relative overflow-hidden bg-gradient-to-br from-[#f8f5f0] via-[#f6eee6] to-[#efe1d2]">

        <!-- Dekorasi Blur -->
        <div class="absolute top-10 left-10 w-40 h-40 bg-[#8B3A2E]/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-24 left-24 w-32 h-32 bg-[#c97b4b]/10 rounded-full blur-2xl"></div>

        <!-- Dekorasi Buku Kanan Bawah -->
        <div class="absolute bottom-0 right-0 opacity-[0.08] pointer-events-none">
            <svg xmlns="http://www.w3.org/2000/svg" width="320" height="320" viewBox="0 0 24 24" fill="none"
                stroke="#8B3A2E" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round">
                <rect width="8" height="18" x="3" y="3" rx="1" />
                <path d="M7 3v18" />
                <path d="M20.4 18.9c.2.5-.1 1.1-.6 1.3l-1.9.7c-.5.2-1.1-.1-1.3-.6L11.1 5.1c-.2-.5.1-1.1.6-1.3l1.9-.7c.5-.2 1.1.1 1.3.6Z" />
            </svg>
        </div>

        <!-- MAIN -->
        <main class="relative z-10">
            @yield('content')
        </main>
    </div>

</body>

</html>