<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice</title>
    <style>
        body {
            font-family: monospace;
            font-size: 12px;
            width: 280px;
            margin: auto;
            color: #000;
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
            margin: 6px 0;
        }

        table {
            width: 100%;
            font-size: 12px;
        }

        th, td {
            text-align: left;
            padding: 2px 0;
        }

        .right {
            text-align: right;
        }

        .total {
            font-size: 14px;
            font-weight: bold;
        }
    </style>
</head>

<body>



<hr>

<div>
    <span class="bold">Invoice:</span> {{ $invoice_no }}<br>
    <span class="bold">Date:</span> {{ now()->format('d-m-Y H:i') }}
</div>

<hr>

<div>
    <span class="bold">Customer Name:</span>
    {{ $customer->user->name }}<br>
    Customer ID: {{ $customer->customer_id }}
</div>

<hr>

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
                {{ $item->quantity }} x {{ number_format($item->price, 2) }}
            </td>
            <td class="right">
                {{ number_format($item->total, 2) }}
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<hr>

<table>
    <tr>
        <td>Subtotal</td>
        <td class="right">{{ number_format($subtotal, 2) }}</td>
    </tr>
    <tr>
        <td>Discount</td>
        <td class="right">{{ number_format($discount, 2) }}</td>
    </tr>
    <tr>
        <td>GST</td>
        <td class="right">{{ number_format($gst, 2) }}</td>
    </tr>
</table>

<hr>

<table>
    <tr class="total">
        <td>Total</td>
        <td class="right">{{ number_format($total, 2) }}</td>
    </tr>
</table>

<hr>

<div>
    Payment: {{ strtoupper($items->first()->payment_mode) }}<br>
    GST: {{ strtoupper($items->first()->gst) }}
</div>

<hr>

<div class="center">
    Thank You! <br>
    Visit Again
</div>

</body>
</html>

customer can see