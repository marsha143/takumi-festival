<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Data Peserta</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table,
        th,
        td {
            border: 1px solid #000;
        }

        th,
        td {
            padding: 6px;
            text-align: left;
            font-size: 10px;
        }

        th {
            background: #eeeeee;
        }
    </style>
</head>

<body>

    <h2>Data Peserta Takumi Festival</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No Kompetisi</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Institusi</th>
                <th>Kompetisi</th>
                <th>Status Bayar</th>
                <th>Status Verifikasi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($registrations as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->competition_number }}</td>
                    <td>{{ $item->participant->full_name ?? '-' }}</td>
                    <td>{{ $item->participant->nim ?? '-' }}</td>
                    <td>{{ $item->participant->institution ?? '-' }}</td>
                    <td>{{ $item->competition->name ?? '-' }}</td>
                    <td>{{ $item->payment->status ?? '-' }}</td>
                    <td>{{ $item->verification_status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>

