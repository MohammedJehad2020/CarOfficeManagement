<?php

namespace App\Observers;

use App\Models\Customer;
use App\Models\CustomerWallet;

class CustomerObserver
{
    public function created(Customer $customer)
    {
        $customer_wallet = CustomerWallet::create([
            'customer_id'=>$customer->id,
        ]);
    }
}
