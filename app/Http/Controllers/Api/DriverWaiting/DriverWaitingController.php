<?php

namespace App\Http\Controllers\Api\DriverWaiting;

use App\Http\Controllers\Controller;
use App\Models\DriverWaiting;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DriverWaitingController extends Controller
{
    

    public function startWaiting(Request $request)
    {
       try{
        $request->validate(['order_id'=>'required|exists:orders,id']);
        $driver_id = Auth::guard('sanctum')->id();
        $order = Order::where('driver_id', $driver_id)->where('id',$request->order_id)->first();
        if(!$order) return apiResponse(null,true,[],t('Something went wrong'),200);
        $currentDateTime = Carbon::now();
        $formattedTime = date('h:i:s A', strtotime($currentDateTime));
         $driver_wait = DriverWaiting::create([
            'order_id'=>$request->order_id,
            'start_time'=> $formattedTime,
            'end_time'=> null,
            'location_long'=>$request->location_long ,
            'location_lat'=>$request->location_lat,
         ]);
         return apiResponse(null,true,[],t('Started waiting Successfully'),200);
       }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }


    public function finishWaiting(Request $request)
    {
       try{
            $request->validate(['order_id'=>'required|exists:orders,id']);
            $driver_id = Auth::guard('sanctum')->id();
            $order = Order::where('driver_id', $driver_id)->where('id',$request->order_id)->first();
            if(!$order) return apiResponse(null,true,[],t('Something went wrong'),200);
            $currentDateTime = Carbon::now();
            $formattedTime = date('h:i:s A', strtotime($currentDateTime));
            $driver_wait = DriverWaiting::whereNull('end_time')
                                        ->orderBy('id', 'Desc')
                                        ->first();
            if(!$driver_wait) return apiResponse(null,true,[],t('There is no open waiting for this driver'),200);
                                        
            $waiting_time = $currentDateTime->diffInMinutes($driver_wait->start_time);
            $driver_wait->update([
                'end_time'=> $formattedTime,
                'location_long'=>$request->location_long ,
                'location_lat'=>$request->location_lat,
                'waiting_time'=>$waiting_time,
            ]);
            $driver_wait->order->update(['waiting_time' => $driver_wait->order->waiting_time + $waiting_time]);
            return apiResponse(null,true,[],t('Finished waiting Successfully'),200);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }
}
