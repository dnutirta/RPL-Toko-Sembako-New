<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Toko Sembako</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body style="margin:0;font-family:Arial">

<!-- NAVBAR -->
<div style="
    background:#1fa34a;
    padding:15px 30px;
    color:white;
    display:flex;
    justify-content:space-between;
    align-items:center;
">

    <!-- LOGO -->
    <div style="font-size:18px;font-weight:bold">
        🛒 Toko Sembako
    </div>

    <!-- MENU KANAN -->
<div style="display:flex;align-items:center;gap:15px">


        <!-- KERANJANG -->
        <a href="/cart"
           style="background:gold;padding:6px 12px;
                  border-radius:5px;text-decoration:none;color:black">
            Keranjang ({{ count(session('cart', [])) }})
        </a>

        <!-- 🔵 RIWAYAT PEMBAYARAN (LOGIN SAJA) -->
        @auth
            <a href="/riwayat-pembayaran"
               style="
                   background:#2563eb;
                   padding:6px 12px;
                   border-radius:5px;
                   text-decoration:none;
                   color:white">
                Riwayat Pembayaran
            </a>
        @endauth

        <!-- JIKA LOGIN -->
        @auth
            <span>👤 {{ auth()->user()->name }}</span>

            <form action="/logout" method="POST">
                @csrf
                <button type="submit"
                    style="
                        background:red;
                        color:white;
                        border:none;
                        padding:6px 12px;
                        cursor:pointer;
                        border-radius:4px">
                    Logout
                </button>
            </form>
        @endauth

        <!-- JIKA BELUM LOGIN -->
        @guest
            <a href="/login" style="color:white;text-decoration:none">Login</a>
            <a href="/register" style="color:white;text-decoration:none">Daftar</a>
        @endguest

    </div>
</div>

<!-- KONTEN -->
<div style="padding:30px">
    @yield('content')
</div>

</body>
</html>
