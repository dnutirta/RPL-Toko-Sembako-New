@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">📜 Riwayat Pembelian</h1>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

@forelse ($orders as $order)
    <div class="border p-4 rounded mb-4 shadow-sm">
        <p><strong>Order ID:</strong> {{ $order->id }}</p>
        <p><strong>Tanggal:</strong> {{ $order->created_at->format('d M Y') }}</p>
        <p>
            <strong>Total:</strong>
            Rp {{ number_format($order->total, 0, ',', '.') }}
        </p>
        <p>
            <strong>Status Pembayaran:</strong>
            <span class="font-semibold">
                {{ ucfirst($order->payment_status) }}
            </span>
        </p>

        <div class="mt-3 flex gap-4">
            <!-- PDF -->
            <a href="{{ route('orders.pdf', $order->id) }}"
               class="text-blue-600 underline">
                📄 Download PDF
            </a>

            <!-- DELETE (OPSIONAL) -->
            <form action="{{ route('orders.destroy', $order->id) }}"
                  method="POST"
                  onsubmit="return confirm('Yakin hapus order ini?')">
                @csrf
                @method('DELETE')

                <button class="text-red-600 underline">
                    🗑 Hapus
                </button>
            </form>
        </div>
    </div>
@empty
    <div class="bg-yellow-100 text-yellow-700 p-4 rounded">
        Belum ada riwayat pembelian.
    </div>
@endforelse
@endsection
