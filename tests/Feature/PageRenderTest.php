<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Cv;
use App\Models\User;
use App\Notifications\SystemNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Kiểm thử khói: mọi trang có giao diện đều render được (bắt lỗi Blade). */
class PageRenderTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_pages_render(): void
    {
        $application = Application::factory()->create();

        foreach (['/', '/jobs', '/companies', '/contact', '/login', '/register', '/forgot-password', '/reset-password/token',
            route('jobs.show', $application->jobPost), route('companies.show', $application->jobPost->company)] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_error_pages_use_forestmap_layout(): void
    {
        $this->get('/khong-ton-tai')->assertNotFound()->assertSee('Không tìm thấy trang')->assertSee('ForestMap');

        $this->actingAs(User::factory()->recruiter()->create())
            ->get(route('candidate.cv.edit'))->assertForbidden()->assertSee('Bạn không có quyền truy cập trang này.');
    }

    public function test_candidate_pages_render(): void
    {
        $application = Application::factory()->create();
        $candidate = $application->user;
        $candidate->notify(new SystemNotification('Thông báo thử', route('candidate.applications.index')));

        $this->actingAs($candidate);
        // Chưa có CV: form tạo mới, trang xem CV chuyển về form
        $this->get(route('candidate.cv.edit'))->assertOk();
        $this->get(route('candidate.cv.show'))->assertRedirect(route('candidate.cv.edit'));

        Cv::factory()->for($candidate)->create(['educations' => [['school' => 'UIT']]]);
        $this->actingAs($candidate->fresh()); // bỏ quan hệ cv = null đã cache từ request trước
        foreach (['candidate.profile.edit', 'candidate.cv.edit', 'candidate.cv.show', 'candidate.applications.index', 'candidate.saved-jobs.index', 'notifications.index'] as $route) {
            $this->get(route($route))->assertOk();
        }
        $this->get(route('jobs.show', $application->jobPost))->assertOk()->assertSee('Đã ứng tuyển');
        $this->get('/')->assertSee('Thông báo thử');
    }

    public function test_recruiter_pages_render(): void
    {
        $application = Application::factory()->create();
        $this->actingAs($application->jobPost->company->user);

        foreach (['recruiter.dashboard', 'recruiter.company.edit', 'recruiter.jobs.index', 'recruiter.jobs.create', 'recruiter.applicants.index', 'notifications.index'] as $route) {
            $this->get(route($route))->assertOk();
        }
        $this->get(route('recruiter.jobs.edit', $application->jobPost))->assertOk();
    }
}
