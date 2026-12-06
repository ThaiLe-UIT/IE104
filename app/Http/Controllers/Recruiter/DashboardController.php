<?php

namespace App\Http\Controllers\Recruiter;

use App\Enums\ApplicationStatus;
use App\Enums\JobStatus;
use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $company = $request->user()->company;
        $applications = Application::whereHas('jobPost', fn ($q) => $q->where('company_id', $company->id));
        $byStatus = (clone $applications)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $jobs = $company->jobPosts()->withCount('applications')->latest()->take(6)->get();
        $statuses = collect(ApplicationStatus::cases());

        return view('recruiter.dashboard', [
            'company' => $company,
            'stats' => [
                'visible' => $company->jobPosts()->visible()->count(),
                'pending' => $company->jobPosts()->where('status', JobStatus::Pending)->count(),
                'applications' => (clone $applications)->count(),
                'new' => $byStatus[ApplicationStatus::Submitted->value] ?? 0,
            ],
            'statusChart' => [
                'type' => 'doughnut',
                'data' => [
                    'labels' => $statuses->map->getLabel(),
                    'datasets' => [[
                        'data' => $statuses->map(fn ($s) => $byStatus[$s->value] ?? 0),
                        'backgroundColor' => ['#6c757d', '#0dcaf0', '#ffc107', '#198754', '#dc3545'],
                    ]],
                ],
                'options' => ['maintainAspectRatio' => false],
            ],
            'jobsChart' => [
                'type' => 'bar',
                'data' => [
                    'labels' => $jobs->pluck('title'),
                    'datasets' => [['label' => 'Số hồ sơ', 'data' => $jobs->pluck('applications_count'), 'backgroundColor' => '#007108']],
                ],
                'options' => ['maintainAspectRatio' => false, 'plugins' => ['legend' => ['display' => false]]],
            ],
            'latest' => (clone $applications)->with('user', 'jobPost')->latest()->take(5)->get(),
        ]);
    }
}
