@extends('layouts.auth')
@section('title', 'Đăng nhập')

@section('content')
    <form action="{{ route('login') }}" method="post">
        @csrf
        <h1>Đăng nhập</h1>
        @include('auth._alerts')

        <div class="form">
            <input type="email" placeholder="Email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
            <i class="fa-solid fa-envelope"></i>
        </div>

        <div class="form">
            <input type="password" placeholder="Mật khẩu" name="password" autocomplete="current-password" required>
            <i class="fa-solid fa-eye password-toggle"></i>
        </div>

        <div class="message">
            <label>
                <input type="checkbox" name="remember" value="1">
                Ghi nhớ đăng nhập
            </label>
            <a href="{{ route('password.request') }}">Quên mật khẩu?</a>
        </div>

        <button type="submit">Đăng nhập</button>

        <div class="register">
            <p>Chưa có tài khoản?</p>
            <a href="{{ route('register') }}">Đăng ký</a>
        </div>
    </form>
@endsection
