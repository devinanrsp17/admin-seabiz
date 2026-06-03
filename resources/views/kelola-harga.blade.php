<!DOCTYPE html>
<html lang="en">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<head>

    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Kelola Harga SeaBiz</title>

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
                        Kelola Harga Admin SeaBiz
                    </p>

                    <h1 class="text-lg md:text-xl font-semibold text-white">

                        Kelola Harga

                    </h1>

                    <p class="text-white/80 text-lg mt-4">
                        Kelola data harga hasil laut secara lengkap dan terkini.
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

        <!-- TITLE -->
        <div class="flex flex-col lg:flex-row
                    justify-between lg:items-center
                    gap-5 mt-10">

            <div>

                <h1 class="text-3xl md:text-5xl font-bold text-blue-950">
                    Kelola Harga
                </h1>

                <p class="text-gray-500 mt-2 text-lg">
                    Kelola data harga hasil laut terbaru
                </p>

            </div>

            <button
                onclick="openTambahModal()"
                <button
                class="w-full lg:w-auto bg-gradient-to-r from-cyan-400 to-blue-600 text-white px-6 py-3 md:px-7 md:py-4 rounded-2xl">

                + Tambah Harga

            </button>

        </div>

        <!-- SEARCH -->
        <form method="GET" action="/kelola-harga">

            <div class="mt-8 relative">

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
        <div class="bg-white rounded-[35px] shadow-xl mt-8 overflow-x-auto">

            <table class="w-full min-w-[1000px]">

                <thead class="bg-blue-100">

                    <tr>

                        <th class="text-left py-6 px-8 text-xl text-blue-950">
                            Komoditas
                        </th>

                        <th class="text-left py-6 px-8 text-xl text-blue-950">
                            Harga
                        </th>

                        <th class="text-left py-6 px-8 text-xl text-blue-950">
                            Status
                        </th>

                        <th class="text-left py-6 px-8 text-xl text-blue-950">
                            Tanggal
                        </th>

                        <th class="text-left py-6 px-8 text-xl text-blue-950">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($data as $item)

                    <tr class="border-t hover:bg-blue-50 transition">

                        <td class="py-6 px-8 text-lg font-semibold text-blue-950">
                            {{ $item->komoditas }}
                        </td>

                        <td class="py-6 px-8 text-lg font-bold text-blue-700">
                            Rp {{ number_format($item->harga,0,',','.') }}
                        </td>

                        <td class="py-6 px-8">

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

                        <td class="py-6 px-8 text-lg">
                            {{ $item->created_at->format('d/m/Y') }}
                        </td>

                        <td class="py-4 md:py-6 px-4 md:px-8">
                            <div class="flex flex-wrap gap-2">

                                <!-- EDIT -->
                                <button
                                    type="button"
                                    onclick="openEditModal(
        '{{ $item->id }}',
        '{{ $item->komoditas }}',
        '{{ $item->harga }}',
        '{{ $item->status }}'
    )"
                                    class="bg-blue-500 text-white px-5 py-2 rounded-xl">
                                    Edit
                                </button>

                                <!-- DELETE -->
                                <form method="POST"
                                    action="/hapus-harga/{{ $item->id }}"
                                    onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        class="bg-red-500 text-white
                                       px-5 py-2 rounded-xl
                                       hover:bg-red-600 transition">

                                        Hapus

                                    </button>

                                </form>

                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        </div>

        </div>

        <!-- MODAL TAMBAH -->
        <div id="tambahModal"
            class="fixed inset-0 bg-black/40 hidden
            items-center justify-center z-50">

            <div class="bg-white w-[95%] sm:w-[90%] md:w-[500px] rounded-3xl p-5 md:p-8 max-h-[90vh] overflow-y-auto">

                <h1 class="text-4xl font-bold text-blue-950 mb-6">
                    Tambah Harga
                </h1>

                <form method="POST"
                    action="/tambah-harga"
                    id="formTambah">

                    @csrf

                    <input type="text"
                        name="komoditas"
                        id="komoditasInput"
                        placeholder="Komoditas"
                        class="w-full border-2 rounded-2xl p-4 mb-4">

                    <input type="text"
                        name="harga"
                        id="hargaInput"
                        placeholder="Contoh: 50.000"
                        class="w-full border-2 rounded-2xl p-4 mb-4">

                    <select name="status"
                        id="statusInput"
                        class="w-full border-2 rounded-2xl p-4 mb-6">

                        <option value="">Pilih Status</option>
                        <option value="Naik">Naik</option>
                        <option value="Turun">Turun</option>
                        <option value="Stabil">Stabil</option>

                    </select>

                    <div class="flex justify-end gap-3">

                        <button type="button"
                            onclick="konfirmasiBatal()"
                            class="bg-gray-200 px-6 py-3 rounded-xl">
                            Batal
                        </button>

                        <button type="submit"
                            class="bg-blue-500 text-white px-6 py-3 rounded-xl">

                            Simpan

                        </button>

                    </div>

                </form>

            </div>

        </div>

        <!-- MODAL EDIT -->
        <div id="editModal"
            class="fixed inset-0 bg-black/40 hidden
            items-center justify-center z-50">

            <div class="bg-white w-[95%] sm:w-[90%] md:w-[500px] rounded-3xl p-5 md:p-8 max-h-[90vh] overflow-y-auto">

                <h1 class="text-4xl font-bold text-blue-950 mb-6">
                    Edit Harga
                </h1>

                <form method="POST" id="editForm">
                    @csrf
                    @method('PUT')

                    <input
                        type="text"
                        name="komoditas"
                        id="editKomoditas"
                        class="w-full border-2 rounded-2xl p-4 mb-4">

                    <input
                        type="text"
                        name="harga"
                        id="editHarga"
                        class="w-full border-2 rounded-2xl p-4 mb-4">

                    <select
                        name="status"
                        id="editStatus"
                        class="w-full border-2 rounded-2xl p-4 mb-6">

                        <option value="Naik">Naik</option>
                        <option value="Turun">Turun</option>
                        <option value="Stabil">Stabil</option>

                    </select>

                    <div class="flex justify-end gap-3">
                        <button type="button"
                            onclick="closeEditModal()"
                            class="bg-gray-200 px-6 py-3 rounded-xl">
                            Batal
                        </button>

                        <button type="submit"
                            class="bg-blue-500 text-white px-6 py-3 rounded-xl">
                            Update
                        </button>
                    </div>
                </form>

            </div>

        </div>

        <style>
            @keyframes zoom {
                from {
                    transform: scale(.8);
                    opacity: 0;
                }

                to {
                    transform: scale(1);
                    opacity: 1;
                }
            }

            /* MOBILE */
            @media (max-width: 768px) {

                table th,
                table td {
                    padding: 12px !important;
                    font-size: 14px !important;
                }

                h1 {
                    word-break: break-word;
                }

                .rounded-\[35px\] {
                    border-radius: 24px !important;
                }
            }

            /* EXTRA SMALL */
            @media (max-width: 480px) {

                .text-5xl {
                    font-size: 2rem !important;
                }

                .text-4xl {
                    font-size: 1.75rem !important;
                }

                .text-3xl {
                    font-size: 1.5rem !important;
                }
            }
        </style>

        <script>
            lucide.createIcons();

            // FORMAT RUPIAH
            function formatRupiah(angka) {

                let number_string = angka.replace(/[^,\d]/g, '').toString(),
                    split = number_string.split(','),
                    sisa = split[0].length % 3,
                    rupiah = split[0].substr(0, sisa),
                    ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                if (ribuan) {
                    let separator = sisa ? '.' : '';
                    rupiah += separator + ribuan.join('.');
                }

                return rupiah;
            }

            // INPUT TAMBAH
            document.getElementById('hargaInput')
                .addEventListener('keyup', function() {
                    this.value = formatRupiah(this.value);
                });

            // INPUT EDIT
            document.getElementById('editHarga')
                .addEventListener('keyup', function() {
                    this.value = formatRupiah(this.value);
                });

            // MODAL TAMBAH
            function openTambahModal() {
                document.getElementById('tambahModal').classList.remove('hidden');
                document.getElementById('tambahModal').classList.add('flex');
            }

            function closeTambahModal() {
                document.getElementById('tambahModal').classList.add('hidden');
                document.getElementById('tambahModal').classList.remove('flex');
            }

            // MODAL EDIT
            function openEditModal(id, komoditas, harga, status) {

                document.getElementById('editForm').action =
                    '/update-harga/' + id;

                document.getElementById('editKomoditas').value = komoditas;
                document.getElementById('editHarga').value = harga;
                document.getElementById('editStatus').value = status;

                document.getElementById('editModal').classList.remove('hidden');
                document.getElementById('editModal').classList.add('flex');
            }

            function closeEditModal() {
                document.getElementById('editModal').classList.add('hidden');
                document.getElementById('editModal').classList.remove('flex');
            }

            // KONFIRMASI SIMPAN
            document.getElementById('formTambah').addEventListener('submit', function(e) {

                e.preventDefault();

                let komoditas = document.getElementById('komoditasInput').value.trim();
                let harga = document.getElementById('hargaInput').value.trim();
                let status = document.getElementById('statusInput').value;

                // VALIDASI KOSONG
                if (komoditas === '' || harga === '' || status === '') {

                    Swal.fire({
                        icon: 'warning',
                        title: 'Data Belum Lengkap',
                        text: 'Silakan isi semua data terlebih dahulu.'
                    });

                    return;
                }

                Swal.fire({
                    title: 'Simpan Data?',
                    text: 'Apakah benar anda ingin menyimpan data?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Simpan',
                    cancelButtonText: 'Batal'
                }).then((result) => {

                    if (result.isConfirmed) {
                        this.submit();
                    }

                });
            });

            // KONFIRMASI BATAL
            function konfirmasiBatal() {

                Swal.fire({
                    title: 'Batalkan Data?',
                    text: 'Apakah benar anda ingin membatalkan data?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Batalkan',
                    cancelButtonText: 'Kembali'
                }).then((result) => {

                    if (result.isConfirmed) {

                        document.getElementById('formTambah').reset();
                        closeTambahModal();

                        Swal.fire({
                            icon: 'info',
                            title: 'Dibatalkan',
                            text: 'Input data telah dibatalkan.',
                            timer: 1500,
                            showConfirmButton: false
                        });

                    }

                });
            }
        </script>
</body>

</html>