<x-app-layout>

<div class="max-w-7xl mx-auto py-8 px-6">

    <div class="flex justify-between items-center mb-6">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Laporan Penilaian Mahasiswa
            </h1>

            <p class="text-gray-500">
                Data hasil penilaian mahasiswa terhadap dosen
            </p>
        </div>

    </div>

    <form method="GET"
          action="/admin/laporan"
          class="mb-6">

        <div class="flex gap-3">

            <select
                name="dosen_id"
                class="border rounded px-4 py-2">

                <option value="">
                    Semua Dosen
                </option>

                @foreach($dosens as $dosen)

                <option
                    value="{{ $dosen->id }}"
                    {{ request('dosen_id') == $dosen->id ? 'selected' : '' }}>

                    {{ $dosen->nama_dosen }}

                </option>

                @endforeach

            </select>

            <button
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">

                Filter

            </button>

            <a href="/admin/laporan"
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">

                Reset

            </a>

        </div>

    </form>

    <form action="/admin/penilaian/reset"
        method="POST"
        class="inline">

        @csrf
        @method('DELETE')

        <button
            onclick="return confirm('Yakin hapus semua hasil kuesioner?')"
            class="bg-red-600 text-white px-4 py-2 rounded">

            Reset Semua Penilaian

        </button>

    </form>

    <div class="bg-white rounded-xl shadow-lg overflow-hidden">

        <table class="w-full">

            <thead class="bg-blue-600 text-white">

                <tr>
                    <th class="p-4">Mahasiswa</th>
                    <th class="p-4">Dosen</th>
                    <th class="p-4">Pertanyaan</th>
                    <th class="p-4">Nilai</th>
                </tr>

            </thead>

            <tbody>

                @forelse($penilaians as $item)

                <tr class="border-b hover:bg-gray-50">

                    <td class="p-4">
                        {{ $item->user->name }}
                    </td>

                    <td class="p-4">
                        {{ $item->dosen->nama_dosen }}
                    </td>

                    <td class="p-4">
                        {{ $item->pertanyaan->pertanyaan }}
                    </td>

                    <td class="p-4 text-center font-semibold">
                        {{ $item->nilai }}
                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="4"
                        class="text-center p-6 text-gray-500">

                        Belum ada data penilaian

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

</x-app-layout>