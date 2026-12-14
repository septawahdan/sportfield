<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Lapangan Olahraga</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        h2, p {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #dce9df;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
        }
    </style>
</head>
<body>

    <h2>LAPORAN DATA LAPANGAN OLAHRAGA</h2>
    <p>SPORTFIELD - SISTEM INFORMASI LAPANGAN OLAHRAGA</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Lapangan</th>
                <th>Nama Lapangan</th>
                <th>Jenis</th>
                <th>Lokasi</th>
                <th>Kondisi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($sportFields as $field)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $field->id }}</td>
                    <td>{{ $field->nama_lapangan }}</td>
                    <td>{{ $field->jenis }}</td>
                    <td>{{ $field->lokasi }}</td>
                    <td>{{ $field->kondisi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center">
                        Belum ada data lapangan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ date('d-m-Y') }}</p>
    </div>

</body>
</html>