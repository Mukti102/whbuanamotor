<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Data Barang</title>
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
        
        .info {
            margin-bottom: 20px;
            font-size: 11px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        table thead {
            background-color: #f0f0f0;
        }
        
        table thead th {
            padding: 10px 8px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #333;
            font-size: 11px;
        }
        
        table tbody td {
            padding: 8px;
            border: 1px solid #ddd;
            font-size: 11px;
        }
        
        table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-right {
            text-align: right;
        }
        
        .footer {
            margin-top: 30px;
            font-size: 10px;
            color: #666;
            text-align: center;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        
        .no-column {
            width: 40px;
            text-align: center;
        }
        
        .stock-column {
            width: 80px;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Data Barang</h1>
        <p>Dicetak pada: {{ date('d F Y H:i:s') }}</p>
    </div>
    
    <div class="info">
        <p><strong>Total Data:</strong> {{ $products->count() }} barang</p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th class="no-column">No</th>
                <th>Code</th>
                <th>Nama Merk</th>
                <th>Category</th>
                <th class="stock-column">Stok (PCS)</th>
                <th class="stock-column">Stok (CLY)</th>
                <th>Supplier</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $index => $product)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $product->merk->code ?? '-' }}</td>
                <td>{{ $product->merk->name ?? '-' }}</td>
                <td>{{ $product->merk->category ?? '-' }}</td>
                <td class="text-right">{{ number_format($product->stock_pcs ?? 0, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($product->stock_cly ?? 0, 0, ',', '.') }}</td>
                <td>{{ $product->supplier ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Tidak ada data barang</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="footer">
        <p>Dokumen ini dicetak secara otomatis oleh sistem</p>
    </div>
</body>
</html>