<?php

namespace Database\Factories;

use App\Models\Reservation;
use App\Models\Car;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Reservation>
 */
class ReservationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $car = Car::factory()->create();

        $client = User::factory()->client()->create();

        $startDate = $this->faker->dateTimeBetween('now', '+1 week');
        $endDate = $this->faker->dateTimeBetween($startDate, '+2 weeks');

        return [
            'car_id' => $car->id,
            'client_id' => $client->id,
            'reservation_date' => $this->faker->dateTimeThisMonth(),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => $this->faker->randomElement(['pending', 'confirmed', 'cancelled', 'completed']),
            'deposit_amount' => $this->faker->randomFloat(2, 100, 1000),
            'notes' => $this->faker->sentence()
        ];
    }
    public function active(): Factory
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'pending',
            'car_id' => Car::factory()->create(['is_sold' => false])->id,
        ]);
    }

    public function completed(): Factory
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'completed',
        ]);
    }

    public function cancelled(): Factory
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'cancelled',
        ]);
    }
}
