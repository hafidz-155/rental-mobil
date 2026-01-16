<?php

namespace Database\Factories;

use App\Models\Brand;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CarFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->randomElement([
            'Toyota Avanza', 'Honda Civic', 'Suzuki Ertiga', 'Daihatsu Xenia', 
            'Mitsubishi Pajero', 'Toyota Fortuner', 'Honda Brio', 'Toyota Alphard'
        ]);

        return [
            'brand_id' => Brand::factory(),
            'name' => ucfirst($name),
            'slug' => Str::slug($name) . '-' . Str::random(5),
            'license_plate' => strtoupper($this->faker->bothify('B #### ???')),
            'year' => $this->faker->year(),
            'price_per_day' => $this->faker->numberBetween(300000, 1500000),
            'image' => $this->faker->imageUrl(640, 480, 'transport'),
            'status' => $this->faker->randomElement(['available', 'rented', 'maintenance']),
            'description' => $this->faker->paragraph(),
        ];
    }
}
