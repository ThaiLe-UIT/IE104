@extends('layouts.app')
@section('title', $job->title)

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="{{ route('jobs.index') }}">Việc làm</a></li>
            <li class="breadcrumb-item active">{{ $job->title }}</li>
        </ol>
    </nav>

    @unless ($job->isVisible())
        <div class="alert alert-warning">
            <i class="fa-solid fa-eye-slash"></i> Bạn đang xem trước. Tin này chưa hiển thị với ứng viên
            (trạng thái: <b>{{ $job->displayStatus()[0] }}</b>).
        </div>
    @endunless

    <div class="row g-4">
        <div class="col-lg-8">
            <section class="fm-panel">
                <div class="d-flex gap-3 align-items-center mb-3">
                    <img src="{{ $job->company->logo_url }}" alt="{{ $job->company->name }}" class="fm-logo">
                    <div>
                        <h1 class="fm-page-title mb-1">{{ $job->title }}</h1>
                        <a href="{{ route('companies.show', $job->company) }}" class="fw-semibold">{{ $job->company->name }}</a>
                    </div>
                </div>

                <div class="row g-2 mb-3 fm-meta">
                    <div class="col-sm-6"><i class="fa-solid fa-money-bill"></i> {{ $job->salary_text }}</div>
                    <div class="col-sm-6"><i class="fa-solid fa-location-dot"></i> {{ $job->location->name }}</div>
                    <div class="col-sm-6"><i class="fa-solid fa-briefcase"></i> {{ $job->experience_text }}</div>
                    <div class="col-sm-6"><i class="fa-solid fa-calendar"></i> Hạn nộp: {{ $job->deadline->format('d/m/Y') }}</div>
                    <div class="col-sm-6"><i class="fa-solid fa-layer-group"></i> {{ $job->category->name }}</div>
                    <div class="col-sm-6"><i class="fa-solid fa-users"></i> Số lượng: {{ $job->quantity }} người</div>
                </div>

                <div class="mb-3">
                    @foreach ($job->skills as $skill)
                        <span class="fm-tag">{{ $skill->name }}</span>
                    @endforeach
                </div>

                @guest
                    <a href="{{ route('login') }}" class="btn btn-success btn-lg"><i class="fa-solid fa-paper-plane"></i> Đăng nhập để ứng tuyển</a>
                @endguest
                @if ($isCandidate && $job->isVisible())
                    <button type="button" @class(['btn btn-outline-danger btn-lg fm-save-job me-2', 'saved' => $isSaved])
                        data-url="{{ route('candidate.saved-jobs.toggle', $job) }}" aria-label="Lưu việc làm">
                        <i @class(['fa-heart', 'fa-solid' => $isSaved, 'fa-regular' => ! $isSaved])></i>
                        <span>{{ $isSaved ? 'Đã lưu' : 'Lưu tin' }}</span>
                    </button>
                    @if ($hasApplied)
                        <button class="btn btn-outline-success btn-lg" disabled><i class="fa-solid fa-check"></i> Đã ứng tuyển</button>
                    @elseif (! $hasCv)
                        <a href="{{ route('candidate.cv.edit') }}" class="btn btn-success btn-lg"><i class="fa-solid fa-file-lines"></i> Tạo CV để ứng tuyển</a>
                    @else
                        <button class="btn btn-success btn-lg" data-bs-toggle="modal" data-bs-target="#applyModal">
                            <i class="fa-solid fa-paper-plane"></i> Ứng tuyển ngay
                        </button>
                    @endif
                @endif
            </section>

            <section class="fm-panel fm-content">
                <h2>Mô tả công việc</h2>
                @include('partials.text-list', ['text' => $job->description])

                @if ($job->requirements)
                    <h2>Yêu cầu ứng viên</h2>
                    @include('partials.text-list', ['text' => $job->requirements])
                @endif

                @if ($job->benefits)
                    <h2>Quyền lợi</h2>
                    @include('partials.text-list', ['text' => $job->benefits])
                @endif
            </section>
        </div>

        <div class="col-lg-4">
            <section class="fm-panel">
                <h2>Về công ty</h2>
                <div class="d-flex gap-2 align-items-center mb-2">
                    <img src="{{ $job->company->logo_url }}" alt="{{ $job->company->name }}" class="fm-logo" style="width:56px;height:56px">
                    <b>{{ $job->company->name }}</b>
                </div>
                @if ($job->company->size)
                    <p class="fm-meta mb-1"><i class="fa-solid fa-users"></i> {{ $job->company->size }}</p>
                @endif
                @if ($job->company->address)
                    <p class="fm-meta mb-3"><i class="fa-solid fa-location-dot"></i> {{ $job->company->address }}</p>
                @endif
                <a href="{{ route('companies.show', $job->company) }}" class="btn btn-outline-success w-100">Xem công ty</a>
            </section>

            @if ($similarJobs->isNotEmpty())
                <section class="fm-panel cpn-container">
                    <h2>Việc làm tương tự</h2>
                    <div class="grid">
                        @foreach ($similarJobs as $job_)
                            @include('partials.job-card', ['job' => $job_])
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>

    @if ($isCandidate && $hasCv && ! $hasApplied)
        <div class="modal fade" id="applyModal" tabindex="-1" aria-labelledby="applyModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form class="modal-content" action="{{ route('candidate.applications.store', $job) }}" method="post">
                    @csrf
                    <div class="modal-header">
                        <h2 class="modal-title fs-5" id="applyModalLabel">Ứng tuyển: {{ $job->title }}</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-success py-2">
                            <i class="fa-solid fa-file-lines"></i> Hồ sơ sẽ được gửi kèm
                            <a href="{{ route('candidate.cv.show') }}" target="_blank" class="fw-semibold text-decoration-underline">CV online</a> của bạn.
                        </div>
                        <label for="coverLetter" class="form-label">Thư giới thiệu</label>
                        <textarea id="coverLetter" name="cover_letter" class="form-control" rows="5" maxlength="2000"
                            placeholder="Giới thiệu ngắn gọn về bản thân và lý do bạn phù hợp...">{{ old('cover_letter') }}</textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Huỷ</button>
                        <button type="submit" class="btn btn-success">Gửi hồ sơ</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection
