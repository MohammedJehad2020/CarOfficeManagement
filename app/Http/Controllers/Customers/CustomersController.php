<?php

namespace App\Http\Controllers\Customers;

use App\Exports\ExportCustomerReport;
use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerOrderRequest;
use App\Http\Requests\CustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\City;
use App\Models\Customer;
use App\Models\CustomerAddresses;
use App\Models\Driver;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class CustomersController extends Controller
{

    protected $model = Customer::class;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $office_id = Auth::guard('web')->id();
        if ($request->ajax()) {
            $data = Customer::query()->with(['addresses'])->where('office_id', $office_id)->orderBy('id', 'desc')->get()->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'image' => $item->image ? asset('storage/uploads/customers-images/' . $item->image) : asset('assets/media/avatars/blank.png'),
                    'address' => $item?->address?->where('is_default', 1)?->pluck('address'),
                    'mobile' => $item->mobile,
                    // 'last_login' => Carbon::parse($item?->last_login_at)->diffForHumans(), //,
                    'joined_date' => $item?->created_at?->format('d-m-Y'),
                    'status' => $item?->status,
                ];
            })->toArray();
            $data =  response()->json(DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('checkboxes', 'dashboard.customers.datatables.checkbox')
                ->addColumn('action', 'dashboard.customers.datatables.action')

                ->addColumn('status_user', 'dashboard.customers.datatables.status_user')
                ->rawColumns(['action', 'checkboxes', 'status_user'])
                ->make(true));
            return $data->original;
        }
        $cities = City::get();
        return view('dashboard.customers.index', compact('cities'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CustomerRequest $request)
    {
        $password =Str::password(10);
        $reqCustomerData = new Request($request->except(['address', 'city_id', 'location_lon', 'location_lat']));
        $req = $reqCustomerData->merge(['office_id'=>Auth::guard('web')->id() , 'password'=>$password]);
        $customer = parent::saveModel($req, $this->model, 'uploads/customers-images/');
        // $customer?->address()->where('customer_id', $customer->id)->where('is_default', 1)->first()->update(['is_default', 0]);

        $customer->addresses()->updateOrCreate([
            'customer_id' => $customer->id,
        ], [
            'address' => $request->address,
            'city_id' => $request->city_id,
            'location_lon' => $request->location_lon,
            'location_lat' => $request->location_lat,
            'is_default' => 1,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $office_id = Auth::guard('web')->id();
        $customer = Customer::with(['addresses'])->findOrFail($id);
        $cities = City::get();
        $total_orders = Order::where('customer_id', $customer->id)->count();
        $total_pending_orders = Order::where('customer_id', $customer->id)->where('status', 0)->count();
        $total_done_orders = Order::where('customer_id', $customer->id)->where('status', 4)->count();
        $drivers = Driver::where('office_id', $office_id)->where('status', 'Enabled')->get();

        $address = $customer?->addresses?->where('is_default', 1)->first() ?? [];
        $startDate = Carbon::now()->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();
    
        $dates = [];
        while ($startDate->lte($endDate)) {
            $dates[] = $startDate->format('D Y-m-d');
            $startDate->addDay();
        }
        return view('dashboard.customers.edit', compact('drivers', 'customer', 'cities', 'address', 'dates', 'total_orders', 'total_pending_orders', 'total_done_orders'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $item = Customer::find($id);
        if ($item->address) {
            $item->addresses()->delete();
        }
        $item->delete();
        return true;
    }


    public function del_ids(Request $request)
    {
        $items = Customer::whereIn('id', $request->ids)->get(); // whereIn('id', $request->ids)->delete();
        foreach ($items as $item) {
            if ($item->addresses) {
                $item->addresses()->delete();
            }
            $item->delete();
        }
        return true;
    }
    public function updateMobile(Request $request)
    {
        $request->validate([
            'customer_mobile' => 'required|unique:customers,mobile,' . $request->id,
        ]);
        $customer = Customer::findOrFail($request->id)->update([
            'mobile' => $request->customer_mobile,
        ]);
    }

    public function updatePassword(UpdateCustomerRequest $request)
    {
        $customer = Customer::findOrFail($request->id);
        if (!(Hash::check($request->get('current_password'), $customer->password))) {
            return response()->json([
                'msg' => t('current password is not valid'),
            ]);
        } else {
            $customer->update([
                'password' => Hash::make($request->new_password),
            ]);
        }
    }

    public function addOrder(Request $request, $id)
    {
       $office_id = Auth::guard('web')->id();
       $addresses = CustomerAddresses::where('customer_id',$request->customer_id)->get();
       $customer_id = $request->customer_id;
       $customer = Customer::findOrFail($request->customer_id);

       $driver_who_next_in_line = Driver::where('office_id', $office_id)->withCount('today_orders')
            ->where('free', 1)->orderBy('today_orders_count', 'ASC')
            ->first();

       return view('components.customers.orders.add-customer-order', compact('customer_id','customer', 'office_id', 'addresses', 'driver_who_next_in_line'));
    }

    public function storeCustomerOrder(CustomerOrderRequest $request)
    {
        if($request->address_from_id == 0){
            $from_address = CustomerAddresses::create([
                    'customer_id'=> $request->customer_id,
                    'title' => $request->from_title,
                    'address' => $request->address_from,
            ]);
            $request->merge(['address_from_id' => $from_address->id ]);
        }
        if($request->address_to_id == 0 && $request->address_to_id != null){
            $to_address = CustomerAddresses::create([
                    'customer_id'=> $request->customer_id,
                    'title' => $request->to_title,
                    'address' => $request->address_to,
            ]);
            $request->merge(['address_to_id' => $to_address->id ]);
        }
        $updateTitleAddressFrom = CustomerAddresses::where('id', $request->address_from_id)->where('customer_id', $request->customer_id)->update(['title'=>$request->from_title]);
        if($request->address_to_id){
            $updateTitleAddressTo = CustomerAddresses::where('id', $request->address_to_id)->where('customer_id', $request->customer_id)->update(['title'=>$request->to_title]);
        }
        $order = parent::saveModel(new Request($request->except(['with_invoice', 'invoice_title'])), Order::class, '');
        if($request->with_invoice == "on"){
            $order->invoice_number = getInvoiceNumber($order->office_id); 
            $order->save();
            createCustomerInvoice($order->id,$order->customer_id,$request->invoice_title);
        }
        $driver = Driver::where('id', $request->driver_id)->first()->update(['free'=> 0]);
        $fcm_token=$order?->driver?->fcm_token;
        if($fcm_token){
            $data = [
                'title' => t('New Order'),
                'body' => t('From : '). $order?->customer?->name,
                'type' => 'new order',
                'object' => [
                    'order_id' => $order->id,
                ],
                'fcm_token' => $fcm_token,
            ];
            storeDriverNotification($request->driver_id, $data);
            sendNotification($data);
        } 
    }

    public function getDayOrders(Request $request)
    {
        $orders = Order::with(['driver'])->where('customer_id', $request->customer_id)
           ->whereDate('created_at', $request->day)->get();
        return response()->json([
            'orders' => $orders,
        ]);
    }

    public function showRangeModal(Request $request)
    {
        $id = $request->customer_id;
       return view('dashboard.customers.printReport',compact('id'));
    }

    public function printReport(Request $request)
    {
        $orders_ids = Order::where('customer_id',$request->id)
        ->when($request->from, function($query)use($request){
            $query->whereBetween('created_at', [$request->from, $request->to]);
        })->pluck('id')->toArray();      
        $reports =Excel::download(new ExportCustomerReport($orders_ids), 'customer_orders.xlsx');
        return $reports;
    }

    public function getCustomerOrdersDatatable(Request $request)
    {
        $driver_id = $request->driver_id;
        $customer_id = $request->customer_id;
        $from = $request->from;
        $to = $request->to;
        $office_id = Auth::guard('web')->id();
        if ($request->ajax()) {
            $data = Order::query()->where('office_id', $office_id)
            ->where('customer_id', $customer_id)
            ->when($driver_id, function($query)use($driver_id){
               $query->where('driver_id',$driver_id);
            })
            ->when($from, function($query)use($from,$to){
                $query->whereBetween('created_at',[$from,$to]);
             })
            ->orderBy('id', 'desc')->get()->map(function ($item) {
                return [
                    'id' => $item->id,
                    'driver_name' => $item?->driver?->name,
                    'address_from' => $item?->address_from,
                    'address_to' => $item?->address_to,
                    'started_at' => $item?->started_at,
                    'end_at' => $item?->end_at,
                    'created_at' => $item?->created_at?->format('d-m-Y'),
                    'status' => $item?->status,
                    'cost' => $item?->cost,
                    'commission' => $item?->commission_value ?? 0,
                    'status_name' => $item?->status_name,
                    'status_color' => $item?->status_color,
                    'has_invoice'=> $item->hasInvoice(),
                ];
            })->toArray();
            $data =  response()->json(DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('checkboxes', 'dashboard.orders.datatables.checkbox')
                ->addColumn('action', 'dashboard.orders.datatables.action')

                ->addColumn('status_user', 'dashboard.orders.datatables.status_user')
                ->rawColumns(['action', 'checkboxes', 'status_user'])
                ->make(true));
            return $data->original;
        }
        $customers = Customer::where('office_id', $office_id)->get();
        $drivers = Driver::where('office_id', $office_id)->get();

        $driver = Driver::where('office_id', $office_id)->withCount('today_orders')
            ->where('free', 1)->orderBy('today_orders_count', 'ASC')
            ->first();
        return view('dashboard.orders.index', compact('customers','drivers', 'driver', 'office_id'));
    }

    public function getStatistics(Request $request)
    {
        $from = $request->from;
        $to = $request->to;
        $driver_id = $request->driver_id;

        $total_orders = Order::where('customer_id', $request->customer_id)
        ->when($driver_id, function($query) use($driver_id){
            $query->where('driver_id', $driver_id);
        }) 
         ->when($from, function($query) use($from){
            $query->where('created_at','>=', $from);
        }) 
        ->when($to, function($query) use($to){
            $query->where('created_at','<=', $to);
        })
        ->count(); 
        $total_costs = Order::where('customer_id', $request->customer_id)
        ->when($driver_id, function($query) use($driver_id){
            $query->where('driver_id', $driver_id);
        })
         ->when($from, function($query) use($from){
            $query->where('created_at','>=', $from);
        }) 
        ->when($to, function($query) use($to){
            $query->where('created_at','<=', $to);
        })
        ->sum('cost'); 
        $total_commission = Order::where('customer_id', $request->customer_id)
        ->when($driver_id, function($query) use($driver_id){
            $query->where('driver_id', $driver_id);
        }) 
         ->when($from, function($query) use($from){
            $query->where('created_at','>=', $from);
        }) 
        ->when($to, function($query) use($to){
            $query->where('created_at','<=', $to);
        })
        ->sum('commission_value'); 
        $total_distance = Order::where('customer_id', $request->customer_id)
        ->when($driver_id, function($query) use($driver_id){
            $query->where('driver_id', $driver_id);
        }) 
         ->when($from, function($query) use($from){
            $query->where('created_at','>=', $from);
        }) 
        ->when($to, function($query) use($to){
            $query->where('created_at','<=', $to);
        })
        ->sum('distance');
        $total_duration = Order::where('customer_id', $request->customer_id)
        ->when($driver_id, function($query) use($driver_id){
            $query->where('driver_id', $driver_id);
        }) 
         ->when($from, function($query) use($from){
            $query->where('created_at','>=', $from);
        }) 
        ->when($to, function($query) use($to){
            $query->where('created_at','<=', $to);
        })
        ->sum('duration');
        return response()->json([
            'total_orders'=>$total_orders,
            'total_costs'=>$total_costs,
            'total_commission'=>$total_commission,
            'total_duration'=>$total_duration,
            'total_distance'=>round($total_distance),
        ]);
    }
}
