<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Event::class;
    public function definition(): array
    {
        return [
            'title' => $this->faker->catchPhrase(),
            'description' => $this->faker->paragraph(),
            'date' => $this->faker->dateTimeBetween('+1 day', '+2 months'),
            'location' => $this->faker->city(),
            'created_by' => User::factory()->state(['role' => 'organizer']),
        ];
    }
}
