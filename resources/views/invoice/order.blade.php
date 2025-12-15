<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice Order #{{ $order->id }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            color: #16a34a;
        }
        .info, .items {
            width: 100%;
            margin-bottom: 20px;
        }
        .info td {
            padding: 4px;
        }
        .items th, .items td {
            border: 1px solid #ccc;
            padding: 8px;
        }
        .items th {
            background-color: #f0fdf4;
        }
        .total {
            text-align: right;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>INVOICE</h1>
    <p>Order ID: #{{ $order->id }}</p>
    <p>Tanggal: {{ $order->created_at->format('d M Y') }}</p>
</div>

<table class="info">
    <tr>
        <td width="50%">
            <strong>Penjual</strong><br>
            {{ $order->product->seller->name }}<br>
            {{ $order->product->seller->email }}
        </td>
        <td width="50%">
            <strong>Pembeli</strong><br>
            {{ $order->shipping_name }}<br>
            {{ $order->shipping_phone }}<br>
            {{ $order->shipping_address }},
            {{ $order->shipping_city }}
        </td>
    </tr>
</table>

<table class="items" width="100%" cellspacing="0">
    <thead>
        <tr>
            <th>Produk</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>{{ $order->product->name }}</td>
            <td>Rp {{ number_format($order->product->price, 0, ',', '.') }}</td>
            <td>{{ $order->qty }}</td>
            <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
        </tr>
    </tbody>
</table>

<p class="total">
    Total Pembayaran: Rp {{ number_format($order->total_price, 0, ',', '.') }}
</p>

<p>
    Metode Pembayaran: <strong>{{ strtoupper($order->payment_method) }}</strong><br>
    Status Pesanan: <strong>{{ strtoupper($order->status) }}</strong>
</p>

<hr>

<p style="text-align:center;">
    Terima kasih telah berbelanja.
</p>

</body>
</html>
