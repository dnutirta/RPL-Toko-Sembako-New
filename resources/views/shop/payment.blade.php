<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pembayaran - Toko Sembako</title>

    <script 
        src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('services.midtrans.client_key') }}">
    </script>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="bg-white w-full max-w-md rounded-lg shadow p-6">

    <h1 class="text-2xl font-bold text-center mb-4">💳 Pembayaran</h1>

    <div class="border rounded p-4 mb-4">
        <p class="text-gray-600">Total Pembayaran</p>
        <p class="text-3xl font-bold text-green-600">
            Rp {{ number_format($order->total) }}
        </p>
    </div>

    <div class="border rounded p-4 mb-4">
        <p class="font-semibold mb-2">Detail Pesanan</p>

        @foreach ($order->items as $item)
            <div class="flex justify-between text-sm mb-1">
                <span>
                    {{ $item->product->nama_produk }}
                    <span class="text-gray-500">(x{{ $item->qty }})</span>
                </span>
                <span class="text-gray-600">
                    Stok: {{ $item->product->stok }}
                </span>
            </div>
        @endforeach
    </div>

    @if (empty($snapToken))
        <div class="bg-red-100 text-red-700 p-3 rounded text-sm mb-3">
            ❌ Snap Token tidak tersedia. Silakan ulangi checkout.
        </div>

        <a href="/" class="block text-center bg-gray-400 text-white py-3 rounded font-semibold">
            Kembali ke Toko
        </a>
    @else
        <button id="pay-button"
            class="w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded font-semibold">
            Bayar Sekarang
        </button>
    @endif

    <a href="/" class="block text-center mt-4 text-gray-500 hover:underline">
        ← Kembali ke Toko
    </a>
</div>

@if (!empty($snapToken))
<script>
document.getElementById('pay-button').onclick = function () {
    snap.pay('{{ $snapToken }}', {
        onSuccess: function () {
            window.location.href = "/";
        },
        onPending: function () {
            alert('Menunggu pembayaran');
        },
        onError: function () {
            alert('Pembayaran gagal');
        },
        onClose: function () {
            alert('Popup ditutup tanpa pembayaran');
        }
    });
};
</script>
@endif

</body>
</html>
