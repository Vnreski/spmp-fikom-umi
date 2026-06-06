<x-app-layout>

<div class="max-w-7xl mx-auto py-8 px-6">

    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-700 to-green-600 rounded-xl p-8 text-white shadow-lg mb-8">

        <h1 class="text-4xl font-bold">
            Sistem Penjaminan Mutu Pendidikan
        </h1>

        <p class="mt-2 text-lg">
            Fakultas Ilmu Komputer - Universitas Muslim Indonesia
        </p>

        <p class="mt-4 text-blue-100">
            Dashboard Administrator Sistem Penjaminan Mutu Pendidikan
        </p>

    </div>

    <!-- Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <div class="bg-blue-700 rounded-xl shadow-lg p-6 text-white">

            <h3 class="text-lg">
                Total Dosen
            </h3>

            <p class="text-4xl font-bold mt-2">
                {{ \App\Models\Dosen::count() }}
            </p>

        </div>

        <div class="bg-emerald-600 rounded-xl shadow-lg p-6 text-white">

            <h3 class="text-lg">
                Total Mahasiswa
            </h3>

            <p class="text-4xl font-bold mt-2">
                {{ \App\Models\User::where('role','mahasiswa')->count() }}
            </p>

        </div>

        <div class="bg-orange-500 rounded-xl shadow-lg p-6 text-white">

            <h3 class="text-lg">
                Total Penilaian
            </h3>

            <p class="text-4xl font-bold mt-2">
                {{ \App\Models\Penilaian::count() }}
            </p>

        </div>

    </div>

    <!-- Menu Cepat -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">

        <a href="/admin/dosen"
           class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition">

            <h3 class="font-bold text-lg text-blue-700">
                Kelola Dosen
            </h3>

            <p class="text-gray-500 text-sm mt-2">
                Tambah, ubah dan hapus data dosen
            </p>

        </a>

        <a href="/admin/pertanyaan"
           class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition">

            <h3 class="font-bold text-lg text-green-700">
                Pertanyaan
            </h3>

            <p class="text-gray-500 text-sm mt-2">
                Kelola pertanyaan kuesioner
            </p>

        </a>

        <a href="/admin/laporan"
           class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition">

            <h3 class="font-bold text-lg text-orange-600">
                Laporan
            </h3>

            <p class="text-gray-500 text-sm mt-2">
                Lihat hasil penilaian mahasiswa
            </p>

        </a>

        <a href="/admin/rekap"
           class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition">

            <h3 class="font-bold text-lg text-purple-700">
                Rekap Nilai
            </h3>

            <p class="text-gray-500 text-sm mt-2">
                Grafik dan rata-rata penilaian dosen
            </p>

        </a>

    </div>

    <!-- Informasi Sistem -->
    <div class="bg-white shadow-lg rounded-xl p-6">

        <h2 class="text-2xl font-semibold mb-3 text-gray-800">
            Selamat Datang Admin
        </h2>

        <p class="text-gray-600 leading-relaxed">
            Sistem Penjaminan Mutu Pendidikan digunakan untuk mengelola data dosen,
            kuesioner evaluasi pembelajaran, laporan hasil penilaian mahasiswa,
            serta rekapitulasi mutu pembelajaran di Fakultas Ilmu Komputer
            Universitas Muslim Indonesia.
        </p>

    </div>

</div>

</x-app-layout>