<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- judul -->
    <title>Pengaduan Masyarakat</title>
    <!-- icon tab -->
    <link rel="icon" type="image/png" href="/images/logo-card.png">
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
    <main class="flex-1 flex flex-col min-h-screen overflow-y-auto relative z-10 w-full pt-16 sm:pt-20">
        <header class="w-full flex flex-wrap items-center justify-between gap-3 px-4 py-4 bg-white fixed top-0 z-30 shadow-sm">
            <div class="flex items-center gap-2">
                <a href="" class="">
                    <span class="font-extrabold text-stone-800 text-base tracking-wider">Pengaduan Masyarakat</span>
                </a>
            </div>
        </header>

        <!-- content -->
        <div class="w-full flex-1">
            <section class="h-fit w-full py-10">
                <!-- banner -->
                <div class="text-stone-900 text-center flex justify-center content-center">
                    <h1 class="text-3xl font-bold drop-shadow">Lakukan Pengaduan Ketidaknyamanan Fasilitas Publik Disini</h1>
                </div>

                <div class="mx-80">
                    <form action="POST" class="mt-8 grid gap-6">
                        @csrf
                        <div>
                            <label for="" class="mb-1 block text-sm font-medium text-gray-700 text-center">Judul Pengaduan</label>
                            <input type="text" class="w-full rounded-lg border border-stone-700 bg-stone-100 px-4 py-2 text-stone-800">
                        </div>

                        <div class="flex justify-between w-full gap-2">
                            <div>
                                <label for="" class="mb-1 text-sm font-medium text-gray-700 text-center">Tanggal Lapor</label>
                                <input type="datetime-local" class="w-full rounded-lg border border-stone-700 bg-stone-100 px-4 py-2 text-stone-800">
                            </div>

                            <div>
                                <label for="" class="mb-1 text-sm font-medium text-gray-700 text-center">Kategori</label>
                                <select name="kategori" id="" class="w-full rounded-lg border border-stone-700 bg-stone-100 px-4 py-2">
                                    <option value="">Fasilitas Rusak</option>
                                    <option value="">Laka lantas</option>
                                    <option value="">Lainnya</option>
                                </select>
                            </div>

                            <div>
                                <label for="" class="mb-1 text-sm font-medium text-gray-700 text-center">Link Lokasi</label>
                                <input type="url" class="w-full rounded-lg border border-stone-700 bg-stone-100 px-4 py-2 text-stone-800">
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-4">
                            <div class="col-span-2">
                                <label for="" class="mb-1 text-sm font-medium text-gray-700 text-center">Deskripsi</label>
                                <input type="textbox" class="w-full rounded-lg border border-stone-700 bg-stone-100 px-4 py-4 text-stone-800">
                            </div>

                            <div>
                                <label for="" class="mb-1 text-sm font-medium text-gray-700 text-center">Lampirkan Bukti</label>
                                <input type="file" class="w-full rounded-lg border border-stone-700 bg-stone-100 px-4 py-4 text-stone-800">
                            </div>
                        </div>
                    </form>
                </div>

            </section>
        </div>
    </main>

</body>

</html>