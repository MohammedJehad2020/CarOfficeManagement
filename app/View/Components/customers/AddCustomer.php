<?php

namespace App\View\Components\customers;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AddCustomer extends Component
{

    public $cities;
    /**
     * Create a new component instance.
     */
    public function __construct($cities)
    {
        $this->cities = $cities;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.customers.add-customer');
    }
}
