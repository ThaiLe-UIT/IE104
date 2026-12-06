@extends('layouts.app')
@section('title', $company->name)

@section('content')
    <section class="fm-panel">
        <div class="d-flex flex-wrap gap-3 align-items-center">
            <img src="{{ $company->logo_url }}" alt="{{ $company->name }}" class="fm-logo">
            <div class="flex-grow-1">
                <h1 class="fm-page-title mb-1">{{ $company->name }}</h1>
                <div class="d-flex flex-wrap gap-3 fm-meta">
                    @if ($company->category)
                        <span><i class="fa-solid fa-layer-group"></i> {{ $company->category->name }}</span>
                    @endif
                    @if ($company->size)
                        <span><i class="fa-solid fa-users"></i> {{ $company->size }}</span>
                    @endif
                    @if ($company->website)
                        <span><i class="fa-solid fa-globe"></i> <a href="{{ $company->website }}" target="_blank" rel="noopener">{{ $company->website }}</a></span>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <div class="row g-4">
        <div class="col-lg-8">
            @if ($company->description)
                <section class="fm-panel fm-content">
                    <h2>Giới thiệu công ty</h2>
                    <p style="white-space: pre-line">{{ $company->description }}</p>
                </section>
            @endif

            <section class="fm-panel job-container">
                <h2>Đang tuyển ({{ $jobs->count() }})</h2>
                <div class="grid">
                    @forelse ($jobs as $job)
                        @include('partials.job-card')
                    @empty
                        <p>Công ty hiện chưa có tin tuyển dụng.</p>
                    @endforelse
                </div>
            </section>
        </div>
        <div class="col-lg-4">
            <section class="fm-panel">
                <h2>Thông tin liên hệ</h2>
                @if ($company->address)
                    <p class="fm-meta mb-2"><i class="fa-solid fa-location-dot"></i> {{ $company->address }}</p>
                @endif
                @if ($company->phone)
                    <p class="fm-meta mb-2"><i class="fa-solid fa-phone"></i> {{ $company->phone }}</p>
                @endif
                @if ($company->email)
                    <p class="fm-meta"><i class="fa-solid fa-envelope"></i> {{ $company->email }}</p>
                @endif
            </section>
        </div>
    </div>
@endsection
