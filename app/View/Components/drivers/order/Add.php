<?php

namespace App\View\Components\drivers\order;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AddDriverOrder extends Component
{

    public $customer,$driver;
    /**
     * Create a new component instance.
     */
    public function __construct($customer,$driver)
    {
        $this->customer = $customer;
        $this->driver = $driver;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.drivers.order.add');
    }
}
