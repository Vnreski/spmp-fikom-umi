<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjaminan Mutu</title>

    <style>

        body{
            font-family: Arial, sans-serif;
        }

        table{
            width:100%;
            border-collapse: collapse;
        }

        th,td{
            border:1px solid black;
            padding:8px;
        }

        th{
            background:#dddddd;
        }

    </style>

</head>
<body>

<h2>
    Sistem Penjaminan Mutu Pendidikan
</h2>

<p>
    Fakultas Ilmu Komputer UMI
</p>

<table>

    <thead>

        <tr>
            <th>No</th>
            <th>Dosen</th>
            <th>Rata-rata</th>
            <th>Kategori</th>
        </tr>

    </thead>

    <tbody>

        @foreach($rekap as $index => $item)

        <tr>

            <td>
                {{ $index + 1 }}
            </td>

            <td>
                {{ $item->nama_dosen }}
            </td>

            <td>
                {{ number_format($item->rata_rata,2) }}
            </td>

            <td>

                @if($item->rata_rata >= 4.5)

                    Sangat Baik

                @elseif($item->rata_rata >= 3.5)

                    Baik

                @elseif($item->rata_rata >= 2.5)

                    Cukup

                @else

                    Kurang

                @endif

            </td>

        </tr>

        @endforeach

    </tbody>

</table>

</body>
</html>