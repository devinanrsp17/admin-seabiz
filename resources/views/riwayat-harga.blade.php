<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Riwayat Harga SeaBiz</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://unpkg.com/lucide@latest"></script>

</head>

<body class="bg-[#f4f7fb]">

    <!-- TOP NAVBAR -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">

        <div class="max-w-7xl mx-auto px-4 lg:px-8">

            <div class="flex items-center justify-between h-16">

                <!-- LOGO -->
                <div class="flex items-center gap-3">

                    <img
                        src="{{ asset('images/logo-seabiz.png') }}"
                        class="w-8 h-8 rounded-full">

                    <div>
                        <h1 class="text-xl lg:text-2xl font-bold text-blue-700">
                            SeaBiz
                        </h1>

 <p class="text-xs text-gray-500 whitespace-nowrap">
                            Admin Panel
                        </p>
                    </div>

                </div>

                <!-- MENU -->
                <div class="flex items-center gap-2 lg:gap-3">

                    <a href="/dashboard"
                        class="px-4 py-2 rounded-xl font-medium transition-all duration-300
    {{ request()->is('dashboard')
    ? 'bg-blue-600 text-white shadow-lg'
    : 'text-gray-700 hover:bg-blue-50' }}">
                        Dashboard
                    </a>

                    <a href="/kelola-harga"
                        class="px-4 py-2 rounded-xl font-medium transition-all duration-300
    {{ request()->is('kelola-harga')
    ? 'bg-blue-600 text-white shadow-lg'
    : 'text-gray-700 hover:bg-blue-50' }}">
                        Kelola Harga
                    </a>

                    <a href="/riwayat-harga"
                        class="px-4 py-2 rounded-xl font-medium transition-all duration-300
    {{ request()->is('riwayat-harga')
    ? 'bg-blue-600 text-white shadow-lg'
    : 'text-gray-700 hover:bg-blue-50' }}">
                        Riwayat Harga
                    </a>

                </div>

                <!-- PROFILE -->
                <div class="flex items-center gap-3 ml-auto">

                    <img
                        src="https://i.pinimg.com/736x/49/08/76/49087653a15cd44b206b6280dd2bef1a.jpg"
                        class="w-12 h-12 rounded-full border-2 border-blue-500">

                    <div class="hidden md:block">

                        <h1 class="font-semibold">
                            {{ Auth::user()->name }}
                        </h1>

                        <p class="text-sm text-gray-500">
                            {{ ucfirst(Auth::user()->role) }}
                        </p>

                    </div>

                    <form method="POST"
                        action="{{ route('logout') }}">
                        @csrf

                        <button
                            class="bg-red-500 text-white px-3 py-1.5 rounded-lg text-sm">
                            Logout
                        </button>
                    </form>

                </div>

            </div>

        </div>

    </nav>

    <!-- CONTENT -->
    <main class="max-w-7xl mx-auto p-4 lg:p-8">

        <!-- Header Kelola Harga -->
        <div class="relative overflow-hidden
