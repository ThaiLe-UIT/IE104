@extends('layouts.dashboard')
@section('title', 'Bảng điều khiển')

@section('panel')
    <h1 class="fm-page-title">Bảng điều khiển</h1>
    @include('recruiter._company-status')

    <div class="row g-3 mb-4">
        @foreach ([
            ['visible', 'Tin đang hiển thị', 'fa-briefcase'],
            ['pending', 'Tin chờ duyệt', 'fa-hourglass-half'],
            ['applications', 'Tổng hồ sơ', 'fa-file-lines'],
            ['new', 'Hồ sơ mới', 'fa-envelope-open-text'],
        ] as [$key, $label, $icon])
            <div class="col-6 col-md-3">
                <div class="fm-panel fm-stat mb-0">
                    <i class="fa-solid {{ $icon }} fa-lg text-success"></i>
                    <h3>{{ $stats[$key] }}</h3>
                    <p>{{ $label }}</p>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3">
        <div class="col-md-5">
            <section class="fm-panel">
                <h2>Hồ sơ theo trạng thái</h2>
                <div style="height:260px"><canvas data-chart='@json($statusChart)' aria-label="Biểu đồ hồ sơ theo trạng thái"></canvas></div>
            </section>
        </div>
        <div class="col-md-7">
            <section class="fm-panel">
                <h2>Hồ sơ theo tin tuyển dụng</h2>
                <div style="height:260px"><canvas data-chart='@json($jobsChart)' aria-label="Biểu đồ hồ sơ theo tin"></canvas></div>
            </section>
        </div>
    </div>

    <section class="fm-panel">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h2 class="mb-0">Hồ sơ mới nhất</h2>
            <a href="{{ route('recruiter.applicants.index') }}" class="btn btn-sm btn-outline-success">Xem tất cả</a>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Ứng viên</th><th>Vị trí</th><th>Ngày nộp</th><th>Trạng thái</th></tr></thead>
                <tbody>
                    @forelse ($latest as $application)
                        <tr>
                            <td><a href="{{ route('recruiter.applicants.show', $application) }}" class="fw-semibold">{{ $application->user->name }}</a></td>
                            <td>{{ $application->jobPost->title }}</td>
                            <td>{{ $application->created_at->format('d/m/Y') }}</td>
                            <td><span class="badge {{ $application->status->badgeClass() }}">{{ $application->status->getLabel() }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center py-3">Chưa có hồ sơ nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
@endpush
