<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuesioner Penilaian Dosen</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-200">

<!-- Navbar -->
<nav class="bg-green-700 shadow-lg">

    <div class="max-w-7xl mx-auto px-6">

        <div class="flex justify-between items-center h-16">

            <h1 class="text-white text-xl font-bold">
                SPMP FIKOM UMI
            </h1>

            <div class="flex gap-4">

                <a href="/mahasiswa/dashboard"
                   class="text-white hover:text-gray-200">
                    Dashboard
                </a>

                <a href="/logout"
                   class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
                    Logout
                </a>

            </div>

        </div>

    </div>

</nav>

<div class="max-w-5xl mx-auto py-8 px-4">

    <!-- Header -->
    <div class="bg-gradient-to-r from-green-600 to-blue-600 rounded-xl p-8 text-white shadow-lg mb-8">

        <h1 class="text-3xl font-bold">
            Kuesioner Penilaian Dosen
        </h1>

        <p class="mt-2">
            Berikan penilaian secara objektif untuk membantu peningkatan mutu pembelajaran.
        </p>

    </div>

    <!-- Petunjuk -->
    <div class="bg-white rounded-xl shadow-lg p-6 mb-8">

        <h2 class="font-bold text-lg mb-3">
            Petunjuk Pengisian
        </h2>

        <div class="grid md:grid-cols-5 gap-3 text-center">

            <div class="bg-red-100 p-3 rounded">
                <strong>1</strong><br>
                Sangat Tidak Setuju
            </div>

            <div class="bg-orange-100 p-3 rounded">
                <strong>2</strong><br>
                Tidak Setuju
            </div>

            <div class="bg-yellow-100 p-3 rounded">
                <strong>3</strong><br>
                Cukup
            </div>

            <div class="bg-blue-100 p-3 rounded">
                <strong>4</strong><br>
                Setuju
            </div>

            <div class="bg-green-100 p-3 rounded">
                <strong>5</strong><br>
                Sangat Setuju
            </div>

        </div>

    </div>

    <!-- Form -->
    <form method="POST" action="/mahasiswa/kuesioner">

        @csrf

        @if(session('error'))

        <div class="bg-red-100 border border-red-400 text-red-700 p-4 rounded mb-6">
            {{ session('error') }}
        </div>

        @endif

        <!-- Pilih Dosen -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">

            <label class="font-bold text-lg">
                Pilih Dosen
            </label>

            <select
                name="dosen_id"
                class="w-full border rounded-lg p-3 mt-3"
                required>

                <option value="">
                    -- Pilih Dosen --
                </option>

                @foreach($dosens as $dosen)

                <option value="{{ $dosen->id }}">
                    {{ $dosen->nama_dosen }}
                </option>

                @endforeach

            </select>

        </div>

        <!-- Pertanyaan -->
        @foreach($pertanyaans as $item)

        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">

            <h3 class="font-semibold text-lg mb-5">
                {{ $loop->iteration }}. {{ $item->pertanyaan }}
            </h3>

            <div class="grid grid-cols-5 gap-4 text-center">

                @for($i=1; $i<=5; $i++)

                <label
                    class="border rounded-lg p-4 cursor-pointer hover:bg-green-50">

                    <input
                        type="radio"
                        name="nilai[{{ $item->id }}]"
                        value="{{ $i }}"
                        required>

                    <div class="mt-2 font-bold">
                        {{ $i }}
                    </div>

                </label>

                @endfor

            </div>

        </div>

        @endforeach


        <!-- Tombol -->
        <div class="flex gap-4">

            <a href="/mahasiswa/dashboard"
               class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg">

                Kembali

            </a>

            <button
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold">

                Simpan Penilaian

            </button>

        </div>

    </form>

</div>

</body>
</html>