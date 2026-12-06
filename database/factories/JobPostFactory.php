<?php

namespace Database\Factories;

use App\Enums\JobStatus;
use App\Models\Category;
use App\Models\Company;
use App\Models\Location;
use Illuminate\Database\Eloquent\Factories\Factory;

class JobPostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'category_id' => Category::factory(),
            'location_id' => Location::factory(),
            'title' => fake()->jobTitle(),
            'salary_min' => 10,
            'salary_max' => 20,
            'experience' => 1,
            'quantity' => 1,
            'deadline' => now()->addMonth(),
            'description' => fake()->paragraph(),
            'status' => JobStatus::Published,
        ];
    }

    public function pending(): static
    {
        return $this->state(fn () => ['status' => JobStatus::Pending]);
    }

    public function expired(): static
    {
        return $this->state(fn () => ['deadline' => now()->subDay()]);
    }
}
