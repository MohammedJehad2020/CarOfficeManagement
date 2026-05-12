<?php

namespace App\View\Components\drivers\Report;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class PrintReport extends Component
{
    public $driver;
    /**
     * Create a new component instance.
     */
    public function __construct($driver)
    {
        $this->driver = $driver;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.drivers.report.print');
    }
}
