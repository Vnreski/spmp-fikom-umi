<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - SPMP FIKOM UMI</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body
    class="bg-cover bg-center bg-fixed min-h-screen"
    style="background-image:url('{{ asset('images/fikomv2.png') }}')">

    <!-- Overlay -->
    <div class="absolute inset-0 bg-black/50"></div>

    <div class="relative min-h-screen flex items-center justify-center px-4">

        <div class="w-full max-w-md">

            <!-- Logo -->
            <div class="text-center mb-6">

                

                <h1 class="text-white text-4xl font-bold">
                    SPMP
                </h1>

                <p class="text-white text-lg">
                    Sistem Penjaminan Mutu Pendidikan
                </p>

                <p class="text-gray-200 text-sm">
                    Fakultas Ilmu Komputer Universitas Muslim Indonesia
                </p>

            </div>

            <!-- Login Card -->
            <div
                class="backdrop-blur-lg bg-white/20 border border-white/30 rounded-2xl shadow-2xl p-8">

                <h2 class="text-2xl font-bold text-white text-center mb-6">
                    Login Sistem
                </h2>

                @if(session('error'))

                <div class="bg-red-500/20 border border-red-400 text-white p-3 rounded mb-4">
                    {{ session('error') }}
                </div>

                @endif

                <form method="POST" action="/login">

                    @csrf

                    <div class="mb-4">

                        <label class="text-white text-sm">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            placeholder="Masukkan Email"
                            class="w-full mt-1 p-3 rounded-lg bg-white/80 border focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>

                    </div>

                    <div class="mb-6">

                        <label class="text-white text-sm">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            placeholder="Masukkan Password"
                            class="w-full mt-1 p-3 rounded-lg bg-white/80 border focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>

                    </div>

                    <button
                        type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg font-semibold transition">

                        Login

                    </button>

                </form>

            </div>

            <!-- Footer -->
            <div class="text-center mt-6 text-white text-sm">

                © 2026 Fakultas Ilmu Komputer - Universitas Muslim Indonesia

            </div>

        </div>

    </div>

</body>
</html>