<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SeaBiz - Sistem Informasi Harga Ikan</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet"
        href="https://unpkg.com/aos@2.3.1/dist/aos.css" />

    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="bg-slate-950 overflow-x-hidden">

    <!-- HERO -->
    <section class="relative min-h-screen">

        <!-- BACKGROUND -->
        <div class="absolute inset-0">
            <img
                src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e"
                class="w-full h-full object-cover">

            <div class="absolute inset-0
                    bg-gradient-to-r
                    from-slate-950/95
                    via-blue-950/85
                    to-cyan-900/70">
            </div>
        </div>

        <!-- NAVBAR -->
        <nav class="relative z-20 flex justify-between items-center
                px-6 lg:px-16 py-6">

            <div class="flex items-center gap-4">

                <img
                    src="{{ asset('images/logo-seabiz.png') }}"
                    class="w-16 h-16 rounded-full bg-white p-1">

                <div>
                    <h1 class="text-4xl font-extrabold text-white">
                        SeaBiz
                    </h1>

                    <p class="text-cyan-300">
                        Fisheries Information System
                    </p>
                </div>

            </div>

            <div class="hidden md:flex gap-8 text-white">

                <a href="#fitur" class="hover:text-cyan-300">Fitur</a>

                <a href="#tentang" class="hover:text-cyan-300">Tentang</a>

                <a href="/login"
                    class="bg-cyan-500 hover:bg-cyan-600
                      px-6 py-3 rounded-xl
                      font-semibold transition">

                    Login Admin

                </a>

            </div>

        </nav>

        <!-- CONTENT -->
        <div class="relative z-10
                max-w-7xl mx-auto
                px-6 lg:px-16
                min-h-screen
                flex items-center">

            <div class="grid lg:grid-cols-2 gap-16 items-center">

                <!-- LEFT -->
                <div data-aos="fade-right">

                    <div class="inline-flex items-center gap-3
                            bg-white/10
                            border border-white/20
                            backdrop-blur-xl
                            px-6 py-3 rounded-full
                            text-white">

                        🌊 SeaBiz Smart Fisheries

                    </div>

                    <h1 class="mt-8
                           text-5xl lg:text-8xl
                           font-extrabold
                           text-white
                           leading-tight">

                        Sistem
                        Informasi

                        <span class="text-cyan-400 block">
                            Harga Ikan
                        </span>

                    </h1>

                    <p class="text-white/80
                          text-xl
                          mt-8
                          leading-relaxed">

                        Platform digital modern untuk
                        memantau, mengelola, dan memperbarui
                        informasi harga komoditas perikanan
                        secara real-time.

                    </p>

                    <div class="flex gap-5 mt-10">

                        <a href="/login"
                            class="bg-gradient-to-r
                              from-cyan-400
                              to-blue-600
                              px-8 py-4
                              rounded-2xl
                              text-white
                              font-semibold
                              shadow-xl">

                            Login Admin

                        </a>

                        <a href="#fitur"
                            class="border border-white/20
                              text-white
                              px-8 py-4
                              rounded-2xl">

                            Lihat Fitur

                        </a>

                    </div>

                </div>

                <!-- RIGHT -->
                <div class="relative"
     data-aos="zoom-in"
     data-aos-delay="300">

                    <div class="bg-white/10
                            backdrop-blur-xl
                            border border-white/20
                            rounded-[35px]
                            p-8
                            shadow-2xl">

                        <p class="text-cyan-300">
                            {{ $hargaTerbaru->komoditas ?? 'Belum Ada Data' }}
                        </p>

                        <h1 class="text-6xl font-bold text-white mt-3">
                            Rp{{ number_format($hargaTerbaru->harga ?? 0,0,',','.') }}
                        </h1>
                        <div class="mt-8 h-56
                                rounded-3xl
                                bg-gradient-to-r
                                from-cyan-500/20
                                to-blue-500/20">
                        </div>

                    </div>

                    <div class="absolute -top-8 -right-8
                            bg-white rounded-3xl
                            p-5 shadow-2xl">

                        <h1 class="text-4xl font-bold text-blue-700">
                            {{ $totalKomoditas }}
                        </h1>

                        <p class="text-gray-500">
                            Komoditas
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- STATISTIK -->
    <section class="bg-slate-900 py-20">

        <div class="max-w-7xl mx-auto px-6">

            <div class="grid md:grid-cols-4 gap-8">

                <div class="bg-white/5 rounded-3xl p-8 text-center"
     data-aos="fade-up"
     data-aos-delay="100">
                    <h1
                        class="text-5xl font-bold text-cyan-400">{{ $totalKomoditas }}
                    </h1>
                    <p class="text-gray-300 mt-3">Komoditas</p>
                </div>

                <div class="bg-white/5 rounded-3xl p-8 text-center"
     data-aos="fade-up"
     data-aos-delay="200">
                    <h1 class="text-5xl font-bold text-cyan-400">24/7</h1>
                    <p class="text-gray-300 mt-3">Monitoring</p>
                </div>

                <div class="bg-white/5 rounded-3xl p-8 text-center"
     data-aos="fade-up"
     data-aos-delay="300">
                    <h1 class="text-5xl font-bold text-cyan-400">100%</h1>
                    <p class="text-gray-300 mt-3">Digital</p>
                </div>

                <div class="bg-white/5 rounded-3xl p-8 text-center"
     data-aos="fade-up"
     data-aos-delay="400">
                    <h1 class="text-5xl font-bold text-cyan-400">Real Time</h1>
                    <p class="text-gray-300 mt-3">Update</p>
                </div>

            </div>

        </div>

    </section>

    <!-- KOMODITAS TERBARU -->
    <section class="bg-slate-950 py-16">

        <div class="max-w-7xl mx-auto px-6">

            <h1 class="text-4xl font-bold text-white text-center">
                Harga Komoditas Terbaru
            </h1>

            <div class="grid md:grid-cols-5 gap-4 mt-10">

                @foreach($komoditas as $index => $item)

                <div class="bg-white/10 backdrop-blur-xl
                        border border-white/10
                        rounded-3xl p-5 text-center">

                    <h3 class="text-white font-bold text-lg">
                        {{ $item->komoditas }}
                    </h3>

                    <p class="text-cyan-400 mt-2">
                        Rp {{ number_format($item->harga,0,',','.') }}
                    </p>

                    <span class="text-sm text-gray-300">
                        {{ $item->status }}
                    </span>

                </div>

                @endforeach

            </div>

        </div>

    </section>

    <!-- FITUR -->
    <section id="fitur" class="bg-slate-950 py-24">

        <div class="max-w-7xl mx-auto px-6">

            <h1 class="text-center text-5xl font-bold text-white">
                Fitur SeaBiz
            </h1>

            <div class="grid md:grid-cols-3 gap-8 mt-16">

                <div class="bg-white/5 rounded-3xl p-8"
     data-aos="zoom-in-up">
                    <i data-lucide="fish" class="w-12 h-12 text-cyan-400"></i>
                    <h2 class="text-2xl text-white font-bold mt-5">
                        Kelola Harga
                    </h2>
                </div>

                <div class="bg-white/5 rounded-3xl p-8"
     data-aos="zoom-in-up"
     data-aos-delay="200">
                    <i data-lucide="history" class="w-12 h-12 text-cyan-400"></i>
                    <h2 class="text-2xl text-white font-bold mt-5">
                        Riwayat Harga
                    </h2>
                </div>

                <div class="bg-white/5 rounded-3xl p-8"
     data-aos="zoom-in-up"
     data-aos-delay="400">
                    <i data-lucide="bar-chart-3" class="w-12 h-12 text-cyan-400"></i>
                    <h2 class="text-2xl text-white font-bold mt-5">
                        Monitoring
                    </h2>
                </div>

            </div>

        </div>

    </section>

    <!-- ABOUT -->
    <section id="tentang" class="bg-slate-900 py-24">

        <div class="max-w-5xl mx-auto text-center px-6"
     data-aos="fade-up">
            <h1 class="text-5xl font-bold text-white">
                Tentang SeaBiz
            </h1>

            <p class="text-xl text-gray-300 mt-8 leading-relaxed">

                SeaBiz merupakan sistem informasi harga hasil laut
                yang membantu pengelolaan data komoditas perikanan
                secara cepat, akurat, dan real-time.

            </p>

        </div>

    </section>

    <!-- CTA -->
    <section class="py-24 bg-gradient-to-r
                from-cyan-600
                to-blue-700">

        <div class="text-center px-6"
     data-aos="zoom-in">

            <h1 class="text-5xl font-bold text-white">
                Siap Mengelola Harga Ikan?
            </h1>

            <a href="/login"
                class="inline-block mt-10
                  bg-white text-blue-700
                  px-10 py-4 rounded-2xl
                  font-bold">

                Masuk Sekarang

            </a>

        </div>

    </section>

    <!-- FOOTER -->
    <footer class="bg-slate-950 py-8">

        <div class="text-center text-gray-400">

            © 2026 SeaBiz - Fisheries Information System

        </div>

    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        AOS.init();
        lucide.createIcons();
    </script>

</body>

</html>