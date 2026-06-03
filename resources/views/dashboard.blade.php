<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard SeaBiz</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
                        Dashboard Admin SeaBiz
                    </p>

                    <h1 class="text-lg md:text-xl font-semibold text-white">

                        Dashboard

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

                        <h1 class="text-xl font-bold text-blue-700">
                            {{ Auth::user()->name ?? Auth::user()->name }}
                        </h1>

                        <p class="text-cyan-100 text-sm">
                            {{ ucfirst(Auth::user()->role ?? 'Admin') }}
                        </p>

                    </div>

                </div>

            </div>

        </div>

        <!-- CARD -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mt-8">

            <div class="bg-purple-100 border border-purple-300 p-6 rounded-3xl">
                <h3 class="text-purple-600 font-semibold">
                    Total Komoditas
                </h3>

                <div class="flex justify-between items-center mt-4">
                    <i data-lucide="fish" class="w-12 h-12 text-purple-600"></i>

                    <span class="text-3xl md:text-5xl font-bold">
                        {{ $totalKomoditas }}
                    </span>
                </div>
            </div>

            <div class="bg-green-100 border border-green-300 p-6 rounded-3xl">
                <h3 class="text-green-700 font-semibold">
                    Harga Naik
                </h3>

                <div class="flex justify-between items-center mt-4">
                    <i data-lucide="trending-up" class="w-12 h-12 text-green-700"></i>

                    <span class="text-3xl md:text-5xl font-bold">
                        {{ $hargaNaik }}
                    </span>
                </div>
            </div>

            <div class="bg-red-100 border border-red-300 p-6 rounded-3xl">
                <h3 class="text-red-700 font-semibold">
                    Harga Turun
                </h3>

                <div class="flex justify-between items-center mt-4">
                    <i data-lucide="trending-down" class="w-12 h-12 text-red-700"></i>

                    <span class="text-3xl md:text-5xl font-bold">
                        {{ $hargaTurun }}
                    </span>
                </div>
            </div>

            <div class="bg-yellow-100 border border-yellow-300 p-6 rounded-3xl">
                <h3 class="text-yellow-700 font-semibold">
                    Harga Stabil
                </h3>

                <div class="flex justify-between items-center mt-4">
                    <i data-lucide="minus" class="w-12 h-12 text-yellow-700"></i>

                    <span class="text-3xl md:text-5xl font-bold">
                        {{ $hargaStabil }}
                    </span>
                </div>
            </div>

        </div>

        <!-- GRAFIK & RIWAYAT -->
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mt-8">

            <!-- GRAFIK -->
            <div class="bg-white p-6 rounded-[35px] shadow-xl">

                <h2 class="text-2xl font-bold text-blue-950">
                    Grafik Harga Komoditas
                </h2>

                <div class="h-[400px] mt-6">
                    <canvas id="grafikHarga"></canvas>
                </div>

            </div>

            <!-- RIWAYAT -->
            <div class="bg-white p-6 rounded-[35px] shadow-xl">

                <div class="flex justify-between items-center">

                    <h2 class="text-2xl font-bold text-blue-950">
                        Riwayat Harga Terbaru
                    </h2>

                    <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-xl">
                        Live
                    </span>

                </div>

                <div class="overflow-x-auto">
                    <div class="mt-6 space-y-3">

                        @forelse($riwayat as $item)

                        <div class="flex justify-between items-center p-4 bg-gray-50 rounded-2xl">

                            <div>
                                <h4 class="font-bold">
                                    {{ $item->komoditas }}
                                </h4>

                                <p class="text-gray-500">
                                    Rp {{ number_format($item->harga,0,',','.') }}
                                </p>
                            </div>

                            <span class="
                            px-3 py-1 rounded-lg
                            {{ $item->status == 'Naik' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $item->status == 'Turun' ? 'bg-red-100 text-red-700' : '' }}
                            {{ $item->status == 'Stabil' ? 'bg-yellow-100 text-yellow-700' : '' }}
                        ">
                                {{ $item->status }}
                            </span>

                        </div>

                        @empty

                        <div class="text-center py-10 text-gray-500">
                            Belum ada data harga
                        </div>

                        @endforelse

                    </div>

                </div>

            </div>

    </main>

    </div>

    <script>
        lucide.createIcons();

        const labels = @json($grafik -> pluck('komoditas') -> values());
        const harga = @json($grafik -> pluck('harga') -> values());

        const ctx = document.getElementById('grafikHarga');

        if (ctx) {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Harga Komoditas',
                        data: harga,
                        backgroundColor: [
                            '#3B82F6',
                            '#06B6D4',
                            '#10B981',
                            '#F59E0B',
                            '#EF4444',
                            '#8B5CF6'
                        ],
                        borderRadius: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    plugins: {
                        legend: {
                            display: true
                        }
                    },

                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }
    </script>
</body>

</html>