@extends('layouts.dashboard')
@section('title', 'Hồ sơ cá nhân')

@section('panel')
    <form class="fm-panel" action="{{ route('candidate.profile.update') }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('put')
        <h1 class="fm-page-title">Hồ sơ cá nhân</h1>

        <div class="d-flex align-items-center gap-3 mb-4">
            <img id="avatarPreview" src="{{ $user->avatar_url }}" alt="Ảnh đại diện" class="rounded-circle" width="96" height="96" style="object-fit: cover">
            <div>
                <label for="avatar" class="form-label mb-1">Ảnh đại diện</label>
                <input type="file" id="avatar" name="avatar" class="form-control form-control-sm" accept="image/*" data-preview="#avatarPreview">
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label for="name" class="form-label">Họ và tên</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            </div>
            <div class="col-md-6">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" class="form-control" value="{{ $user->email }}" disabled>
            </div>
            <div class="col-md-6">
                <label for="phone" class="form-label">Số điện thoại</label>
                <input type="tel" id="phone" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
            </div>
            <div class="col-md-6">
                <label for="birthday" class="form-label">Ngày sinh</label>
                <input type="date" id="birthday" name="birthday" class="form-control" value="{{ old('birthday', $user->birthday?->format('Y-m-d')) }}">
            </div>
            <div class="col-12">
                <label for="address" class="form-label">Địa chỉ</label>
                <input type="text" id="address" name="address" class="form-control" value="{{ old('address', $user->address) }}">
            </div>
        </div>
        <button type="submit" class="btn btn-success mt-4">Lưu thay đổi</button>
    </form>

    @include('partials.password-form')
@endsection
