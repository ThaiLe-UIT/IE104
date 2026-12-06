@extends('layouts.dashboard')
@section('title', 'Tin tuyển dụng')

@section('panel')
    <section class="fm-panel">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h1 class="fm-page-title mb-0">Tin tuyển dụng</h1>
            <a href="{{ route('recruiter.jobs.create') }}" class="btn btn-success"><i class="fa-solid fa-plus"></i> Đăng tin mới</a>
        </div>
        <form class="row g-2 mb-3" action="{{ route('recruiter.jobs.index') }}" method="get">
            <div class="col-md-6"><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Tìm theo tiêu đề..." aria-label="Tiêu đề"></div>
            <div class="col-md-4">
                <select class="form-select" name="status" aria-label="Trạng thái">
                    <option value="">Tất cả trạng thái</option>
                    @foreach (\App\Enums\JobStatus::cases() as $status)
                        <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->getLabel() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-grid"><button class="btn btn-outline-success">Lọc</button></div>
        </form>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Tiêu đề</th><th>Hạn nộp</th><th>Hồ sơ</th><th>Trạng thái</th><th></th></tr></thead>
                <tbody>
                    @forelse ($jobs as $job)
                        @php([$label, $badge] = $job->displayStatus())
                        <tr>
                            <td><a href="{{ route('jobs.show', $job) }}" class="fw-semibold">{{ $job->title }}</a></td>
                            <td>{{ $job->deadline->format('d/m/Y') }}</td>
                            <td><a href="{{ route('recruiter.applicants.index', ['job' => $job->id]) }}">{{ $job->applications_count }} hồ sơ</a></td>
                            <td><span class="badge {{ $badge }}">{{ $label }}</span></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('recruiter.applicants.index', ['job' => $job->id]) }}" class="btn btn-sm btn-outline-success" title="Ứng viên" aria-label="Ứng viên"><i class="fa-solid fa-users"></i></a>
                                <a href="{{ route('recruiter.jobs.edit', $job) }}" class="btn btn-sm btn-outline-primary" title="Sửa" aria-label="Sửa"><i class="fa-solid fa-pen"></i></a>
                                @if ($job->status !== \App\Enums\JobStatus::Closed)
                                    <form action="{{ route('recruiter.jobs.close', $job) }}" method="post" class="d-inline" data-confirm="Đóng tin tuyển dụng này?">
                                        @csrf
                                        @method('patch')
                                        <button class="btn btn-sm btn-outline-danger" title="Đóng tin" aria-label="Đóng tin"><i class="fa-solid fa-lock"></i></button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4">Chưa có tin tuyển dụng nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('partials.pagination', ['paginator' => $jobs])
    </section>
@endsection
