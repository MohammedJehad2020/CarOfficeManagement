<?php

namespace App\Http\Controllers\Api;

use App\Events\CustomerChangeOrderStatus;
use App\Events\DriverAddNewOrder;
use App\Events\OrderStatusChanged;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\DriverAddOrderRequest;
use App\Http\Requests\Api\OrderDetailsRequest;
use App\Http\Requests\Api\OrdersByDateRequest;
use App\Http\Requests\Api\OrderStatusRequest;
use App\Http\Resources\Evaluation\EvaluationResource;
use App\Http\Resources\Orders\OrdersResource;
use App\Models\CustomerAddresses;
use App\Models\DriverLocation;
use App\Models\Order;
use App\Models\Review;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class OrdersController extends Controller
{
    // return All Driver Orders
    public function getAllDriverOrders(Request $request)
    {
        $per_page = $request->per_page ?? 10;
        $driver_id = Auth::guard('sanctum')->id();
        $orders = Order::where('driver_id', $driver_id)
                        ->orderBy('id', 'Desc')
                        ->paginate($per_page);
        $total_orders = Order::where('driver_id', $driver_id)
                        ->count(); 
        $nextPageUrl = $orders->nextPageUrl();
        $data = [
            'total_orders'=> $total_orders,
            'current_page'=> $orders->currentPage(),
            'orders'=>OrdersResource::collection($orders),
            'per_page' => $orders->perPage(),
            'total_pages' => $orders->lastPage(),
            'next_page_url' => $nextPageUrl,
            'prev_page_url' => $orders->previousPageUrl(),
        ];    
        return apiResponse($data,true,[],t('return Successfully'),200);

    }

    // Return Customer Orders
    public function getCustomerOrders(Request $request)
    {
        $per_page = $request->per_page ?? 10;
        $customer_id = Auth::guard('sanctum')->id();
        $orders = Order::where('customer_id', $customer_id)
                        ->orderBy('id', 'Desc')
                        ->paginate($per_page);
        $total_orders = Order::where('customer_id', $customer_id)
                        ->count(); 
        $nextPageUrl = $orders->nextPageUrl();
        $data = [
            'total_orders'=> $total_orders,
            'current_page'=> $orders->currentPage(),
            'orders'=>OrdersResource::collection($orders),
            'per_page' => $orders->perPage(),
            'total_pages' => $orders->lastPage(),
            'next_page_url' => $nextPageUrl,
            'prev_page_url' => $orders->previousPageUrl(),
        ];    
        return apiResponse($data,true,[],t('return Successfully'),200);

    }

    // return Driver Orders By Date
    public function getDriverOrdersByDate(OrdersByDateRequest $request)
    {
        $driver_id = Auth::guard('sanctum')->id();
        $orders = Order::where('driver_id', $driver_id)
            ->whereDate('created_at', $request->date)->paginate(10);
        $total_orders = Order::where('driver_id', $driver_id)
                        ->whereDate('created_at', $request->date)
                        ->count(); 
        $earned = Order::where('driver_id', $driver_id)
                        ->whereDate('created_at', $request->date)
                        ->sum('cost');   
        $data = [
            'total_orders'=> $total_orders,
            'earned'=> $earned,
            'orders'=>OrdersResource::collection($orders),
        ];    
        return apiResponse($data,true,[],t('return Successfully'),200);

    }

     // return Customer Orders By Date
     public function getCustomerOrdersByDate(OrdersByDateRequest $request)
     {
         $customer_id = Auth::guard('sanctum')->id();
         $per_page = $request->per_page ?? 10;
         $orders = Order::where('customer_id', $customer_id)
             ->whereDate('created_at', $request->date)->paginate($per_page);;
         $total_orders = Order::where('customer_id', $customer_id)
                         ->whereDate('created_at', $request->date)
                         ->count(); 
        $nextPageUrl = $orders->nextPageUrl();                
         $data = [
             'total_orders'=> $total_orders,
             'current_page'=> $orders->currentPage(),
             'orders'=>OrdersResource::collection($orders),
             'per_page' => $orders->perPage(),
             'total_pages' => $orders->lastPage(),
             'next_page_url' => $nextPageUrl,
             'prev_page_url' => $orders->previousPageUrl(),
         ];    
         return apiResponse($data,true,[],t('return Successfully'),200);
     }

    // return Driver Wallet
    public function getDriverWallet(Request $request)
    {
        try{
            $driver_id = Auth::guard('sanctum')->id();
            $total_commission = Order::where('driver_id', $driver_id)
                            ->sum('commission_value');
            $data = [
                'total_commission'=> $total_commission,
            ];    
            return apiResponse($data,true,[],t('return Successfully'),200);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }

    public function CustomerEvaluationOfOrder(Request $request)
    {
        try{
            $request->validate([
                'order_id'=>'required|exists:orders,id',
                'rate'=>'required|numeric|between:1,5',
            ]);
            $customer_id = Auth::guard('sanctum')->id();
            $order = Order::where('id',$request->order_id)
                            ->where('customer_id', $customer_id)->first();
            if(!$order)return apiResponse(null,true,[],t('There is something wrong'),200);
            $evaluation = Review::updateOrCreate([
                'order_id'=> $request->order_id,
                'customer_id'=> $customer_id,
                'driver_id'=> $order->driver_id,
                ],[
                'office_id'=> $order->office_id,
                'rate'=> $request->rate,
            ]);
            $data = [
                'evaluation'=> new EvaluationResource($evaluation),
            ];    
            return apiResponse($data,true,[],t('Evaluation completed successfully'),200);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }

    public function getDriverOrderDetails(OrderDetailsRequest $request)
    {
        try{
            $driver_id = Auth::guard('sanctum')->id();
            $order = Order::where('id', $request->order_id)->first();
            return apiResponse(new OrdersResource($order),true,[],t('return Successfully'),200);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }

    public function getDriverCurrentOrder(Request $request)
    {
        try{
            $driver_id = Auth::guard('sanctum')->id();
            $currentOrder = Order::where('driver_id',$driver_id)->whereIn('status',[0, 1, 2, 3])->orderBy('id','DESC')->first();
            $waitingOrder = Order::where('driver_id',$driver_id)->whereIn('status',[6])->orderBy('id','DESC')->first();
            $data=[];
            $data['currentOrder'] = null;
            if($currentOrder) $data['currentOrder'] = new OrdersResource($currentOrder);
            $data['waitingOrder'] = null;
            if($waitingOrder) $data['waitingOrder'] = new OrdersResource($waitingOrder);
            return apiResponse($data,true,[],t('return Successfully'),200);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }

    public function getDriverTodayDetails(Request $request)
    {
        try{
            $driver = Auth::guard('sanctum')->user();
            $driver_id = $driver->id;
            $today = Carbon::today();
            $total_today_earn = Order::where('driver_id', $driver_id)
                                     ->where('status', 4)
                                     ->whereDate('created_at', $today)
                                     ->sum('driver_profit');
            $total_hours_online = Order::where('driver_id', $driver_id)
                                     ->where('status', 4)
                                     ->whereDate('created_at', $today)
                                     ->sum('duration');
            $total_distance = Order::where('driver_id', $driver_id)
                                     ->where('status', 4)
                                     ->whereDate('created_at', $today)
                                     ->sum('distance');
            $total_orders = Order::where('driver_id', $driver_id)
                                     ->where('status', 4)
                                     ->whereDate('created_at', $today)
                                     ->count();    
            $data = [
                'driver_name'=>$driver->name,
                'total_today_earn'=> (double)round($total_today_earn),
                'total_hours_online'=> $total_hours_online,
                'total_distance'=> (double)round($total_distance), 
                'total_orders'=> $total_orders,
            ];                        
            return apiResponse($data,true,[],t('return Successfully'),200);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }

    public function getCustomerOrderDetails(Request $request)
    {
        try{
            $request->validate([
                'order_id'=>'required|exists:orders,id'
            ], [
                'id.exists' => 'The selected order does not exist.',
            ]);

            $order = Order::findOrFail($request->order_id);
            if(!$order)return apiResponse(null,true,[],t('There are no order'),200);
            return apiResponse(new OrdersResource($order),true,[],t('return Successfully'),200);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }


    public function getCustomerCurrentOrder(Request $request)
    {
        try{
            $customer_id = Auth::guard('sanctum')->id();
            $order = Order::where('customer_id', $customer_id)
            ->whereNotIn('status',[4,5,7])
            // ->whereDate('created_at', Carbon::today())
            ->orderBy('id', 'Desc')
            ->first();
            if(!$order)return apiResponse(null,true,[],t('There are currently no open requests'),200);
            return apiResponse(new OrdersResource($order),true,[],t('return Successfully'),200);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }

    public function getCustomerLastOrder(Request $request)
    {
        try{
            $customer_id = Auth::guard('sanctum')->id();
            $order = Order::where('customer_id', $customer_id)
            ->where('status', 4)
            ->orderBy('id', 'Desc')
            ->first();
            if(!$order)return apiResponse(null,true,[],t('There are no order'),200);
            return apiResponse(new OrdersResource($order),true,[],t('return Successfully'),200);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }

    public function changeOrderStatus(OrderStatusRequest $request)
    {
        try{
            $driver = Auth::guard('sanctum')->user();
            $driver_id = $driver->id;
            $order= Order::with(['customer'])->findOrFail($request->order_id);
            $settings = $order->office?->settings;
            $currentDateTime = Carbon::now();
            $formattedTime = date('Y-m-d H:i:s', strtotime($currentDateTime));
            if($request->status == 1){
                $order_status = $order->status;
                if($order_status == 1) return apiResponse(null,true,[],t('The order was booked by another driver'),200);
                $driver_has_order = $driver?->orders?->whereIn('status',[0,1,2,3])->first();
                $status = 1;
                if($driver_has_order){
                    $status = 6;
                }
                $order->update(['status'=>$status, 'driver_id'=>$driver_id,'accept_time'=>$formattedTime,]);
                $driver_location = $this->addDriverCurrentLocation($request,$driver_id);
            }elseif($request->status == 2){
                $order->update(['status'=>2,'arrive_time'=>$formattedTime,]);
                $driver_location = $this->addDriverCurrentLocation($request,$driver_id);
            }elseif($request->status == 3){
                $waiting_time = $currentDateTime->diffInMinutes($order->arrive_time);
                if($settings->min_waiting <= $waiting_time && $waiting_time > 0)$waiting_cost = round(($waiting_time / $settings->min_waiting) * $settings->cost_waiting);
                $order->update([
                    'status'=>3,
                    'pickUp_time'=>$formattedTime,
                    'started_at'=>date('h:i:s A', strtotime($formattedTime)),
                    'from_lon'=> $request->location_long,
                    'from_lat'=> $request->location_lat,
                    'waiting_time'=> $waiting_time ?? 0,
                    'waiting_cost'=> $waiting_cost ?? 0,
                ]);
                $order?->addressFrom?->update([
                    'location_lon'=> $request->location_long,
                    'location_lat'=> $request->location_lat,  
                ]);
                $driver_location = $this->addDriverCurrentLocation($request,$driver_id);
            }elseif($request->status == 4){
                $cost = $request->total_cost;
                if($cost < $settings->min_cost) $cost = round($settings->min_cost);
                $waiting_time = $request->waiting_time;
                $paid_amount = $request->paid_amount;
                $distance = $request->distance;
                $duration = $request->duration;
                $total_amount = $cost;
                if($order?->invoice){
                    $tax = $settings->tax_value;
                    $tax_amount = round(($cost * $tax) / 100);
                    $total_amount = $cost - $tax_amount;
                }
                $commission_value = round($total_amount * ($settings->commission/100));
                $driver_profit = round($total_amount - $commission_value);
                $wallet_transactions = $paid_amount - $cost;
                $driver_wallet_transactions = $driver_profit - $paid_amount;

                $order->update([
                    'status'=>4,
                    'pickOff_time'=>$formattedTime,
                    'end_at'=>date('h:i:s A', strtotime($formattedTime)),
                    'to_lon'=> $request->location_long,
                    'to_lat'=> $request->location_lat,
                    'distance'=> $distance ?? 0,
                    'cost'=> $cost ?? 0,
                    'commission_value'=>$commission_value ?? 0,
                    'duration'=> $duration ?? 0,
                    'driver_profit'=>$driver_profit ?? 0,
                    'paid_amount'=>$paid_amount,
                    'wallet_transactions' => $wallet_transactions,
                    'driver_wallet_transactions' => $driver_wallet_transactions,
                    'waiting_time'=> $waiting_time,
                ]);
                if($order->address_to_id != null){
                    $order->addressTo()->update([
                        'location_lon'=> $request->location_long,
                        'location_lat'=> $request->location_lat, 
                    ]);
                }
                if($order->address_to_id == null){
                    $order->update([
                        'address_to'=>$request->location_title,
                    ]);
                }
                if($order?->invoice){
                   $order?->invoice?->update([
                        'amount'=>$tax_amount,
                        'tax'=>$tax_amount,
                        'total_amount'=>$total_amount
                    ]); 
                }
                $driver_location = $this->addDriverCurrentLocation($request,$driver_id);
                $order?->driver?->update(['free'=>1]);
                $add_paid_amount_to_wallet = $paid_amount - $cost;
                $order?->customer?->wallet?->update(['amount'=> $order?->customer?->wallet?->amount +$add_paid_amount_to_wallet]);

            }elseif($request->status == 5){
                if($order->driver_id != null){
                    $order->update(['status'=>5]);
                    $driver_location = $this->addDriverCurrentLocation($request,$driver_id);
                }
            }elseif($request->status == 7){
                $order->update(['status'=>7]);
                $order?->driver?->update(['free'=>1]);
            }

            if($request->status != 5){
                $fcm_token=$order?->customer?->fcm_token;
                if($fcm_token){
                    $data = [
                        'title' => t('Update Order'),
                        'body' => t('From Driver : '). $order?->driver?->name,
                        'type' => 'order_update',
                        'object' => [
                            'order_id' => $order->id,
                            'status'=>$order->status,
                        ],
                        'fcm_token' => $fcm_token,
                    ];  
                    storeCustomerNotification($order->customer_id, $data);
                    sendNotification($data);
                }
            }

             event(new OrderStatusChanged($order));
             return apiResponse(new OrdersResource($order),true,[],t('location Updated Successfully'),200);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }

    }

    public function changeOrderCost(Request $request)
    {
        try{
            $request->validate([
                'order_id'=>'required|exists:orders,id',
                'cost'=>'required',
            ],[
                'order_id.exists' => 'The selected order does not exist.',
            ]);
            $driver = Auth::guard('sanctum')->user();
            $order = Order::findOrFail($request->order_id);
            $order->update(['cost'=>$request->cost]);
            return apiResponse(new OrdersResource($order),true,[],t('Update Cost Successfully'),200);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }

    public function addDriverCurrentLocation($request,$driver_id)
    {
        DriverLocation::create([
            'driver_id'=> $driver_id,
            'location_title'=> $request->location_title,
            'location_lat'=> $request->location_lat,
            'location_long'=> $request->location_long,
        ]);
    }
    
    function calculateDistance($lat1, $lon1, $lat2, $lon2) {
        $earthRadius = 6371; // Earth's radius in kilometers
    
        $lat1Rad = deg2rad($lat1);
        $lon1Rad = deg2rad($lon1);
        $lat2Rad = deg2rad($lat2);
        $lon2Rad = deg2rad($lon2);
    
        $latDiff = $lat2Rad - $lat1Rad;
        $lonDiff = $lon2Rad - $lon1Rad;
    
        $a = sin($latDiff / 2) ** 2 + cos($lat1Rad) * cos($lat2Rad) * sin($lonDiff / 2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distance = $earthRadius * $c;
        $final_distance = number_format($distance, 3, '.', '');
        return $final_distance;
    }

    public function addOrder(DriverAddOrderRequest $request)
    {
        try{
            $driver = Auth::guard('sanctum')->user();
            $request->merge(['office_id' => $driver->office_id, 'driver_id' => $driver->id, 'number_of_passengers'=> $driver->category?->number_of_passengers ]);
            if($request->address_from_id == 0){
                $from_address =CustomerAddresses::create([
                        'customer_id'=> $request->customer_id,
                        'title' => $request->from_title,
                        'address' => $request->address_from,
                ]);
            $request->merge(['address_from_id' => $from_address->id ]);

            }
            if($request->address_to_id == 0 && $request->address_to_id != null){
                $to_address =CustomerAddresses::create([
                        'customer_id'=> $request->customer_id,
                        'title' => $request->to_title,
                        'address' => $request->address_to,
                ]);
            $request->merge(['address_to_id' => $to_address->id ]);
            }
            $order = parent::saveModel(new Request($request->except(['with_invoice', 'invoice_title'])), Order::class, '');
            if($request->with_invoice == 1){
                $order->invoice_number = getInvoiceNumber($order->office_id); 
                $order->save();
                createCustomerInvoice($order->id,$order->customer_id,$request->invoice_title);
            }
            $driver?->update(['free'=> 0]);
            event(new DriverAddNewOrder($order));
            return apiResponse(new OrdersResource($order),true,[],t('Add Order Successfully'),200);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }

    public function changeCustomerOrderStatus(Request $request)
    {
        try{
            $request->validate([
                'order_id'=>'required|exists:orders,id',
                'status'=>'required'
            ],[
                'order_id.exists' => 'The selected order does not exist.',
            ]);

            $order = Order::findOrFail($request->order_id);
            if(!$order)return apiResponse(null,true,[],t('There are no order'),200);
            $order->update([
                'status'=> $request->status,
            ]);
            $fcm_token=$order?->driver?->fcm_token;
            if($fcm_token){
                $data = [
                    'title' => t('Update Order'),
                    'body' => t('From Customer : '). $order?->customer?->name,
                    'type' => 'order_update',
                    'object' => [
                        'order_id' => $order->id,
                        'status'=>$order->status,
                    ],
                    'fcm_token' => $fcm_token,
                ];  
                storeDriverNotification($order->driver_id, $data);
                sendNotification($data);
            }
            event(new CustomerChangeOrderStatus($order));
          return apiResponse(new OrdersResource($order),true,[],t('Add Order Successfully'),200);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }
}
