<?php

namespace Tests\Feature;

use App\Models\JobPost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** FR15 Lưu việc làm */
class SavedJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_fr15_candidate_toggles_saved_job_via_ajax(): void
    {
        $user = User::factory()->create();
        $job = JobPost::factory()->create();
        $url = route('candidate.saved-jobs.toggle', $job);

        $this->actingAs($user)->postJson($url)->assertOk()->assertJson(['saved' => true]);
        $this->assertTrue($user->savedJobs()->whereKey($job->id)->exists());

        $this->postJson($url)->assertOk()->assertJson(['saved' => false]);
        $this->assertFalse($user->savedJobs()->whereKey($job->id)->exists());
    }

    public function test_fr15_saved_list_shows_only_visible_jobs(): void
    {
        $user = User::factory()->create();
        $visible = JobPost::factory()->create(['title' => 'Tin còn hạn']);
        $expired = JobPost::factory()->create(['title' => 'Tin sẽ hết hạn']);
        $user->savedJobs()->attach([$visible->id, $expired->id]);
        $expired->update(['deadline' => now()->subDay()]);

        $this->actingAs($user)->get(route('candidate.saved-jobs.index'))
            ->assertOk()->assertSee('Tin còn hạn')->assertDontSee('Tin sẽ hết hạn');
    }

    public function test_fr15_cannot_save_hidden_job_and_only_candidates_can_save(): void
    {
        $hidden = JobPost::factory()->pending()->create();
        $this->actingAs(User::factory()->create())->postJson(route('candidate.saved-jobs.toggle', $hidden))->assertNotFound();

        $job = JobPost::factory()->create();
        $this->actingAs(User::factory()->recruiter()->create())->postJson(route('candidate.saved-jobs.toggle', $job))->assertForbidden();
        $this->assertDatabaseCount('saved_jobs', 0);
    }

    public function test_fr15_job_detail_shows_saved_state(): void
    {
        $user = User::factory()->create();
        $job = JobPost::factory()->create();
        $user->savedJobs()->attach($job);

        $this->actingAs($user)->get(route('jobs.show', $job))->assertSee('Đã lưu');
    }
}
