<!DOCTYPE html>
<html>
<head>
    <title>Invoice</title>
    <style>
        body { font-family: Arial }
        table { width:100%; border-collapse: collapse }
        th, td { border:1px solid #000; padding:8px }
    </style>
</head>
<body>

<h2>Invoice Pembayaran</h2>
<p><strong>Order ID:</strong> {{ $order->id }}</p>
<p><strong>Tanggal:</strong> {{ $order->created_at->format('d-m-Y') }}</p>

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
            <td>Rp {{ number_format($item->harga_satuan) }}</td>
            <td>Rp {{ number_format($item->subtotal) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<h3>Total: Rp {{ number_format($order->total) }}</h3>

</body>
</html>
