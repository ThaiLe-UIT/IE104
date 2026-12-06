@extends('layouts.dashboard')
@section('title', 'Hồ sơ công ty')

@section('panel')
    <form class="fm-panel" action="{{ route('recruiter.company.update') }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('put')
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h1 class="fm-page-title mb-0">Hồ sơ công ty</h1>
            <span class="badge {{ $company->status->badgeClass() }} fs-6">{{ $company->status->getLabel() }}</span>
        </div>

        <div class="d-flex align-items-center gap-3 mb-4">
            <img id="logoPreview" src="{{ $company->logo_url }}" alt="Logo" class="fm-logo">
            <div>
                <label for="logo" class="form-label mb-1">Logo công ty</label>
                <input type="file" id="logo" name="logo" class="form-control form-control-sm" accept="image/*" data-preview="#logoPreview">
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-8">
                <label for="name" class="form-label">Tên công ty <span class="text-danger">*</span></label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $company->name) }}" required>
            </div>
            <div class="col-md-4">
                <label for="size" class="form-label">Quy mô</label>
                <select id="size" name="size" class="form-select">
                    <option value="">-- Chọn --</option>
                    @foreach (\App\Models\Company::SIZES as $size)
                        <option @selected(old('size', $company->size) === $size)>{{ $size }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label for="category" class="form-label">Lĩnh vực</label>
                <select id="category" name="category_id" class="form-select">
                    <option value="">-- Chọn --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $company->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label for="website" class="form-label">Website</label>
                <input type="url" id="website" name="website" class="form-control" value="{{ old('website', $company->website) }}" placeholder="https://">
            </div>
            <div class="col-md-6">
                <label for="phone" class="form-label">Điện thoại</label>
                <input type="tel" id="phone" name="phone" class="form-control" value="{{ old('phone', $company->phone) }}">
            </div>
            <div class="col-md-6">
                <label for="email" class="form-label">Email liên hệ</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $company->email) }}">
            </div>
            <div class="col-12">
                <label for="address" class="form-label">Địa chỉ</label>
                <input type="text" id="address" name="address" class="form-control" value="{{ old('address', $company->address) }}">
            </div>
            <div class="col-12">
                <label for="description" class="form-label">Giới thiệu công ty</label>
                <textarea id="description" name="description" class="form-control" rows="5">{{ old('description', $company->description) }}</textarea>
            </div>
        </div>
        <button type="submit" class="btn btn-success mt-4">Lưu thay đổi</button>
    </form>

    @include('partials.password-form')
@endsection
