<?php

namespace App\Http\Controllers\Api\Addresses;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\AddressRequest;
use App\Http\Resources\CustomerAddresses\CustomerAddressesResource;
use App\Models\CustomerAddresses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerAddressesController extends Controller
{
    public function getCustomerAddresses(Request $request)
    {
        try{
            $customer_id = Auth::guard('sanctum')->id();
            $per_page = $request->per_page ?? 10;
            $addresses = CustomerAddresses::where('customer_id', $customer_id)
                                            ->orderBy('id', 'Desc')
                                            ->paginate($per_page);
            $nextPageUrl = $addresses->nextPageUrl();
            $data =[
                'current_page'=> $addresses->currentPage(),
                'addresses'=>CustomerAddressesResource::collection($addresses),
                'per_page' => $addresses->perPage(),
                'total_pages' => $addresses->lastPage(),
                'next_page_url' => $nextPageUrl,
                'prev_page_url' => $addresses->previousPageUrl(),
            ];
            return apiResponse($data,true,[],t('return Addresses Successfully'),200);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }
    }

    public function addOrUpdateAddress(AddressRequest $request)
    {
        try{
            $customer_id = Auth::guard('sanctum')->id();
            $message = t('Add Address Successfully');
            if($request->id) $message = t('Edit Address Successfully');
            $address = CustomerAddresses::updateOrCreate(
                [
                'id'=> $request->id,
                'customer_id'=>$customer_id,
                ],[
                    'title'=> $request->title,
                    'address'=> $request->address,
                    'location_lon'=> $request->location_lon,
                    'location_lat'=> $request->location_lat,
                ]);
            return apiResponse(new CustomerAddressesResource($address),true,[],$message,200);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }        
    }

    public function deleteAddress(Request $request)
    {
        try{
            $request->validate([
                'id'=>'required|exists:customer_addresses,id'
            ], [
                'id.exists' => 'The selected customer address does not exist.',
            ]);
            $customer_id = Auth::guard('sanctum')->id();
            $address = CustomerAddresses::findOrFail($request->id)->delete();
            return apiResponse(null,true,[],t('Delete Address Successfully'),200);
        }catch(\Exception $e){
            return apiResponse(null,false,[$e->getMessage()],'',401);
        }        
    }
}
