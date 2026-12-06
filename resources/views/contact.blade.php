@extends('layouts.app')
@section('title', 'Liên hệ')

@section('content')
    <h1 class="fm-page-title"><i class="fa-solid fa-envelope"></i> Liên hệ với ForestMap</h1>

    <div class="row g-4">
        <div class="col-lg-7">
            <form class="fm-panel" action="{{ route('contact') }}" method="post">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Họ và tên <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" class="form-control" value="{{ old('name', auth()->user()?->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" id="email" name="email" class="form-control" value="{{ old('email', auth()->user()?->email) }}" required>
                    </div>
                    <div class="col-12">
                        <label for="subject" class="form-label">Chủ đề <span class="text-danger">*</span></label>
                        <input type="text" id="subject" name="subject" class="form-control" value="{{ old('subject') }}" required>
                    </div>
                    <div class="col-12">
                        <label for="message" class="form-label">Nội dung <span class="text-danger">*</span></label>
                        <textarea id="message" name="message" class="form-control" rows="6" maxlength="5000" required>{{ old('message') }}</textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-success mt-3"><i class="fa-solid fa-paper-plane"></i> Gửi liên hệ</button>
            </form>
        </div>
        <div class="col-lg-5">
            <section class="fm-panel">
                <h2>Thông tin liên hệ</h2>
                <p class="fm-meta mb-2"><i class="fa-solid fa-location-dot"></i> Khu phố 6, P. Linh Trung, TP. Thủ Đức, TP. HCM</p>
                <p class="fm-meta mb-2"><i class="fa-solid fa-phone"></i> +84 123 456 789</p>
                <p class="fm-meta mb-2"><i class="fa-solid fa-envelope"></i> contact@forestmap.com</p>
                <p class="fm-meta"><i class="fa-solid fa-clock"></i> Thứ 2 - Thứ 6, 8:00 - 17:00</p>
            </section>
            <section class="fm-panel">
                <h2>Câu hỏi thường gặp</h2>
                <p class="fw-semibold mb-1">Đăng tin có mất phí không?</p>
                <p class="fm-meta mb-2">Không. Nhà tuyển dụng đăng tin miễn phí sau khi công ty được duyệt.</p>
                <p class="fw-semibold mb-1">Bao lâu tin được duyệt?</p>
                <p class="fm-meta">Thường trong vòng 24 giờ làm việc.</p>
            </section>
        </div>
    </div>
@endsection
