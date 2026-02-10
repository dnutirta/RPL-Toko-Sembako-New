<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Toko Sembako</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<!-- NAVBAR -->
<div class="bg-green-600 px-8 py-4 flex justify-between items-center text-white">

    <div class="font-bold text-lg">
        🛒 Toko Sembako
    </div>

    <div class="flex items-center gap-4">

        <!-- RIWAYAT -->
       @auth
    <!-- RIWAYAT PEMBAYARAN -->
    <a href="{{ route('payment.history') }}"
       style="
            background:white;
            color:#1fa34a;
            padding:6px 12px;
            border-radius:5px;
            text-decoration:none;
            font-weight:bold
       ">
        📑 Riwayat
    </a>

@endauth


        <!-- KERANJANG -->
        <a href="/cart"
           class="bg-yellow-400 text-black px-3 py-1 rounded">
            Keranjang ({{ count(session('cart', [])) }})
        </a>

        @auth
            <span>{{ auth()->user()->name }}</span>

            <form action="/logout" method="POST">
                @csrf
                <button class="bg-red-600 px-3 py-1 rounded">
                    Logout
                </button>
            </form>
        @endauth

        @guest
            <a href="/login">Login</a>
            <a href="/register">Daftar</a>
        @endguest
    </div>
</div>

<!-- CONTENT -->
<div class="p-8">
    @yield('content')
</div>

</body>
</html>
