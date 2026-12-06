<?php

namespace Tests\Feature;

use App\Enums\ApplicationStatus;
use App\Enums\JobStatus;
use App\Models\Application;
use App\Models\Category;
use App\Models\Company;
use App\Models\Cv;
use App\Models\JobPost;
use App\Models\Location;
use App\Notifications\SystemNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

/** FR06 Đăng tin, FR07 Quản lý tin, FR09 Quản lý ứng viên, FR14 Dashboard */
class RecruiterTest extends TestCase
{
    use RefreshDatabase;

    private function jobData(array $override = []): array
    {
        return $override + [
            'title' => 'PHP Developer',
            'category_id' => Category::factory()->create()->id,
            'location_id' => Location::factory()->create()->id,
            'salary_min' => 10,
            'salary_max' => 20,
            'experience' => 1,
            'quantity' => 2,
            'deadline' => now()->addWeek()->format('Y-m-d'),
            'description' => 'Mô tả',
        ];
    }

    public function test_fr06_pending_company_cannot_post_job(): void
    {
        $company = Company::factory()->pending()->create();

        $this->actingAs($company->user)->post(route('recruiter.jobs.store'), $this->jobData())
            ->assertRedirect(route('recruiter.dashboard'));

        $this->assertDatabaseCount('job_posts', 0);
    }

    public function test_fr06_approved_company_posts_job_as_pending(): void
    {
        $company = Company::factory()->create();

        $this->actingAs($company->user)->post(route('recruiter.jobs.store'), $this->jobData())
            ->assertRedirect(route('recruiter.jobs.index'));

        $this->assertSame(JobStatus::Pending, $company->jobPosts()->first()->status);
    }

    public function test_fr06_salary_max_must_not_be_less_than_min(): void
    {
        $company = Company::factory()->create();

        $this->actingAs($company->user)
            ->post(route('recruiter.jobs.store'), $this->jobData(['salary_min' => 30, 'salary_max' => 10]))
            ->assertSessionHasErrors('salary_max');
    }

    public function test_fr07_editing_job_requires_approval_again(): void
    {
        $job = JobPost::factory()->create();

        $this->actingAs($job->company->user)->put(route('recruiter.jobs.update', $job), $this->jobData(['title' => 'Đã sửa']))
            ->assertRedirect(route('recruiter.jobs.index'));

        $job->refresh();
        $this->assertSame('Đã sửa', $job->title);
        $this->assertSame(JobStatus::Pending, $job->status);
    }

    public function test_fr07_recruiter_can_close_own_job_but_not_others(): void
    {
        $job = JobPost::factory()->create();
        $other = JobPost::factory()->create();

        $this->actingAs($job->company->user)->patch(route('recruiter.jobs.close', $job))->assertSessionHas('success');
        $this->assertSame(JobStatus::Closed, $job->fresh()->status);

        $this->patch(route('recruiter.jobs.close', $other))->assertNotFound();
        $this->get(route('recruiter.jobs.edit', $other))->assertNotFound();
    }

    public function test_fr09_fr13_viewing_applicant_marks_viewed_and_status_change_notifies(): void
    {
        Notification::fake();
        $application = Application::factory()->create();
        Cv::factory()->for($application->user)->create();
        $recruiter = $application->jobPost->company->user;

        $this->actingAs($recruiter)->get(route('recruiter.applicants.show', $application))->assertOk();
        $this->assertSame(ApplicationStatus::Viewed, $application->fresh()->status);

        $this->patch(route('recruiter.applicants.status', $application), ['status' => 'interview'])->assertSessionHas('success');
        $this->assertSame(ApplicationStatus::Interview, $application->fresh()->status);

        Notification::assertSentToTimes($application->user, SystemNotification::class, 2);
    }

    public function test_fr09_recruiter_cannot_see_other_company_applicants(): void
    {
        $application = Application::factory()->create();
        $otherRecruiter = Company::factory()->create()->user;

        $this->actingAs($otherRecruiter)->get(route('recruiter.applicants.show', $application))->assertNotFound();
        $this->get(route('recruiter.applicants.index'))->assertOk()->assertDontSee($application->user->email);
    }

    public function test_fr14_dashboard_renders(): void
    {
        $application = Application::factory()->create();

        $this->actingAs($application->jobPost->company->user)->get(route('recruiter.dashboard'))
            ->assertOk()->assertSee($application->user->name);
    }
}
