<?php

namespace Database\Factories;

use App\Enums\ApplicationStatus;
use App\Models\JobPost;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ApplicationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'job_post_id' => JobPost::factory(),
            'user_id' => User::factory(),
            'status' => ApplicationStatus::Submitted,
        ];
    }
}
