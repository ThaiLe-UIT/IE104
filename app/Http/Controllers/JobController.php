<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Category;
use App\Models\JobPost;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobController extends Controller
{
    /** Khoảng lương (triệu) cho bộ lọc. */
    public const SALARY_RANGES = [
        'lt10' => ['Dưới 10 triệu', 0, 10],
        '10-20' => ['10 - 20 triệu', 10, 20],
        '20-30' => ['20 - 30 triệu', 20, 30],
        'gt30' => ['Trên 30 triệu', 30, PHP_INT_MAX],
    ];

    public function index(Request $request): View
    {
        $query = JobPost::visible()->with('company', 'location');

        if ($keyword = trim((string) $request->input('q'))) {
            $query->where(fn ($q) => $q
                ->where('title', 'like', "%{$keyword}%")
                ->orWhereHas('company', fn ($c) => $c->where('name', 'like', "%{$keyword}%"))
                ->orWhereHas('skills', fn ($s) => $s->where('name', 'like', "%{$keyword}%")));
        }

        if ($locations = array_filter((array) $request->input('locations'))) {
            $query->whereIn('location_id', $locations);
        }

        if ($categories = array_filter((array) $request->input('category'))) {
            $query->whereIn('category_id', $categories);
        }

        if ($range = self::SALARY_RANGES[$request->input('salary')] ?? null) {
            // Tin "Thoả thuận" (không có lương) bị loại khi lọc theo lương
            $query->where(fn ($q) => $q->whereNotNull('salary_min')->orWhereNotNull('salary_max'))
                ->whereRaw('COALESCE(salary_max, salary_min) >= ?', [$range[1]])
                ->whereRaw('COALESCE(salary_min, salary_max) <= ?', [$range[2]]);
        }

        if ($request->filled('experience')) {
            $query->where('experience', $request->integer('experience'));
        }

        match ($request->input('sort')) {
            'salary' => $query->orderByRaw('COALESCE(salary_max, salary_min, 0) DESC'),
            'deadline' => $query->orderBy('deadline'),
            default => $query->latest(),
        };

        return view('jobs.index', [
            'jobs' => $query->paginate(9)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
            'locations' => Location::orderBy('name')->get(),
            'salaryRanges' => self::SALARY_RANGES,
        ]);
    }

    public function show(JobPost $jobPost): View
    {
        $jobPost->load('company.category', 'category', 'location', 'skills');
        $user = auth()->user();

        // Tin chưa hiển thị chỉ chủ tin xem được (để xem trước)
        abort_unless($jobPost->isVisible() || $user?->company?->id === $jobPost->company_id, 404);

        $isCandidate = $user?->hasRole(Role::Candidate);

        return view('jobs.show', [
            'job' => $jobPost,
            'similarJobs' => JobPost::visible()->with('company', 'location')
                ->where('category_id', $jobPost->category_id)
                ->whereKeyNot($jobPost->id)->latest()->take(3)->get(),
            'isCandidate' => $isCandidate,
            'hasApplied' => $isCandidate && $user->applications()->where('job_post_id', $jobPost->id)->exists(),
            'hasCv' => $isCandidate && $user->cv()->exists(),
            'isSaved' => $isCandidate && $user->savedJobs()->whereKey($jobPost->id)->exists(),
        ]);
    }
}
