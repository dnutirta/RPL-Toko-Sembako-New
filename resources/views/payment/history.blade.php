@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">📜 Riwayat Pembelian</h1>

@if($orders->isEmpty())
    <p class="text-gray-500">Belum ada transaksi.</p>
@endif

@foreach ($orders as $order)
<div class="border p-4 rounded mb-4 bg-white shadow">
    <p><strong>Order ID:</strong> {{ $order->id }}</p>
    <p><strong>Total:</strong> Rp {{ number_format($order->total) }}</p>
    <p><strong>Status:</strong> {{ $order->payment_status }}</p>

    <ul class="mt-2 text-sm">
        @foreach($order->items as $item)
            <li>- {{ $item->product->name }} ({{ $item->qty }})</li>
        @endforeach
    </ul>

    <a href="{{ route('history.pdf', $order) }}"
       class="inline-block mt-2 text-blue-600 underline">
        Download PDF
    </a>
</div>
@endforeach
@endsection
