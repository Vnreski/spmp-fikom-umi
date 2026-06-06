<x-app-layout>

<div class="max-w-7xl mx-auto py-8 px-6">

    <div class="flex justify-between items-center mb-6">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Data Pertanyaan Kuesioner
            </h1>

            <p class="text-gray-500">
                Kelola pertanyaan penilaian dosen
            </p>
        </div>

        <a href="/admin/pertanyaan/create"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow">
            Tambah Pertanyaan
        </a>

    </div>

    @if(session('success'))

    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
        {{ session('success') }}
    </div>

    @endif

    <div class="bg-white rounded-xl shadow-lg overflow-hidden">

        <table class="w-full">

            <thead>
                <tr class="bg-blue-600 text-white">

                    <th class="p-4 text-center">
                        No
                    </th>

                    <th class="p-4 text-left">
                        Pertanyaan
                    </th>

                    <th class="p-4 text-center">
                        Aksi
                    </th>

                </tr>
            </thead>

            <tbody>

                @forelse($pertanyaans as $item)

                <tr class="border-b hover:bg-gray-50">

                    <td class="p-4 text-center">
                        {{ $loop->iteration }}
                    </td>

                    <td class="p-4">
                        {{ $item->pertanyaan }}
                    </td>

                    <td class="p-4 text-center">

                        <a href="/admin/pertanyaan/{{ $item->id }}/edit"
                           class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded">
                            Edit
                        </a>

                        <form action="/admin/pertanyaan/{{ $item->id }}"
                              method="POST"
                              class="inline">

                            @csrf
                            @method('DELETE')

                            <button
                                onclick="return confirm('Hapus data?')"
                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded">

                                Hapus

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="3"
                        class="text-center p-6 text-gray-500">

                        Belum ada data pertanyaan

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

</x-app-layout>