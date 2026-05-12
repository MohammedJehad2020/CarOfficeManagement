<?php

namespace App\View\Components\Addresses;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class EditAddress extends Component
{
    // public $customerid,$cities;
    /**
     * Create a new component instance.
     */
    public function __construct(/* $customerid,$cities */)
    {
        /* $this->customerid= $customerid;
        $this->cities= $cities; */
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.addresses.edit-address');
    }
}
