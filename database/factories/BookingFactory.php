<?php

namespace Database\Factories;

use App\Models\Car;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookingFactory extends Factory
{
    public function definition(): array
    {
        $startDate = $this->faker->dateTimeBetween('-1 month', '+1 month');
        $days = $this->faker->numberBetween(1, 7);
        $endDate = (clone $startDate)->modify("+$days days");

        return [
            'user_id' => User::factory(),
            'car_id' => Car::factory(),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'total_price' => $this->faker->numberBetween(500000, 5000000),
            'status' => $this->faker->randomElement(['pending', 'approved', 'paid', 'completed', 'cancelled']),
            'payment_proof' => null,
        ];
    }
}
