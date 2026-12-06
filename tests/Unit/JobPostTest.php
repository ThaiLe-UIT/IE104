<?php

namespace Tests\Unit;

use App\Enums\JobStatus;
use App\Models\JobPost;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class JobPostTest extends TestCase
{
    public function test_salary_text(): void
    {
        $this->assertSame('10 - 20 triệu', (new JobPost(['salary_min' => 10, 'salary_max' => 20]))->salary_text);
        $this->assertSame('Từ 10 triệu', (new JobPost(['salary_min' => 10]))->salary_text);
        $this->assertSame('Đến 20 triệu', (new JobPost(['salary_max' => 20]))->salary_text);
        $this->assertSame('Thoả thuận', (new JobPost)->salary_text);
    }

    public function test_published_job_past_deadline_shows_expired(): void
    {
        $job = new JobPost(['status' => JobStatus::Published, 'deadline' => Carbon::yesterday()]);
        $this->assertSame('Hết hạn', $job->displayStatus()[0]);

        $job->deadline = Carbon::tomorrow();
        $this->assertSame('Đang hiển thị', $job->displayStatus()[0]);
    }
}
