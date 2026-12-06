<?php

namespace Database\Factories;

use App\Enums\CompanyStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CompanyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->recruiter(),
            'name' => fake()->company(),
            'status' => CompanyStatus::Approved,
        ];
    }

    public function pending(): static
    {
        return $this->state(fn () => ['status' => CompanyStatus::Pending]);
    }
}
