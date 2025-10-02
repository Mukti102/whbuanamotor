<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Barang Keluar</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #333;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0;
            font-size: 11px;
        }
        .info {
            margin-bottom: 20px;
        }
        .info p {
            margin: 3px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table th {
            background-color: #f0f0f0;
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
            font-weight: bold;
        }
        table td {
            border: 1px solid #333;
            padding: 8px;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 40px;
            font-size: 11px;
        }
        .signature {
            margin-top: 50px;
            text-align: right;
        }
        .signature-line {
            display: inline-block;
            margin-top: 60px;
            border-top: 1px solid #333;
            padding-top: 5px;
            min-width: 200px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Barang Keluar</h2>
        <p>Periode: {{ request('start_date') && request('end_date') 
            ? \Carbon\Carbon::parse(request('start_date'))->translatedFormat('d F Y') . ' - ' . \Carbon\Carbon::parse(request('end_date'))->translatedFormat('d F Y') 
            : 'Semua Data' }}</p>
    </div>

    <div class="info">
        <p><strong>Tanggal Cetak:</strong> {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }} WIB</p>
        <p><strong>Dicetak Oleh:</strong> {{ Auth::user()->name ?? '-' }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="25%">Nama Barang</th>
                <th width="10%">Jumlah</th>
                <th width="15%">Tanggal Keluar</th>
                <th width="20%">Tujuan</th>
                <th width="25%">Nama Staff/Admin</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($stockOuts as $index => $stockOut)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $stockOut->product->name }}</td>
                    <td class="text-center">{{ $stockOut->quantity ?? '-' }}</td>
                    <td>{{ $stockOut->date ? \Carbon\Carbon::parse($stockOut->date)->translatedFormat('d F Y') : '-' }}</td>
                    <td>{{ $stockOut->destination ?? '-' }}</td>
                    <td>{{ $stockOut->user->name ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
        @if($stockOuts->count() > 0)
        <tfoot>
            <tr>
                <th colspan="2" class="text-center">Total</th>
                <th class="text-center">{{ $stockOuts->sum('quantity') }}</th>
                <th colspan="3"></th>
            </tr>
        </tfoot>
        @endif
    </table>

    <div class="signature">
        <p>Mengetahui,</p>
        <div class="signature-line">
            <strong>{{ Auth::user()->name ?? 'Admin' }}</strong>
        </div>
    </div>

    <div class="footer">
        <p style="text-align: center; color: #666;">
            --- Dokumen ini dicetak secara otomatis ---
        </p>
    </div>
</body>
</html>