<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Grupe;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $grupeIds = Grupe::pluck('id')->toArray();

        if (empty($grupeIds)) {
            $this->call(GrupeSeeder::class);
            $grupeIds = Grupe::pluck('id')->toArray();
        }

        // Sukuria 10 bandomųjų studentų su atsitiktine grupe ir gimimo data
        for ($i = 1; $i <= 10; $i++) {
            Student::create([
                'name' => fake()->firstName(),
                'surname' => fake()->lastName(),
                'address' => fake()->address(),
                'phone' => fake()->phoneNumber(),
                'city_id' => null,
                'grupe_id' => $grupeIds[array_rand($grupeIds)],
                'gim_data' => fake()->date('Y-m-d', '2006-12-31'),
            ]);
        }
    }
}