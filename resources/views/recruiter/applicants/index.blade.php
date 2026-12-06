@extends('layouts.dashboard')
@section('title', 'Ứng viên')

@section('panel')
    <section class="fm-panel">
        <h1 class="fm-page-title">Ứng viên</h1>
        <form class="row g-2 mb-3" action="{{ route('recruiter.applicants.index') }}" method="get">
            <div class="col-md-6">
                <select class="form-select" name="job" aria-label="Tin tuyển dụng">
                    <option value="">Tất cả tin tuyển dụng</option>
                    @foreach ($jobs as $job)
                        <option value="{{ $job->id }}" @selected(request('job') == $job->id)>{{ $job->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <select class="form-select" name="status" aria-label="Trạng thái">
                    <option value="">Tất cả trạng thái</option>
                    @foreach (\App\Enums\ApplicationStatus::cases() as $status)
                        <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->getLabel() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-grid"><button class="btn btn-outline-success">Lọc</button></div>
        </form>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Ứng viên</th><th>Vị trí</th><th>Ngày nộp</th><th>Trạng thái</th><th>Cập nhật</th><th></th></tr></thead>
                <tbody>
                    @forelse ($applications as $application)
                        <tr>
                            <td><b>{{ $application->user->name }}</b><br><small class="fm-meta">{{ $application->user->email }}</small></td>
                            <td>{{ $application->jobPost->title }}</td>
                            <td>{{ $application->created_at->format('d/m/Y') }}</td>
                            <td><span class="badge {{ $application->status->badgeClass() }}">{{ $application->status->getLabel() }}</span></td>
                            <td>
                                @include('recruiter.applicants._status-form')
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('recruiter.applicants.show', $application) }}" class="btn btn-sm btn-outline-success"><i class="fa-solid fa-file-lines"></i> Xem CV</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4">Chưa có ứng viên nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('partials.pagination', ['paginator' => $applications])
    </section>
@endsection
