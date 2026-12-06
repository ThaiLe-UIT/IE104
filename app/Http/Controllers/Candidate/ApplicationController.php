<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\JobPost;
use App\Notifications\SystemNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(Request $request): View
    {
        return view('candidate.applications', [
            'applications' => $request->user()->applications()
                ->with('jobPost.company')->latest()->paginate(10),
        ]);
    }

    public function store(Request $request, JobPost $jobPost): RedirectResponse
    {
        $data = $request->validate(['cover_letter' => ['nullable', 'string', 'max:2000']]);
        $user = $request->user();

        abort_unless($jobPost->isVisible(), 404);

        if (! $user->cv) {
            return redirect()->route('candidate.cv.edit')->with('error', 'Bạn cần tạo CV trước khi ứng tuyển.');
        }

        if ($user->applications()->where('job_post_id', $jobPost->id)->exists()) {
            return back()->with('error', 'Bạn đã ứng tuyển vị trí này rồi.');
        }

        $application = $user->applications()->create([
            'job_post_id' => $jobPost->id,
            'cover_letter' => $data['cover_letter'] ?? null,
        ]);

        $jobPost->company->user->notify(new SystemNotification(
            "{$user->name} vừa ứng tuyển \"{$jobPost->title}\"",
            route('recruiter.applicants.show', $application),
        ));

        return redirect()->route('candidate.applications.index')->with('success', 'Nộp hồ sơ thành công!');
    }
}
