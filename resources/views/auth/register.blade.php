<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Registrasi SeaBiz</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <div class="relative min-h-screen overflow-y-auto">

        <!-- BACKGROUND -->
        <img
            src="https://i1-c.pinimg.com/736x/79/6b/aa/796baa61c08f3fd98f207f2c9928a45b.jpg"
            class="fixed inset-0 w-full h-full object-cover">

        <!-- OVERLAY -->
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm"></div>

        <!-- CONTENT -->
        <div class="relative z-10 flex justify-center py-10 px-5">

            <!-- CARD -->
            <div class="bg-white/10 backdrop-blur-2xl
                    border border-white/20
                    rounded-[30px]
                    shadow-2xl
                    p-8
                    w-full
                    max-w-lg">

                <!-- TITLE -->
                <h1 class="text-4xl font-bold text-white text-center">
                    Registrasi
                </h1>

                <p class="text-center text-gray-200 mt-3">
                    Buat akun admin SeaBiz
                </p>

                <!-- FORM -->
                <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5">
                    @csrf

                    <!-- NAMA -->
                    <div>
                        <label class="block text-white font-medium mb-2">
                            Nama Lengkap
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            class="w-full px-5 py-4 rounded-2xl
                   bg-white/10 border border-white/20
                   text-white placeholder:text-gray-300
                   focus:outline-none focus:ring-2
                   focus:ring-cyan-400"
                            placeholder="Masukkan nama lengkap">

                        @error('name')
                        <p class="text-red-300 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- EMAIL -->
                    <div>
                        <label class="block text-white font-medium mb-2">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            class="w-full px-5 py-4 rounded-2xl
                   bg-white/10 border border-white/20
                   text-white placeholder:text-gray-300
                   focus:outline-none focus:ring-2
                   focus:ring-cyan-400"
                            placeholder="Masukkan email">

                        @error('email')
                        <p class="text-red-300 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- PASSWORD -->
                    <div>
                        <label class="block text-white font-medium mb-2">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            required
                            class="w-full px-5 py-4 rounded-2xl
                   bg-white/10 border border-white/20
                   text-white placeholder:text-gray-300
                   focus:outline-none focus:ring-2
                   focus:ring-cyan-400"
                            placeholder="Masukkan password">

                        @error('password')
                        <p class="text-red-300 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- KONFIRMASI PASSWORD -->
                    <div>
                        <label class="block text-white font-medium mb-2">
                            Konfirmasi Password
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            required
                            class="w-full px-5 py-4 rounded-2xl
                   bg-white/10 border border-white/20
                   text-white placeholder:text-gray-300
                   focus:outline-none focus:ring-2
                   focus:ring-cyan-400"
                            placeholder="Konfirmasi password">
                    </div>

                    <!-- BUTTON -->
                    <button
                        type="submit"
                        class="w-full bg-gradient-to-r
               from-cyan-400 to-blue-600
               text-white py-4 rounded-2xl
               font-semibold text-lg
               hover:scale-105 transition duration-300">

                        Registrasi

                    </button>
                </form>
                <!-- LOGIN -->
                <div class="text-center mt-6">

                    <p class="text-gray-200">

                        Sudah punya akun?

                        <a href="/login"
                            class="text-cyan-300 font-semibold hover:underline">

                            Login

                        </a>

                    </p>

                </div>

            </div>

        </div>

    </div>

</body>

</html>