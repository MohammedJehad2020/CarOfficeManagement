<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CitiesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('cities')->truncate();
        $cities = [
            'Gaza',
            'Rafah',
            'Khanunies',
            'Al-Nusirat',
        ];
        foreach ($cities as $city) {
            City::create(['name' => $city]);
        }
    }
}
