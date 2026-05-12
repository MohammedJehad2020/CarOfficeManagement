<?php

namespace App\Http\Controllers\Drivers;

use App\Exports\DriverExport;
use App\Exports\DriversDataExport;
use App\Exports\DriversExport;
use App\Exports\ExportDriverReport;
use App\Exports\ExportDrivers;
use App\Http\Controllers\Controller;
use App\Http\Requests\DriverOrderRequest;
use App\Http\Requests\DriverRequest;
use App\Http\Requests\UpdateDriverRequest;
use App\Models\Car;
use App\Models\CarCategory;
use App\Models\CarOffice;
use App\Models\Customer;
use App\Models\CustomerAddresses;
use App\Models\Driver;
use App\Models\Notification;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Facades\Excel;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\File;

class DriversController extends Controller
{
    
    protected $model = Driver::class;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $office_id = Auth::guard('web')->id();
        if ($request->ajax()) {
            $data = Driver::query()->where('office_id', $office_id)->orderBy('id', 'desc')->get()->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'image' => $item->image ? asset('storage/uploads/drivers-images/' . $item->image) : asset('assets/media/avatars/blank.png'),
                    'address' => $item->address,
                    'car' => $item?->car?->name,
                    'car_category' => $item?->category?->name,
                    'car_image' => $item->category?->image ? asset('storage/cars_images/' . $item->category?->image) : asset('assets/media/avatars/blank.png'),
                    'mobile' => $item->mobile,
                    'last_order' => $item?->getLastOrder() ? Carbon::parse($item?->getLastOrder())->diffForHumans() : '', //,
                    'joined_date' => $item?->created_at?->format('d-m-Y'),
                    'status' => $item?->status,
                ];
            })->toArray();
            $data =  response()->json(DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('checkboxes', 'dashboard.drivers.datatables.checkbox')
                ->addColumn('action', 'dashboard.drivers.datatables.action')

                ->addColumn('status_user', 'dashboard.drivers.datatables.status_user')
                ->rawColumns(['action', 'checkboxes', 'status_user'])
                ->make(true));
            return $data->original;
        }
        $cars = Car::get();
        $offices = CarOffice::get();
        return view('dashboard.drivers.index', compact('cars', 'offices'));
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
    public function store(DriverRequest $request)
    {
        $req = $request->merge(['office_id' => Auth::guard('web')->id(), 'free'=>1]);
        $obj = parent::saveModel($req, $this->model, 'uploads/drivers-images/');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $driver = Driver::with(['category'])->findOrFail($id);
        $cars = Car::get();
        $total_orders = Order::where('driver_id', $driver->id)->count();
        $total_pending_orders = Order::where('driver_id', $driver->id)->where('status', 0)->count();
        $total_done_orders = Order::where('driver_id', $driver->id)->where('status', 4)->count();
        $startDate = Carbon::now()->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();
    
        $dates = [];
        while ($startDate->lte($endDate)) {
            $dates[] = $startDate->format('D Y-m-d');
            $startDate->addDay();
        }
        $categories = CarCategory::where('car_id', $driver->car_id)->get();
        return view('dashboard.drivers.edit', compact('driver','categories', 'cars', 'dates', 'total_orders', 'total_pending_orders', 'total_done_orders'));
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


    public function destroy($id)
    {
        $item = Driver::find($id);
        $item->delete();
        return true;
    }
    public function del_ids(Request $request)
    {
        $item = Driver::whereIn('id', $request->ids)->delete();
        return true;
    }


    public function export(Request $request)
    {
        // dd($request->ids);
        $drivers = Driver::whereIn('id', $request->ids)->get();
        // dd($drivers);
        $reports =Excel::download(new ExportDrivers($drivers), 'Drivers.xlsx');
        return $reports;
        // return Excel::download(new DriversDataExport, 'Drivers.xlsx');
        $export = new DriverExport($request->ids);
        $fileName = 'Drivers.xlsx';
        $fileStore = Excel::store($export, $fileName, 'public');
        $filePath = public_path('storage/Drivers.xlsx');
        if (!File::exists($filePath)) {
            abort(404, 'File not found');
        }
        // $fileContents = Storage::get($filePath);
        $fileContents = file_get_contents($filePath);
        $contentType = 'application/vnd.ms-excel'; // Replace this with the appropriate Content-Type for your file

        return response()->make($fileContents, 200, [
            'Content-Type' => $contentType,
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ]);

        return response()->download($filePath)->deleteFileAfterSend(true);
       
        // $sheet = Excel::download(new DriverExport($request->ids), 'Drivers.xlsx');
        // return Excel::download(new DriverExport($request->ids), 'Drivers.xlsx');
        // return $sheet;
    }
    

    public function updateMobile(Request $request)
    {
        $request->validate([
            'driver_mobile' => 'required|unique:drivers,mobile,' . $request->id,
        ]);
        $driver = Driver::findOrFail($request->id)->update([
            'mobile' => $request->driver_mobile,
        ]);
    }

    public function updatePassword(UpdateDriverRequest $request)
    {
        $driver = Driver::findOrFail($request->id);
        if (!(Hash::check($request->get('current_password'), $driver->password))) {
            return response()->json([
                'msg' => t('current password is not valid'),
            ]);
        } else {
            $driver->update([
                'password' => Hash::make($request->new_password),
            ]);
        }
    }

    public function addOrder(Request $request, $id)
    {
       $office_id = Auth::guard('web')->id();
       $driver = Driver::findOrFail($id);
       $customers = Customer::where('office_id', $office_id)->where('status', 'Enabled')->get();

       return view('components.drivers.order.add', compact('driver', 'customers', 'office_id'));
    }

    public function storeDriverOrder(DriverOrderRequest $request)
    {
        $driver_orders = Order::where('driver_id',$request->driver_id)
                                ->whereIn('status',[0,1,2,3])
                                ->whereDate('created_at', Carbon::today())
                                ->get();
        $driver_waiting_orders = Order::where('driver_id',$request->driver_id)
                                ->where('status', 6)
                                ->whereDate('created_at', Carbon::today())
                                ->first();
        if($driver_orders->count() >= 1){
            $request->merge(['status' => 6 ]);
        }
        if($driver_orders && $driver_waiting_orders || $driver_orders->count() > 2){
            return response()->json([
                'msg'=> t('The driver has two orders, one is in progress and the other is waiting list'),
            ]);
        }
                                        
        if($request->customer_id == 0){
            $reqAddCustomer = new Request($request->only(['office_id', 'name', 'mobile']));
            $customer = parent::saveModel($reqAddCustomer, Customer::class, '');
            if($request->address_from_id == 0){
                $from_address = CustomerAddresses::create([
                        'customer_id'=> $customer->id,
                        'title' => $request->from_title,
                        'address' => $request->address_from,
                ]);
                $request->merge(['address_from_id' => $from_address->id ]);
            }
            if($request->address_to_id == 0){
                $to_address = CustomerAddresses::create([
                        'customer_id'=> $customer->id,
                        'title' => $request->to_title,
                        'address' => $request->address_to,
                ]);
                $request->merge(['address_to_id' => $to_address->id ]);
            }

            $requestWithCustomerId = $request->merge(['customer_id' => $customer->id]);
            $req = new Request($requestWithCustomerId->except(['name', 'mobile']));
            $order = parent::saveModel(new Request($request->except(['name', 'mobile','with_invoice', 'invoice_title'])), Order::class, '');
            if($request->with_invoice == "on"){
                $order->invoice_number = getInvoiceNumber($order->office_id); 
                $order->save();
                createCustomerInvoice($order->id,$order->customer_id,$request->invoice_title);
            }
        }else{
            if($request->address_from_id == 0){
                $from_address = CustomerAddresses::create([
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
            $updateTitleAddressFrom = CustomerAddresses::where('id', $request->address_from_id)->where('customer_id', $request->customer_id)->update(['title'=>$request->from_title]);
            $updateTitleAddressTo = CustomerAddresses::where('id', $request->address_to_id)->where('customer_id', $request->customer_id)->update(['title'=>$request->to_title]);
            $order = parent::saveModel(new Request($request->except(['name', 'mobile','with_invoice', 'invoice_title'])), Order::class, '');
            if($request->with_invoice == "on"){
                $order->invoice_number = getInvoiceNumber($order->office_id); 
                $order->save();
                createCustomerInvoice($order->id,$order->customer_id,$request->invoice_title);
            }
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
        $orders = Order::with(['customer'])->where('driver_id', $request->driver_id)
           ->whereDate('created_at', $request->day)->get();
        return response()->json([
            'orders' => $orders,
        ]);
    }

    public function carsCategories(Request $request)
    {
        $categories = CarCategory::where('car_id',$request->car_id)->get();
        return response()->json([
            'categories'=>$categories,
        ]);
    }

    public function showRangeModal(Request $request)
    {
        $id = $request->driver_id;
       return view('dashboard.drivers.printReport',compact('id'));
    }

    public function printReport(Request $request)
    {
        $orders_ids = Order::where('driver_id',$request->id)
        ->when($request->from, function($query)use($request){
            $query->whereBetween('created_at', [$request->from, $request->to]);
        })->pluck('id')->toArray();       
        $reports =Excel::download(new ExportDriverReport($orders_ids), 'orders.xlsx');
        return $reports;
    }

    public function exportDrivers(Request $request)
    {
        $drivers =Excel::download(new ExportDrivers($request->ids), 'drivers.xlsx');
        return $drivers;
    }

    public function getDriverDetails(Request $request)
    {
        $driver = Driver::with(['car'])->findOrFail($request->driver_id);
        return $driver;
    }

    public function getDriverOrdersDatatable(Request $request)
    {
        $driver_id = $request->driver_id;
        $from = $request->from;
        $to = $request->to;
        $office_id = Auth::guard('web')->id();
        if ($request->ajax()) {
            $data = Order::query()->where('office_id', $office_id)
            ->where('driver_id', $driver_id)
            ->when($from, function($query)use($from,$to){
                $query->whereBetween('created_at',[$from,$to]);
             })
            ->orderBy('id', 'desc')->get()->map(function ($item) {
                return [
                    'id' => $item->id,
                    'customer_name' => $item?->customer?->name,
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

        $driver = Driver::where('office_id', $office_id)->withCount('today_orders')
            ->where('free', 1)->orderBy('today_orders_count', 'ASC')
            ->first();  
        return view('dashboard.orders.index', compact('driver', 'office_id','total_orders'));
    }

    public function getStatistics(Request $request)
    {
        $from = $request->from;
        $to = $request->to;
        $total_orders = Order::where('driver_id', $request->driver_id)
         ->when($from, function($query) use($from){
            $query->where('created_at','>=', $from);
        }) 
        ->when($to, function($query) use($to){
            $query->where('created_at','<=', $to);
        })
        ->count(); 
        $total_costs = Order::where('driver_id', $request->driver_id)
         ->when($from, function($query) use($from){
            $query->where('created_at','>=', $from);
        }) 
        ->when($to, function($query) use($to){
            $query->where('created_at','<=', $to);
        })
        ->sum('cost'); 
        $total_commission = Order::where('driver_id', $request->driver_id)
         ->when($from, function($query) use($from){
            $query->where('created_at','>=', $from);
        }) 
        ->when($to, function($query) use($to){
            $query->where('created_at','<=', $to);
        })
        ->sum('commission_value'); 
        $total_distance = Order::where('driver_id', $request->driver_id)
         ->when($from, function($query) use($from){
            $query->where('created_at','>=', $from);
        }) 
        ->when($to, function($query) use($to){
            $query->where('created_at','<=', $to);
        })
        ->sum('distance');
        $total_duration = Order::where('driver_id', $request->driver_id)
         ->when($from, function($query) use($from){
            $query->where('created_at','>=', $from);
        }) 
        ->when($to, function($query) use($to){
            $query->where('created_at','<=', $to);
        })
        ->sum('duration');
        $total_signals = Notification::where('notifyable_type', Driver::class)
                                     ->where('notifyable_id', $request->driver_id)
                                     ->where('type','LIKE', 'new order')
                                     ->when($from, function($query) use($from){
                                        $query->where('created_at','>=', $from);
                                    }) 
                                    ->when($to, function($query) use($to){
                                        $query->where('created_at','<=', $to);
                                    })
                                     ->count();
        $response_rate = 0;
        if($total_orders > 0)$response_rate = round(($total_orders / $total_signals) * 100 );                             
        return response()->json([
            'total_orders'=>$total_orders,
            'total_costs'=>$total_costs,
            'total_commission'=>$total_commission,
            'total_duration'=>$total_duration,
            'total_distance'=>round($total_distance),
            'total_signals'=>$total_signals,
            'response_rate'=> $response_rate,
        ]);
    }
}
