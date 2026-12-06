@extends('layouts.dashboard')
@section('title', 'Hồ sơ - '.$application->user->name)

@section('panel')
    <section class="fm-panel no-print">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
                <h1 class="fm-page-title mb-1">{{ $application->user->name }}</h1>
                <p class="fm-meta">Ứng tuyển <b>{{ $application->jobPost->title }}</b> · {{ $application->created_at->format('d/m/Y H:i') }}</p>
            </div>
            <div class="d-flex gap-2 align-items-center">
                @include('recruiter.applicants._status-form')
                <button type="button" class="btn btn-sm btn-outline-success fm-print text-nowrap"><i class="fa-solid fa-print"></i> In CV</button>
            </div>
        </div>
        @if ($application->cover_letter)
            <h2 class="mt-3">Thư giới thiệu</h2>
            <p style="white-space: pre-line">{{ $application->cover_letter }}</p>
        @endif
    </section>

    @if ($cv = $application->user->cv)
        @include('partials.cv')
    @else
        <div class="alert alert-warning">Ứng viên đã xoá CV.</div>
    @endif

    <a href="{{ route('recruiter.applicants.index', ['job' => $application->job_post_id]) }}" class="btn btn-outline-secondary no-print mb-4">
        <i class="fa-solid fa-arrow-left"></i> Quay lại danh sách
    </a>
@endsection
