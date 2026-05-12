<?php
namespace App\Services;
use App\Models\Customer;
use App\Models\CustomerAddresses;

class  CustomerAddressService
{
    public function handle($request, Customer $customer): array
    {
        /*
        |--------------------------------------------------------------------------
        | From Address
        |--------------------------------------------------------------------------
        */

        if ($request->address_from_id == 0) {

            $from = CustomerAddresses::create([

                'customer_id' => $customer->id,

                'title' => $request->from_title,

                'address' => $request->address_from,
            ]);

            $fromId = $from->id;

        } else {

            $fromId = $request->address_from_id;

            CustomerAddresses::where(
                'id',
                $fromId
            )->update([
                'title' => $request->from_title
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | To Address
        |--------------------------------------------------------------------------
        */

        if ($request->address_to_id == 0) {

            $to = CustomerAddresses::create([

                'customer_id' => $customer->id,

                'title' => $request->to_title,

                'address' => $request->address_to,
            ]);

            $toId = $to->id;

        } else {

            $toId = $request->address_to_id;

            CustomerAddresses::where(
                'id',
                $toId
            )->update([
                'title' => $request->to_title
            ]);
        }

        return [

            'from_id' => $fromId,

            'to_id' => $toId,
        ];
    }
}