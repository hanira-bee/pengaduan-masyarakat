<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- judul -->
    <title>Pengaduan Masyarakat</title>
    <!-- icon tab -->
    <link rel="icon" type="image/png" href="/images/icon-web.png">
    <!-- google font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <!-- tailwind css -->
    <script src="https://tailwindcss.com"></script>

    @vite('resources/css/app.css')
    @stack('head')
</head>

<body class="bg-stone-200 min-h-screen">
    <!-- KONTEN HALAMAN -->
    <main class="flex-1 flex flex-col min-h-screen overflow-y-auto relative z-10 w-full pt-16 sm:pt-20">
        <!-- HEADER -->
        <header class="w-full flex flex-wrap items-center justify-between gap-3 px-4 py-4 bg-white fixed top-0 z-30 shadow-sm">
            <!-- logo -->
            <div class="flex items-center justify-between gap-2">
                <a href="{{ route('index') }}" class="">
                    <span class="font-oswald font-extrabold text-stone-800 text-base tracking-wider">Pengaduan Masyarakat</span>
                </a>
            </div>

            <!-- button menuju dashboard -->
            <div class="">
                <a href="{{ route('login') }}" class="text-xs sm:text-sm md:text-base px-3 py-2 rounded-xl transition-all duration-200">
                    <i class="fa-solid fa-user-tie text-base sm:text-lg"></i> ⌞ Administrator ⌝
                </a>
            </div>
        </header>

        <!-- CONTENT -->
        <div class="w-full flex-1">
            <!-- isi content -->
            @yield('content')
            <!-- end content -->
        </div>

        <!-- FOOTER -->
        <!-- <footer class="bg-white text-stone-800 font-oswald">
            <div class=" mx-auto px-6 py-8 grid grid-cols-1 md:grid-cols-3 gap-10 items-start border-b border-lime-600">
                <div class="flex flex-col space-y-4 relative min-h-[24px]">
                    <h1 class="text-2xl font-extrabold tracking-wider uppercase z-20 relative">Pengaduan Masyarakat</h1>
                </div>
            </div>
        </footer> -->
    </main>
</body>

</html>