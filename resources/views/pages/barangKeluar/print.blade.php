<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang Keluar</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #333;
            padding-bottom: 15px;
        }

        .header h1 {
            font-size: 20px;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .header p {
            font-size: 11px;
            color: #666;
        }

        .info-section {
            margin-bottom: 20px;
        }

        .info-grid {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }

        .info-row {
            display: table-row;
        }

        .info-label {
            display: table-cell;
            width: 150px;
            padding: 5px 0;
            font-weight: bold;
        }

        .info-value {
            display: table-cell;
            padding: 5px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table thead {
            background-color: #f0f0f0;
        }

        table th {
            padding: 10px 8px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #333;
            font-size: 11px;
        }

        table td {
            padding: 8px;
            border: 1px solid #ddd;
            font-size: 11px;
        }

        table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .summary {
            margin-top: 20px;
            padding: 15px;
            background-color: #f5f5f5;
            border: 1px solid #ddd;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
            font-size: 13px;
        }

        .summary-row.total {
            font-weight: bold;
            font-size: 14px;
            border-top: 2px solid #333;
            padding-top: 10px;
            margin-top: 5px;
        }

        .footer {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }

        .signature {
            text-align: center;
            width: 200px;
        }

        .signature-line {
            margin-top: 60px;
            border-top: 1px solid #333;
            padding-top: 5px;
        }

        .note-section {
            margin-top: 20px;
            padding: 10px;
            background-color: #fffbea;
            border-left: 3px solid #f59e0b;
        }

        .note-section strong {
            display: block;
            margin-bottom: 5px;
        }
    </style>
</head>

<body>
    <!-- Header -->
    <div class="header">
        <h1>Laporan Barang Keluar</h1>
        <p>Dicetak pada: {{ date('d F Y, H:i') }} WIB</p>
    </div>

    <!-- Info Section -->
    <div class="info-section">
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label">Tanggal Masuk</div>
                <div class="info-value">: {{ \Carbon\Carbon::parse($stockIn->date)->format('d F Y') }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Merk</div>
                <div class="info-value">: {{ $stockIn->merk->name ?? '-' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Diinput Oleh</div>
                <div class="info-value">: {{ $stockIn->user->name ?? '-' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">No. Transaksi</div>
                <div class="info-value">: #{{ str_pad($stockIn->id, 6, '0', STR_PAD_LEFT) }}</div>
            </div>
        </div>
    </div>

    <!-- Table Items -->
    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 40px;">No</th>
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th class="text-center">Pcs</th>
                <th class="text-center">Cly</th>
            </tr>
        </thead>
        <tbody>
            @forelse($stockIn->items as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->product->merk->code ?? '-' }}</td>
                    <td>{{ $item->product->merk->name ?? '-' }}</td>
                    <td class="text-right">{{ number_format($item->stock_pcs, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($item->stock_cly, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Summary -->
    <div class="summary">
        <div class="summary-row total">
            <span>Total Pcs:</span>
            <span>{{ number_format($stockIn->total_pcs, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row total">
            <span>Total Cly:</span>
            <span>{{ number_format($stockIn->total_cly, 0, ',', '.') }}</span>
        </div>
    </div>

    <!-- Note Section -->
    @if ($stockIn->note)
        <div class="note-section">
            <strong>Catatan:</strong>
            <p>{{ $stockIn->note }}</p>
        </div>
    @endif

    <!-- Footer with Signature -->
    <div style="width: 100%; margin-top: 80px;">
        <div style="float: right; text-align: center;">
            <div>Diinput Oleh,</div>
            <div
                style="margin-top: 60px; border-top: 1px solid #000; width: 200px; margin-left: auto; margin-right: auto;">
                {{ $stockIn->user->name ?? '-' }}
            </div>
        </div>
    </div>


    </div>
</body>

</html>
