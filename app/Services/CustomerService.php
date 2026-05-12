<?php

namespace App\Services;
use App\Models\Customer;

class CustomerService
{
    public function createOrGetCustomer($request): Customer
    {
        if ($request->customer_id != 0) {

            return Customer::findOrFail(
                $request->customer_id
            );
        }

        return Customer::create([

            'office_id' => $request->office_id,

            'name' => $request->name,

            'mobile' => $request->mobile,
        ]);
    }
}