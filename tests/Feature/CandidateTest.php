<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Cv;
use App\Models\JobPost;
use App\Models\Skill;
use App\Models\User;
use App\Notifications\SystemNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

/** FR03 Hồ sơ, FR04 CV, FR08 Ứng tuyển */
class CandidateTest extends TestCase
{
    use RefreshDatabase;

    public function test_fr03_candidate_can_update_profile(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('candidate.profile.update'), ['name' => 'Tên mới', 'phone' => '0901'])
            ->assertSessionHasNoErrors();

        $this->assertSame('Tên mới', $user->fresh()->name);
    }

    public function test_fr04_candidate_can_save_cv_and_empty_rows_are_dropped(): void
    {
        $user = User::factory()->create();
        $skill = Skill::factory()->create();

        $this->actingAs($user)->put(route('candidate.cv.update'), [
            'title' => 'Web Developer',
            'skills' => [$skill->id],
            'educations' => [['school' => 'UIT', 'major' => 'HTTT'], ['school' => '', 'major' => '']],
            'experiences' => [['company' => '']],
        ])->assertRedirect(route('candidate.cv.show'));

        $cv = $user->cv;
        $this->assertSame('Web Developer', $cv->title);
        $this->assertCount(1, $cv->educations);
        $this->assertCount(0, $cv->experiences);
        $this->assertTrue($cv->skills->contains($skill));

        $this->get(route('candidate.cv.show'))->assertOk()->assertSee('UIT');
    }

    public function test_fr08_candidate_must_have_cv_to_apply(): void
    {
        $user = User::factory()->create();
        $job = JobPost::factory()->create();

        $this->actingAs($user)->post(route('candidate.applications.store', $job))
            ->assertRedirect(route('candidate.cv.edit'));

        $this->assertDatabaseCount('applications', 0);
    }

    public function test_fr08_fr13_apply_creates_application_and_notifies_recruiter(): void
    {
        Notification::fake();
        $user = User::factory()->has(Cv::factory())->create();
        $job = JobPost::factory()->create();

        $this->actingAs($user)->post(route('candidate.applications.store', $job), ['cover_letter' => 'Xin chào'])
            ->assertRedirect(route('candidate.applications.index'));

        $this->assertDatabaseHas('applications', ['job_post_id' => $job->id, 'user_id' => $user->id, 'status' => 'submitted']);
        Notification::assertSentTo($job->company->user, SystemNotification::class);
    }

    public function test_fr08_candidate_cannot_apply_twice_or_to_hidden_job(): void
    {
        $user = User::factory()->has(Cv::factory())->create();
        $job = JobPost::factory()->create();
        Application::factory()->for($user)->for($job)->create();

        $this->actingAs($user)->post(route('candidate.applications.store', $job))->assertSessionHas('error');
        $this->assertDatabaseCount('applications', 1);

        $hidden = JobPost::factory()->pending()->create();
        $this->post(route('candidate.applications.store', $hidden))->assertNotFound();
    }

    public function test_fr08_candidate_sees_application_status(): void
    {
        $application = Application::factory()->create(['status' => 'interview']);

        $this->actingAs($application->user)->get(route('candidate.applications.index'))
            ->assertOk()->assertSee('Phỏng vấn');
    }

    public function test_recruiter_cannot_access_candidate_pages(): void
    {
        $recruiter = User::factory()->recruiter()->create();

        $this->actingAs($recruiter)->get(route('candidate.cv.edit'))->assertForbidden();
    }
}
