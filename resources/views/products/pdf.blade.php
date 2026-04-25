<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #3B82F6;
            padding-bottom: 15px;
        }

        .header h1 {
            margin: 0;
            color: #1E40AF;
            font-size: 24px;
        }

        .header p {
            margin: 5px 0;
            color: #666;
            font-size: 12px;
        }

        .metadata {
            margin-bottom: 20px;
            font-size: 11px;
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        thead {
            background-color: #3B82F6;
            color: white;
        }

        th {
            padding: 12px;
            text-align: left;
            font-weight: 600;
            border: 1px solid #3B82F6;
            font-size: 11px;
            text-transform: uppercase;
        }

        td {
            padding: 10px 12px;
            border: 1px solid #ddd;
            font-size: 11px;
        }

        tbody tr:nth-child(even) {
            background-color: #f9fafb;
        }

        .price {
            text-align: right;
            font-weight: 600;
        }

        .stock {
            text-align: center;
            font-weight: 600;
        }

        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 10px;
            color: #666;
        }

        .summary {
            margin-top: 20px;
            padding: 15px;
            background-color: #f0f9ff;
            border: 1px solid #3B82F6;
            border-radius: 4px;
        }

        .summary p {
            margin: 5px 0;
            font-size: 11px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>{{ $title }}</h1>
        <p>Laporan Data Produk Elektronik</p>
        <p>Dicetak pada: {{ $generated_at }}</p>
    </div>

    @if (count($products) > 0)
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Produk</th>
                    <th>Deskripsi</th>
                    <th class="price">Harga</th>
                    <th class="stock">Stok</th>
                    <th>Dibuat Pada</th>
                    <th>Diperbarui Pada</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>#{{ $product->id }}</td>
                        <td><strong>{{ $product->product_name }}</strong></td>
                        <td>{{ Str::limit($product->description, 40) }}</td>
                        <td class="price">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="stock">{{ $product->stock }} unit</td>
                        <td>{{ $product->created_at->format('d/m/Y') }}</td>
                        <td>{{ $product->updated_at->format('d/m/Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="summary">
            <p><strong>Ringkasan:</strong></p>
            <p>Total Produk: <strong>{{ count($products) }}</strong> item</p>
            <p>Total Stok: <strong>{{ $products->sum('stock') }}</strong> unit</p>
        </div>
    @else
        <p style="text-align: center; color: #999; padding: 40px;">Tidak ada data produk untuk ditampilkan.</p>
    @endif

    <div class="footer">
        <p>Laporan ini dihasilkan secara otomatis dari Sistem Inventori Elektronik</p>
        <p>© 2026 - Toko Elektronik Online</p>
    </div>
</body>

</html>
