@extends('layouts.app')
@section('title', 'Tìm việc làm')
@section('main_class', 'main-content')

@section('hero')
    <section class="fm-container hero-container">
        <h1>Tìm công việc mơ ước</h1>
        <p>--- Từ hạt giống đến thành công ---</p>

        <form class="search-form" action="{{ route('jobs.index') }}" method="get">
            <div class="input-form">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" placeholder="Vị trí, công ty, kỹ năng..." name="q" aria-label="Từ khoá">
            </div>

            <div class="location-group">
                <div class="selected-location">
                    <i class="fa-solid fa-location-dot"></i>
                    <span>Địa điểm</span>
                    <i class="fa-solid fa-chevron-down"></i>
                </div>

                <div class="location-dropdown">
                    @foreach ($locations as $location)
                        <label>
                            <input type="checkbox" name="locations[]" value="{{ $location->id }}">
                            {{ $location->name }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="click-btn">
                <i class="fa-solid fa-computer-mouse"></i>
                <button type="submit" class="btn-search">Khám phá</button>
            </div>
        </form>

        <h3>Phát triển sự nghiệp với {{ number_format($stats['jobs'], 0, ',', '.') }} việc làm,
            {{ number_format($stats['companies'], 0, ',', '.') }} công ty đang tuyển và
            {{ number_format($stats['candidates'], 0, ',', '.') }} ứng viên.</h3>
    </section>
@endsection

@section('content')
    <section class="fm-container job-container">
        <div class="section-title">
            <i class="fa-solid fa-fire"></i>
            <h1>Việc làm hot</h1>
        </div>

        <div class="grid">
            @forelse ($jobs as $job)
                @include('partials.job-card')
            @empty
                <p class="p-4">Chưa có tin tuyển dụng.</p>
            @endforelse
        </div>
    </section>

    <section class="fm-container cpn-container">
        <div class="section-title">
            <i class="fa-solid fa-fire"></i>
            <h1>Công ty nổi bật</h1>
        </div>

        <div class="grid">
            @foreach ($companies as $company)
                @include('partials.company-card')
            @endforeach
        </div>
    </section>

    <section class="fm-container static">
        <h2>Thị trường việc làm hôm nay</h2>

        <div class="market-content">
            <div class="stats-row">
                <div class="stat-card">
                    <h3>{{ number_format($stats['new_jobs'], 0, ',', '.') }}</h3>
                    <p>Việc làm mới 24h gần nhất</p>
                </div>
                <div class="stat-card">
                    <h3>{{ number_format($stats['jobs'], 0, ',', '.') }}</h3>
                    <p>Việc làm đang tuyển</p>
                </div>
                <div class="stat-card">
                    <h3>{{ number_format($stats['companies'], 0, ',', '.') }}</h3>
                    <p>Công ty đang tuyển</p>
                </div>
            </div>

            <div class="chart-row">
                <div class="chart-card">
                    <canvas data-chart='@json($growthChart)' aria-label="Biểu đồ tin tuyển dụng mới 7 ngày"></canvas>
                </div>
                <div class="chart-card">
                    <canvas data-chart='@json($demandChart)' aria-label="Biểu đồ việc làm theo ngành"></canvas>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
@endpush
