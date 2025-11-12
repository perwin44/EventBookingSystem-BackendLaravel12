<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Booking::class;
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['role'=>'customer']),
            'ticket_id' => Ticket::factory(),
            'quantity' => $this->faker->numberBetween(1, 4),
            'status' => $this->faker->randomElement(['pending','confirmed','cancelled']),
        ];
    }
}
