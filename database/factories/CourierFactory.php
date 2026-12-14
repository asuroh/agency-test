<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CourierFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->name(),
            'phone' => $this->faker->unique()->numerify('08##########'),
            'email' => $this->faker->unique()->safeEmail(),
            'level' => $this->faker->numberBetween(1, 5),
            'vehicle_type' => $this->faker->randomElement(['motor', 'mobil', 'van']),
            'license_plate' => strtoupper($this->faker->bothify('B #### ???')),
            'is_active' => true,
        ];
    }
}
