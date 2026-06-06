<x-app-layout>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="max-w-7xl mx-auto py-8 px-6">

    <div class="bg-white rounded-xl shadow-lg p-6">

        <div class="flex justify-between items-center mb-6">

            <div>

                <h1 class="text-3xl font-bold text-gray-800">
                    Rekap Penilaian Dosen
                </h1>

                <p class="text-gray-500">
                    Rata-rata hasil evaluasi dosen oleh mahasiswa
                </p>

            </div>

            <a href="/admin/laporan/pdf"
               class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">

                Export PDF

            </a>

        </div>

        <div class="bg-gray-50 rounded-xl p-6 shadow mb-8">

            <h2 class="text-xl font-bold mb-4">
                Grafik Rata-rata Penilaian Dosen
            </h2>

            <canvas id="grafikDosen"></canvas>

        </div>

        <div class="overflow-hidden rounded-xl shadow">

            <table class="w-full">

                <thead>

                    <tr class="bg-blue-600 text-white">

                        <th class="p-4">No</th>
                        <th class="p-4">Nama Dosen</th>
                        <th class="p-4">Rata-rata Nilai</th>
                        <th class="p-4">Kategori Mutu</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($rekap as $index => $item)

                    <tr class="border-b hover:bg-gray-50">

                        <td class="p-4">
                            {{ $index + 1 }}
                        </td>

                        <td class="p-4">
                            {{ $item->nama_dosen }}
                        </td>

                        <td class="p-4 text-center font-semibold">
                            {{ number_format($item->rata_rata,2) }}
                        </td>

                        <td class="p-4 text-center">

                            @if($item->rata_rata >= 4.5)

                                <span class="bg-green-500 text-white px-3 py-1 rounded">
                                    Sangat Baik
                                </span>

                            @elseif($item->rata_rata >= 3.5)

                                <span class="bg-blue-500 text-white px-3 py-1 rounded">
                                    Baik
                                </span>

                            @elseif($item->rata_rata >= 2.5)

                                <span class="bg-yellow-500 text-white px-3 py-1 rounded">
                                    Cukup
                                </span>

                            @else

                                <span class="bg-red-500 text-white px-3 py-1 rounded">
                                    Kurang
                                </span>

                            @endif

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

</div>

<script>

const ctx = document.getElementById('grafikDosen');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: @json($labels),
        datasets: [{
            label: 'Rata-rata Penilaian',
            data: @json($nilai),
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                max: 5
            }
        }
    }
});

</script>

</x-app-layout>