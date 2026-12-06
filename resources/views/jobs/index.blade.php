@extends('layouts.app')
@section('title', 'Việc làm')

@section('content')
    <h1 class="fm-page-title"><i class="fa-solid fa-magnifying-glass"></i> Tìm việc làm</h1>

    <form action="{{ route('jobs.index') }}" method="get">
        <div class="fm-panel">
            <div class="row g-2">
                <div class="col-md-6">
                    <input type="text" class="form-control" name="q" value="{{ request('q') }}" placeholder="Vị trí, công ty, kỹ năng..." aria-label="Từ khoá">
                </div>
                <div class="col-md-4">
                    <select class="form-select" name="locations[]" aria-label="Địa điểm">
                        <option value="">Tất cả địa điểm</option>
                        @foreach ($locations as $location)
                            <option value="{{ $location->id }}" @selected(in_array($location->id, (array) request('locations')))>{{ $location->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button class="btn btn-success" type="submit">Tìm kiếm</button>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-3">
                <div class="fm-panel fm-filter">
                    <h2><i class="fa-solid fa-filter"></i> Bộ lọc</h2>

                    <h3>Ngành nghề</h3>
                    @foreach ($categories as $category)
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="category[]" value="{{ $category->id }}" id="category{{ $category->id }}"
                                @checked(in_array($category->id, (array) request('category')))>
                            <label class="form-check-label" for="category{{ $category->id }}">{{ $category->name }}</label>
                        </div>
                    @endforeach

                    <h3>Mức lương</h3>
                    <select class="form-select" name="salary" aria-label="Mức lương">
                        <option value="">Tất cả</option>
                        @foreach ($salaryRanges as $key => [$label])
                            <option value="{{ $key }}" @selected(request('salary') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>

                    <h3>Kinh nghiệm</h3>
                    <select class="form-select" name="experience" aria-label="Kinh nghiệm">
                        <option value="">Tất cả</option>
                        @foreach (\App\Models\JobPost::EXPERIENCES as $value => $label)
                            <option value="{{ $value }}" @selected(request('experience') === (string) $value)>{{ $label }}</option>
                        @endforeach
                    </select>

                    <div class="d-grid gap-2 mt-3">
                        <button class="btn btn-success" type="submit">Áp dụng</button>
                        <a href="{{ route('jobs.index') }}" class="btn btn-outline-secondary">Xoá bộ lọc</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-9">
                <section class="job-container">
                    <div class="fm-result-bar">
                        <p>Tìm thấy <b>{{ $jobs->total() }}</b> việc làm phù hợp</p>
                        <select class="form-select form-select-sm w-auto fm-auto-submit" name="sort" aria-label="Sắp xếp">
                            <option value="newest">Mới nhất</option>
                            <option value="salary" @selected(request('sort') === 'salary')>Lương cao nhất</option>
                            <option value="deadline" @selected(request('sort') === 'deadline')>Sắp hết hạn</option>
                        </select>
                    </div>
                    <div class="grid">
                        @forelse ($jobs as $job)
                            @include('partials.job-card')
                        @empty
                            <p class="p-3">Không tìm thấy việc làm phù hợp. Hãy thử bỏ bớt bộ lọc.</p>
                        @endforelse
                    </div>
                </section>

                @include('partials.pagination', ['paginator' => $jobs])
            </div>
        </div>
    </form>
@endsection
