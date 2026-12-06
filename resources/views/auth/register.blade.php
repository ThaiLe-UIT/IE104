@extends('layouts.auth')
@section('title', 'Đăng ký')

@section('content')
    <form action="{{ route('register') }}" method="post">
        @csrf
        <h1>Tạo tài khoản</h1>
        @include('auth._alerts')

        <div class="role-switch">
            <input type="radio" name="role" value="candidate" id="roleCandidate" @checked(old('role', 'candidate') === 'candidate')>
            <label for="roleCandidate"><i class="fa-solid fa-user"></i> Ứng viên</label>
            <input type="radio" name="role" value="recruiter" id="roleRecruiter" @checked(old('role') === 'recruiter')>
            <label for="roleRecruiter"><i class="fa-solid fa-building"></i> Nhà tuyển dụng</label>
        </div>

        <div class="form">
            <input type="text" placeholder="Họ và tên" name="name" value="{{ old('name') }}" autocomplete="name" required>
            <i class="fa-solid fa-user"></i>
        </div>

        <div class="form" id="companyField">
            <input type="text" placeholder="Tên công ty" name="company_name" value="{{ old('company_name') }}" autocomplete="organization">
            <i class="fa-solid fa-building"></i>
        </div>

        <div class="form">
            <input type="email" placeholder="Email" name="email" value="{{ old('email') }}" autocomplete="email" required>
            <i class="fa-solid fa-envelope"></i>
        </div>

        <div class="form">
            <input type="password" placeholder="Mật khẩu (tối thiểu 8 ký tự)" name="password" autocomplete="new-password" minlength="8" required>
            <i class="fa-solid fa-eye password-toggle"></i>
        </div>

        <div class="form">
            <input type="password" placeholder="Nhập lại mật khẩu" name="password_confirmation" autocomplete="new-password" required>
            <i class="fa-solid fa-eye password-toggle"></i>
        </div>

        <button type="submit">Tạo tài khoản</button>

        <div class="register">
            <p>Đã có tài khoản?</p>
            <a href="{{ route('login') }}">Đăng nhập</a>
        </div>
    </form>
@endsection
