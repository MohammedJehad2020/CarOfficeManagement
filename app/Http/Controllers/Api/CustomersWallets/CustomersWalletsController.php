<?php

namespace App\Http\Controllers\Api\CustomersWallets;

use App\Http\Controllers\Controller;
use App\Http\Resources\CustomerWallet\CustomerWalletResource;
use App\Http\Resources\Orders\OrdersResource;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomersWalletsController extends Controller
{
    public function getCustomerWallet(Request $request)
    {
       try{
            $customer = Auth::guard('sanctum')->user();
            if(!$customer->wallet) return apiResponse(null,true,[],t('There are no wallet for this customer'),200);
            return apiResponse(new CustomerWalletResource($customer?->wallet),true,[],t('return Successfully'),200);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }

    public function getCustomerWalletTransaction(Request $request)
    {
       try{
            $customer = Auth::guard('sanctum')->user();
            $per_page = $request->per_page ?? 10;
            if(!$customer->wallet) return apiResponse(null,true,[],t('There are no wallet for this customer'),200);
            $orders_have_transactions = Order::where('customer_id', $customer->id)
                                              ->where('wallet_transactions','!=', 0)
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
