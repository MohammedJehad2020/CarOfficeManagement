<?php

namespace App\Http\Controllers\Api\DriversWallets;

use App\Http\Controllers\Controller;
use App\Http\Resources\CustomerWallet\CustomerWalletResource;
use App\Http\Resources\Orders\OrdersResource;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DriversWalletsController extends Controller
{
    public function getDriverWalletTransaction(Request $request)
    {
       try{
            $driver = Auth::guard('sanctum')->user();
            $per_page = $request->per_page ?? 10;
            $orders_have_transactions = Order::where('driver_id', $driver->id)
                                              ->where('driver_wallet_transactions','!=', 0)
                                              ->orderBy('id', 'DESC')
                                              ->paginate($per_page);

            $nextPageUrl = $orders_have_transactions->nextPageUrl();
            $data =[
                'current_page'=> $orders_have_transactions->currentPage(),
                'orders'=>OrdersResource::collection($orders_have_transactions),
                'per_page' => $orders_have_transactions->perPage(),
                'total_pages' => $orders_have_transactions->lastPage(),
                'next_page_url' => $nextPageUrl,
                'prev_page_url' => $orders_have_transactions->previousPageUrl(),
            ];                                
            return apiResponse($data,true,[],t('return Successfully'),200);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }
}
