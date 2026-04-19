<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice</title>
    <style>
        body {
            font-family: "DejaVu Sans", Arial, sans-serif; /
            font-size: 16px;
            margin: 0;
            padding: 0;
            color: #000;
            width: 100%;
        }

        .container {
            width: 100%;
            padding: 15px 25px;
            box-sizing: border-box;
        }

        .center {
            text-align: center;
        }

        .bold {
            font-weight: bold;
        }

        hr {
            border: none;
            border-top: 1px solid #000;
            margin: 10px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 8px 0;
        }

        th, td {
            text-align: left;
            padding: 8px 5px;
        }

        th {
            border-bottom: 1px solid #000;
        }

        .right {
            text-align: right;
        }

        .total-row {
            font-weight: bold;
            font-size: 18px;
        }

        .small {
            font-size: 14px;
        }

        @media print {
            body, .container {
                margin: 0;
                padding: 0;
            }
        }
    </style>
</head>
<body>
<div class="container">

    <!-- Header -->
    <div class="center bold" style="font-size:22px; margin-bottom:10px;">
        INVOICE
    </div>

    <hr>

    <!-- Invoice Info -->
    <div class="small">
        <strong>Invoice No:</strong> {{ $invoice_no }}<br>
        <strong>Date:</strong> {{ now()->format('d-m-Y H:i') }}
    </div>

    <hr>

    <!-- Customer Info -->
    <div class="small">
        <strong>Customer:</strong> {{ $customer->user->name }}<br>
        <strong>Customer ID:</strong> {{ $customer->customer_id }}
    </div>

    <hr>

    <!-- Items Table -->
    <table>
        <thead>
        <tr>
            <th>Item</th>
            <th class="right">Amount</th>
        </tr>
        </thead>
        <tbody>
        @foreach($items as $item)
        <tr>
            <td>
                {{ $item->product->name }}<br>
                {{ $item->quantity }} x ₹{{ number_format($item->price, 2) }}
            </td>
            <td class="right">₹{{ number_format($item->total, 2) }}</td>
        </tr>
        @endforeach
        </tbody>
    </table>

    <hr>

    <!-- Totals -->
    <table>
        <tr>
            <td>Subtotal</td>
            <td class="right">₹{{ number_format($subtotal, 2) }}</td>
        </tr>
        <tr>
            <td>Discount</td>
            <td class="right">₹{{ number_format($discount, 2) }}</td>
        </tr>
        <tr>
            <td>GST</td>
            <td class="right">₹{{ number_format($gst, 2) }}</td>
        </tr>
        <tr class="total-row">
            <td>Total</td>
            <td class="right">₹{{ number_format($total, 2) }}</td>
        </tr>
    </table>

    <hr>

    <!-- Payment Info -->
    <div class="small">
        <strong>Payment Mode:</strong> {{ strtoupper($items->first()->payment_mode) }}<br>
        <strong>GST Type:</strong> {{ strtoupper($items->first()->gst) }}
    </div>

    <hr>

    <!-- Footer -->
    <div class="center bold" style="margin-top:10px; font-size:18px;">
        Thank You! Visit Again
    </div>

</div>
</body>
</html>