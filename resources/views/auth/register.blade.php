@extends('layouts.app')

@section('content')
<div style="max-width:400px;margin:50px auto">
    <h2>🔐 Login Pembeli</h2>

    @if ($errors->any())
        <div style="color:red">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="/login">
        @csrf

        <div style="margin-bottom:10px">
            <input type="email" name="email" placeholder="Email"
                   required style="width:100%">
        </div>

        <div style="margin-bottom:10px">
            <input type="password" name="password" placeholder="Password"
                   required style="width:100%">
        </div>

        <button type="submit">Login</button>
    </form>

    <p style="margin-top:10px">
        Belum punya akun?
        <a href="/register">Daftar</a>
    </p>
</div>
@endsection
