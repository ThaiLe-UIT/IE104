<?php

namespace Tests\Feature;

use App\Enums\CompanyStatus;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** FR01 Đăng ký, FR02 Đăng nhập */
class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_fr01_candidate_can_register(): void
    {
        $this->post('/register', [
            'role' => 'candidate', 'name' => 'An', 'email' => 'an@example.com',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertRedirect(route('jobs.index'));

        $user = User::firstWhere('email', 'an@example.com');
        $this->assertSame(Role::Candidate, $user->role);
        $this->assertNotSame('password123', $user->password); // đã mã hoá
        $this->assertAuthenticatedAs($user);
    }

    public function test_fr01_recruiter_registration_creates_pending_company(): void
    {
        $this->post('/register', [
            'role' => 'recruiter', 'name' => 'HR', 'company_name' => 'ACME', 'email' => 'hr@acme.com',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertRedirect(route('recruiter.dashboard'));

        $company = User::firstWhere('email', 'hr@acme.com')->company;
        $this->assertSame('ACME', $company->name);
        $this->assertSame(CompanyStatus::Pending, $company->status);
    }

    public function test_fr01_recruiter_must_provide_company_name(): void
    {
        $this->post('/register', [
            'role' => 'recruiter', 'name' => 'HR', 'email' => 'hr@acme.com',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('company_name');
    }

    public function test_fr01_cannot_register_with_existing_email_or_admin_role(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $this->post('/register', [
            'role' => 'candidate', 'name' => 'X', 'email' => 'taken@example.com',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('email');

        $this->post('/register', [
            'role' => 'admin', 'name' => 'X', 'email' => 'new@example.com',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('role');
    }

    public function test_fr02_user_can_login_and_logout(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect(route('jobs.index'));
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_fr02_wrong_password_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_fr02_locked_user_cannot_login(): void
    {
        $user = User::factory()->locked()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_fr02_forgot_password_does_not_reveal_unknown_email(): void
    {
        $this->post('/forgot-password', ['email' => 'nobody@example.com'])->assertSessionHas('status');
    }
}
