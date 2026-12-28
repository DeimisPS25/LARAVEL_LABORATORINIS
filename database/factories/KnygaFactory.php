<?php

namespace Database\Factories;

use App\Models\Knyga;
use Illuminate\Database\Eloquent\Factories\Factory;

class KnygaFactory extends Factory
{
    public function definition()
    {
        return [
            'pavadinimas' => $this->faker->sentence(3),
            'autorius' => $this->faker->name(),
            'metai' => $this->faker->numberBetween(1990, 2026),
            'kaina' => $this->faker->randomFloat(2, 5, 50),
        ];
    }
}