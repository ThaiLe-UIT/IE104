<?php

namespace Tests\Feature;

use App\Enums\CompanyStatus;
use App\Enums\JobStatus;
use App\Filament\Resources\Companies\Pages\ListCompanies;
use App\Filament\Resources\JobPosts\Pages\ListJobPosts;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\Company;
use App\Models\JobPost;
use App\Models\User;
use App\Notifications\SystemNotification;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Tests\TestCase;

/** FR10 Quản trị hệ thống (Filament) */
class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_fr10_only_admin_can_open_admin_panel(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get('/admin')->assertOk();
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    }

    public function test_fr10_admin_approves_company_and_recruiter_is_notified(): void
    {
        Notification::fake();
        $company = Company::factory()->pending()->create();

        $this->actingAs(User::factory()->admin()->create());
        Livewire::test(ListCompanies::class)->callAction(TestAction::make('approve')->table($company));

        $this->assertSame(CompanyStatus::Approved, $company->fresh()->status);
        Notification::assertSentTo($company->user, SystemNotification::class);
    }

    public function test_fr10_admin_approves_and_rejects_job_posts(): void
    {
        $pending = JobPost::factory()->pending()->create();
        $other = JobPost::factory()->pending()->create();

        $this->actingAs(User::factory()->admin()->create());
        Livewire::test(ListJobPosts::class)
            ->callAction(TestAction::make('approve')->table($pending))
            ->callAction(TestAction::make('reject')->table($other));

        $this->assertSame(JobStatus::Published, $pending->fresh()->status);
        $this->assertSame(JobStatus::Rejected, $other->fresh()->status);
        $this->get(route('jobs.show', $pending))->assertOk();
    }

    public function test_fr10_locked_user_is_logged_out_on_next_request(): void
    {
        $candidate = User::factory()->create();

        $this->actingAs(User::factory()->admin()->create());
        Livewire::test(ListUsers::class)->callAction(TestAction::make('lock')->table($candidate));
        $this->assertTrue($candidate->fresh()->is_locked);

        $this->actingAs($candidate->fresh())->get(route('candidate.cv.edit'))->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
