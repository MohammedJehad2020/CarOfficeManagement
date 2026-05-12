<?php

namespace App\Http\Controllers\Addresses;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddressRequest;
use App\Http\Requests\UpdateAddressRequest;
use App\Models\City;
use App\Models\CustomerAddresses;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class CustomerAddressesController extends Controller
{
    protected $model = CustomerAddresses::class;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = CustomerAddresses::query()->where('customer_id', $request->customer_id)->orderBy('id', 'desc')->get()->map(function ($item) {
                return [
                    'id' => $item->id,
                    'address' => $item->address,
                    'longitude' => $item->location_lon,
                    'latitude' => $item?->location_lat,
                    'city' => $item?->city?->name,
                ];
            })->toArray();
            $data =  response()->json(DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('checkboxes', 'dashboard.customers.datatables.addresses.checkboxAddress')
                ->addColumn('action', 'dashboard.customers.datatables.addresses.action')

                ->rawColumns(['action', 'checkboxes'])
                ->make(true));
            return $data->original;
        }
        return view('dashboard.customers.edit');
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
    public function store( AddressRequest $request)
    {
        $obj = parent::saveModel($request, $this->model, '');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request ,string $id)
    {
        $address = CustomerAddresses::findOrFail($id);
        $cities = City::get();
        return view('Components.addresses.edit-address', compact('address', 'cities'));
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
        $address = CustomerAddresses::find($id);
        $address->delete();
        return true;
    }
    public function del_ids(Request $request)
    {
        $addresses = CustomerAddresses::whereIn('id', $request->ids)->delete();
        return true;
    }

    function customerAddresses(Request $request)
    {
        $addresses = CustomerAddresses::with(['customer'])->where('customer_id', $request->customer_id)->get();
        return response()->json([
            'addresses' => $addresses,
            'customer'=>$addresses->pluck('customer.name')->first(),
        ]);
    }

    function addressData(Request $request)
    {
        $address = CustomerAddresses::findOrFail($request->address_id);
        
       /*  $locations = Order::where('status', 'in-progress')
        ->select('*', DB::raw('(6371 * acos(cos(radians(' . $address->location_lat . ')) * cos(radians(to_lat)) * cos(radians(to_lon) - radians(' . $address->location_lon . ')) + sin(radians(' . $address->location_lat . ')) * sin(radians(to_lat)))) AS distance'))
        ->orderBy('distance', 'asc')
        ->get()->pluck('driver_id')->toArray();
        dd($locations); */

        return response()->json([
            'address' => $address,
        ]);
    }

    public function getAddressEditModal(Request $request)
    {
        $order = Order::findOrFail($request->id);
        return view('dashboard.orders.edit_address', compact('order'));
    }

    public function updateOrCreateFromAddress(UpdateAddressRequest $request)
    {
        $order = Order::with(['addressFrom'])->findOrFail($request->id);
        if($order->address_from_id != null){
            $order->update([
                'from_title'=>$request->title,
                'address_from'=>$request->address,
            ]);
            $order->addressFrom()->update([
                'title'=>$request->title,
                'address'=>$request->address,
            ]);
        }else{
            $address_From = CustomerAddresses::create([
                'title'=>$request->title,
                'address'=>$request->address,
                'location_lon'=>$order->to_lon,
                'location_lat'=>$order->to_lat,
                'customer_id'=>$order->customer_id,
            ]);
            $order->update([
                'address_from_id'=>$address_From->id,
                'from_title'=>$request->title,
                'address_from'=>$request->address,
            ]);
        }
        
    }


    public function getAddressToEditModal(Request $request)
    {
        $order = Order::findOrFail($request->id);
        return view('dashboard.orders.edit_address_to', compact('order'));
    }

    public function updateOrCreateToAddress(UpdateAddressRequest $request)
    {
        $order = Order::with(['addressFrom'])->findOrFail($request->id);
        if($order->address_to_id != null){
            $order->update([
                'to_title'=>$request->title,
                'address_to'=>$request->address,
            ]);
            $order->addressTo()->update([
                'title'=>$request->title,
                'address'=>$request->address,
            ]);
        }else{
            $address_to = CustomerAddresses::create([
                'title'=>$request->title,
                'address'=>$request->address,
                'location_lon'=>$order->to_lon,
                'location_lat'=>$order->to_lat,
                'customer_id'=>$order->customer_id,
            ]);
            $order->update([
                'address_to_id'=>$address_to->id,
                'to_title'=>$request->title,
                'address_to'=>$request->address,
            ]);
        }
        
    }
}
