@extends('layouts.dashboard')
@section('title', 'Việc làm đã lưu')

@section('panel')
    <section class="fm-panel job-container">
        <h1 class="fm-page-title">Việc làm đã lưu</h1>
        <div class="row g-3">
            @forelse ($jobs as $job)
                <div class="col-md-6">
                    <div class="fm-saved-item">
                        @include('partials.job-card')
                        <button type="button" class="btn btn-sm btn-light fm-save-job saved" aria-label="Bỏ lưu"
                            data-url="{{ route('candidate.saved-jobs.toggle', $job) }}" data-remove=".col-md-6">
                            <i class="fa-solid fa-heart"></i>
                        </button>
                    </div>
                </div>
            @empty
                <p class="text-center py-4">Bạn chưa lưu việc làm nào. <a href="{{ route('jobs.index') }}" class="fw-semibold">Tìm việc ngay</a></p>
            @endforelse
        </div>
        @include('partials.pagination', ['paginator' => $jobs])
    </section>
@endsection
