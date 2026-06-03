<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SeaBiz</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body class="bg-slate-700 min-h-screen flex items-center justify-center p-5">

    <div class="w-full max-w-7xl bg-white rounded-[40px] overflow-hidden shadow-2xl">

        <div class="grid lg:grid-cols-2">

            <!-- KIRI -->
            <div class="hidden lg:block">

                <img
                    src="https://i.pinimg.com/1200x/d7/2b/a2/d72ba2b3ccd24fb730933ce9acb7d0d4.jpg"
                    alt="Pantai"
                    class="w-full h-full object-cover">

            </div>

            <!-- KANAN -->
            <div class="bg-[#e9eaec] px-10 md:px-16 py-14">

                <h1 class="text-6xl font-extrabold text-slate-900">
                    Masuk
                </h1>

                <p class="mt-4 text-slate-600 text-lg leading-relaxed">
                    Selamat Datang! Silahkan masuk
                    <br>
                    dengan akun anda.
                </p>

                <form method="POST" action="{{ route('login') }}" class="mt-12">
                    @csrf

                    <!-- EMAIL -->
                    <div class="mb-8">

                        <label class="block text-slate-700 font-bold text-2xl mb-4">
                            Username/Gmail
                        </label>

                        <input
                            type="email"
                            name="email"
                            required
                            placeholder=""
                            class="w-full h-16 rounded-3xl border border-slate-400 bg-white px-6 text-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500">

                    </div>

                    <!-- PASSWORD -->
                    <div class="mb-3">

                        <label class="block text-slate-700 font-bold text-2xl mb-4">
                            Password
                        </label>

                        <div class="relative">

                            <input
                                type="password"
                                id="password"
                                name="password"
                                required
                                class="w-full h-16 rounded-3xl border border-slate-400 bg-white px-6 pr-16 text-lg shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500">

                            <button
                                type="button"
                                onclick="togglePassword()"
                                class="absolute right-6 top-1/2 -translate-y-1/2">

                                <i id="eyeIcon"
                                    class="fa-solid fa-eye-slash text-2xl text-slate-700">
                                </i>

                            </button>

                        </div>

                    </div>

                    <!-- LUPA PASSWORD -->
                    <div class="text-right">

                        <a href="#"
                            class="text-slate-600 font-medium hover:text-blue-600">
                            Lupa Password?
                        </a>

                    </div>

                    <!-- BUTTON LOGIN -->
                    <button
                        type="submit"
                        class="w-full mt-10 h-16 rounded-2xl
                               bg-gradient-to-r
                               from-cyan-500
                               to-blue-700
                               text-white
                               text-2xl
                               font-bold
                               hover:scale-105
                               hover:shadow-2xl
                               transition duration-300">

                        Masuk

                    </button>

                    <!-- GARIS -->
                    <div class="flex items-center gap-4 my-10">

                        <div class="flex-1 border-t border-slate-400"></div>

                        <span class="text-slate-600 font-semibold">
                            Atau Masuk Dengan
                        </span>

                        <div class="flex-1 border-t border-slate-400"></div>

                    </div>

                    <!-- GOOGLE -->
                    <a href="/auth/google"
                        class="w-full h-16 rounded-2xl border border-slate-400
                               bg-white flex items-center justify-center gap-4
                               hover:bg-slate-50 transition">

                        <img
                            src="https://upload.wikimedia.org/wikipedia/commons/c/c1/Google_%22G%22_logo.svg"
                            class="w-8 h-8">

                        <span class="text-2xl font-bold text-slate-700">
                            Masuk dengan Google
                        </span>

                    </a>

                    <!-- REGISTER -->
                    <p class="text-center mt-6 text-slate-600">

                        Tidak punya akun?

                        <a href="{{ route('register') }}"
                            class="text-blue-500 font-semibold hover:underline">

                            daftar disini

                        </a>

                    </p>

                </form>

            </div>

        </div>

    </div>

    <script>
        function togglePassword() {

            const password =
                document.getElementById('password');

            const icon =
                document.getElementById('eyeIcon');

            if (password.type === "password") {

                password.type = "text";

                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');

            } else {

                password.type = "password";

                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }
    </script>

</body>
</html>