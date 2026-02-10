<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 8px; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>

<h2>INVOICE PEMBAYARAN</h2>

<p>
    <strong>Order ID:</strong> {{ $order->id }} <br>
    <strong>Nama:</strong> {{ $order->user->name }} <br>
    <strong>Tanggal:</strong> {{ $order->created_at->format('d M Y') }} <br>
    <strong>Status:</strong> {{ strtoupper($order->payment_status) }}
</p>

<table>
    <thead>
        <tr>
            <th>Produk</th>
            <th>Qty</th>
            <th>Harga</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($order->items as $item)
        <tr>
            <td>{{ $item->product->nama_produk }}</td>
            <td>{{ $item->qty }}</td>
            <td>Rp {{ number_format($item->harga) }}</td>
            <td>Rp {{ number_format($item->subtotal) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<h3>Total: Rp {{ number_format($order->total) }}</h3>

<p style="text-align:center;margin-top:40px;">
    Terima kasih telah berbelanja 🙏
</p>

</body>
</html>
