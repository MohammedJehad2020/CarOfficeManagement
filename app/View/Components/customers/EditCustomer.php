<?php

namespace App\View\Components\customers;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class EditCustomer extends Component
{
    public $customer,$cities,$address;
    /**
     * Create a new component instance.
     */
    public function __construct($customer,$cities, $address)
    {
        $this->customer = $customer;
        $this->cities = $cities;
        $this->address = $address;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.customers.edit-customer');
    }
}
