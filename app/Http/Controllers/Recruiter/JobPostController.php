<?php

namespace App\Http\Controllers\Recruiter;

use App\Enums\JobStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\JobPost;
use App\Models\Location;
use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JobPostController extends Controller
{
    public function index(Request $request): View
    {
        $jobs = $request->user()->company->jobPosts()->withCount('applications')
            ->when(trim((string) $request->input('q')), fn ($q, $keyword) => $q->where('title', 'like', "%{$keyword}%"))
            ->when(JobStatus::tryFrom((string) $request->input('status')), fn ($q, $status) => $q->where('status', $status))
            ->latest()->paginate(10)->withQueryString();

        return view('recruiter.jobs.index', compact('jobs'));
    }

    public function create(Request $request): View|RedirectResponse
    {
        if ($redirect = $this->ensureApprovedCompany($request)) {
            return $redirect;
        }

        return view('recruiter.jobs.form', $this->formData(new JobPost(['quantity' => 1])));
    }

    public function store(Request $request): RedirectResponse
    {
        if ($redirect = $this->ensureApprovedCompany($request)) {
            return $redirect;
        }

        $data = $this->validated($request);
        $job = $request->user()->company->jobPosts()->create(Arr::except($data, 'skills') + ['status' => JobStatus::Pending]);
        $job->skills()->sync($data['skills'] ?? []);

        return redirect()->route('recruiter.jobs.index')->with('success', 'Đã gửi tin, vui lòng chờ Admin duyệt.');
    }

    public function edit(Request $request, JobPost $job): View
    {
        $this->authorizeOwner($request, $job);

        return view('recruiter.jobs.form', $this->formData($job));
    }

    public function update(Request $request, JobPost $job): RedirectResponse
    {
        $this->authorizeOwner($request, $job);
        $data = $this->validated($request);

        // Sửa nội dung thì phải duyệt lại để tránh đổi nội dung sau khi đã duyệt
        $job->update(Arr::except($data, 'skills') + ['status' => JobStatus::Pending]);
        $job->skills()->sync($data['skills'] ?? []);

        return redirect()->route('recruiter.jobs.index')->with('success', 'Đã cập nhật tin, tin sẽ hiển thị lại sau khi Admin duyệt.');
    }

    public function close(Request $request, JobPost $job): RedirectResponse
    {
        $this->authorizeOwner($request, $job);
        $job->update(['status' => JobStatus::Closed]);

        return back()->with('success', 'Đã đóng tin tuyển dụng.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'location_id' => ['required', 'exists:locations,id'],
            'salary_min' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'salary_max' => ['nullable', 'integer', 'min:0', 'max:1000', 'gte:salary_min'],
            'experience' => ['required', Rule::in(array_keys(JobPost::EXPERIENCES))],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000'],
            'deadline' => ['required', 'date', 'after_or_equal:today'],
            'description' => ['required', 'string', 'max:5000'],
            'requirements' => ['nullable', 'string', 'max:5000'],
            'benefits' => ['nullable', 'string', 'max:5000'],
            'skills' => ['array'],
            'skills.*' => ['integer', 'exists:skills,id'],
        ]);
    }

    private function formData(JobPost $job): array
    {
        return [
            'job' => $job,
            'categories' => Category::orderBy('name')->get(),
            'locations' => Location::orderBy('name')->get(),
            'skills' => Skill::orderBy('name')->get(),
        ];
    }

    private function authorizeOwner(Request $request, JobPost $job): void
    {
        abort_unless($job->company_id === $request->user()->company->id, 404);
    }

    private function ensureApprovedCompany(Request $request): ?RedirectResponse
    {
        return $request->user()->company->isApproved()
            ? null
            : redirect()->route('recruiter.dashboard')->with('error', 'Công ty của bạn chưa được Admin duyệt nên chưa thể đăng tin.');
    }
}
