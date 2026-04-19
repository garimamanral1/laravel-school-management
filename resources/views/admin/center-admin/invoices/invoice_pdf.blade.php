<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice</title>
    <style>
        body {
            font-family: "DejaVu Sans", monospace;
            font-size: 9px;
            margin: 0;
            padding: 0;
            color: #000;
            background: #fff;
            
        }

        .container {
            width: 100%; /* narrow receipt width */
            margin: 0 auto;
            padding: 0 2px;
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
            border-top: 1px dashed #000;
            margin: 2px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
        }

        th, td {
            text-align: left;
            padding: 1px 0;
            line-height: 1.2em;
        }

        th {
            border-bottom: 1px dashed #000;
        }

        .right {
            text-align: right;
        }

        .total {
            font-size: 11px;
            font-weight: bold;
        }

        .small {
            font-size: 8px;
        }

        @media print {
            body {
                width: 58mm;
                margin: 0;
                padding: 0;
            }
            .container {
                padding: 0 1px;
            }
        }
    </style>
</head>
<body>
<div class="container">

    <!-- Header -->
    <div class="center bold" style="margin-bottom:2px;">
        INVOICE
    </div>

    <hr>

    <!-- Invoice Info -->
    <div class="small">
        Invoice: <strong>{{ $invoice_no }}</strong><br>
        Date: {{ now()->format('d-m-Y H:i') }}
    </div>

    <hr>

    <!-- Customer Info -->
    <div class="small">
        Customer: <strong>{{ $customer->user->name }}</strong><br>
        Customer ID: <strong>{{ $customer->customer_id }}</strong>
    </div>

    <hr>

    <!-- Items Table -->
    <table>
        <thead>
        <tr>
            <th>Item</th>
            <th class="right">Amt</th>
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
        <tr class="total">
            <td>Total</td>
            <td class="right">₹{{ number_format($total, 2) }}</td>
        </tr>
    </table>

    <hr>

    <!-- Payment Info -->
    <div class="small">
        Payment Mode: {{ strtoupper($items->first()->payment_mode) }}<br>
        GST Type: {{ strtoupper($items->first()->gst) }}
    </div>

    <hr>

    <!-- Footer -->
    <div class="center bold small" style="margin-top:2px;">
        Thank You! Visit Again
    </div>

</div>
</body>
</html>