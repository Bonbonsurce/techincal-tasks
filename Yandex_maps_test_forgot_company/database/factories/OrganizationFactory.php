<?php

namespace Database\Factories;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Src\Application\Enums\ParseStatus;

/**
 * @extends Factory<Organization>
 */
class OrganizationFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'source_url' => 'https://yandex.ru/maps/org/test/1234567890',
            'yandex_org_id' => '1234567890',
            'name' => fake()->company(),
            'rating' => '4.50',
            'ratings_count' => 10,
            'reviews_count' => 8,
            'parse_status' => ParseStatus::Pending,
            'parse_progress' => 0,
        ];
    }
}
