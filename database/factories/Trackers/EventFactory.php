<?php

namespace Database\Factories\Trackers;

use App\Models\Trackers\Event;
use App\Models\Trackers\Tracker;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tracker_id' => Tracker::factory(),
            'user_id' => fn (array $attributes) => Tracker::find($attributes['tracker_id'])->user_id,
            'event_value' => $this->faker->randomFloat(2, 0, 100),
            'event_time' => $this->faker->dateTimeBetween('-1 month'),
            'source' => 'manual',
        ];
    }
}
