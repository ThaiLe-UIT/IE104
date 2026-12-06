@extends('layouts.dashboard')
@section('title', 'CV của tôi')

@section('panel')
    @php($selectedSkills = old('skills', $cv->exists ? $cv->skills->pluck('id')->all() : []))
    <form action="{{ route('candidate.cv.update') }}" method="post">
        @csrf
        @method('put')
        <section class="fm-panel">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h1 class="fm-page-title mb-0">CV của tôi</h1>
                @if ($cv->exists)
                    <a href="{{ route('candidate.cv.show') }}" class="btn btn-outline-success"><i class="fa-solid fa-eye"></i> Xem CV</a>
                @endif
            </div>
            <p class="fm-meta mt-1">CV này được gửi kèm mỗi khi bạn ứng tuyển.</p>

            <div class="row g-3 mt-1">
                <div class="col-md-8">
                    <label for="title" class="form-label">Vị trí mong muốn <span class="text-danger">*</span></label>
                    <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $cv->title) }}" required>
                </div>
                <div class="col-md-4">
                    <label for="category" class="form-label">Ngành nghề</label>
                    <select id="category" name="category_id" class="form-select">
                        <option value="">-- Chọn ngành --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $cv->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label for="objective" class="form-label">Mục tiêu nghề nghiệp</label>
                    <textarea id="objective" name="objective" class="form-control" rows="3">{{ old('objective', $cv->objective) }}</textarea>
                </div>
            </div>
        </section>

        <section class="fm-panel">
            <h2>Kỹ năng</h2>
            <div>
                @foreach ($skills as $skill)
                    <input type="checkbox" class="btn-check" name="skills[]" value="{{ $skill->id }}" id="skill{{ $skill->id }}" autocomplete="off" @checked(in_array($skill->id, $selectedSkills))>
                    <label class="btn btn-sm btn-outline-success rounded-pill mb-2" for="skill{{ $skill->id }}">{{ $skill->name }}</label>
                @endforeach
            </div>
        </section>

        <section class="fm-panel">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h2 class="mb-0">Học vấn</h2>
                <button type="button" class="btn btn-sm btn-outline-success" data-repeat-add="#educationList"><i class="fa-solid fa-plus"></i> Thêm</button>
            </div>
            <div id="educationList" data-template="#educationTemplate">
                @foreach (old('educations', $cv->educations ?: []) as $i => $row)
                    @include('candidate._education')
                @endforeach
            </div>
        </section>

        <section class="fm-panel">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h2 class="mb-0">Kinh nghiệm / Dự án</h2>
                <button type="button" class="btn btn-sm btn-outline-success" data-repeat-add="#experienceList"><i class="fa-solid fa-plus"></i> Thêm</button>
            </div>
            <div id="experienceList" data-template="#experienceTemplate">
                @foreach (old('experiences', $cv->experiences ?: []) as $i => $row)
                    @include('candidate._experience')
                @endforeach
            </div>
        </section>

        <div class="mb-4">
            <button type="submit" class="btn btn-success btn-lg">Lưu CV</button>
        </div>
    </form>

    <template id="educationTemplate">
        @include('candidate._education', ['i' => '__INDEX__', 'row' => []])
    </template>
    <template id="experienceTemplate">
        @include('candidate._experience', ['i' => '__INDEX__', 'row' => []])
    </template>
@endsection
