<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Grupe;

class GrupeSeeder extends Seeder
{
    public function run(): void
    {
        $grupes = [
            ['kodas' => 'PI24', 'pavadinimas' => 'Programų inžinerija'],
            ['kodas' => 'IS24', 'pavadinimas' => 'Informacinės sistemos'],
            ['kodas' => 'DT24', 'pavadinimas' => 'Duomenų technologijos'],
        ];

        foreach ($grupes as $grupe) {
            Grupe::firstOrCreate(['kodas' => $grupe['kodas']], $grupe);
        }
    }
}