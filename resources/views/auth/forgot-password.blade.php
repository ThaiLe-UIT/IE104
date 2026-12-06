@extends('layouts.auth')
@section('title', 'Quên mật khẩu')
@section('box_class', 'recover')

@section('content')
    <form action="{{ route('password.email') }}" method="post">
        @csrf
        <h1>Quên mật khẩu</h1>
        @include('auth._alerts')

        <p>Nhập email của bạn, chúng tôi sẽ gửi link để đặt lại mật khẩu.</p>

        <div class="email">
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Email của bạn" autocomplete="email" required>
            <i class="fa-solid fa-envelope"></i>
        </div>

        <button type="submit">Gửi link đặt lại</button>

        <div class="register">
            <p>Đã nhớ mật khẩu?</p>
            <a href="{{ route('login') }}">Đăng nhập</a>
        </div>
    </form>
@endsection
