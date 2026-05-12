<?php

namespace App\Http\Controllers\Orders;

use App\Enums\OrderStatus;
use App\Exports\ExportOrders;
use App\Http\Controllers\Controller;
use App\Http\Requests\OrderRequest;
use App\Models\Customer;
use App\Models\CustomerAddresses;
use App\Models\Driver;
use App\Models\Order;
use App\Models\Invoice;
use App\Services\CustomerAddressService;
use App\Services\CustomerService;
use App\Services\DriverAssignmentService;
use App\Services\OrderFinancialService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use InvoiceService;
use Yajra\DataTables\Facades\DataTables;
use Maatwebsite\Excel\Facades\Excel;
use OrderTimelineService;

class OrdersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $driver_id = $request->driver_id;
        $customer_id = $request->customer_id;
        $from = $request->from;
        $to = $request->to;


        $office_id = Auth::guard('web')->id();
        if ($request->ajax()) {
            $data = Order::query()->where('office_id', $office_id)
                ->when(request('from') && request('to'), function ($query) use ($from, $to) {
                    $query->whereDate('created_at', '>=', $from)
                        ->whereDate('created_at', '<=', $to);
                }, function ($query) {
                    $query->whereDate('created_at', Carbon::today());
                })
                ->when($driver_id, function ($query) use ($driver_id) {
                    $query->where('driver_id', $driver_id);
                })
                ->when($customer_id, function ($query) use ($customer_id) {
                    $query->where('customer_id', $customer_id);
                })
                ->orderBy('id', 'desc')->get()->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'customer_name' => $item?->customer?->name,
                        'customer_mobile' => $item?->customer?->mobile,
                        'customer_id' => $item?->customer?->id,
                        'customer_image' => $item?->customer?->image ? asset('storage/uploads/customers-images/' . $item?->customer?->image) : asset('assets/media/avatars/blank.png'),
                        'driver_name' => $item?->driver?->name,
                        'address_from_id' => $item?->address_from_id,
                        'address_from' => $item?->address_from,
                        'address_to_id' => $item?->address_to_id,
                        'address_to' => $item?->address_to,
                        'started_at' => $item?->started_at,
                        'end_at' => $item?->end_at,
                        'created_at' => $item?->created_at?->format('d-m-Y'),
                        'status' => $item?->status,
                        'status_name' => $item?->status_name,
                        'status_color' => $item?->status_color,
                        'has_invoice' => $item->hasInvoice(),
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
        return view('dashboard.orders.index', compact('customers', 'drivers', 'driver', 'office_id'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $office_id = Auth::guard('web')->id();
        $driver_who_next_in_line = Driver::where('office_id', $office_id)->withCount('today_orders')
            ->where('free', 1)->orderBy('today_orders_count', 'ASC')
            ->first();
        $customers = Customer::where('office_id', $office_id)->get();
        return view('components.orders.add-order', compact('customers', 'office_id', 'driver_who_next_in_line'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(OrderRequest $request)
    {
        DB::beginTransaction();

        try {

            /*
        |--------------------------------------------------------------------------
        | 1. Create Or Get Customer
        |--------------------------------------------------------------------------
        */

            $customer = app(CustomerService::class)
                ->createOrGetCustomer($request);

            /*
        |--------------------------------------------------------------------------
        | 2. Create Or Update Addresses
        |--------------------------------------------------------------------------
        */

            $addresses = app(CustomerAddressService::class)
                ->handle($request, $customer);
            /*
        |--------------------------------------------------------------------------
        | 3. Create Order
        |--------------------------------------------------------------------------
        */
        // dd($addresses);

            $order = Order::create([

                'office_id' => $request->office_id,

                'customer_id' => $customer->id,

                'driver_id' => null,

                'address_from_id' => $addresses['from_id'],

                'address_to_id' => $addresses['to_id'],

                'address_from' => $request->address_from,

                'address_to' => $request->address_to,

                'number_of_passengers'
                => $request->number_of_passengers,

                /*
            |--------------------------------------------------------------------------
            | Financial
            |--------------------------------------------------------------------------
            */

                'total_amount'
                => $request->total_amount ?? 0,

                'paid_amount'
                => $request->paid_amount ?? 0,

                'payment_type'
                => $request->payment_type,

                /*
            |--------------------------------------------------------------------------
            | Status
            |--------------------------------------------------------------------------
            */
                'status'
                => OrderStatus::PENDING,
            ]);

            /*
        |--------------------------------------------------------------------------
        | 4. Calculate Financials
        |--------------------------------------------------------------------------
        */

            app(OrderFinancialService::class)
                ->calculate($order);

            /*
        |--------------------------------------------------------------------------
        | 5. Assign Driver
        |--------------------------------------------------------------------------
        */
            if ($request->driver_id) {

                app(DriverAssignmentService::class)
                    ->assignSpecificDriver(
                        $order,
                        $request->driver_id
                    );
            }

            /*
        |--------------------------------------------------------------------------
        | 6. Create Invoice
        |--------------------------------------------------------------------------
        */

            if ($request->with_invoice == "on") {

                app(InvoiceService::class)
                    ->create(
                        $order,
                        $request->invoice_title
                    );
            }
            /*
        |--------------------------------------------------------------------------
        | 7. Timeline
        |--------------------------------------------------------------------------
        */

            app(OrderTimelineService::class)
                ->store(
                    $order,
                    'order_created',
                    'Order created from dashboard'
                );

            DB::commit();

            return redirect()

                ->route('dashboard.orders.index')

                ->with(
                    'success',
                    t('Order created successfully')
                );
        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()

                ->back()

                ->withInput()

                ->with(
                    'error',
                    $e->getMessage()
                );
        }
        // if($request->customer_id == 0){
        //     $reqAddCustomer = new Request($request->only(['office_id', 'name', 'mobile']));
        //     $customer = parent::saveModel($reqAddCustomer, Customer::class, '');
        //     if($request->address_from_id == 0){
        //         $from_address = CustomerAddresses::create([
        //                 'customer_id'=> $customer->id,
        //                 'title' => $request->from_title,
        //                 'address' => $request->address_from,
        //         ]);
        //         $request->merge(['address_from_id' => $from_address->id ]);
        //     }
        //     if($request->address_to_id == 0){
        //         $to_address = CustomerAddresses::create([
        //                 'customer_id'=> $customer->id,
        //                 'title' => $request->to_title,
        //                 'address' => $request->address_to,
        //         ]);
        //         $request->merge(['address_to_id' => $to_address->id ]);
        //     }

        //     $requestWithCustomerId = $request->merge(['customer_id' => $customer->id]);
        //     $req = new Request($requestWithCustomerId->except(['name', 'mobile']));
        //     $order = parent::saveModel(new Request($request->except(['name', 'mobile','with_invoice', 'invoice_title'])), Order::class, '');
        //     if($request->with_invoice == "on"){
        //         $order->invoice_number = getInvoiceNumber($order->office_id); 
        //         $order->save();
        //         $this->createCustomerInvoice($order->id,$order->customer_id,$request->invoice_title);
        //     }
        // }else{
        //     if($request->address_from_id == 0){
        //         $from_address =CustomerAddresses::create([
        //                 'customer_id'=> $request->customer_id,
        //                 'title' => $request->from_title,
        //                 'address' => $request->address_from,
        //         ]);
        //        $request->merge(['address_from_id' => $from_address->id ]);

        //     }
        //     if($request->address_to_id == 0 && $request->address_to_id != null){
        //         $to_address =CustomerAddresses::create([
        //                 'customer_id'=> $request->customer_id,
        //                 'title' => $request->to_title,
        //                 'address' => $request->address_to,
        //         ]);
        //        $request->merge(['address_to_id' => $to_address->id ]);
        //     }
        //     $updateTitleAddressFrom = CustomerAddresses::where('id', $request->address_from_id)->where('customer_id', $request->customer_id)->update(['title'=>$request->from_title]);
        //     $updateTitleAddressTo = CustomerAddresses::where('id', $request->address_to_id)->where('customer_id', $request->customer_id)->update(['title'=>$request->to_title]);
        //     if($request->id){
        //         $order_befor = Order::find($request->id);
        //         if($order_befor->driver_id != $request->driver_id){
        //         $driver = Driver::where('id', $order_befor->driver_id)->first()->update(['free'=> 1]);
        //     }
        //     }
        //     $order = parent::saveModel(new Request($request->except(['name', 'mobile','with_invoice', 'invoice_title'])), Order::class, '');
        //     if($request->with_invoice == "on"){
        //         $order->invoice_number = getInvoiceNumber($order->office_id); 
        //         $order->save();
        //         $this->createCustomerInvoice($order->id,$order->customer_id,$request->invoice_title);
        //     }
        // }
        // $driver = Driver::where('id', $request->driver_id)->first()->update(['free'=> 0]);
        // $fcm_token=$order?->driver?->fcm_token;
        // if($fcm_token){
        //     $data = [
        //         'title' => t('New Order'),
        //         'body' => t('From : '). $order?->customer?->name,
        //         'type' => 'new order',
        //         'object' => [
        //             'order_id' => $order->id,
        //         ],
        //         'fcm_token' => $fcm_token,
        //     ];  
        //     storeDriverNotification($request->driver_id, $data);
        //     sendNotification($data);
        // }

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $office = Auth::guard('web')->user();
        $logo = $office->logo ? asset('storage/offices/logo' . $office->logo) : asset('/assets/media/logos/logo.png');
        $order = Order::with(['customer', 'customer.addresses'])->findOrFail($id);
        $customer_address = $order?->customer?->addresses?->where('is_default', 1)->first() ?? [];

        return view('dashboard.orders.show', compact('order', 'logo', 'customer_address'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, string $id)
    {
        $order = Order::findOrFail($id);
        $office_id = $order->office_id;
        $driver_who_next_in_line = Driver::where('office_id', $office_id)->withCount('today_orders')
            ->where('free', 1)->orderBy('today_orders_count', 'ASC')
            ->first();
        $drivers = Driver::where('office_id', $office_id)->withCount('today_orders')
            ->whereHas('category', function ($query) use ($order) {
                $query->where('number_of_passengers', $order->number_of_passengers);
            })
            ->orderBy('today_orders_count', 'ASC')
            ->get();
        $customers = Customer::where('office_id', $office_id)->get();
        $addresses = CustomerAddresses::where('customer_id', $order->customer_id)->get();
        return view('components.orders.edit-order', compact('order', 'customers', 'addresses', 'office_id', 'driver_who_next_in_line', 'drivers'));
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
        $item = Order::find($id);
        if ($item?->invoice) {
            $item?->invoice?->delete();
        }
        $item->delete();
        $item?->driver?->update(['free' => 1]);
        return true;
    }


    public function del_ids(Request $request)
    {
        $items = Order::with(['invoice'])->whereIn('id', $request->ids)->get();
        foreach ($items as $item) {
            if ($item?->invoice) {
                $item?->invoice?->delete();
            }
            $item->delete();
            $item?->driver?->update(['free' => 1]);
        }
        return true;
    }

    public function printDetails($id)
    {
        $order = Order::findOrFail($id);
        $view = view('dashboard.orders.print', compact('order'));
        return $view->render();
    }

    public function printReport(Request $request)
    {
        $reports = Excel::download(new ExportOrders($request->ids), 'orders.xlsx');
        return $reports;
    }

    public function resendNotification(Request $request)
    {
        $driver = Driver::findOrFail($request->driver_id);
        $order = $driver->orders->where('id', $request->order_id)->first();
        $order->update(['status' => 0]);
        $fcm_token = $driver?->fcm_token;
        if ($fcm_token) {
            $data = [
                'title' => t('New Order'),
                'body' => t('From : ') . $order?->customer?->name,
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

    public function createCustomerInvoice($order_id, $customer_id, $invoice_title)
    {
        $invoice = Invoice::create([
            'order_id' => $order_id,
            'user_id' => $customer_id,
            'title' => $invoice_title,
        ]);
        return $invoice;
    }

    public function showInvoice(string $id)
    {
        $office = Auth::guard('web')->user();
        $logo = $office->logo ? asset('storage/offices/logo' . $office->logo) : asset('/assets/media/logos/logo.png');
        $order = Order::with(['customer', 'customer.primary_address'])->findOrFail($id);
        $customer_address = $order?->customer?->addresses?->where('is_default', 1)->first() ?? [];

        return view('dashboard.orders.show_invoice', compact('order', 'logo', 'customer_address'));
    }

    public function getDriverByNumberOfPassengers(Request $request)
    {
        $office_id = Auth::guard('web')->id();
        $free_driver = Driver::with(['car', 'category'])->where('office_id', $office_id)->withCount('today_orders')
            ->whereHas('category', function ($query) use ($request) {
                $query->where('number_of_passengers', $request->number_of_passengers);
            })
            ->where('free', 1)->orderBy('today_orders_count', 'ASC')
            ->first();
        return response()->json([
            'freeDriver' => $free_driver,
        ]);
    }

    public function getFreeDriversByNumberOfPassengers(Request $request)
    {
        $office_id = Auth::guard('web')->id();
        $free_drivers = Driver::with(['car', 'category'])->where('office_id', $office_id)->withCount('today_orders')
            ->whereHas('category', function ($query) use ($request) {
                $query->where('number_of_passengers', $request->number_of_passengers);
            })
            ->orderBy('today_orders_count', 'ASC')
            ->get();
        return response()->json([
            'freeDrivers' => $free_drivers,
        ]);
    }

    public function printInvoice($id)
    {

        $order = Order::findOrFail($id);
        $logo = $order?->office?->logo ? asset('storage/offices/logo' . $order?->office?->logo) : asset('/assets/media/logos/logo.png');
        $address = $order?->customer?->addresses?->where('is_default', 1)->first() ?? [];
        $view = view('dashboard.invoices.print_invoice_new', compact('order', 'logo', 'address'));
        return $view->render();
    }

    public function getHomePageOrders(Request $request)
    {
        $driver_id = $request->driver_id;
        $customer_id = $request->customer_id;
        $from = $request->from;
        $to = $request->to;


        $office_id = Auth::guard('web')->id();
        if ($request->ajax()) {
            $data = Order::query()->where('office_id', $office_id)
                ->when(request('from') && request('to'), function ($query) use ($from, $to) {
                    $query->whereDate('created_at', '>=', $from)
                        ->whereDate('created_at', '<=', $to);
                }, function ($query) {
                    $query->whereDate('created_at', Carbon::today());
                })
                ->when($driver_id, function ($query) use ($driver_id) {
                    $query->where('driver_id', $driver_id);
                })
                ->when($customer_id, function ($query) use ($customer_id) {
                    $query->where('customer_id', $customer_id);
                })
                ->whereNotIn('status', [4, 7])
                ->orderBy('id', 'desc')->get()->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'customer_name' => $item?->customer?->name,
                        'customer_mobile' => $item?->customer?->mobile,
                        'customer_id' => $item?->customer?->id,
                        'customer_image' => $item?->customer?->image ? asset('storage/uploads/customers-images/' . $item?->customer?->image) : asset('assets/media/avatars/blank.png'),
                        'driver_name' => $item?->driver?->name,
                        'address_from' => $item?->address_from,
                        'address_to' => $item?->address_to,
                        'started_at' => $item?->started_at,
                        'end_at' => $item?->end_at,
                        'created_at' => $item?->created_at?->format('d-m-Y'),
                        'status' => $item?->status,
                        'status_name' => $item?->status_name,
                        'status_color' => $item?->status_color,
                        'has_invoice' => $item->hasInvoice(),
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
        return view('dashboard.orders.index', compact('customers', 'drivers', 'driver', 'office_id'));
    }

    public function editStatusModel(Request $request, string $id)
    {
        $order = Order::findOrFail($id);
        $office_id = $order->office_id;
        return view('dashboard.orders.edit_status', compact('order', 'office_id'));
    }

    public function updateOrderStatus(Request $request)
    {
        $request->validate(['status' => 'required']);
        $order = Order::findOrFail($request->id);
        $order->update(['status' => $request->status]);
    }

    public function editDriverModel(Request $request, string $id)
    {
        $order = Order::findOrFail($id);
        $drivers = Driver::where('office_id', $order->office_id)->withCount('today_orders')
            ->whereHas('category', function ($query) use ($order) {
                $query->where('number_of_passengers', $order->number_of_passengers);
            })
            ->where('free', 1)
            ->where('online', 1)
            ->orderBy('today_orders_count', 'ASC')
            ->get();
        return view('dashboard.orders.edit_driver', compact('order', 'drivers'));
    }

    public function updateOrderDriver(Request $request)
    {
        $request->validate(['driver_id' => 'required']);
        $order = Order::findOrFail($request->id);
        $order->update(['driver_id' => $request->driver_id]);
        $driver = $order?->driver;
        $driver->free = 0;
        $driver->save();
        $fcm_token = $driver?->fcm_token;
        if ($fcm_token) {
            $data = [
                'title' => t('New Order'),
                'body' => t('From : ') . $order?->customer?->name,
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
}
