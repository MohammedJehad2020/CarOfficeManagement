<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Cities\CitiesResource;
use App\Models\City;
use Illuminate\Http\Request;

class CitiesController extends Controller
{
    public function getAllCities(Request $request)
    {
        try{
            $customers = City::get();
            return apiResponse(CitiesResource::collection($customers));
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }
}
