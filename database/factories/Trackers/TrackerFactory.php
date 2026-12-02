<?php

namespace Database\Factories\Trackers;

use App\Enums\TrackerUnit;
use App\Models\Trackers\Tracker;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tracker>
 */
class TrackerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => $this->faker->words(2, true),
            'code' => $this->faker->unique()->slug(2),
            'unit' => $this->faker->randomElement(TrackerUnit::cases()),
            'color' => $this->faker->hexColor(),
        ];
    }
}
