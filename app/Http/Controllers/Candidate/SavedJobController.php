<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\JobPost;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SavedJobController extends Controller
{
    public function index(Request $request): View
    {
        return view('candidate.saved-jobs', [
            // Tin đã ẩn/hết hạn không hiện nữa
            'jobs' => $request->user()->savedJobs()->visible()->with('company', 'location')
                ->orderByPivot('created_at', 'desc')->paginate(10),
        ]);
    }

    /** Lưu nếu chưa lưu, bỏ lưu nếu đã lưu. Trả JSON cho jQuery, redirect nếu không có JS. */
    public function toggle(Request $request, JobPost $jobPost): JsonResponse|RedirectResponse
    {
        abort_unless($jobPost->isVisible(), 404);

        $saved = ! empty($request->user()->savedJobs()->toggle($jobPost->id)['attached']);

        return $request->expectsJson()
            ? response()->json(['saved' => $saved])
            : back()->with('success', $saved ? 'Đã lưu việc làm.' : 'Đã bỏ lưu việc làm.');
    }
}
