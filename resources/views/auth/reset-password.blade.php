@extends('layouts.auth')
@section('title', 'Đặt lại mật khẩu')

@section('content')
    <form action="{{ route('password.update') }}" method="post">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <h1>Đặt lại mật khẩu</h1>
        @include('auth._alerts')

        <div class="form">
            <input type="email" placeholder="Email" name="email" value="{{ old('email', $email) }}" autocomplete="email" required>
            <i class="fa-solid fa-envelope"></i>
        </div>

        <div class="form">
            <input type="password" placeholder="Mật khẩu mới" name="password" autocomplete="new-password" minlength="8" required>
            <i class="fa-solid fa-eye password-toggle"></i>
        </div>

        <div class="form">
            <input type="password" placeholder="Nhập lại mật khẩu mới" name="password_confirmation" autocomplete="new-password" required>
            <i class="fa-solid fa-eye password-toggle"></i>
        </div>

        <button type="submit">Đặt lại mật khẩu</button>
    </form>
@endsection
