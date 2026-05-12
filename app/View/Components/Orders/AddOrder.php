<?php

namespace App\View\Components\Orders;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AddOrder extends Component
{
    public $customers, $driver,$officeid;
    /**
     * Create a new component instance.
     */
    public function __construct($customers, $driver,$officeid)
    {
        $this->customers = $customers;
        $this->driver = $driver;
        $this->officeid = $officeid;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.orders.add-order');
    }
}
