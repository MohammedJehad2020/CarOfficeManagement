<?php

namespace App\View\Components\fields;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class input extends Component
{

    public $title, $name, $id, $type, $value, $placeholder, $errorclass;

    /**
     * Create a new component instance.
     */
    public function __construct($title, $type, $name, $id, $placeholder, $value, $errorclass)
    {
        $this->title = $title;
        $this->type = $type;
        $this->name = $name;
        $this->id = $id;
        $this->placeholder = $placeholder;
        $this->value = $value;
        $this->errorclass = $errorclass;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.fields.input');
    }
}
