<h2>Invoice Pembelian</h2>
<p>Nama: {{ $order->buyer->name }}</p>
<p>Total: Rp {{ number_format($order->total) }}</p>

<hr>

@foreach ($order->items as $item)
<p>
    {{ $item->product->nama_produk }} 
    x {{ $item->qty }} 
    = Rp {{ number_format($item->subtotal) }}
</p>
@endforeach