bg-gradient-to-r
from-[#0f172a]
via-[#0b3b8c]
to-[#0284c7]
rounded-3xl
p-8
shadow-xl">

            <!-- EFFECT -->
            <div class="absolute -top-10 -right-10
                        w-40 h-40 bg-white/10 rounded-full"></div>

            <div class="absolute bottom-0 left-0
                        w-28 h-28 bg-cyan-300/10 rounded-full"></div>

            <div class="relative z-10
                        flex flex-col lg:flex-row
                        lg:items-center
                        lg:justify-between gap-8">

                <!-- TEXT -->
                <div>

                    <p class="text-cyan-200 text-lg font-medium">
                        Riwayat Harga Admin SeaBiz
                    </p>

                    <h1 class="text-lg md:text-xl font-semibold text-white">

                        Riwayat Harga

                    </h1>

                    <p class="text-white/80 text-lg mt-4">
                        Lihat riwayat harga hasil laut secara lengkap dan terkini.
                    </p>

                    <div class="mt-6">

                        <div class="inline-flex
                                    bg-cyan-400/20
                                    border border-cyan-300/30
                                    px-5 py-3 rounded-2xl">

                            <p class="text-cyan-100 text-sm">
                                {{ date('d F Y') }}
                            </p>

                        </div>

                    </div>

                </div>

                <!-- PROFILE -->
                <div class="bg-white/10 backdrop-blur-xl
border border-white/20
rounded-3xl
p-4 md:p-5
flex flex-col sm:flex-row
items-center gap-4
shadow-xl">

                    <img
                        src="https://i.pinimg.com/736x/49/08/76/49087653a15cd44b206b6280dd2bef1a.jpg"
                        class="w-16 h-16 rounded-full
object-cover border-2 border-white">

                    <div>

                        <h1 class="text-xl font-bold text-white">
                            {{ Auth::user()->name ?? Auth::user()->name }}
                        </h1>

                        <p class="text-cyan-100 text-sm">
                            {{ ucfirst(Auth::user()->role ?? 'Admin') }}
                        </p>

                    </div>

                </div>

            </div>

        </div>

        <!-- SEARCH -->
        <form method="GET" action="/riwayat-harga">

            <div class="mt-10 relative">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari Komoditas..."
                    class="w-full bg-white border-2 border-sky-300
    rounded-2xl px-4 md:px-6
    py-3 md:py-5
    text-sm md:text-lg
    outline-none focus:border-sky-500">
                <button
                    type="submit"
                    class="absolute right-6 top-1/2 -translate-y-1/2">

                    <i data-lucide="search"
                        class="w-7 h-7 text-sky-500"></i>

                </button>

            </div>

        </form>

        <!-- TABLE -->
        <div class="bg-white rounded-3xl shadow-xl
overflow-x-auto w-full mt-8">
            <table class="w-full min-w-[700px]">

                <thead class="bg-blue-100">

                    <tr>

                        <th class="text-left py-4 md:py-6 px-4 md:px-8 text-xl text-blue-950">
                            Komoditas
                        </th>

                        <th class="text-left py-4 md:py-6 px-4 md:px-8 text-xl text-blue-950">
                            Harga
                        </th>

                        <th class="text-left py-4 md:py-6 px-4 md:px-8 text-xl text-blue-950">
                            Status
                        </th>

                        <th class="text-left py-4 md:py-6 px-4 md:px-8 text-xl text-blue-950">
                            Tanggal
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($data as $item)

                    <tr class="border-t hover:bg-blue-50 transition">

                        <td class="py-4 md:py-6 px-4 md:px-8 text-lg font-semibold text-blue-950">
                            {{ $item->komoditas }}
                        </td>

                        <td class="py-4 md:py-6 px-4 md:px-8 text-lg">
                            Rp {{ number_format($item->harga,0,',','.') }}/kg
                        </td>

                        <td class="py-4 md:py-6 px-4 md:px-8">

                            @if($item->status == 'Naik')

                            <span class="bg-red-100 text-red-500 px-5 py-2 rounded-xl">
                                Naik
                            </span>

                            @elseif($item->status == 'Turun')

                            <span class="bg-green-100 text-green-600 px-5 py-2 rounded-xl">
                                Turun
                            </span>

                            @else

                            <span class="bg-yellow-100 text-yellow-600 px-5 py-2 rounded-xl">
                                Stabil
                            </span>

                            @endif

                        </td>

                        <td class="py-4 md:py-6 px-4 md:px-8 text-lg">
                            {{ $item->updated_at->format('d/m/Y | H:i') }}
                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        <script>
            lucide.createIcons();
        </script>

        <style>
            @media (max-width: 1024px) {

                .sidebar-menu {
                    display: flex;
                    flex-wrap: wrap;
                    gap: 10px;
                    margin-top: 20px;
                }

            }

            @media (max-width:768px) {

                table th,
                table td {
                    font-size: 14px;
                }

                .rounded-\[35px\] {
                    border-radius: 24px !important;
                }

            }
        </style>

</body>

</html>