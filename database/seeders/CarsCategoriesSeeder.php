<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\CarCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CarsCategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('car_categories')->truncate();
        CarCategory::insert([
            [
                'car_id'=>5,
                'name'=>'AMG GT'
            ],
            [
                'car_id'=>5,
                'name'=>'A-Class'
            ],
            [
                'car_id'=>2,
                'name'=>'Elantra'
            ],
            [
                'car_id'=>2,
                'name'=>'Accent'
            ],
            [
                'car_id'=>3,
                'name'=>'Panda'
            ],
            [
                'car_id'=>3,
                'name'=>'Scodo'
            ]
            ,
            [
                'car_id'=>4,
                'name'=>'BMW M4'
            ],
            [
                'car_id'=>4,
                'name'=>'BMW X7'
            ]
            ,
            [
                'car_id'=>1,
                'name'=>'Sportage'
            ],
            [
                'car_id'=>1,
                'name'=>'Cerato'
            ]
        ]);

    }
}
