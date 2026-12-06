<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\JobPost;
use App\Models\Skill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** FR05 Tìm kiếm việc làm */
class JobSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_fr05_only_visible_jobs_are_listed(): void
    {
        JobPost::factory()->create(['title' => 'Visible Job']);
        JobPost::factory()->pending()->create(['title' => 'Pending Job']);
        JobPost::factory()->expired()->create(['title' => 'Expired Job']);
        JobPost::factory()->for(Company::factory()->pending())->create(['title' => 'Unapproved Company Job']);

        $this->get('/jobs')
            ->assertOk()
            ->assertSee('Visible Job')
            ->assertDontSee('Pending Job')
            ->assertDontSee('Expired Job')
            ->assertDontSee('Unapproved Company Job');
    }

    public function test_fr05_filters_by_keyword_skill_and_salary(): void
    {
        $laravel = JobPost::factory()->create(['title' => 'Backend Developer', 'salary_min' => 20, 'salary_max' => 30]);
        $laravel->skills()->attach(Skill::factory()->create(['name' => 'Laravel']));
        JobPost::factory()->create(['title' => 'Kế toán', 'salary_min' => 8, 'salary_max' => 10]);

        $this->get('/jobs?q=laravel')->assertSee('Backend Developer')->assertDontSee('Kế toán');
        $this->get('/jobs?salary=20-30')->assertSee('Backend Developer')->assertDontSee('Kế toán');
        $this->get('/jobs?salary=lt10')->assertSee('Kế toán')->assertDontSee('Backend Developer');
    }

    public function test_fr05_hidden_job_detail_returns_404_for_guest(): void
    {
        $job = JobPost::factory()->pending()->create();

        $this->get(route('jobs.show', $job))->assertNotFound();
    }

    public function test_fr05_owner_can_preview_pending_job(): void
    {
        $job = JobPost::factory()->pending()->create();

        $this->actingAs($job->company->user)->get(route('jobs.show', $job))
            ->assertOk()->assertSee('Bạn đang xem trước');
    }

    public function test_home_page_renders(): void
    {
        JobPost::factory()->create(['title' => 'Hot Job']);

        $this->get('/')->assertOk()->assertSee('Hot Job');
    }
}
