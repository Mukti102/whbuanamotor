<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Barang Keluar</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #000;
        }
        h2 {
            text-align: center;
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table, th, td {
            border: 1px solid #000;
        }
        th {
            background-color: #f2f2f2;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 11px;
        }
    </style>
</head>
<body>
    <h2>Laporan Data Barang Keluar</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Tujuan/Costumer</th>
                <th>Jumlah Pcs</th>
                <th>Jumlah Cly</th>
                <th>Nama Staff/Admin</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($stockOuts as $index => $stockIn)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($stockIn->date)->translatedFormat('d F Y') ?? '-' }}</td>
                    <td>{{ $stockIn->costumer_name ?? '-' }}</td>
                    <td>{{ $stockIn->total_pcs ?? '-' }}</td>
                    <td>{{ $stockIn->total_cly ?? '-' }}</td>
                    <td>{{ $stockIn->user->name ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }}
    </div>
</body>
</html>
