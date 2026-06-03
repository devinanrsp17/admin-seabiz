<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin Choice</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- AOS -->
    <link rel="stylesheet"
          href="https://unpkg.com/aos@2.3.1/dist/aos.css"/>
</head>

<body class="overflow-hidden">

<!-- MAIN -->
<div class="relative min-h-screen overflow-hidden">

    <!-- BACKGROUND -->
<img
    src="https://i1-c.pinimg.com/1200x/2f/3a/6e/2f3a6e418c67cfd2e930e51288901b3a.jpg"
    class="absolute inset-0 w-full h-full object-cover">

    <!-- OVERLAY -->
<div class="absolute inset-0 bg-gradient-to-r
            from-[#021B4A]/90
            via-[#031b46]/70
            to-[#0B4A7A]/30">
</div>

    <!-- BLUR -->
    <div class="absolute top-[-100px] left-[-100px]
                w-[300px] h-[300px]
                bg-cyan-400/20 rounded-full blur-3xl animate-pulse">
    </div>

    <div class="absolute bottom-[-100px] right-[-100px]
                w-[300px] h-[300px]
                bg-blue-500/20 rounded-full blur-3xl animate-bounce">
    </div>

    <!-- CONTENT -->
    <div class="relative z-10 flex items-center justify-center min-h-screen px-6">

        <!-- CARD -->
        <div
            data-aos="zoom-in"
            class="bg-white/10 backdrop-blur-2xl
                   border border-white/20
                   rounded-[40px]
                   p-12 w-full max-w-xl
                   shadow-2xl text-center">

            <!-- ICON -->
            <div class="w-24 h-24 mx-auto
                        bg-white/10
                        rounded-full
                        flex items-center justify-center
                        text-5xl text-white
                        mb-8">

                🌊

            </div>

            <!-- TITLE -->
            <h1 class="text-5xl font-bold text-white">
                Welcome Admin
            </h1>

            <!-- DESC -->
            <p class="text-gray-200 mt-5 leading-relaxed">

                Silakan login atau registrasi
                untuk mengelola data harga ikan SeaBiz.

            </p>

            <!-- BUTTON -->
            <div class="mt-12 space-y-5">

                <!-- LOGIN -->
                <a href="/login"
                   class="block bg-gradient-to-r
                          from-cyan-400 to-blue-600
                          hover:scale-105
                          text-white py-5 rounded-2xl
                          font-semibold text-lg
                          transition duration-300 shadow-2xl">

                    Login

                </a>

                <!-- REGISTER -->
                <a href="/register"
                   class="block bg-white/10 backdrop-blur-lg
                          border border-white/20
                          hover:bg-white hover:text-blue-700
                          text-white py-5 rounded-2xl
                          font-semibold text-lg
                          transition duration-300 shadow-xl">

                    Register

                </a>

            </div>

            <!-- SMALL INFO -->
            <div class="grid grid-cols-2 gap-4 mt-10">

                <div class="bg-white/10 rounded-2xl p-4">

                    <h1 class="text-2xl font-bold text-white">
                        Secure
                    </h1>

                    <p class="text-sm text-gray-200 mt-1">
                        Aman & Modern
                    </p>

                </div>

                <div class="bg-white/10 rounded-2xl p-4">

                    <h1 class="text-2xl font-bold text-white">
                        Real-Time
                    </h1>

                    <p class="text-sm text-gray-200 mt-1">
                        Update Harga
                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- AOS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
    AOS.init({
        duration: 1200,
        once: true
    });
</script>

</body>
</html>