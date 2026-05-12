<?php

namespace App\View\Components\drivers;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AddDrivers extends Component
{

    public $cars, $offices;
    /**
     * Create a new component instance.
     */
    public function __construct($cars, $offices)
    {
        $this->cars = $cars;
        $this->offices = $offices;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.drivers.add-drivers');
    }
}
