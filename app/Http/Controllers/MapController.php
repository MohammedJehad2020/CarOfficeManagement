<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\DriverLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MapController extends Controller
{
    public function show(Request $request)
    {
        return view('dashboard.map.show');
    }

    public function driversLatestLocations()
    {
        $office_id = Auth::guard('web')->id();
        $latestLocations = DriverLocation::with(['driver','driver.waiting_order','driver.last_order','driver.last_order.customer', 'driver.check_if_driver_has_two_orders_in_progress'])
        ->whereHas('driver.office',function($query)use($office_id){
            $query->where('id', $office_id);
        })->whereIn('id', function ($query) {
            $query->selectRaw('MAX(id)')
                  ->from('driver_locations')
                  ->groupBy('driver_id');
        })->get();
        return response()->json($latestLocations);
    }
}
