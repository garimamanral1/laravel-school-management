<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $sale->invoice_no ?? 'N/A' }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h2, h3 {
            margin: 0;
            padding: 0;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 10px;
        }
        table, th, td {
            border: 1px solid #333;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        .text-right {
            text-align: right;
        }
        .header-info {
            margin-bottom: 20px;
        }
        .header-info p {
            margin: 2px 0;
        }
    </style>
</head>
<body>

    <h2>Invoice #{{ $sale->invoice_no ?? 'N/A' }}</h2>

    <div class="header-info">
        <p><strong>Customer:</strong> {{ optional($sale->customer)->name ?? 'N/A' }}</p>
        <p><strong>Email:</strong> {{ optional($sale->customer)->email ?? 'N/A' }}</p>
        <p><strong>Date:</strong> {{ optional($sale->created_at)->format('d M Y') ?? 'N/A' }}</p>
    </div>

    <hr>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Price (₹)</th>
                <th>Total (₹)</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @foreach(optional($sale->product) ?? [] as $index => $product)
                @php
                    $qty = $product->pivot->quantity ?? 0;
                    $price = $product->pivot->price ?? 0;
                    $total = $qty * $price;
                    $grandTotal += $total;
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $product->name ?? 'N/A' }}</td>
                    <td>{{ $qty }}</td>
                    <td class="text-right">{{ number_format($price, 2) }}</td>
                    <td class="text-right">{{ number_format($total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <hr>

    <h3 class="text-right">Grand Total: ₹{{ number_format($grandTotal, 2) }}</h3>

</body>
</html>