@extends('layouts.dashboard')
@section('title', $job->exists ? 'Sửa tin tuyển dụng' : 'Đăng tin tuyển dụng')

@section('panel')
    @php($selectedSkills = old('skills', $job->exists ? $job->skills->pluck('id')->all() : []))
    <form class="fm-panel" action="{{ $job->exists ? route('recruiter.jobs.update', $job) : route('recruiter.jobs.store') }}" method="post">
        @csrf
        @if ($job->exists)
            @method('put')
        @endif
        <h1 class="fm-page-title">{{ $job->exists ? 'Sửa tin tuyển dụng' : 'Đăng tin tuyển dụng' }}</h1>
        <p class="fm-meta mb-3">Tin sẽ ở trạng thái <span class="badge text-bg-warning">Chờ duyệt</span> cho đến khi Admin duyệt.</p>

        <div class="row g-3">
            <div class="col-12">
                <label for="title" class="form-label">Tiêu đề <span class="text-danger">*</span></label>
                <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $job->title) }}" placeholder="VD: Backend Developer (Laravel)" required>
            </div>
            <div class="col-md-6">
                <label for="category" class="form-label">Ngành nghề <span class="text-danger">*</span></label>
                <select id="category" name="category_id" class="form-select" required>
                    <option value="">-- Chọn ngành --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $job->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label for="location" class="form-label">Địa điểm <span class="text-danger">*</span></label>
                <select id="location" name="location_id" class="form-select" required>
                    <option value="">-- Chọn địa điểm --</option>
                    @foreach ($locations as $location)
                        <option value="{{ $location->id }}" @selected(old('location_id', $job->location_id) == $location->id)>{{ $location->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="salary_min" class="form-label">Lương từ (triệu)</label>
                <input type="number" id="salary_min" name="salary_min" class="form-control" min="0" value="{{ old('salary_min', $job->salary_min) }}">
            </div>
            <div class="col-md-3">
                <label for="salary_max" class="form-label">Lương đến (triệu)</label>
                <input type="number" id="salary_max" name="salary_max" class="form-control" min="0" value="{{ old('salary_max', $job->salary_max) }}">
                <div class="form-text">Bỏ trống cả hai = Thoả thuận</div>
            </div>
            <div class="col-md-3">
                <label for="experience" class="form-label">Kinh nghiệm</label>
                <select id="experience" name="experience" class="form-select">
                    @foreach (\App\Models\JobPost::EXPERIENCES as $value => $label)
                        <option value="{{ $value }}" @selected((int) old('experience', $job->experience) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="quantity" class="form-label">Số lượng</label>
                <input type="number" id="quantity" name="quantity" class="form-control" min="1" value="{{ old('quantity', $job->quantity) }}" required>
            </div>
            <div class="col-md-4">
                <label for="deadline" class="form-label">Hạn nộp hồ sơ <span class="text-danger">*</span></label>
                <input type="date" id="deadline" name="deadline" class="form-control" min="{{ today()->format('Y-m-d') }}" value="{{ old('deadline', $job->deadline?->format('Y-m-d')) }}" required>
            </div>
            <div class="col-12">
                <label class="form-label">Kỹ năng yêu cầu</label>
                <div>
                    @foreach ($skills as $skill)
                        <input type="checkbox" class="btn-check" name="skills[]" value="{{ $skill->id }}" id="skill{{ $skill->id }}" autocomplete="off" @checked(in_array($skill->id, $selectedSkills))>
                        <label class="btn btn-sm btn-outline-success rounded-pill mb-2" for="skill{{ $skill->id }}">{{ $skill->name }}</label>
                    @endforeach
                </div>
            </div>
            <div class="col-12">
                <label for="description" class="form-label">Mô tả công việc <span class="text-danger">*</span></label>
                <textarea id="description" name="description" class="form-control" rows="5" required placeholder="Mỗi ý một dòng">{{ old('description', $job->description) }}</textarea>
            </div>
            <div class="col-12">
                <label for="requirements" class="form-label">Yêu cầu ứng viên</label>
                <textarea id="requirements" name="requirements" class="form-control" rows="4" placeholder="Mỗi ý một dòng">{{ old('requirements', $job->requirements) }}</textarea>
            </div>
            <div class="col-12">
                <label for="benefits" class="form-label">Quyền lợi</label>
                <textarea id="benefits" name="benefits" class="form-control" rows="4" placeholder="Mỗi ý một dòng">{{ old('benefits', $job->benefits) }}</textarea>
            </div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-success">Gửi duyệt</button>
            <a href="{{ route('recruiter.jobs.index') }}" class="btn btn-outline-secondary">Huỷ</a>
        </div>
    </form>
@endsection
