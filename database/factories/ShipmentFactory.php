<?php

namespace Database\Factories;

use App\Models\Shipment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ShipmentFactory extends Factory
{
    protected $model = Shipment::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'from_city' => $this->faker->city(),
            'from_country' => $this->faker->country(),
            'to_city' => $this->faker->city(),
            'to_country' => $this->faker->country(),
            'price' => $this->faker->numberBetween(100, 5000),
            'status' => $this->faker->randomElement(Shipment::STATUSES),
            'user_id' => User::factory(),
            'details' => $this->faker->paragraph(),
        ];
    }
}