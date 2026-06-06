<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="relative min-h-screen">

    <!-- Background -->
    <div
        class="fixed inset-0 bg-cover bg-center"
        style="background-image:url('{{ asset('images/fikomv2.png') }}')">
    </div>

    <!-- Overlay Gelap -->
    <div class="fixed inset-0 bg-black opacity-60"></div>

    <!-- Content -->
    <div class="relative z-10">

<nav class="bg-green-700 shadow-lg">
    <div class="max-w-7xl mx-auto px-6">

        <div class="flex justify-between items-center h-16">

            <h1 class="text-white text-xl font-bold">
                SPMP FIKOM UMI
            </h1>

            <div class="flex items-center gap-4">

                <a href="/mahasiswa/dashboard"
                   class="text-white hover:text-gray-200">
                    Dashboard
                </a>

                <a href="/mahasiswa/kuesioner"
                   class="text-white hover:text-gray-200">
                    Isi Kuesioner
                </a>

                <a href="/logout"
                   class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
                    Logout
                </a>

            </div>

        </div>

    </div>
</nav>

<div class="max-w-7xl mx-auto p-6">

    @if(session('success'))

    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
        {{ session('success') }}
    </div>

    @endif

    <div class="bg-gradient-to-r from-green-600 to-blue-600 rounded-xl shadow-lg p-8 text-white mb-8">

        <h1 class="text-4xl font-bold">
            Selamat Datang
        </h1>

        <p class="text-xl mt-2">
            {{ Auth::user()->name }}
        </p>

        <p class="mt-3">
            Sistem Penjaminan Mutu Pendidikan Fakultas Ilmu Komputer UMI
        </p>

    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div class="bg-white rounded-xl shadow-lg p-6">

            <h2 class="text-2xl font-bold mb-3 text-gray-800">
                Kuesioner Penilaian Dosen
            </h2>

            <p class="text-gray-600 mb-4">
                Silakan isi kuesioner untuk membantu peningkatan kualitas pembelajaran.
            </p>

            <a href="/mahasiswa/kuesioner"
               class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg">
                Isi Kuesioner
            </a>

        </div>

        <div class="bg-white rounded-xl shadow-lg p-6">

            <h2 class="text-2xl font-bold mb-3 text-gray-800">
                Informasi
            </h2>

            <p class="text-gray-600">
                Penilaian yang Anda berikan akan digunakan sebagai bahan evaluasi mutu pembelajaran dan peningkatan kualitas dosen.
            </p>

        </div>

    </div>

</div>

</body>
</html>