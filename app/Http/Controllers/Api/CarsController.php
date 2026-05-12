<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Cars\CarsCategoriesResource;
use App\Http\Resources\Cars\CarsResource;
use App\Models\Car;
use App\Models\CarCategory;
use Illuminate\Http\Request;

class CarsController extends Controller
{
    public function getAllCars(Request $request)
    {
        $cars = Car::get();
        return apiResponse(CarsResource::collection($cars));
    }


    public function getAllCarsCategories(Request $request)
    {
        $cars = CarCategory::get();
        return apiResponse(CarsCategoriesResource::collection($cars));
    }
}
