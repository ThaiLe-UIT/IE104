<?php

namespace App\Http\Controllers\Recruiter;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Notifications\SystemNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ApplicantController extends Controller
{
    public function index(Request $request): View
    {
        $company = $request->user()->company;

        $applications = Application::with('user', 'jobPost')
            ->whereHas('jobPost', fn ($q) => $q->where('company_id', $company->id))
            ->when($request->integer('job'), fn ($q, $jobId) => $q->where('job_post_id', $jobId))
            ->when(ApplicationStatus::tryFrom((string) $request->input('status')), fn ($q, $status) => $q->where('status', $status))
            ->latest()->paginate(15)->withQueryString();

        return view('recruiter.applicants.index', [
            'applications' => $applications,
            'jobs' => $company->jobPosts()->latest()->get(['id', 'title']),
        ]);
    }

    public function show(Request $request, Application $application): View
    {
        $this->authorizeOwner($request, $application);

        // Lần đầu NTD mở hồ sơ thì chuyển sang "Đã xem" và báo cho ứng viên
        if ($application->status === ApplicationStatus::Submitted) {
            $this->changeStatus($application, ApplicationStatus::Viewed);
        }

        return view('recruiter.applicants.show', [
            'application' => $application->load('jobPost', 'user.cv.skills'),
        ]);
    }

    public function updateStatus(Request $request, Application $application): RedirectResponse
    {
        $this->authorizeOwner($request, $application);
        $data = $request->validate(['status' => ['required', Rule::enum(ApplicationStatus::class)]]);

        $this->changeStatus($application, ApplicationStatus::from($data['status']));

        return back()->with('success', 'Đã cập nhật trạng thái hồ sơ.');
    }

    private function changeStatus(Application $application, ApplicationStatus $status): void
    {
        if ($application->status === $status) {
            return;
        }

        $application->update(['status' => $status]);
        $application->user->notify(new SystemNotification(
            "Hồ sơ ứng tuyển \"{$application->jobPost->title}\" đã chuyển sang {$status->getLabel()}",
            route('candidate.applications.index'),
        ));
    }

    private function authorizeOwner(Request $request, Application $application): void
    {
        abort_unless($application->jobPost->company_id === $request->user()->company->id, 404);
    }
}
