<?php

namespace App\View\Components\drivers;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class EditDriver extends Component
{
    public $driver,$cars,$categories;
    /**
     * Create a new component instance.
     */
    public function __construct($driver,$cars,$categories)
    {
        $this->driver = $driver;
        $this->cars = $cars;
        $this->categories = $categories;

    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.drivers.edit-driver');
    }
}
