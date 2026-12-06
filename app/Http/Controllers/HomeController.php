<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Category;
use App\Models\Company;
use App\Models\JobPost;
use App\Models\Location;
use App\Models\User;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $visibleJobs = fn ($q) => $q->visible();

        $days = collect(range(6, 0))->map(fn ($i) => today()->subDays($i));

        return view('home', [
            'locations' => Location::orderBy('name')->get(),
            'jobs' => JobPost::visible()->with('company', 'location')->latest()->take(6)->get(),
            'companies' => Company::approved()->with('category')
                ->withCount(['jobPosts as visible_jobs_count' => $visibleJobs])
                ->orderByDesc('visible_jobs_count')->take(6)->get(),
            'stats' => [
                'new_jobs' => JobPost::visible()->where('created_at', '>=', now()->subDay())->count(),
                'jobs' => JobPost::visible()->count(),
                'companies' => Company::approved()->whereHas('jobPosts', $visibleJobs)->count(),
                'candidates' => User::where('role', Role::Candidate)->count(),
            ],
            'growthChart' => [
                'type' => 'line',
                'data' => [
                    'labels' => $days->map->format('d/m'),
                    'datasets' => [[
                        'label' => 'Tin tuyển dụng mới',
                        'data' => $days->map(fn ($day) => JobPost::whereDate('created_at', $day)->count()),
                        'borderColor' => '#00ff66',
                        'backgroundColor' => '#00ff66',
                        'tension' => 0.4,
                    ]],
                ],
                'options' => ['maintainAspectRatio' => false],
            ],
            'demandChart' => $this->demandChart(),
        ]);
    }

    private function demandChart(): array
    {
        $categories = Category::withCount(['jobPosts as visible_count' => fn ($q) => $q->visible()])
            ->orderByDesc('visible_count')->take(5)->get();

        return [
            'type' => 'bar',
            'data' => [
                'labels' => $categories->pluck('name'),
                'datasets' => [[
                    'label' => 'Việc làm đang tuyển theo ngành',
                    'data' => $categories->pluck('visible_count'),
                    'backgroundColor' => ['#00ff66', '#3399ff', '#ff9900', '#00ffff', '#66cc33'],
                ]],
            ],
            'options' => ['maintainAspectRatio' => false],
        ];
    }
}
