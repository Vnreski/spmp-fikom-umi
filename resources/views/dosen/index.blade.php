<x-app-layout>

<div class="max-w-7xl mx-auto py-8 px-6">

    <!-- Header -->
    <div class="flex justify-between items-center mb-8">

        <div>

            <h1 class="text-3xl font-bold text-gray-800">
                Data Dosen
            </h1>

            <p class="text-gray-500 mt-1">
                Kelola data dosen Fakultas Ilmu Komputer UMI
            </p>

        </div>

        <a href="{{ route('dosen.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg shadow-lg transition">

            + Tambah Dosen

        </a>

    </div>

    <!-- Notifikasi -->
    @if(session('success'))

        <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded">

            {{ session('success') }}

        </div>

    @endif

    <!-- Card Table -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">

        <div class="bg-blue-700 px-6 py-4">

            <h2 class="text-white text-lg font-semibold">
                Daftar Dosen
            </h2>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead>

                    <tr class="bg-gray-100">

                        <th class="p-4 text-center font-semibold">
                            No
                        </th>

                        <th class="p-4 text-left font-semibold">
                            Nama Dosen
                        </th>

                        <th class="p-4 text-center font-semibold">
                            NIDN
                        </th>

                        <th class="p-4 text-center font-semibold">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($dosens as $dosen)

                    <tr class="border-b hover:bg-gray-50">

                        <td class="p-4 text-center">
                            {{ $loop->iteration }}
                        </td>

                        <td class="p-4 font-medium">
                            {{ $dosen->nama_dosen }}
                        </td>

                        <td class="p-4 text-center">
                            {{ $dosen->nidn }}
                        </td>

                        <td class="p-4 text-center">

                            <div class="flex justify-center gap-2">

                                <a href="{{ route('dosen.edit',$dosen->id) }}"
                                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">

                                    Edit

                                </a>

                                <form
                                    action="{{ route('dosen.destroy',$dosen->id) }}"
                                    method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        onclick="return confirm('Yakin ingin menghapus data dosen ini?')"
                                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">

                                        Hapus

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="4"
                            class="text-center py-8 text-gray-500">

                            Belum ada data dosen

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

</x-app-layout>