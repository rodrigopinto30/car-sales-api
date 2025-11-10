<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Car;
use App\Models\CarModel;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Car>
 */
class CarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $carModel = CarModel::factory()->create();

        return [
            'car_model_id' => $carModel->id,
            'vin' => $this->faker->unique()->regixify('[A-Z0-9]{17}'),
            'year' => $this->year(),
            'color' => $this->faker->safeColorName(),
            'mileage' => $this->faker->numberBetween(0, 150000),
            'price' => $this->faker->randomFloat(2, 5000, 100000),
            'is_sold' => false
        ];
    }

    public function sold(): Factory
    {
        return $this->state(fn(array $attributes) => [
            'is_sold' => true
        ]);
    }
}
