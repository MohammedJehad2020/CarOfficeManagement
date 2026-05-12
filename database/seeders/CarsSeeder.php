<?php

namespace Database\Seeders;

use App\Models\Car;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CarsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('cars')->truncate();
        $cars = [
            'KIA',
            'Hundai',
            'Fiat',
            'BMW',
            'Mercedes'
        ];
        foreach ($cars as $car) {
            Car::create(['name' => $car]);
        }
    }
}
