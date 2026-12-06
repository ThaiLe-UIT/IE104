@extends('layouts.dashboard')
@section('title', 'Việc đã ứng tuyển')

@section('panel')
    <section class="fm-panel">
        <h1 class="fm-page-title">Việc đã ứng tuyển</h1>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Vị trí</th>
                        <th>Công ty</th>
                        <th>Ngày nộp</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($applications as $application)
                        <tr>
                            <td><a href="{{ route('jobs.show', $application->jobPost) }}" class="fw-semibold">{{ $application->jobPost->title }}</a></td>
                            <td>{{ $application->jobPost->company->name }}</td>
                            <td>{{ $application->created_at->format('d/m/Y') }}</td>
                            <td><span class="badge {{ $application->status->badgeClass() }}">{{ $application->status->getLabel() }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4">
                                Bạn chưa ứng tuyển việc nào. <a href="{{ route('jobs.index') }}" class="fw-semibold">Tìm việc ngay</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('partials.pagination', ['paginator' => $applications])
    </section>
@endsection
